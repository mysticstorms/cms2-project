<?php
/**
 * 1. Template hierarchy role: Shared top partial that opens the HTML document, prints wp_head() and renders the site header.
 * 2. Why separate file: Avoids repeating the head, widget area, menu, phone, social icons and search form in every template.
 * 3. How it connects: Called by get_header() in front-page.php, page.php, index.php, search.php and 404.php; loads the styles enqueued in functions.php and reads the Theme Contact Info options.
 *    It also OPENS the cream "site-shell" card that every page sits in; footer.php closes it. That is why any new page gets the same layout automatically.
 */

// Social links stored in an array and printed with foreach (replace the TODO URLs with your own accounts).
$socials = [
    ['label' => 'LinkedIn', 'icon' => 'bi-linkedin',  'url' => 'https://www.linkedin.com/in/sneza-mystic/'],
    ['label' => 'GitHub',   'icon' => 'bi-github',    'url' => 'https://github.com/'],    
    ['label' => 'YouTube',  'icon' => 'bi-youtube',   'url' => 'https://www.youtube.com/'], 
    ['label' => 'Instagram','icon' => 'bi-instagram', 'url' => 'https://www.instagram.com/'], 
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

<?php if (is_active_sidebar('header-area')) : ?>
    <!-- Header widget: full-width bar, the top thing on every page -->
    <div class="header-widgets">

        <?php dynamic_sidebar('header-area'); ?>

    </div>
    
<?php endif; ?>

<!-- The cream card: opened here, closed in footer.php -->
<div class="site-shell">
<header class="site-header">
    <div class="header-bar">
        <a class="site-title" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?><span class="site-title-dot">.</span></a>

        <?php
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
            // The phone markup is only built when the checkbox is on AND a number exists.
            // When unchecked, PHP skips this block entirely (nothing is hidden with CSS).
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

            <?php get_search_form(); // Uses searchform.php ?>
        </div>
    </div>
</header>
