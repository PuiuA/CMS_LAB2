<?php
/**
 * Main template file
 *
 * @package Simple_Clean_Theme
 */
?>

<?php get_header(); ?>

<section class="posts-list">
    <h2>Ultimele 5 postari</h2>

    <?php
    $latest_posts = new WP_Query( array(
        'post_type'      => 'post',
        'posts_per_page' => 5
    ) );
    ?>

    <?php if ( $latest_posts->have_posts() ) : ?>
        <?php while ( $latest_posts->have_posts() ) : $latest_posts->the_post(); ?>
            <article <?php post_class(); ?>>
                <h3 class="entry-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h3>

                <div class="entry-meta">
                    <span><?php echo get_the_date(); ?></span>
                </div>

                <div class="entry-content">
                    <?php the_excerpt(); ?>
                </div>
            </article>
        <?php endwhile; ?>

        <?php wp_reset_postdata(); ?>
    <?php else : ?>
        <p>Nu exista postari disponibile.</p>
    <?php endif; ?>
</section>

<?php get_footer(); ?>