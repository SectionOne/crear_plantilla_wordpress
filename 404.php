<?php
/**
 * Plantilla de error 404
 *
 * @package starter-academy
 */

get_header(); ?>

<main id="contenido-principal" class="site-main">
    <div class="container">

        <section class="pagina-404">

            <div class="error-404-icono">
                <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M16 16s-1.5-2-4-2-4 2-4 2"/>
                    <line x1="9" y1="9" x2="9.01" y2="9"/>
                    <line x1="15" y1="9" x2="15.01" y2="9"/>
                </svg>
            </div>

            <h1 class="error-404-titulo">404</h1>
            <h2 class="error-404-subtitulo">¡Ups! Página no encontrada</h2>
            <p class="error-404-texto">
                La página que buscas no existe, ha sido movida o quizá la URL está mal escrita.
                No te preocupes, te ayudamos a volver.
            </p>

            <div class="error-404-acciones">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primario">
                    Volver al inicio
                </a>
                <a href="<?php echo esc_url( home_url( '/cursos' ) ); ?>" class="btn btn--outline">
                    Ver cursos
                </a>
            </div>

            <div class="error-404-busqueda">
                <p>O prueba a buscar lo que necesitas:</p>
                <?php get_search_form(); ?>
            </div>

        </section>

    </div>
</main>

<?php get_footer(); ?>
