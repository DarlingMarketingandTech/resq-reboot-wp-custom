<?php if (!defined('ABSPATH')) { exit; } ?>
</main>
<footer class="site-footer">
    <div class="site-footer__top">
        <div>
            <?php resq_clean_pro_logo(); ?>
            <p><?php esc_html_e('A clean, education-first WooCommerce home for ResQ Organics people care, pet care, CBD wellness, and routine bundles.', 'resq-clean-pro'); ?></p>
        </div>
        <div>
            <h2><?php esc_html_e('Shop', 'resq-clean-pro'); ?></h2>
            <a href="<?php echo esc_url(home_url('/for-pets/')); ?>"><?php esc_html_e('For Pets', 'resq-clean-pro'); ?></a>
            <a href="<?php echo esc_url(home_url('/for-people/')); ?>"><?php esc_html_e('For People', 'resq-clean-pro'); ?></a>
            <a href="<?php echo esc_url(home_url('/cbd/')); ?>"><?php esc_html_e('CBD', 'resq-clean-pro'); ?></a>
            <a href="<?php echo esc_url(home_url('/bundles/')); ?>"><?php esc_html_e('Bundles', 'resq-clean-pro'); ?></a>
        </div>
        <div>
            <h2><?php esc_html_e('Learn', 'resq-clean-pro'); ?></h2>
            <a href="<?php echo esc_url(home_url('/learn/dog-hot-spots/')); ?>"><?php esc_html_e('Dog Hot Spots', 'resq-clean-pro'); ?></a>
            <a href="<?php echo esc_url(home_url('/learn/cbd-guide/')); ?>"><?php esc_html_e('CBD Guide', 'resq-clean-pro'); ?></a>
            <a href="<?php echo esc_url(home_url('/ingredients/manuka-honey/')); ?>"><?php esc_html_e('Manuka Honey', 'resq-clean-pro'); ?></a>
        </div>
        <div class="footer-note">
            <h2><?php esc_html_e('Compliance note', 'resq-clean-pro'); ?></h2>
            <p><?php esc_html_e('CBD and wellness content should be reviewed before publishing. Avoid disease-treatment claims unless approved by qualified counsel.', 'resq-clean-pro'); ?></p>
        </div>
    </div>
    <div class="site-footer__bottom">
        <p>&copy; <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?>.</p>
        <?php wp_nav_menu(['theme_location' => 'footer', 'container' => false, 'fallback_cb' => false, 'menu_class' => 'footer-menu']); ?>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
