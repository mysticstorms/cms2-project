<?php
/**
 * footer.php
 *
 * 1. Role in the template hierarchy:
 *    Not a page template. It's the bottom part every page shares:
 *    the Footer widget, my 3 footer menus, email, hours and copyright.
 *
 * 2. Why it's its own file:
 *    Same reason as the header. I write it once and every page uses it.
 *
 * 3. How it connects:
 *    Every template pulls it in with get_footer(). It closes the cream card
 *    that header.php opened. The menus and the "Footer" widget area are
 *    registered in functions.php, and the email + hours come from my
 *    Theme Contact Info page (inc/theme-contact-info.php).
 */

// The heading for each footer menu column.
$footer_columns = [
    'footer-one'   => 'Explore',
    'footer-two'   => 'Tools',
    'footer-three' => 'Connect',
];

// Email from Theme Contact Info.
$email = get_option('cms2_email', '');
?>

    <!-- Footer widget area (Destination Quick Info). Last thing inside the card. -->
    <?php if (is_active_sidebar('footer-area')) : ?>
        <aside class="footer-widget-area" aria-label="Destination quick info">
            <?php dynamic_sidebar('footer-area'); ?>
        </aside>
    <?php endif; ?>

</div><!-- end of the cream card from header.php -->

<footer class="site-footer">
    <div class="footer-inner">

        <!-- 3 footer columns, each one is its own WordPress menu -->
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
            <p class="site-credit">
                &copy; <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?>
            </p>

            <p class="site-contact">
                <?php if ('' !== $email) : ?>
                    <a href="mailto:<?php echo esc_attr(antispambot($email)); ?>">
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <?php echo esc_html(antispambot($email)); ?>
                    </a>
                <?php endif; ?>

                <!-- Business hours, whatever I picked in the dropdown -->
                <span>
                    <i class="bi bi-clock" aria-hidden="true"></i>
                    <?php echo esc_html(cms2_hours_label()); ?>
                </span>
            </p>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
