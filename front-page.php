<?php
/**
 * Plantilla de la portada (front page)
 *
 * WordPress usa este archivo automáticamente cuando
 * se configura "Tu portada muestra: Una página estática"
 * o cuando es la home del blog.
 *
 * @package starter-academy
 */

get_header(); ?>

<main id="contenido-principal" class="site-main">

    <!-- ============================================
         HERO SECTION
         ============================================ -->
    <section class="hero">
        <div class="container hero-inner">
            <div class="hero-texto">
                <span class="hero-badge">Aprende a tu ritmo</span>
                <h1 class="hero-titulo">
                    Domina nuevas habilidades con nuestros
                    <span class="texto-destacado">cursos online</span>
                </h1>
                <p class="hero-descripcion">
                    Formación práctica impartida por profesionales en activo.
                    Accede desde cualquier dispositivo, cuando quieras.
                </p>
                <div class="hero-botones">
                    <a href="<?php echo esc_url( home_url( '/cursos' ) ); ?>" class="btn btn--primario btn--lg">
                        Explorar Cursos
                    </a>
                    <a href="#como-funciona" class="btn btn--outline btn--lg">
                        ¿Cómo funciona?
                    </a>
                </div>
                <div class="hero-stats-mini">
                    <div class="stat-mini">
                        <strong>2.500+</strong>
                        <span>Alumnos</span>
                    </div>
                    <div class="stat-mini">
                        <strong>45+</strong>
                        <span>Cursos</span>
                    </div>
                    <div class="stat-mini">
                        <strong>4.8</strong>
                        <span>Valoración</span>
                    </div>
                </div>
            </div>
            <div class="hero-imagen">
                <div class="hero-imagen-placeholder">
                    <svg viewBox="0 0 500 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="500" height="400" rx="20" fill="#EEF2FF"/>
                        <rect x="40" y="50" width="200" height="140" rx="12" fill="#818CF8"/>
                        <rect x="260" y="50" width="200" height="140" rx="12" fill="#6366F1"/>
                        <rect x="40" y="210" width="200" height="140" rx="12" fill="#6366F1"/>
                        <rect x="260" y="210" width="200" height="140" rx="12" fill="#818CF8"/>
                        <circle cx="140" cy="120" r="30" fill="#E0E7FF"/>
                        <circle cx="360" cy="120" r="30" fill="#E0E7FF"/>
                        <rect x="100" y="230" width="80" height="8" rx="4" fill="#E0E7FF"/>
                        <rect x="100" y="248" width="60" height="8" rx="4" fill="#C7D2FE"/>
                        <rect x="320" y="230" width="80" height="8" rx="4" fill="#E0E7FF"/>
                        <rect x="320" y="248" width="60" height="8" rx="4" fill="#C7D2FE"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>


    <!-- ============================================
         CÓMO FUNCIONA
         ============================================ -->
    <section id="como-funciona" class="seccion seccion--como-funciona">
        <div class="container">
            <div class="seccion-header">
                <span class="seccion-etiqueta">Proceso simple</span>
                <h2 class="seccion-titulo">¿Cómo funciona?</h2>
                <p class="seccion-subtitulo">En tres pasos empiezas a aprender</p>
            </div>

            <div class="pasos-grid">
                <div class="paso-card">
                    <div class="paso-numero">01</div>
                    <h3>Elige tu curso</h3>
                    <p>Explora nuestro catálogo y encuentra la formación que necesitas para avanzar en tu carrera.</p>
                </div>
                <div class="paso-card">
                    <div class="paso-numero">02</div>
                    <h3>Aprende online</h3>
                    <p>Accede al contenido desde cualquier lugar. Vídeos, ejercicios y recursos descargables.</p>
                </div>
                <div class="paso-card">
                    <div class="paso-numero">03</div>
                    <h3>Consigue tu certificado</h3>
                    <p>Completa el curso y obtén un certificado que acredite tus nuevos conocimientos.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- ============================================
         CURSOS DESTACADOS
         ============================================ -->
    <section class="seccion seccion--cursos-destacados">
        <div class="container">
            <div class="seccion-header">
                <span class="seccion-etiqueta">Formación destacada</span>
                <h2 class="seccion-titulo">Cursos populares</h2>
                <p class="seccion-subtitulo">Los más elegidos por nuestros alumnos este mes</p>
            </div>

            <div class="cursos-grid">
                <?php
                // Mostramos las últimas 6 entradas como "cursos"
                $cursos_query = new WP_Query( array(
                    'posts_per_page' => 6,
                    'post_status'    => 'publish',
                ) );

                if ( $cursos_query->have_posts() ) :
                    while ( $cursos_query->have_posts() ) : $cursos_query->the_post();
                ?>
                    <article class="curso-card">
                        <div class="curso-card__imagen">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'curso-card' ); ?>
                                </a>
                            <?php else : ?>
                                <a href="<?php the_permalink(); ?>" class="curso-card__placeholder">
                                    <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </a>
                            <?php endif; ?>
                            <span class="curso-card__badge">Popular</span>
                        </div>
                        <div class="curso-card__info">
                            <div class="curso-card__categoria">
                                <?php
                                $cats = get_the_category();
                                if ( ! empty( $cats ) ) {
                                    echo esc_html( $cats[0]->name );
                                } else {
                                    echo 'General';
                                }
                                ?>
                            </div>
                            <h3 class="curso-card__titulo">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            <p class="curso-card__extracto"><?php echo wp_trim_words( get_the_excerpt(), 12 ); ?></p>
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
                    wp_reset_postdata();
                else :
                ?>
                    <!-- Cursos de ejemplo si no hay entradas todavía -->
                    <?php
                    $cursos_demo = array(
                        array( 'titulo' => 'Desarrollo Web con HTML y CSS',   'cat' => 'Desarrollo', 'autor' => 'María López' ),
                        array( 'titulo' => 'JavaScript desde Cero',          'cat' => 'Programación', 'autor' => 'Carlos Ruiz' ),
                        array( 'titulo' => 'Diseño UX/UI Profesional',       'cat' => 'Diseño', 'autor' => 'Ana Torres' ),
                        array( 'titulo' => 'Marketing Digital Avanzado',     'cat' => 'Marketing', 'autor' => 'Pedro Sánchez' ),
                        array( 'titulo' => 'Python para Data Science',       'cat' => 'Datos', 'autor' => 'Laura Gómez' ),
                        array( 'titulo' => 'Fotografía y Edición Digital',   'cat' => 'Creatividad', 'autor' => 'David Martín' ),
                    );

                    foreach ( $cursos_demo as $demo ) : ?>
                        <article class="curso-card">
                            <div class="curso-card__imagen">
                                <div class="curso-card__placeholder">
                                    <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                                <span class="curso-card__badge">Popular</span>
                            </div>
                            <div class="curso-card__info">
                                <div class="curso-card__categoria"><?php echo esc_html( $demo['cat'] ); ?></div>
                                <h3 class="curso-card__titulo">
                                    <a href="#"><?php echo esc_html( $demo['titulo'] ); ?></a>
                                </h3>
                                <p class="curso-card__extracto">Aprende las habilidades más demandadas del sector con ejercicios prácticos.</p>
                                <div class="curso-card__footer">
                                    <div class="curso-card__autor">
                                        <span><?php echo esc_html( $demo['autor'] ); ?></span>
                                    </div>
                                    <span class="curso-card__precio">Gratis</span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="seccion-cta">
                <a href="<?php echo esc_url( home_url( '/cursos' ) ); ?>" class="btn btn--primario">
                    Ver todos los cursos &rarr;
                </a>
            </div>
        </div>
    </section>


    <!-- ============================================
         ESTADÍSTICAS / NÚMEROS
         ============================================ -->
    <section class="seccion seccion--stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-numero" data-target="2500">0</span>
                    <span class="stat-label">Alumnos activos</span>
                </div>
                <div class="stat-item">
                    <span class="stat-numero" data-target="45">0</span>
                    <span class="stat-label">Cursos disponibles</span>
                </div>
                <div class="stat-item">
                    <span class="stat-numero" data-target="30">0</span>
                    <span class="stat-label">Profesores expertos</span>
                </div>
                <div class="stat-item">
                    <span class="stat-numero" data-target="98">0</span>
                    <span class="stat-label">% Satisfacción</span>
                </div>
            </div>
        </div>
    </section>


    <!-- ============================================
         TESTIMONIOS
         ============================================ -->
    <section class="seccion seccion--testimonios">
        <div class="container">
            <div class="seccion-header">
                <span class="seccion-etiqueta">Opiniones reales</span>
                <h2 class="seccion-titulo">Lo que dicen nuestros alumnos</h2>
            </div>

            <div class="testimonios-grid">
                <div class="testimonio-card">
                    <div class="testimonio-estrellas">★★★★★</div>
                    <blockquote class="testimonio-texto">
                        "Empecé sin saber nada de programación y en tres meses ya estaba haciendo mis propias webs. El método es muy práctico."
                    </blockquote>
                    <div class="testimonio-autor">
                        <div class="testimonio-avatar">SG</div>
                        <div>
                            <strong>Sara García</strong>
                            <span>Alumna de Desarrollo Web</span>
                        </div>
                    </div>
                </div>

                <div class="testimonio-card">
                    <div class="testimonio-estrellas">★★★★★</div>
                    <blockquote class="testimonio-texto">
                        "Los profesores se nota que trabajan en empresas reales. Nada de teoría aburrida, todo aplicado a casos prácticos."
                    </blockquote>
                    <div class="testimonio-autor">
                        <div class="testimonio-avatar">MR</div>
                        <div>
                            <strong>Miguel Rodríguez</strong>
                            <span>Alumno de Marketing Digital</span>
                        </div>
                    </div>
                </div>

                <div class="testimonio-card">
                    <div class="testimonio-estrellas">★★★★★</div>
                    <blockquote class="testimonio-texto">
                        "Poder estudiar a mi ritmo ha sido clave. Trabajo y estudio sin problemas. Además el soporte es increíble."
                    </blockquote>
                    <div class="testimonio-autor">
                        <div class="testimonio-avatar">LP</div>
                        <div>
                            <strong>Laura Pérez</strong>
                            <span>Alumna de Diseño UX</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ============================================
         CTA FINAL / NEWSLETTER
         ============================================ -->
    <section class="seccion seccion--cta-final">
        <div class="container">
            <div class="cta-box">
                <h2>¿Listo para empezar a aprender?</h2>
                <p>Únete a nuestra comunidad y recibe actualizaciones sobre nuevos cursos y ofertas exclusivas.</p>
                <form class="form-newsletter" action="#" method="post">
                    <div class="form-grupo">
                        <input type="email" name="email" placeholder="Tu email" required class="form-input">
                        <button type="submit" class="btn btn--primario">Suscribirme</button>
                    </div>
                </form>
                <small class="cta-legal">Sin spam. Puedes darte de baja cuando quieras.</small>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
