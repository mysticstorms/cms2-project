<?php
/**
 * 1. Template hierarchy role: Default template for every WordPress Page that is not the front page (Resume, Projects, Contact and any page added later).
 * 2. Why separate file: Inner pages need a title banner, an optional featured image and a content area, which differ from the bento homepage in front-page.php.
 * 3. How it connects: Calls get_header() (which opens the cream card) and get_footer() (which closes it), runs the Loop, and uses has_post_thumbnail() / the_post_thumbnail() for the optional image.
 */

get_header();
?>
<main id="main">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('page-layout'); ?>>
                <?php $has_image = has_post_thumbnail(); ?>

                <!-- Title banner tile; becomes a two-column tile when the page has a featured image -->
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

                <!-- Editable page content from the block editor, inside a white tile -->
                <div class="tile page-content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
