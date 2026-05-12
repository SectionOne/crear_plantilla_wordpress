<?php
/**
 * Barra lateral
 *
 * Solo se muestra si hay widgets asignados
 * desde Apariencia > Widgets en el admin.
 *
 * @package starter-academy
 */

if ( ! is_active_sidebar( 'sidebar-principal' ) ) {
    return;
}
?>

<aside id="sidebar" class="site-sidebar" role="complementary">
    <?php dynamic_sidebar( 'sidebar-principal' ); ?>
</aside>
