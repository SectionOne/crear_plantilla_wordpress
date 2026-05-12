<?php
/**
 * Template Name: Página de Cursos
 *
 * Plantilla personalizada para la página del catálogo de cursos.
 * Para usarla: crea una página en WP y en "Atributos de página"
 * selecciona "Página de Cursos".
 *
 * @package starter-academy
 */

get_header(); ?>

<main id="contenido-principal" class="site-main">

    <!-- Cabecera de la página de cursos -->
    <div class="page-hero page-hero--cursos">
        <div class="container">
            <h1 class="page-titulo">Nuestros Cursos</h1>
            <p class="page-descripcion">
                Encuentra la formación perfecta para impulsar tu carrera profesional
            </p>
            <?php get_search_form(); ?>
        </div>
    </div>

    <div class="container">

        <!-- Filtros por categoría -->
        <div class="filtros-cursos">
            <button class="filtro-btn filtro-btn--activo" data-filtro="todos">Todos</button>
            <?php
            $categorias = get_categories( array(
                'orderby'    => 'name',
                'order'      => 'ASC',
                'hide_empty' => true,
            ) );
            foreach ( $categorias as $cat ) : ?>
                <button class="filtro-btn" data-filtro="<?php echo esc_attr( $cat->slug ); ?>">
                    <?php echo esc_html( $cat->name ); ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Grid de cursos -->
        <div class="cursos-catalogo">
            <?php
            $cursos = new WP_Query( array(
                'posts_per_page' => 12,
                'post_status'    => 'publish',
                'paged'          => get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1,
            ) );

            if ( $cursos->have_posts() ) :
                while ( $cursos->have_posts() ) : $cursos->the_post();
                    $cats = get_the_category();
                    $cat_slugs = array();
                    foreach ( $cats as $c ) {
                        $cat_slugs[] = $c->slug;
                    }
            ?>
                <article class="curso-card" data-categorias="<?php echo esc_attr( implode( ' ', $cat_slugs ) ); ?>">
                    <div class="curso-card__imagen">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail( 'curso-card' ); ?>
                            </a>
                        <?php else : ?>
                            <a href="<?php the_permalink(); ?>" class="curso-card__placeholder">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="curso-card__info">
                        <div class="curso-card__categoria">
                            <?php echo ! empty( $cats ) ? esc_html( $cats[0]->name ) : 'General'; ?>
                        </div>
                        <h3 class="curso-card__titulo">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <p class="curso-card__extracto"><?php echo wp_trim_words( get_the_excerpt(), 15 ); ?></p>
                        <div class="curso-card__footer">
                            <div class="curso-card__autor">
                                <?php echo get_avatar( get_the_author_meta( 'ID' ), 28 ); ?>
                                <span><?php the_author(); ?></span>
                            </div>
                            <span class="curso-card__precio">Gratis</span>
                        </div>
                    </div>
                </article>
            <?php
                endwhile;
            ?>

            </div><!-- .cursos-catalogo -->

            <!-- Paginación -->
            <div class="paginacion">
                <?php
                echo paginate_links( array(
                    'total'   => $cursos->max_num_pages,
                    'current' => max( 1, get_query_var( 'paged' ) ),
                    'prev_text' => '&laquo; Anterior',
                    'next_text' => 'Siguiente &raquo;',
                ) );
                ?>
            </div>

            <?php
                wp_reset_postdata();
            else :
            ?>
            </div><!-- .cursos-catalogo -->

            <section class="sin-resultados">
                <h2>Próximamente</h2>
                <p>Estamos preparando nuevos cursos. ¡Vuelve pronto!</p>
            </section>

            <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
