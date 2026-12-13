<?php
/**
 * 404.php
 *
 * 1. Role in the template hierarchy:
 *    WordPress shows this when someone goes to a URL that doesn't exist.
 *
 * 2. Why it's its own file:
 *    So a dead link shows a friendly page with a way back, not a blank page.
 *
 * 3. How it connects:
 *    Uses get_header() and get_footer(), and my searchform.php through
 *    get_search_form().
 */

get_header();
?>

<main id="main" class="not-found">

    <header class="page-banner">
        <h1>404</h1>
    </header>

    <p>You are lost! Search the site or head back home.</p>

    <?php get_search_form(); ?>

    <a class="btn btn-primary mt-4" href="<?php echo esc_url(home_url('/')); ?>">Back to home</a>

</main>

<?php get_footer(); ?>
