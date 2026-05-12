<?php
/**
 * Plantilla para páginas estáticas
 *
 * @package starter-academy
 */

get_header(); ?>

<main id="contenido-principal" class="site-main">

    <div class="page-hero">
        <div class="container">
            <h1 class="page-titulo"><?php the_title(); ?></h1>
        </div>
    </div>

    <div class="container contenido-wrapper">

        <article id="page-<?php the_ID(); ?>" <?php post_class( 'contenido-pagina' ); ?>>
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) : the_post();

                    if ( has_post_thumbnail() ) : ?>
                        <div class="pagina-imagen-destacada">
                            <?php the_post_thumbnail( 'large' ); ?>
                        </div>
                    <?php endif;

                    the_content();

                    // Si la página tiene paginación interna (<!--nextpage-->)
                    wp_link_pages( array(
                        'before' => '<nav class="paginacion-interna"><span>Páginas:</span>',
                        'after'  => '</nav>',
                    ) );

                endwhile;
            endif;
            ?>
        </article>

    </div>
</main>

<?php get_footer(); ?>
