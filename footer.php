<?php
/**
 * 1. Template hierarchy role: Shared bottom partial that shows the Footer widget area, closes the cream page card, prints the three footer menus and contact details, fires wp_footer() and closes the HTML.
 * 2. Why separate file: Keeps the footer identical on every template and lets the content manager control it from the admin.
 * 3. How it connects: Called by get_footer() in every template. It closes the "site-shell" card that header.php opened. Menus and the "Footer" widget area are registered in functions.php; email and hours come from the Theme Contact Info page (inc/theme-contact-info.php).
 */

// heading for footer menus.
$footer_columns = [
    'footer-one'   => 'Explore',
    'footer-two'   => 'Work',
    'footer-three' => 'Connect',
];
$email = get_option('cms2_email', '');

if (is_active_sidebar('footer-area')) : ?>
        
<!-- Footer widget area (Destination Quick Info): last block inside the card, directly above the footer -->

<aside class="footer-widget-area" aria-label="Destination quick info">
    <?php dynamic_sidebar('footer-area'); ?>
</aside>
    <?php endif; ?>
</div>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-columns">
            <?php foreach ($footer_columns as $location => $heading) : ?>
                <section class="footer-column">
                    <h2><?php echo esc_html($heading); ?></h2>
                    <?php
                    wp_nav_menu([
                        'theme_location'       => $location,
                        'container'            => 'nav',
                        'container_aria_label' => $heading,
                        'menu_class'           => 'footer-menu',
                        'fallback_cb'          => false,
                    ]);
                    ?>
                </section>
            <?php endforeach; ?>
        </div>

        <div class="footer-bottom">
            <p class="site-credit">&copy; <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?></p>
            <p class="site-contact">
                <?php if ('' !== $email) : ?>
                    <a href="mailto:<?php echo esc_attr(antispambot($email)); ?>"><i class="bi bi-envelope" aria-hidden="true"></i> <?php echo esc_html(antispambot($email)); ?></a>
                <?php endif; ?>
                <span><i class="bi bi-clock" aria-hidden="true"></i> <?php echo esc_html(cms2_hours_label()); ?></span>
            </p>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
