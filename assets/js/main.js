/**
 * Starter Academy - JavaScript principal
 *
 * Funcionalidades:
 * - Menú hamburguesa para móvil
 * - Animación del contador de estadísticas
 * - Filtros de cursos por categoría
 * - Header con sombra al hacer scroll
 */

document.addEventListener('DOMContentLoaded', function () {

    /* ----------------------------------------------------------
       MENÚ HAMBURGUESA
       ---------------------------------------------------------- */

    var menuToggle = document.querySelector('.menu-toggle');
    var navPrincipal = document.querySelector('.nav-principal');

    if (menuToggle && navPrincipal) {
        menuToggle.addEventListener('click', function () {
            var estaAbierto = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', !estaAbierto);
            navPrincipal.classList.toggle('nav--abierto');
        });

        // Cerrar menú al hacer clic en un enlace (móvil)
        var enlacesMenu = navPrincipal.querySelectorAll('a');
        enlacesMenu.forEach(function (enlace) {
            enlace.addEventListener('click', function () {
                navPrincipal.classList.remove('nav--abierto');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }


    /* ----------------------------------------------------------
       HEADER CON SOMBRA AL SCROLL
       ---------------------------------------------------------- */

    var header = document.querySelector('.site-header');

    if (header) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 10) {
                header.style.boxShadow = '0 2px 20px rgba(0,0,0,0.08)';
            } else {
                header.style.boxShadow = 'none';
            }
        });
    }


    /* ----------------------------------------------------------
       CONTADOR DE ESTADÍSTICAS (animación al ser visible)
       ---------------------------------------------------------- */

    var contadores = document.querySelectorAll('.stat-numero[data-target]');

    if (contadores.length > 0) {

        function animarContador(el) {
            var objetivo = parseInt(el.getAttribute('data-target'), 10);
            var duracion = 2000;
            var inicio = 0;
            var incremento = objetivo / (duracion / 16);

            function actualizar() {
                inicio += incremento;
                if (inicio >= objetivo) {
                    el.textContent = objetivo.toLocaleString('es-ES');
                    return;
                }
                el.textContent = Math.floor(inicio).toLocaleString('es-ES');
                requestAnimationFrame(actualizar);
            }

            actualizar();
        }

        // Intersection Observer: solo animar cuando la sección sea visible
        var observerContadores = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var numerosEnSeccion = entry.target.querySelectorAll('.stat-numero[data-target]');
                    numerosEnSeccion.forEach(function (num) {
                        animarContador(num);
                    });
                    observerContadores.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });

        var seccionStats = document.querySelector('.seccion--stats');
        if (seccionStats) {
            observerContadores.observe(seccionStats);
        }
    }


    /* ----------------------------------------------------------
       FILTROS DE CURSOS (página de cursos)
       ---------------------------------------------------------- */

    var filtros = document.querySelectorAll('.filtro-btn');
    var tarjetasCursos = document.querySelectorAll('.cursos-catalogo .curso-card');

    if (filtros.length > 0 && tarjetasCursos.length > 0) {

        filtros.forEach(function (btn) {
            btn.addEventListener('click', function () {
                // Quitar clase activa de todos
                filtros.forEach(function (f) {
                    f.classList.remove('filtro-btn--activo');
                });
                btn.classList.add('filtro-btn--activo');

                var filtro = btn.getAttribute('data-filtro');

                tarjetasCursos.forEach(function (card) {
                    if (filtro === 'todos') {
                        card.style.display = '';
                    } else {
                        var categorias = card.getAttribute('data-categorias') || '';
                        if (categorias.indexOf(filtro) !== -1) {
                            card.style.display = '';
                        } else {
                            card.style.display = 'none';
                        }
                    }
                });
            });
        });
    }


    /* ----------------------------------------------------------
       SMOOTH SCROLL PARA ENLACES ANCLA
       ---------------------------------------------------------- */

    var enlacesAncla = document.querySelectorAll('a[href^="#"]');

    enlacesAncla.forEach(function (enlace) {
        enlace.addEventListener('click', function (e) {
            var destino = document.querySelector(enlace.getAttribute('href'));
            if (destino) {
                e.preventDefault();
                destino.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

});
