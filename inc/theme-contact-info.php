<?php
/**
 * inc/theme-contact-info.php
 *
 * 1. Role in the template hierarchy:
 *    Not a template. It adds my "Theme Contact Info" page under
 *    Settings in WP Admin.
 *
 * 2. Why it's its own file:
 *    It's admin stuff only, so I kept it away from my front-end templates
 *    and out of functions.php.
 *
 * 3. How it connects:
 *    functions.php loads it. header.php reads the phone + checkbox, and
 *    footer.php reads the email + business hours.
 */

// Stop anyone from opening this file directly in the browser.
if (!defined('ABSPATH')) {
    exit;
}


/*
 * Business hours options for the dropdown.
 * Left side is what gets saved, right side is what people see.
 */
function cms2_hours_options() {
    return [
        'mon-fri'     => 'Mon–Fri',
        'seven-days'  => '7 days a week',
        'appointment' => 'By appointment',
    ];
}

// Gives back the label for whatever hours option is saved. footer.php uses this.
function cms2_hours_label() {
    $options = cms2_hours_options();
    $saved   = get_option('cms2_hours', 'mon-fri');

    return isset($options[$saved]) ? $options[$saved] : $options['mon-fri'];
}


/*
 * Cleaning the values before they get saved
 */

// An unchecked box doesn't get sent at all, so empty = 0 and anything else = 1.
function cms2_sanitize_checkbox($value) {
    return empty($value) ? 0 : 1;
}

// Only allow one of my 3 hours options. Anything else goes back to Mon–Fri.
function cms2_sanitize_hours($value) {
    return array_key_exists($value, cms2_hours_options()) ? $value : 'mon-fri';
}


/*
 * Add the page: Settings > Theme Contact Info
 */
function cms2_contact_menu() {
    add_options_page(
        'Theme Contact Info',
        'Theme Contact Info',
        'manage_options',
        'cms2-contact-info',
        'cms2_contact_page'
    );
}
add_action('admin_menu', 'cms2_contact_menu');


/*
 * Register the 4 settings and their fields
 */
function cms2_contact_settings() {

    register_setting('cms2_contact', 'cms2_phone',      ['sanitize_callback' => 'sanitize_text_field']);
    register_setting('cms2_contact', 'cms2_email',      ['sanitize_callback' => 'sanitize_email']);
    register_setting('cms2_contact', 'cms2_show_phone', ['sanitize_callback' => 'cms2_sanitize_checkbox']);
    register_setting('cms2_contact', 'cms2_hours',      ['sanitize_callback' => 'cms2_sanitize_hours']);

    add_settings_section('cms2_contact_section', 'Contact details', '__return_false', 'cms2-contact-info');

    add_settings_field('cms2_phone',      'Phone number',            'cms2_field_phone',      'cms2-contact-info', 'cms2_contact_section', ['label_for' => 'cms2_phone']);
    add_settings_field('cms2_email',      'Email address',           'cms2_field_email',      'cms2-contact-info', 'cms2_contact_section', ['label_for' => 'cms2_email']);
    add_settings_field('cms2_show_phone', 'Display phone in header', 'cms2_field_show_phone', 'cms2-contact-info', 'cms2_contact_section');
    add_settings_field('cms2_hours',      'Business hours format',   'cms2_field_hours',      'cms2-contact-info', 'cms2_contact_section', ['label_for' => 'cms2_hours']);
}
add_action('admin_init', 'cms2_contact_settings');


/*
 * The 4 fields (text, email, checkbox, dropdown)
 */

function cms2_field_phone() {
    printf(
        '<input type="text" id="cms2_phone" name="cms2_phone" value="%s" class="regular-text">',
        esc_attr(get_option('cms2_phone', ''))
    );
}

function cms2_field_email() {
    printf(
        '<input type="email" id="cms2_email" name="cms2_email" value="%s" class="regular-text">',
        esc_attr(get_option('cms2_email', ''))
    );
}

function cms2_field_show_phone() {
    printf(
        '<label><input type="checkbox" id="cms2_show_phone" name="cms2_show_phone" value="1" %s> Show the phone number in the header</label>',
        checked(get_option('cms2_show_phone', 0), 1, false)
    );
}

function cms2_field_hours() {
    $current = get_option('cms2_hours', 'mon-fri');

    echo '<select id="cms2_hours" name="cms2_hours">';

    foreach (cms2_hours_options() as $value => $label) {
        printf(
            '<option value="%s" %s>%s</option>',
            esc_attr($value),
            selected($current, $value, false),
            esc_html($label)
        );
    }

    echo '</select>';
}


/*
 * The actual settings page.
 * settings_fields() adds the security nonce, do_settings_sections() prints my 4 fields.
 */
function cms2_contact_page() {

    // Only admins can see this page.
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

        <form action="options.php" method="post">
            <?php
            settings_fields('cms2_contact');
            do_settings_sections('cms2-contact-info');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}
