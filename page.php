<?php
/**
 * Template for displaying pages
 *
 * @package Simple_Clean_Theme
 */
?>

<?php get_header(); ?>

<?php if ( have_posts() ) : ?>
    <?php while ( have_posts() ) : the_post(); ?>
        <article <?php post_class(); ?>>
            <h1 class="entry-title"><?php the_title(); ?></h1>

            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>

        <?php comments_template(); ?>
    <?php endwhile; ?>
<?php else : ?>
    <p>Pagina nu a fost gasita.</p>
<?php endif; ?>

<?php get_sidebar(); ?>
<?php get_footer(); ?>