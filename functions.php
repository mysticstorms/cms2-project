<?php
/**
 * functions.php
 *
 * 1. Role in the template hierarchy:
 *    WordPress runs this file on every page load, before any template.
 *    It doesn't show anything on the page by itself.
 *
 * 2. Why it's its own file:
 *    All my theme setup lives here in one spot: menus, widget areas,
 *    and loading my CSS, fonts and Bootstrap.
 *
 * 3. How it connects:
 *    The styles I enqueue here get printed by wp_head() in header.php.
 *    The menus and widget areas I register here show up in header.php
 *    and footer.php. It also loads my two files in the inc/ folder.
 */

// My shortcode and my Theme Contact Info settings page.
require_once get_theme_file_path('inc/button-shortcode.php');
require_once get_theme_file_path('inc/theme-contact-info.php');


/*
 * Theme setup
 * Turns on page titles + featured images and registers my 4 menus.
 */
function cms2_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus([
        'primary'      => 'Primary Navigation',
        'footer-one'   => 'Footer Column 1',
        'footer-two'   => 'Footer Column 2',
        'footer-three' => 'Footer Column 3',
    ]);
}
add_action('after_setup_theme', 'cms2_setup');


/*
 * Styles and scripts
 */
function cms2_assets() {

    // Bootstrap first, so my style.css can override it.
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css',
        [],
        '5.3.8'
    );

    /*
     * Fonts: DM Sans + Fira Code (Google Fonts)
     *
     * Which: DM Sans for headings and text, Fira Code for the small "// labels".
     * Why: DM Sans is clean and friendly and easy to read, and it fits the
     *      cozy, modern look I wanted. Fira Code is a coding font, so the
     *      labels give the site a little developer feel.
     * How: one wp_enqueue_style() call to Google Fonts. The version is null
     *      because Google handles that. style.css depends on it, so the fonts
     *      load first.
     */
    wp_enqueue_style(
        'cms2-fonts',
        'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fira+Code:wght@400;500&display=swap',
        [],
        null
    );

    // Bootstrap Icons: my social icons, phone icon and search icon.
    wp_enqueue_style(
        'bootstrap-icons',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css',
        [],
        '1.13.1'
    );

    // Bootstrap JS, loaded in the footer (true). This is what makes my homepage tabs work.
    wp_enqueue_script(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js',
        [],
        '5.3.8',
        true
    );

    // My stylesheet last, so it wins.
    // The version comes from style.css, so bumping it makes the browser grab the new file.
    wp_enqueue_style(
        'cms2-style',
        get_stylesheet_uri(),
        ['bootstrap', 'cms2-fonts', 'bootstrap-icons'],
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'cms2_assets');


/*
 * Widget areas: "Header" (top bar) and "Footer" (above the footer)
 */
function cms2_widgets_init() {

    // Both areas wrap their widgets the same way.
    $shared = [
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ];

    register_sidebar(array_merge($shared, [
        'name'        => 'Header',
        'id'          => 'header-area',
        'description' => 'Shows at the very top of the site.',
    ]));

    register_sidebar(array_merge($shared, [
        'name'        => 'Footer',
        'id'          => 'footer-area',
        'description' => 'Shows above the footer. Put the Destination Quick Info here.',
    ]));
}
add_action('widgets_init', 'cms2_widgets_init');


/*
 * Shows an image from assets/images/.
 * If the file isn't there yet, it shows a striped placeholder instead
 * of a broken image. I use this in template-parts/hero.php.
 */
function cms2_theme_image($file, $alt, $placeholder) {
    if (file_exists(get_theme_file_path('assets/images/' . $file))) {
        return '<img class="tile-photo" src="' . esc_url(get_theme_file_uri('assets/images/' . $file)) . '" alt="' . esc_attr($alt) . '">';
    }

    return '<div class="ph" role="img" aria-label="' . esc_attr($placeholder) . '">' . esc_html($placeholder) . '</div>';
}


// Contact Form 7 adds <p> and <br> around every field, which made big gaps. This turns that off.
add_filter('wpcf7_autop_or_not', '__return_false');
