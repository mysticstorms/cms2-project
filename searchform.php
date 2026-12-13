<?php
/**
 * 1. Template hierarchy role: Custom search form that get_search_form() loads instead of WordPress's default form.
 * 2. Why separate file: One styled form is reused in the header, the search results page and the 404 page.
 * 3. How it connects: Called through get_search_form() in header.php, search.php and 404.php; submits to the site root, which WordPress answers with search.php.
 */
$uid = wp_unique_id('search-'); // Unique id so the label works when the form appears more than once on a page.
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="visually-hidden" for="<?php echo esc_attr($uid); ?>">Search the site</label>

    <input type="search" id="<?php echo esc_attr($uid); ?>" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Search&hellip;">

    <button type="submit" aria-label="Search">
        <i class="bi bi-search" aria-hidden="true"></i>
    </button>
</form>
