<?php
/**
 * header.php
 *
 * 1. Role in the template hierarchy:
 *    Not a page template. It's the top part that every page shares:
 *    the <head>, the header widget bar, logo, menu, phone, icons and search.
 *
 * 2. Why it's its own file:
 *    So I write the header once instead of copying it into every template.
 *
 * 3. How it connects:
 *    Every template pulls it in with get_header(). wp_head() prints the CSS
 *    I enqueued in functions.php. It also opens the cream "site-shell" card,
 *    and footer.php closes it.
 */

// My social links. I loop through these below.
$socials = [
    ['label' => 'LinkedIn',  'icon' => 'bi-linkedin',  'url' => 'https://www.linkedin.com/in/sneza-mystic/'],
    ['label' => 'GitHub',    'icon' => 'bi-github',    'url' => 'https://github.com/'],
    ['label' => 'YouTube',   'icon' => 'bi-youtube',   'url' => 'https://www.youtube.com/'],
    ['label' => 'Instagram', 'icon' => 'bi-instagram', 'url' => 'https://www.instagram.com/'],
];
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main">Skip to content</a>

<!-- Header widget area: only shows if I added a widget to it -->
<?php if (is_active_sidebar('header-area')) : ?>
    <div class="header-widgets">
        <?php dynamic_sidebar('header-area'); ?>
    </div>
<?php endif; ?>

<!-- The cream card starts here. It closes in footer.php. -->
<div class="site-shell">

<header class="site-header">
    <div class="header-bar">

        <a class="site-title" href="<?php echo esc_url(home_url('/')); ?>">
            <?php bloginfo('name'); ?><span class="site-title-dot">.</span>
        </a>

        <?php
        // Main menu. I pick which menu goes here in Appearance > Menus.
        wp_nav_menu([
            'theme_location'       => 'primary',
            'container'            => 'nav',
            'container_class'      => 'primary-nav',
            'container_aria_label' => 'Primary Navigation',
            'menu_class'           => 'menu',
            'fallback_cb'          => false,
        ]);
        ?>

        <div class="header-tools">

            <?php
            // Phone number from my Theme Contact Info page.
            // If the checkbox is off (or there's no number), PHP skips this whole block,
            // so the phone isn't in the HTML at all. It's not just hidden with CSS.
            $phone = get_option('cms2_phone', '');

            if (get_option('cms2_show_phone') && '' !== $phone) :
            ?>
                <a class="header-phone" href="<?php echo esc_url('tel:' . preg_replace('/[^0-9+]/', '', $phone)); ?>">
                    <i class="bi bi-telephone" aria-hidden="true"></i>
                    <?php echo esc_html($phone); ?>
                </a>
            <?php endif; ?>

            <nav class="social-links" aria-label="Social media">
                <?php foreach ($socials as $social) : ?>
                    <a href="<?php echo esc_url($social['url']); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($social['label']); ?>">
                        <i class="bi <?php echo esc_attr($social['icon']); ?>" aria-hidden="true"></i>
                    </a>
                <?php endforeach; ?>
            </nav>

            <?php get_search_form(); // uses my searchform.php ?>

        </div>
    </div>
</header>
