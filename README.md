# 🌟 AURA - Guía de Usuario y Despliegue

Documentación oficial del sistema e-commerce **AURA**. PHP nativo + MySQL, patrón **MVC**, sin Composer ni dependencias externas.

---

## 🏗️ Arquitectura del Sistema (MVC)

```
aura_tienda/
├── app/
│   ├── Config/
│   │   └── db.php                        ← Conexión PDO Singleton
│   ├── Controllers/
│   │   ├── AuthController.php            ← Login, Registro, Logout, Perfil
│   │   ├── ProductoController.php        ← Catálogo, Colecciones, Productos
│   │   ├── CarritoController.php         ← Carrito y Checkout
│   │   ├── PaginaController.php          ← Páginas estáticas
│   │   └── AdminController.php           ← Panel + CRUD Productos
│   ├── Models/
│   │   ├── Usuario.php
│   │   ├── Producto.php                  ← CRUD + buscarPorSlug + obtenerCategorias
│   │   └── Carrito.php
│   └── Views/
│       ├── layouts/
│       │   ├── header.php                ← Carga global.css + CSS específico de vista
│       │   └── footer.php                ← Carga global.js + JS específico de vista
│       ├── front/                        ← 20 vistas públicas
│       └── admin/
│           ├── dashboard.php
│           ├── productos.php             ← Tabla CRUD con Editar/Eliminar
│           ├── producto-form.php         ← Formulario dual Crear/Editar
│           └── usuarios.php
│
├── database.sql                          ← Script de base de datos e inserciones semilla
├── GUIA_USUARIO_AURA.md                  ← Guía de usuario, despliegue y arquitectura
└── public/
    ├── index.php                         ← Front Controller + 27 rutas
    ├── .htaccess                         ← mod_rewrite → index.php
    └── assets/
        ├── css/
        │   ├── global.css                ← Variables, reset, botones, header, footer
        │   ├── home.css                  ← Hero, características (index.php)
        │   ├── catalogo.css              ← Banners, filtros (shop, col-*)
        │   ├── producto.css              ← Detalle, tallas, carrito, checkout
        │   ├── admin.css                 ← Sidebar, stats, tablas, formularios admin
        │   └── auth.css                  ← Login, registro, perfil, about, 404
        ├── js/
        │   ├── global.js                 ← Menú móvil, scroll, header ocultar/mostrar
        │   ├── carrito.js                ← Tallas, cantidades, validación checkout
        │   └── admin.js                  ← Eliminar confirm, preview imagen, búsqueda
        └── img/                          ← Imágenes subidas por el admin
```

---

## ⚙️ Requisitos Previos

1. **XAMPP** (Apache + MySQL + PHP 8.0+)
2. Módulo `mod_rewrite` habilitado en Apache
3. `php.ini`: `file_uploads = On` y `upload_max_filesize = 10M`

---

## 🚀 Instalación Paso a Paso

### Paso 1 — Directorio
Coloca la carpeta del proyecto en:
```
C:\xampp\htdocs\aura_tienda\
```

### Paso 2 — Base de Datos
1. Inicia Apache y MySQL desde el panel XAMPP.
2. Abre `http://localhost/phpmyadmin/`
3. Crea la base de datos `aura_db`.
4. Importa el archivo `database.sql`.

### Paso 3 — Configuración
Verifica en `app/Config/db.php`:
- `localhost`, usuario `root`, contraseña vacía, base de datos `aura_db`.

### Paso 4 — Acceder
```
http://localhost/aura_tienda/public/
```

---

## 💰 Divisa: Soles Peruanos (S/.)

El sistema usa la constante `MONEDA` definida en `public/index.php`:

```php
define('MONEDA', 'S/.');
```

Para cambiar la moneda en el futuro, solo modifica esta línea. Todos los precios en las vistas la usan automáticamente: `<?= MONEDA ?> <?= number_format($precio, 2) ?>`.

Los precios en la base de datos están en Soles:

| Producto | Precio S/. |
|---|---|
| Camisa de Lino Blanco | S/. 329.00 |
| Pantalón Chino Beige | S/. 279.00 |
| Vestido Algodón Natural | S/. 409.00 |
| Camiseta Básica Gris | S/. 129.00 |
| Hoodie Terry Crema | S/. 449.00 |
| Bolso Tote de Lona | S/. 199.00 |

---

## 👤 Credenciales de Prueba

| Tipo | Email | Contraseña | Panel |
|---|---|---|---|
| **Administrador** | `admin@aura.com` | `admin123` | `/admin` |
| **Cliente** | `ana@cliente.com` | `cliente123` | `/perfil` |

---

## 📦 Módulo Admin — Gestión de Productos (CRUD)

### Cómo Agregar un Producto

1. Inicia sesión como administrador en `/login`.
2. Serás redirigido automáticamente a `/admin`.
3. En el sidebar, haz clic en **Productos**.
4. Haz clic en el botón **"+ Nuevo Producto"**.
5. Completa el formulario:
   - **Nombre** — Nombre del producto (máximo 200 caracteres).
   - **Categoría** — Elige entre Básicos, Lino o Accesorios.
   - **Descripción** — Texto libre del producto.
   - **Precio** — En Soles (S/.), con decimales.
   - **Stock** — Unidades disponibles.
   - **Imagen** — Formatos: JPG, PNG, WEBP, GIF. Máximo 5 MB.
6. Haz clic en **"Crear producto"**.

La imagen se guarda automáticamente en `public/assets/img/` con un nombre único generado por el servidor (`time() + random_bytes`).

### Cómo Editar un Producto

1. En `/admin/productos`, haz clic en **"Editar"** en la fila del producto.
2. Modifica los campos deseados.
3. Si no subes una nueva imagen, se conserva la actual.
4. Haz clic en **"Guardar cambios"**.

### Cómo Eliminar un Producto

1. En `/admin/productos`, haz clic en **"Eliminar"** en la fila del producto.
2. Confirma la acción en el diálogo de JavaScript.
3. El producto y su imagen física se eliminan del servidor.

> **Importante:** Solo los usuarios con rol `admin` pueden acceder a `/admin/*`. El sistema verificará el rol en sesión y redirigirá al login si no es admin.

---

## 🎨 CSS Modular por Vista

El sistema evita cargar CSS innecesario. Cada controlador inyecta solo los archivos necesarios:

| Vista | CSS cargado |
|---|---|
| Inicio | `global.css` + `home.css` |
| Tienda / Colecciones | `global.css` + `catalogo.css` |
| Producto individual / Carrito / Checkout | `global.css` + `producto.css` |
| Login / Registro / Perfil / About / Contacto / Legales | `global.css` + `auth.css` |
| Panel Admin | `global.css` + `admin.css` |

## ⚡ JS Modular por Vista

| Vista | JS cargado |
|---|---|
| Todas las vistas | `global.js` |
| Producto / Carrito / Checkout | `global.js` + `carrito.js` |
| Panel Admin | `global.js` + `admin.js` |

---

## 🛡️ Seguridad

| Amenaza | Solución |
|---|---|
| SQL Injection | PDO Prepared Statements en todos los modelos |
| XSS | `htmlspecialchars($val, ENT_QUOTES, 'UTF-8')` en todas las salidas |
| Session Hijacking | `session_regenerate_id(true)` en login exitoso |
| Contraseñas débiles | `password_hash()` BCRYPT cost 12 |
| Acceso no autorizado | Verificación de rol `admin` en `AdminController` |
| Subida de archivos | Validación de MIME type real + límite 5 MB |
| Directory Traversal | `.htaccess` bloquea acceso directo a `app/` |

---

## 🗺️ Mapa de Rutas (27 rutas)

| Ruta URL | Controlador | Método |
|---|---|---|
| `/` | PaginaController | inicio |
| `/nosotros` | PaginaController | nosotros |
| `/contacto` | PaginaController | contacto |
| `/terminos` | PaginaController | terminos |
| `/privacidad` | PaginaController | privacidad |
| `/login` | AuthController | mostrarLogin |
| `/login/procesar` | AuthController | procesarLogin |
| `/register` | AuthController | mostrarRegistro |
| `/register/procesar` | AuthController | procesarRegistro |
| `/logout` | AuthController | cerrarSesion |
| `/perfil` | AuthController | perfil |
| `/tienda` | ProductoController | catalogo |
| `/coleccion/basicos` | ProductoController | coleccionBasicos |
| `/coleccion/lino` | ProductoController | coleccionLino |
| `/coleccion/accesorios` | ProductoController | coleccionAccesorios |
| `/carrito` | CarritoController | verCarrito |
| `/carrito/agregar` | CarritoController | agregarAlCarrito |
| `/carrito/eliminar` | CarritoController | eliminarDelCarrito |
| `/carrito/actualizar` | CarritoController | actualizarCarrito |
| `/checkout` | CarritoController | checkout |
| `/checkout/procesar` | CarritoController | procesarCheckout |
| `/admin` | AdminController | panelPrincipal |
| `/admin/productos` | AdminController | listaProductos |
| `/admin/productos/nuevo` | AdminController | formularioNuevoProducto |
| `/admin/productos/crear` | AdminController | crearProducto |
| `/admin/productos/editar` | AdminController | formularioEditarProducto |
| `/admin/productos/actualizar` | AdminController | actualizarProducto |
| `/admin/productos/eliminar` | AdminController | eliminarProducto |
| `/admin/usuarios` | AdminController | listaUsuarios |
