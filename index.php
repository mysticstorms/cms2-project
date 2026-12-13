<?php
/**
 * index.php
 *
 * 1. Role in the template hierarchy:
 *    The backup template. If WordPress can't find a more specific one
 *    (like front-page.php or page.php), it falls back to this.
 *
 * 2. Why it's its own file:
 *    WordPress needs it for a theme to work at all, and it means nothing
 *    ever shows up blank.
 *
 * 3. How it connects:
 *    Uses get_header() and get_footer() like every other template, and
 *    loops through whatever posts WordPress found.
 */

get_header();
?>

<main id="main">

    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h1>
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h1>

                <?php the_excerpt(); ?>
            </article>
        <?php endwhile; ?>

        <?php the_posts_pagination(); ?>

    <?php else : ?>

        <h1>No content yet</h1>
        <p>Create a page in the WordPress dashboard to begin.</p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>
