<?php
/**
 * 1. Template hierarchy role: WordPress loads this template for any search request (?s=term).
 * 2. Why separate file: Search results need their own layout and a "no results" state that index.php does not provide.
 * 3. How it connects: Calls get_header() and get_footer(), runs the Loop, and reuses searchform.php through get_search_form() so visitors can search again.
 */
get_header();
?>
<main id="main">
    <header class="page-banner">
        <h1>
            <?php
            // Escape the visitor's search term before printing it.
            printf('Search results for: <span>%s</span>', esc_html(get_search_query()));
            ?>
        </h1>
    </header>

    <?php if (have_posts()) : ?>
        <div class="row g-4">
            <?php while (have_posts()) : the_post(); ?>
                <div class="col-12 col-md-6">
                    <article class="card search-result h-100">
                        <div class="card-body">
                            <span class="badge tag-badge mb-2"><?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name); ?></span>
                            <h2 class="card-title h5"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <?php the_excerpt(); ?>
                        </div>
                    </article>
                </div>
            <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(['prev_text' => 'Previous', 'next_text' => 'Next']); ?>
    <?php else : ?>
        <section class="no-results" aria-labelledby="no-results-heading">
            <h2 id="no-results-heading">Nothing matched your search</h2>
            <p>Check the spelling or try a broader word such as &ldquo;web&rdquo; or &ldquo;project&rdquo;.</p>
            <?php get_search_form(); ?>
        </section>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
