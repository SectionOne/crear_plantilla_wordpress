<?php
/**
 * Formulario de búsqueda personalizado
 *
 * @package starter-academy
 */
?>

<form role="search" method="get" class="formulario-busqueda" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label for="campo-busqueda" class="screen-reader-text">Buscar:</label>
    <div class="busqueda-wrapper">
        <input
            type="search"
            id="campo-busqueda"
            class="busqueda-input"
            placeholder="¿Qué quieres aprender?"
            value="<?php echo get_search_query(); ?>"
            name="s"
        >
        <button type="submit" class="busqueda-boton" aria-label="Buscar">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/>
                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
        </button>
    </div>
</form>
