<?php

// ================================================================================
// AURA E-COMMERCE — CONTROLADOR DE ADMINISTRACIÓN (CRUD COMPLETO)
// Archivo: app/Controllers/AdminController.php
// Descripción: Gestiona el panel administrativo con operaciones completas de
//              creación, edición y eliminación de productos con subida de imágenes.
//              Todas las rutas verifican el rol 'admin' antes de ejecutarse.
// ================================================================================

class AdminController
{
    private Producto $modeloProducto;
    private Usuario  $modeloUsuario;

    private const TIPOS_IMAGEN_PERMITIDOS = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    private const TAMANO_MAXIMO_IMAGEN    = 5242880;

    public function __construct()
    {
        $this->modeloProducto = new Producto();
        $this->modeloUsuario  = new Usuario();
    }


    // ================================================================================
    // MÉTODOS PRIVADOS DE SOPORTE
    // ================================================================================

    private function verificarAdmin(): void
    {
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
            header('Location: ' . URL_BASE . 'login');
            exit;
        }
    }

    private function renderizarVista(string $vista, array $datos = []): void
    {
        extract($datos);
        require_once RAIZ_APP . 'Views/layouts/header.php';
        require_once RAIZ_APP . 'Views/admin/' . $vista;
        require_once RAIZ_APP . 'Views/layouts/footer.php';
    }

    private function redirigir(string $ruta): void
    {
        header('Location: ' . URL_BASE . $ruta);
        exit;
    }

    private function procesarSubidaImagen(): string
    {
        if (empty($_FILES['imagen']['name'])) {
            return 'placeholder.jpg';
        }

        $archivo      = $_FILES['imagen'];
        $tipoMime     = mime_content_type($archivo['tmp_name']);
        $tamano       = $archivo['size'];

        if (!in_array($tipoMime, self::TIPOS_IMAGEN_PERMITIDOS, true)) {
            throw new RuntimeException('Tipo de archivo no permitido. Solo JPG, PNG, WEBP o GIF.');
        }

        if ($tamano > self::TAMANO_MAXIMO_IMAGEN) {
            throw new RuntimeException('La imagen supera el tamaño máximo de 5 MB.');
        }

        $extension      = pathinfo($archivo['name'], PATHINFO_EXTENSION);
        $nombreUnico    = time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($extension);
        $rutaDestino    = RAIZ_PUBLIC . 'assets/img/' . $nombreUnico;

        if (!move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
            throw new RuntimeException('No se pudo guardar la imagen en el servidor.');
        }

        return $nombreUnico;
    }

    private function generarSlug(string $texto): string
    {
        $texto = mb_strtolower($texto, 'UTF-8');
        $texto = strtr($texto, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','ü'=>'u']);
        $texto = preg_replace('/[^a-z0-9\s-]/', '', $texto);
        $texto = preg_replace('/[\s-]+/', '-', trim($texto));
        return $texto;
    }


    // ================================================================================
    // VISTAS PRINCIPALES DEL PANEL
    // ================================================================================

    public function panelPrincipal(): void
    {
        $this->verificarAdmin();
        $totalProductos = $this->modeloProducto->contarTodos();
        $listaUsuarios  = $this->modeloUsuario->obtenerTodos();
        $totalUsuarios  = count($listaUsuarios);
        $tituloPagina   = 'Panel Admin — AURA';
        $archivosCss    = ['admin.css'];
        $archivosJs     = ['admin.js'];
        $this->renderizarVista('dashboard.php', compact(
            'tituloPagina', 'totalProductos', 'totalUsuarios', 'listaUsuarios', 'archivosCss', 'archivosJs'
        ));
    }

    public function listaProductos(): void
    {
        $this->verificarAdmin();
        $listaProductos = $this->modeloProducto->obtenerTodos();
        $tituloPagina   = 'Gestión de Productos — AURA';
        $mensajeExito   = $_SESSION['exito_admin'] ?? null;
        $mensajeError   = $_SESSION['error_admin'] ?? null;
        unset($_SESSION['exito_admin'], $_SESSION['error_admin']);
        $archivosCss = ['admin.css'];
        $archivosJs  = ['admin.js'];
        $this->renderizarVista('productos.php', compact(
            'tituloPagina', 'listaProductos', 'mensajeExito', 'mensajeError', 'archivosCss', 'archivosJs'
        ));
    }

    public function listaUsuarios(): void
    {
        $this->verificarAdmin();
        $listaUsuarios = $this->modeloUsuario->obtenerTodos();
        $tituloPagina  = 'Gestión de Usuarios — AURA';
        $archivosCss   = ['admin.css'];
        $archivosJs    = ['admin.js'];
        $this->renderizarVista('usuarios.php', compact(
            'tituloPagina', 'listaUsuarios', 'archivosCss', 'archivosJs'
        ));
    }


    // ================================================================================
    // CRUD: CREAR PRODUCTO
    // ================================================================================

    public function formularioNuevoProducto(): void
    {
        $this->verificarAdmin();
        $categorias   = $this->modeloProducto->obtenerCategorias();
        $tituloPagina = 'Nuevo Producto — AURA';
        $error        = $_SESSION['error_admin'] ?? null;
        unset($_SESSION['error_admin']);
        $archivosCss  = ['admin.css'];
        $archivosJs   = ['admin.js'];
        $this->renderizarVista('producto-form.php', compact(
            'tituloPagina', 'categorias', 'error', 'archivosCss', 'archivosJs'
        ));
    }

    public function crearProducto(): void
    {
        $this->verificarAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('admin/productos');
        }

        $nombre      = htmlspecialchars(trim($_POST['nombre'] ?? ''), ENT_QUOTES, 'UTF-8');
        $descripcion = htmlspecialchars(trim($_POST['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8');
        $precio      = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
        $categoria   = htmlspecialchars(trim($_POST['categoria'] ?? ''), ENT_QUOTES, 'UTF-8');
        $stock       = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);
        $slug        = $this->generarSlug($nombre);

        if (empty($nombre) || $precio === false || $stock === false || empty($categoria)) {
            $_SESSION['error_admin'] = 'Todos los campos son obligatorios y deben ser válidos.';
            $this->redirigir('admin/productos/nuevo');
            return;
        }

        try {
            $nombreImagen = $this->procesarSubidaImagen();
        } catch (RuntimeException $excepcion) {
            $_SESSION['error_admin'] = $excepcion->getMessage();
            $this->redirigir('admin/productos/nuevo');
            return;
        }

        $datos = compact('slug', 'nombre', 'descripcion', 'precio', 'categoria', 'stock');
        $datos['imagen'] = $nombreImagen;

        if ($this->modeloProducto->crearProducto($datos)) {
            $_SESSION['exito_admin'] = 'Producto "' . $nombre . '" creado exitosamente.';
        } else {
            $_SESSION['error_admin'] = 'Error al guardar el producto en la base de datos.';
        }

        $this->redirigir('admin/productos');
    }


    // ================================================================================
    // CRUD: EDITAR PRODUCTO
    // ================================================================================

    public function formularioEditarProducto(): void
    {
        $this->verificarAdmin();

        $idProducto = (int) ($_GET['id'] ?? 0);
        $producto   = $this->modeloProducto->obtenerPorId($idProducto);

        if (!$producto) {
            $_SESSION['error_admin'] = 'Producto no encontrado.';
            $this->redirigir('admin/productos');
            return;
        }

        $categorias   = $this->modeloProducto->obtenerCategorias();
        $tituloPagina = 'Editar Producto — AURA';
        $error        = $_SESSION['error_admin'] ?? null;
        unset($_SESSION['error_admin']);
        $archivosCss  = ['admin.css'];
        $archivosJs   = ['admin.js'];
        $this->renderizarVista('producto-form.php', compact(
            'tituloPagina', 'producto', 'categorias', 'error', 'archivosCss', 'archivosJs'
        ));
    }

    public function actualizarProducto(): void
    {
        $this->verificarAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('admin/productos');
        }

        $idProducto  = (int) ($_POST['id'] ?? 0);
        $nombre      = htmlspecialchars(trim($_POST['nombre'] ?? ''), ENT_QUOTES, 'UTF-8');
        $descripcion = htmlspecialchars(trim($_POST['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8');
        $precio      = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
        $categoria   = htmlspecialchars(trim($_POST['categoria'] ?? ''), ENT_QUOTES, 'UTF-8');
        $stock       = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);
        $imagenActual = htmlspecialchars($_POST['imagen_actual'] ?? 'placeholder.jpg', ENT_QUOTES, 'UTF-8');

        if (!$idProducto || empty($nombre) || $precio === false || $stock === false) {
            $_SESSION['error_admin'] = 'Datos inválidos. Verifica los campos del formulario.';
            $this->redirigir('admin/productos/editar?id=' . $idProducto);
            return;
        }

        $nombreImagen = $imagenActual;

        if (!empty($_FILES['imagen']['name'])) {
            try {
                $nombreImagen = $this->procesarSubidaImagen();

                if ($imagenActual !== 'placeholder.jpg') {
                    $rutaImagenAnterior = RAIZ_PUBLIC . 'assets/img/' . $imagenActual;
                    if (file_exists($rutaImagenAnterior)) {
                        unlink($rutaImagenAnterior);
                    }
                }
            } catch (RuntimeException $excepcion) {
                $_SESSION['error_admin'] = $excepcion->getMessage();
                $this->redirigir('admin/productos/editar?id=' . $idProducto);
                return;
            }
        }

        $datos = [
            'nombre'      => $nombre,
            'descripcion' => $descripcion,
            'precio'      => $precio,
            'categoria'   => $categoria,
            'stock'       => $stock,
            'imagen'      => $nombreImagen,
        ];

        if ($this->modeloProducto->actualizarProducto($idProducto, $datos)) {
            $_SESSION['exito_admin'] = 'Producto actualizado correctamente.';
        } else {
            $_SESSION['error_admin'] = 'Error al actualizar el producto.';
        }

        $this->redirigir('admin/productos');
    }


    // ================================================================================
    // CRUD: ELIMINAR PRODUCTO
    // ================================================================================

    public function eliminarProducto(): void
    {
        $this->verificarAdmin();

        $idProducto = (int) ($_GET['id'] ?? 0);

        if (!$idProducto) {
            $this->redirigir('admin/productos');
            return;
        }

        $producto = $this->modeloProducto->obtenerPorId($idProducto);

        if ($producto) {
            if ($producto['imagen'] !== 'placeholder.jpg') {
                $rutaImagen = RAIZ_PUBLIC . 'assets/img/' . $producto['imagen'];
                if (file_exists($rutaImagen)) {
                    unlink($rutaImagen);
                }
            }

            if ($this->modeloProducto->eliminarProducto($idProducto)) {
                $_SESSION['exito_admin'] = 'Producto eliminado correctamente.';
            } else {
                $_SESSION['error_admin'] = 'Error al eliminar el producto.';
            }
        } else {
            $_SESSION['error_admin'] = 'Producto no encontrado.';
        }

        $this->redirigir('admin/productos');
    }
}
