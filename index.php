<?php
/**
 * 1. Template hierarchy role: Ultimate fallback template at the bottom of the WordPress template hierarchy when no more specific template matches.
 * 2. Why separate file: Guarantees WordPress always has a valid template to render posts, archives, or fallback queries without errors.
 * 3. How it connects: Calls get_header(), loops through queried items with pagination, and closes with get_footer().
 */

get_header();
?>
<main id="main">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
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