<?php
/**
 * search.php
 *
 * 1. Role in the template hierarchy:
 *    WordPress uses this whenever someone searches (the URL has ?s= in it).
 *
 * 2. Why it's its own file:
 *    Search results need their own layout, plus a "nothing found" message
 *    with a way to try again. index.php doesn't do that.
 *
 * 3. How it connects:
 *    Uses get_header() and get_footer(), loops through the results, and
 *    shows my searchform.php again with get_search_form().
 */

get_header();
?>

<main id="main">

    <header class="page-banner">
        <h1>
            <?php
            // esc_html() so whatever someone typed can't run as code.
            printf('Search results for: <span>%s</span>', esc_html(get_search_query()));
            ?>
        </h1>
    </header>

    <?php if (have_posts()) : ?>

        <!-- Each result is a card that links to the page -->
        <div class="row g-4">
            <?php while (have_posts()) : the_post(); ?>
                <div class="col-12 col-md-6">
                    <article class="card search-result h-100">
                        <div class="card-body">

                            <span class="badge tag-badge mb-2">
                                <?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name); ?>
                            </span>

                            <h2 class="card-title h5">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>

                            <?php the_excerpt(); ?>

                        </div>
                    </article>
                </div>
            <?php endwhile; ?>
        </div>

        <?php the_posts_pagination(['prev_text' => 'Previous', 'next_text' => 'Next']); ?>

    <?php else : ?>

        <!-- Nothing found: tell them and give them the search box again -->
        <section class="no-results" aria-labelledby="no-results-heading">
            <h2 id="no-results-heading">Nothing matched your search</h2>
            <p>Check the spelling or try a broader word like &ldquo;web&rdquo; or &ldquo;project&rdquo;.</p>

            <?php get_search_form(); ?>
        </section>

    <?php endif; ?>

</main>

<?php get_footer(); ?>
