<?php if (!defined('ABSPATH')) { exit; } ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e('Skip to content', 'resq-clean-pro'); ?></a>
<header class="site-header" data-site-header>
    <?php if (get_theme_mod('resq_show_promo_bar', true)) : ?>
        <div class="promo-bar">
            <span><?php echo esc_html(get_theme_mod('resq_promo_bar_text', __('Clean therapeutic care for people, pets, and CBD wellness routines.', 'resq-clean-pro'))); ?></span>
            <a href="<?php echo esc_url(home_url('/bundles/')); ?>"><?php esc_html_e('Shop bundles', 'resq-clean-pro'); ?></a>
        </div>
    <?php endif; ?>
    <div class="site-header__inner">
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="resq-mobile-navigation" data-menu-toggle>
            <span></span><span></span><span></span>
            <em><?php esc_html_e('Menu', 'resq-clean-pro'); ?></em>
        </button>
        <div class="site-brand"><?php resq_clean_pro_logo(); ?></div>
        <nav id="primary-nav" class="primary-nav" aria-label="<?php esc_attr_e('Primary navigation', 'resq-clean-pro'); ?>" data-primary-nav>
            <?php resq_clean_pro_mega_navigation(); ?>
        </nav>
        <div class="header-actions">
            <a class="header-search" href="<?php echo esc_url(home_url('/?s=')); ?>" aria-label="<?php esc_attr_e('Search', 'resq-clean-pro'); ?>"><?php esc_html_e('Search', 'resq-clean-pro'); ?></a>
            <?php if (class_exists('WooCommerce')) : ?>
                <a class="cart-link" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="<?php esc_attr_e('Cart', 'resq-clean-pro'); ?>">
                    <span><?php esc_html_e('Cart', 'resq-clean-pro'); ?></span>
                    <strong class="resq-cart-count"><?php echo esc_html(WC()->cart ? WC()->cart->get_cart_contents_count() : 0); ?></strong>
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>
<div id="resq-mobile-navigation">
    <?php resq_clean_pro_mobile_navigation(); ?>
</div>
<?php
if (function_exists('resq_clean_pro_bottom_app_nav')) {
    resq_clean_pro_bottom_app_nav();
}
if (function_exists('resq_clean_pro_mobile_cart_rail')) {
    resq_clean_pro_mobile_cart_rail();
}
?>
<main id="main" class="site-main">
