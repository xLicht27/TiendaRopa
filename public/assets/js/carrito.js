// ================================================================================
// AURA E-COMMERCE — JAVASCRIPT CARRITO Y CHECKOUT
// Archivo: public/assets/js/carrito.js
// Descripción: Funcionalidades específicas del carrito (actualización con debounce,
//              selector de tallas) y validación del formulario de checkout.
//              Se carga únicamente en cart.php, checkout.php y prod-*.php.
// ================================================================================

document.addEventListener('DOMContentLoaded', function () {


    // ================================================================================
    // SELECCIÓN DE TALLA EN PÁGINA DE PRODUCTO
    // ================================================================================

    const botonesTalla = document.querySelectorAll('.talla-btn');

    botonesTalla.forEach(function (boton) {
        boton.addEventListener('click', function () {
            botonesTalla.forEach(function (b) { b.classList.remove('seleccionada'); });
            this.classList.add('seleccionada');

            const inputTalla = document.getElementById('talla-seleccionada');
            if (inputTalla) {
                inputTalla.value = this.dataset.talla;
            }
        });
    });


    // ================================================================================
    // ACTUALIZAR CANTIDAD EN CARRITO CON DEBOUNCE
    // ================================================================================

    const inputsCantidad = document.querySelectorAll('.cantidad-input');
    let temporizadorCantidad;

    inputsCantidad.forEach(function (input) {
        input.addEventListener('change', function () {
            clearTimeout(temporizadorCantidad);
            temporizadorCantidad = setTimeout(function () {
                const formularioCarrito = document.getElementById('formulario-carrito');
                if (formularioCarrito) {
                    formularioCarrito.submit();
                }
            }, 600);
        });
    });


    // ================================================================================
    // CONFIRMACIÓN ANTES DE ELIMINAR ÍTEM DEL CARRITO
    // ================================================================================

    const enlacesEliminar = document.querySelectorAll('.enlace-eliminar');

    enlacesEliminar.forEach(function (enlace) {
        enlace.addEventListener('click', function (evento) {
            if (!confirm('¿Deseas eliminar este producto del carrito?')) {
                evento.preventDefault();
            }
        });
    });


    // ================================================================================
    // VALIDACIÓN DEL FORMULARIO DE CHECKOUT EN CLIENTE
    // ================================================================================

    const formularioCheckout = document.getElementById('formulario-checkout');

    if (formularioCheckout) {
        formularioCheckout.addEventListener('submit', function (evento) {
            const campos = this.querySelectorAll('[required]');
            let valido   = true;

            campos.forEach(function (campo) {
                campo.classList.remove('campo-error');
                if (!campo.value.trim()) {
                    campo.classList.add('campo-error');
                    valido = false;
                }
            });

            if (!valido) {
                evento.preventDefault();
                const primeraError = formularioCheckout.querySelector('.campo-error');
                if (primeraError) {
                    primeraError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    primeraError.focus();
                }
            }
        });
    }


    // ================================================================================
    // EFECTO PARALLAX SUTIL EN IMAGEN DEL HERO (SOLO INICIO)
    // ================================================================================

    const imagenHero = document.querySelector('.hero__imagen');

    if (imagenHero) {
        window.addEventListener('scroll', function () {
            imagenHero.style.transform = 'translateY(' + (window.scrollY * 0.15) + 'px)';
        }, { passive: true });
    }

});
