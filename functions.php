<?php
/**
 * Funciones principales del tema Starter Academy
 *
 * Aquí registramos todo lo que el tema necesita:
 * soporte de características, menús, widgets, estilos y scripts.
 *
 * @package starter-academy
 */

// Evitar acceso directo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ----------------------------------------------------------
   1. SETUP DEL TEMA
   ---------------------------------------------------------- */

function starter_academy_setup() {

    // Que WordPress genere la etiqueta <title> automáticamente
    add_theme_support( 'title-tag' );

    // Habilitar imágenes destacadas en entradas y páginas
    add_theme_support( 'post-thumbnails' );

    // Tamaño personalizado para las cards de cursos (360x240)
    add_image_size( 'curso-card', 360, 240, true );

    // Logo personalizable desde el Personalizador
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Soporte para HTML5 en formularios, comentarios, etc.
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );

    // Registrar las posiciones de menú
    register_nav_menus( array(
        'menu_principal' => 'Menú Principal (cabecera)',
        'menu_footer'    => 'Menú del Footer',
    ) );
}
add_action( 'after_setup_theme', 'starter_academy_setup' );


/* ----------------------------------------------------------
   2. CARGAR ESTILOS Y SCRIPTS
   ---------------------------------------------------------- */

function starter_academy_scripts() {

    // Google Fonts - Poppins para títulos, Inter para cuerpo
    wp_enqueue_style(
        'starter-academy-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700;800&display=swap',
        array(),
        null
    );

    // Hoja de estilos principal (style.css, la obligatoria)
    wp_enqueue_style(
        'starter-academy-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );

    // Nuestros estilos custom
    wp_enqueue_style(
        'starter-academy-custom',
        get_template_directory_uri() . '/assets/css/custom.css',
        array( 'starter-academy-style' ),
        wp_get_theme()->get( 'Version' )
    );

    // JavaScript principal
    wp_enqueue_script(
        'starter-academy-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        wp_get_theme()->get( 'Version' ),
        true // Cargar en el footer
    );

    // Si estamos en un post con comentarios, cargar el reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'starter_academy_scripts' );


/* ----------------------------------------------------------
   3. ZONAS DE WIDGETS (SIDEBARS)
   ---------------------------------------------------------- */

function starter_academy_widgets_init() {

    // Sidebar principal (aparece en blog y entradas)
    register_sidebar( array(
        'name'          => 'Barra Lateral',
        'id'            => 'sidebar-principal',
        'description'   => 'Widgets que aparecen en la barra lateral del blog.',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-titulo">',
        'after_title'   => '</h3>',
    ) );

    // Footer columna 1
    register_sidebar( array(
        'name'          => 'Footer - Columna 1',
        'id'            => 'footer-col-1',
        'description'   => 'Primera columna del footer.',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-titulo">',
        'after_title'   => '</h4>',
    ) );

    // Footer columna 2
    register_sidebar( array(
        'name'          => 'Footer - Columna 2',
        'id'            => 'footer-col-2',
        'description'   => 'Segunda columna del footer.',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-titulo">',
        'after_title'   => '</h4>',
    ) );

    // Footer columna 3
    register_sidebar( array(
        'name'          => 'Footer - Columna 3',
        'id'            => 'footer-col-3',
        'description'   => 'Tercera columna del footer.',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-titulo">',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'starter_academy_widgets_init' );


/* ----------------------------------------------------------
   4. PERSONALIZAR EL EXTRACTO
   ---------------------------------------------------------- */

function starter_academy_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'starter_academy_excerpt_length' );

function starter_academy_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'starter_academy_excerpt_more' );


/* ----------------------------------------------------------
   5. AÑADIR CLASE AL BODY SI HAY SIDEBAR ACTIVA
   ---------------------------------------------------------- */

function starter_academy_body_classes( $classes ) {
    if ( is_active_sidebar( 'sidebar-principal' ) && ! is_front_page() ) {
        $classes[] = 'tiene-sidebar';
    }
    return $classes;
}
add_filter( 'body_class', 'starter_academy_body_classes' );


/* ----------------------------------------------------------
   6. TIEMPO DE LECTURA ESTIMADO
   ---------------------------------------------------------- */

function starter_academy_tiempo_lectura() {
    $contenido = get_post_field( 'post_content', get_the_ID() );
    $palabras  = str_word_count( strip_tags( $contenido ) );
    $minutos   = max( 1, ceil( $palabras / 200 ) );
    return $minutos . ' min de lectura';
}
