<?php
/**
 * searchform.php
 *
 * 1. Role in the template hierarchy:
 *    When I call get_search_form(), WordPress uses this file instead of
 *    its own default search form.
 *
 * 2. Why it's its own file:
 *    I use the same search box in 3 places, so I only style it once.
 *
 * 3. How it connects:
 *    Used in header.php, search.php and 404.php. It sends the search to
 *    the homepage URL, and WordPress shows the results with search.php.
 */

// Unique id so the label still matches the input if the form shows up twice on one page.
$uid = wp_unique_id('search-');
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">

    <!-- Hidden label, but screen readers still read it -->
    <label class="visually-hidden" for="<?php echo esc_attr($uid); ?>">Search the site</label>

    <input type="search" id="<?php echo esc_attr($uid); ?>" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Search&hellip;">

    <button type="submit" aria-label="Search">
        <i class="bi bi-search" aria-hidden="true"></i>
    </button>

</form>
