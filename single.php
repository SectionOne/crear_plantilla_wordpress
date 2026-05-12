<?php
/**
 * Plantilla para entradas individuales (posts)
 *
 * @package starter-academy
 */

get_header(); ?>

<main id="contenido-principal" class="site-main">

    <div class="page-hero page-hero--post">
        <div class="container">
            <div class="post-meta-hero">
                <?php
                $cats = get_the_category();
                if ( ! empty( $cats ) ) : ?>
                    <a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>" class="post-categoria-badge">
                        <?php echo esc_html( $cats[0]->name ); ?>
                    </a>
                <?php endif; ?>
            </div>
            <h1 class="page-titulo"><?php the_title(); ?></h1>
            <div class="post-meta-info">
                <div class="post-autor-info">
                    <?php echo get_avatar( get_the_author_meta( 'ID' ), 40 ); ?>
                    <div>
                        <strong><?php the_author(); ?></strong>
                        <time datetime="<?php echo get_the_date( 'c' ); ?>"><?php echo get_the_date(); ?></time>
                    </div>
                </div>
                <span class="post-lectura"><?php echo starter_academy_tiempo_lectura(); ?></span>
            </div>
        </div>
    </div>

    <div class="container contenido-wrapper contenido-wrapper--con-sidebar">

        <article id="post-<?php the_ID(); ?>" <?php post_class( 'contenido-entrada' ); ?>>

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="entrada-imagen-destacada">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>
            <?php endif; ?>

            <div class="entrada-cuerpo">
                <?php the_content(); ?>
            </div>

            <?php
            wp_link_pages( array(
                'before' => '<nav class="paginacion-interna"><span>Páginas:</span>',
                'after'  => '</nav>',
            ) );
            ?>

            <!-- Tags -->
            <?php
            $tags = get_the_tags();
            if ( $tags ) : ?>
                <div class="entrada-tags">
                    <?php foreach ( $tags as $tag ) : ?>
                        <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="tag-link">
                            #<?php echo esc_html( $tag->name ); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Navegación entre entradas -->
            <nav class="navegacion-posts">
                <?php
                $prev = get_previous_post();
                $next = get_next_post();
                ?>
                <div class="nav-post nav-post--anterior">
                    <?php if ( $prev ) : ?>
                        <span class="nav-post__label">&larr; Anterior</span>
                        <a href="<?php echo get_permalink( $prev ); ?>" class="nav-post__titulo">
                            <?php echo esc_html( $prev->post_title ); ?>
                        </a>
                    <?php endif; ?>
                </div>
                <div class="nav-post nav-post--siguiente">
                    <?php if ( $next ) : ?>
                        <span class="nav-post__label">Siguiente &rarr;</span>
                        <a href="<?php echo get_permalink( $next ); ?>" class="nav-post__titulo">
                            <?php echo esc_html( $next->post_title ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </nav>

            <?php
            if ( comments_open() || get_comments_number() ) {
                comments_template();
            }
            ?>

        </article>

        <?php get_sidebar(); ?>

    </div>
</main>

<?php get_footer(); ?>
