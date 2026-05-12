<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php bloginfo( 'description' ); ?>">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#contenido-principal">
    Saltar al contenido
</a>

<header id="masthead" class="site-header">
    <div class="container header-inner">

        <!-- Logo / nombre del sitio -->
        <div class="site-branding">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-title-link">
                    <span class="site-title"><?php bloginfo( 'name' ); ?></span>
                </a>
            <?php endif; ?>
        </div>

        <!-- Navegación principal -->
        <nav id="navegacion-principal" class="nav-principal" aria-label="Menú principal">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'menu_principal',
                'menu_class'     => 'menu-lista',
                'container'      => false,
                'fallback_cb'    => false,
                'depth'          => 2,
            ) );
            ?>
        </nav>

        <!-- Botón CTA de la cabecera -->
        <div class="header-acciones">
            <a href="<?php echo esc_url( home_url( '/cursos' ) ); ?>" class="btn btn--primario btn--sm">
                Ver Cursos
            </a>

            <!-- Botón hamburguesa para móvil -->
            <button class="menu-toggle" aria-controls="navegacion-principal" aria-expanded="false" aria-label="Abrir menú">
                <span class="hamburguesa">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
        </div>

    </div>
</header>
