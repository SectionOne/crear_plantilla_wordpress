<?php
/**
 * Plantilla principal (fallback)
 *
 * WordPress usa este archivo cuando no encuentra una plantilla
 * más específica (single.php, page.php, archive.php...).
 *
 * @package starter-academy
 */

get_header(); ?>

<main id="contenido-principal" class="site-main">
    <div class="container">

        <?php if ( have_posts() ) : ?>

            <div class="posts-grid">
                <?php while ( have_posts() ) : the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'card-entrada' ); ?>>

                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="card-entrada__imagen">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'medium_large' ); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="card-entrada__contenido">
                            <header>
                                <h2 class="card-entrada__titulo">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                                <div class="card-entrada__meta">
                                    <span class="meta-fecha"><?php echo get_the_date(); ?></span>
                                    <span class="meta-autor"><?php the_author(); ?></span>
                                </div>
                            </header>

                            <div class="card-entrada__extracto">
                                <?php the_excerpt(); ?>
                            </div>

                            <a href="<?php the_permalink(); ?>" class="btn btn--secundario">
                                Leer más &rarr;
                            </a>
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

            <section class="sin-resultados">
                <h2>No se encontraron entradas</h2>
                <p>Parece que no hay contenido todavía. ¡Vuelve pronto!</p>
            </section>

        <?php endif; ?>

    </div>
</main>

<?php get_sidebar(); ?>
<?php get_footer(); ?>
