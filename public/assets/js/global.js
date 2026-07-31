// ================================================================================
// AURA E-COMMERCE — JAVASCRIPT GLOBAL
// Archivo: public/assets/js/global.js
// Descripción: Funcionalidades comunes a TODAS las vistas: menú móvil,
//              animaciones de scroll, comportamiento del header y alertas.
// ================================================================================

document.addEventListener('DOMContentLoaded', function () {


    // ================================================================================
    // MENÚ MÓVIL
    // ================================================================================

    const botonMenu = document.getElementById('boton-menu');
    const navMovil  = document.getElementById('nav-movil');

    if (botonMenu && navMovil) {
        botonMenu.addEventListener('click', function () {
            const estaAbierto = navMovil.classList.toggle('nav-movil--abierto');
            botonMenu.setAttribute('aria-expanded', estaAbierto);
        });

        document.addEventListener('click', function (evento) {
            if (!botonMenu.contains(evento.target) && !navMovil.contains(evento.target)) {
                navMovil.classList.remove('nav-movil--abierto');
            }
        });
    }


    // ================================================================================
    // ANIMACIONES DE ENTRADA AL HACER SCROLL
    // ================================================================================

    const observador = new IntersectionObserver(
        function (entradas) {
            entradas.forEach(function (entrada) {
                if (entrada.isIntersecting) {
                    entrada.target.classList.add('visible');
                }
            });
        },
        { threshold: 0.1 }
    );

    document.querySelectorAll('[data-animar]').forEach(function (elemento) {
        observador.observe(elemento);
    });


    // ================================================================================
    // CERRAR ALERTAS AUTOMÁTICAMENTE TRAS 5 SEGUNDOS
    // ================================================================================

    const alertas = document.querySelectorAll('.alerta');

    alertas.forEach(function (alerta) {
        setTimeout(function () {
            alerta.style.transition = 'opacity 0.5s ease';
            alerta.style.opacity    = '0';
            setTimeout(function () { alerta.remove(); }, 500);
        }, 5000);
    });


    // ================================================================================
    // HEADER: OCULTAR AL BAJAR, MOSTRAR AL SUBIR
    // ================================================================================

    let posicionAnterior = window.scrollY;
    const header = document.querySelector('.header');

    if (header) {
        window.addEventListener('scroll', function () {
            const posicionActual = window.scrollY;

            if (posicionActual > posicionAnterior && posicionActual > 80) {
                header.style.transform = 'translateY(-100%)';
            } else {
                header.style.transform = 'translateY(0)';
            }

            posicionAnterior = posicionActual;
        }, { passive: true });
    }

});
