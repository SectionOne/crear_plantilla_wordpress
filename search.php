<?php
/**
 * Plantilla de resultados de búsqueda
 *
 * @package starter-academy
 */

get_header(); ?>

<main id="contenido-principal" class="site-main">

    <div class="page-hero">
        <div class="container">
            <h1 class="page-titulo">
                Resultados para: <span class="texto-destacado"><?php echo get_search_query(); ?></span>
            </h1>
        </div>
    </div>

    <div class="container contenido-wrapper">

        <?php if ( have_posts() ) : ?>

            <p class="resultados-info">
                Se encontraron <?php echo $wp_query->found_posts; ?> resultados
            </p>

            <div class="posts-grid">
                <?php while ( have_posts() ) : the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'card-entrada' ); ?>>

                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="card-entrada__imagen">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'medium' ); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="card-entrada__contenido">
                            <header>
                                <span class="card-entrada__tipo">
                                    <?php echo get_post_type() === 'page' ? 'Página' : 'Entrada'; ?>
                                </span>
                                <h2 class="card-entrada__titulo">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                            </header>
                            <div class="card-entrada__extracto">
                                <?php the_excerpt(); ?>
                            </div>
                        </div>
                    </article>

                <?php endwhile; ?>
            </div>

            <div class="paginacion">
                <?php
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => '&laquo; Anterior',
                    'next_text' => 'Siguiente &raquo;',
                ) );
                ?>
            </div>

        <?php else : ?>

            <section class="sin-resultados sin-resultados--busqueda">
                <div class="sin-resultados-icono">
                    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </div>
                <h2>Sin resultados para "<?php echo get_search_query(); ?>"</h2>
                <p>Prueba con otros términos o navega por nuestras categorías.</p>
                <?php get_search_form(); ?>
            </section>

        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
