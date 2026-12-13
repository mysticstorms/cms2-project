<?php
/**
 * 1. Template hierarchy role: Not a template. A helper file loaded by functions.php that registers the [button] shortcode.
 * 2. Why separate file: Keeps shortcode logic out of functions.php so it is easy to find and explain.
 * 3. How it connects: Required in functions.php; WordPress runs the callback whenever [button] appears in page content.
 *
 * Usage: [button label="Download resume" url="https://example.com"]
 */

function cms2_button_shortcode($atts) {
    // Defaults are used when an argument is missing, so [button] on its own still works.
    $atts = shortcode_atts([
        'label' => 'Click here',
        'url'   => '#',
    ], $atts, 'button');

    // esc_url() returns '' for unsafe protocols such as javascript:, so fall back to '#'.
    $url = esc_url($atts['url']);
    if ('' === $url) {
        $url = '#';
    }

    // esc_url() for the href, esc_html() for the label: this blocks XSS from shortcode arguments.
    return '<a class="btn btn-primary" href="' . $url . '">' . esc_html($atts['label']) . '</a>';
}
add_shortcode('button', 'cms2_button_shortcode');
