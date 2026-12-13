<?php
/**
 * page.php
 *
 * 1. Role in the template hierarchy:
 *    WordPress uses this for every normal page (Resume, Contact, Inspo and
 *    any page I add later). The homepage uses front-page.php instead.
 *
 * 2. Why it's its own file:
 *    Inner pages need a title banner, an optional featured image and the
 *    page content. That's a different layout from my homepage.
 *
 * 3. How it connects:
 *    get_header() opens the cream card and get_footer() closes it.
 *    The Loop pulls in the title and content from WP Admin, and
 *    has_post_thumbnail() checks if there's a featured image.
 */

get_header();
?>

<main id="main">

    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>

            <?php $has_image = has_post_thumbnail(); ?>

            <article <?php post_class('page-layout'); ?>>

                <!-- Green title banner. If there's a featured image it splits into two columns. -->
                <header class="tile tile--green page-banner<?php echo $has_image ? ' page-banner--image' : ''; ?>">
                    <div>
                        <p class="tile-label">// <?php echo esc_html(strtolower(get_the_title())); ?></p>
                        <?php the_title('<h1>', '</h1>'); ?>
                    </div>

                    <?php if ($has_image) : ?>
                        <div class="page-featured-image">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>
                </header>

                <!-- Whatever I wrote in the editor goes in this white tile -->
                <div class="tile page-content">
                    <?php the_content(); ?>
                </div>

            </article>

        <?php endwhile; ?>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
