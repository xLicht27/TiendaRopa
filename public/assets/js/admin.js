// ================================================================================
// AURA E-COMMERCE — JAVASCRIPT ADMINISTRACIÓN
// Archivo: public/assets/js/admin.js
// Descripción: Funcionalidades exclusivas del panel admin: confirmación de acciones
//              destructivas, previsualización de imágenes antes de subir,
//              y validación del formulario CRUD de productos.
//              Se carga únicamente en las vistas del directorio admin/.
// ================================================================================

document.addEventListener('DOMContentLoaded', function () {


    // ================================================================================
    // CONFIRMACIÓN ANTES DE ELIMINAR UN PRODUCTO
    // ================================================================================

    const enlacesEliminar = document.querySelectorAll('.enlace-eliminar-producto');

    enlacesEliminar.forEach(function (enlace) {
        enlace.addEventListener('click', function (evento) {
            const nombreProducto = this.dataset.nombre ?? 'este producto';
            if (!confirm('¿Estás seguro de que deseas eliminar "' + nombreProducto + '"? Esta acción no se puede deshacer.')) {
                evento.preventDefault();
            }
        });
    });


    // ================================================================================
    // PREVISUALIZACIÓN DE IMAGEN ANTES DE SUBIR AL SERVIDOR
    // ================================================================================

    const campoImagen  = document.getElementById('campo-imagen');
    const prevImagen   = document.getElementById('prev-imagen');

    if (campoImagen && prevImagen) {
        campoImagen.addEventListener('change', function () {
            const archivo = this.files[0];

            if (archivo && archivo.type.startsWith('image/')) {
                const lector = new FileReader();

                lector.addEventListener('load', function () {
                    prevImagen.src = lector.result;
                    prevImagen.style.display = 'block';
                });

                lector.readAsDataURL(archivo);
            }
        });
    }


    // ================================================================================
    // VALIDACIÓN DEL FORMULARIO CRUD DE PRODUCTO EN CLIENTE
    // ================================================================================

    const formularioProducto = document.getElementById('formulario-producto');

    if (formularioProducto) {
        formularioProducto.addEventListener('submit', function (evento) {
            const camposRequeridos = this.querySelectorAll('[required]');
            let formularioValido   = true;

            camposRequeridos.forEach(function (campo) {
                campo.classList.remove('campo-error');

                if (!campo.value.trim()) {
                    campo.classList.add('campo-error');
                    formularioValido = false;
                }
            });

            const campoPrecio = document.getElementById('campo-precio');
            if (campoPrecio && parseFloat(campoPrecio.value) <= 0) {
                campoPrecio.classList.add('campo-error');
                formularioValido = false;
            }

            const campoStock = document.getElementById('campo-stock');
            if (campoStock && parseInt(campoStock.value) < 0) {
                campoStock.classList.add('campo-error');
                formularioValido = false;
            }

            if (!formularioValido) {
                evento.preventDefault();
                const primerCampoError = formularioProducto.querySelector('.campo-error');
                if (primerCampoError) {
                    primerCampoError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    primerCampoError.focus();
                }
            }
        });
    }


    // ================================================================================
    // BÚSQUEDA EN TIEMPO REAL DENTRO DE LAS TABLAS ADMIN
    // ================================================================================

    const campoBusquedaAdmin = document.getElementById('busqueda-admin');
    const filasTabla         = document.querySelectorAll('.tabla-admin tbody tr');

    if (campoBusquedaAdmin && filasTabla.length) {
        campoBusquedaAdmin.addEventListener('input', function () {
            const termino = this.value.toLowerCase().trim();

            filasTabla.forEach(function (fila) {
                const textoFila = fila.textContent.toLowerCase();
                fila.style.display = textoFila.includes(termino) ? '' : 'none';
            });
        });
    }

});
