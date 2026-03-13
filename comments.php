<?php
/**
 * Comments template
 *
 * @package Simple_Clean_Theme
 */
?>

<?php if ( post_password_required() ) : ?>
    <p>Aceasta postare este protejata cu parola.</p>
    <?php return; ?>
<?php endif; ?>

<div id="comments" class="comments-area">

    <?php if ( have_comments() ) : ?>
        <h2 class="comments-title">
            Comentarii
        </h2>

        <ol class="comment-list">
            <?php
            wp_list_comments( array(
                'style'      => 'ol',
                'short_ping' => true,
            ) );
            ?>
        </ol>

        <?php the_comments_navigation(); ?>
    <?php endif; ?>

    <?php
    comment_form( array(
        'title_reply' => 'Lasa un comentariu'
    ) );
    ?>
</div>