<?php
/**
 * 1. Template hierarchy role: WordPress loads this template when a URL matches no page, post or file.
 * 2. Why separate file: Visitors who hit a dead link need directions back, not an empty page.
 * 3. How it connects: Calls get_header() and get_footer(), and reuses searchform.php through get_search_form().
 */
get_header();
?>

<main id="main" class="not-found">
    <header class="page-banner">
        <h1>That page wandered off</h1>
    </header>
    <p>You are lost! Search the site or head back home.</p>
    <?php get_search_form(); ?>
    <a class="btn btn-primary mt-4" href="<?php echo esc_url(home_url('/')); ?>">Back to home</a>
</main>
<?php get_footer(); ?>
