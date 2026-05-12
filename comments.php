<?php
/**
 * Plantilla de comentarios
 *
 * @package starter-academy
 */

// No mostrar si se accede directamente
if ( post_password_required() ) {
    return;
}
?>

<section id="comentarios" class="seccion-comentarios">

    <?php if ( have_comments() ) : ?>

        <h3 class="comentarios-titulo">
            <?php
            $count = get_comments_number();
            printf(
                _n( '%s comentario', '%s comentarios', $count, 'starter-academy' ),
                number_format_i18n( $count )
            );
            ?>
        </h3>

        <ol class="lista-comentarios">
            <?php
            wp_list_comments( array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 50,
            ) );
            ?>
        </ol>

        <?php
        the_comments_pagination( array(
            'prev_text' => '&laquo;',
            'next_text' => '&raquo;',
        ) );
        ?>

    <?php endif; ?>

    <?php
    comment_form( array(
        'title_reply'         => 'Deja un comentario',
        'title_reply_to'      => 'Responder a %s',
        'cancel_reply_link'   => 'Cancelar respuesta',
        'label_submit'        => 'Publicar comentario',
        'comment_notes_after' => '',
        'class_form'          => 'formulario-comentario',
        'class_submit'        => 'btn btn--primario',
    ) );
    ?>

</section>
