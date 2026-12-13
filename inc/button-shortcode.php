<?php
/**
 * inc/button-shortcode.php
 *
 * 1. Role in the template hierarchy:
 *    Not a template. It just adds my [button] shortcode.
 *
 * 2. Why it's its own file:
 *    So the shortcode is easy to find and doesn't clutter functions.php.
 *
 * 3. How it connects:
 *    functions.php loads it with require_once. Then any time [button]
 *    shows up in a page, WordPress runs my function below.
 *
 * How to use it:
 * [button label="Download resume" url="https://example.com"]
 */

function cms2_button_shortcode($atts) {

    // Defaults, in case someone leaves out the label or the url.
    // So [button] on its own still works.
    $atts = shortcode_atts([
        'label' => 'Click here',
        'url'   => '#',
    ], $atts, 'button');

    // esc_url() cleans the link. If it's something dangerous like
    // javascript:alert(), it comes back empty, so I swap in '#'.
    $url = esc_url($atts['url']);

    if ('' === $url) {
        $url = '#';
    }

    // esc_html() on the label so any <script> tags show as plain text instead of running.
    return '<a class="btn btn-primary" href="' . $url . '">' . esc_html($atts['label']) . '</a>';
}

add_shortcode('button', 'cms2_button_shortcode');
