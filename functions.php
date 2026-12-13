<?php
/**
 * 1. Template hierarchy role: Loaded automatically by WordPress on every request before any template renders; it never displays a page itself.
 * 2. Why separate file: Keeps theme supports, menus, widget areas and asset loading in one setup file instead of scattered across templates.
 * 3. How it connects: Enqueues the styles that wp_head() prints in header.php, registers the menus and widget areas shown in header.php and footer.php, and loads the files in inc/.
 */

// Shortcode and the "Theme Contact Info" settings page live in inc/ so this file stays readable.
require_once get_theme_file_path('inc/button-shortcode.php');
require_once get_theme_file_path('inc/theme-contact-info.php');

/**
 * Register theme features and the four navigation menu locations.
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

/**
 * Enqueue Bootstrap 5, Google Fonts, Bootstrap Icons and the main stylesheet.
 */
function cms2_assets() {
    // Bootstrap loads first so style.css can override its components.
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css',
        [],
        '5.3.8'
    );

    /*
     * Google Fonts: DM Sans (body and headings) + Fira Code (small tile labels).
     * Why they fit: DM Sans is a clean, friendly geometric sans that keeps the portfolio modern and
     * readable; Fira Code gives the small "// label" text a developer feel that matches my web work.
     * How they load: one wp_enqueue_style() call to the Google Fonts CDN (null version, because Google
     * versions the file itself), listed as a dependency of style.css so the fonts arrive first.
     */
    wp_enqueue_style(
        'cms2-fonts',
        'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fira+Code:wght@400;500&display=swap',
        [],
        null
    );

    // Bootstrap Icons is the font icon library used for the social icons, phone and search icons.
    wp_enqueue_style(
        'bootstrap-icons',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css',
        [],
        '1.13.1'
    );

    // Bootstrap JS bundle (includes Popper). Loaded in the footer; it powers the homepage section tabs.
    wp_enqueue_script(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js',
        [],
        '5.3.8',
        true
    );

    // Main stylesheet last, so our palette and layout rules win over Bootstrap defaults.
    wp_enqueue_style(
        'cms2-style',
        get_stylesheet_uri(),
        ['bootstrap', 'cms2-fonts', 'bootstrap-icons'],
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'cms2_assets');

/**
 * Register two widget areas: "Header" (top of header.php) and "Footer" (above the footer columns).
 */
function cms2_widgets_init() {
    // Shared wrapper markup so both areas output the same widget structure.
    $shared = [
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ];

    register_sidebar(array_merge($shared, [
        'name'        => 'Header',
        'id'          => 'header-area',
        'description' => 'Widgets shown at the very top of the site header.',
    ]));

    register_sidebar(array_merge($shared, [
        'name'        => 'Footer',
        'id'          => 'footer-area',
        'description' => 'Widgets shown above the footer columns (use it for Destination Quick Info).',
    ]));
}
add_action('widgets_init', 'cms2_widgets_init');

/**
 * Print an image from assets/images/, or a labelled placeholder if the file is not there yet.
 * Used by template-parts/hero.php so the theme never shows a broken image.
 */
function cms2_theme_image($file, $alt, $placeholder) {
    if (file_exists(get_theme_file_path('assets/images/' . $file))) {
        return '<img class="tile-photo" src="' . esc_url(get_theme_file_uri('assets/images/' . $file)) . '" alt="' . esc_attr($alt) . '">';
    }
    return '<div class="ph" role="img" aria-label="' . esc_attr($placeholder) . '">' . esc_html($placeholder) . '</div>';
}

// Stop Contact Form 7 from adding <p> and <br> tags around every field.
add_filter('wpcf7_autop_or_not', '__return_false');