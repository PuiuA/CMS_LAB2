<?php
/**
 * Template for displaying archives
 *
 * @package Simple_Clean_Theme
 */
?>

<?php get_header(); ?>

<section class="archive-page">
    <header class="page-header">
        <h1 class="page-title"><?php the_archive_title(); ?></h1>
        <div class="archive-description">
            <?php the_archive_description(); ?>
        </div>
    </header>

    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h2 class="entry-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>

                <div class="entry-meta">
                    <span>Publicat la: <?php echo get_the_date(); ?></span>
                </div>

                <div class="entry-content">
                    <?php the_excerpt(); ?>
                </div>
            </article>
        <?php endwhile; ?>

        <div class="pagination">
            <?php the_posts_navigation(); ?>
        </div>
    <?php else : ?>
        <p>Nu exista postari in aceasta arhiva.</p>
    <?php endif; ?>
</section>

<?php get_sidebar(); ?>
<?php get_footer(); ?>