<?php

if (!defined('ABSPATH')) { exit; }

add_action('wp_enqueue_scripts', 'resq_clean_pro_account_enqueue_style');
add_action('woocommerce_before_customer_login_form', 'resq_clean_pro_account_login_intro');
add_action('woocommerce_account_dashboard', 'resq_clean_pro_account_dashboard', 5);

function resq_clean_pro_account_enqueue_style() {
    if (function_exists('is_account_page') && is_account_page()) {
        wp_enqueue_style('resq-clean-pro-account', RESQ_CLEAN_PRO_URI . '/assets/css/account.css', ['resq-clean-pro-main'], RESQ_CLEAN_PRO_VERSION);
    }
}

function resq_clean_pro_account_login_intro() {
    if (!function_exists('is_account_page') || !is_account_page()) {
        return;
    }
    ?>
    <section class="resq-account-panel" aria-labelledby="resq-account-welcome">
        <h2 id="resq-account-welcome"><?php esc_html_e('Welcome back', 'resq-clean-pro'); ?></h2>
        <p><?php esc_html_e('Use your existing ResQ account to see orders, subscriptions, and payment methods.', 'resq-clean-pro'); ?></p>
    </section>
    <?php
}

function resq_clean_pro_account_dashboard() {
    if (!is_user_logged_in()) {
        return;
    }

    $menu = wc_get_account_menu_items();
    $shortcuts = [
        'orders' => [__('Orders', 'resq-clean-pro'), __('Check order status and view order details.', 'resq-clean-pro')],
        'subscriptions' => [__('Subscriptions', 'resq-clean-pro'), __('Manage recurring orders and their payment methods.', 'resq-clean-pro')],
        'payment-methods' => [__('Payment methods', 'resq-clean-pro'), __('Manage your saved payment methods.', 'resq-clean-pro')],
        'edit-address' => [__('Addresses', 'resq-clean-pro'), __('Update shipping and billing addresses.', 'resq-clean-pro')],
        'edit-account' => [__('Account details', 'resq-clean-pro'), __('Update your email or password.', 'resq-clean-pro')],
    ];
    $shortcuts = array_intersect_key($shortcuts, $menu);
    if (!$shortcuts) {
        return;
    }
    ?>
    <section class="resq-account-panel" aria-labelledby="resq-account-shortcuts">
        <h2 id="resq-account-shortcuts"><?php esc_html_e('Manage your account', 'resq-clean-pro'); ?></h2>
        <nav class="resq-account-links" aria-labelledby="resq-account-shortcuts">
            <?php foreach ($shortcuts as $endpoint => [$label, $description]) : ?>
                <a href="<?php echo esc_url(wc_get_account_endpoint_url($endpoint)); ?>">
                    <strong><?php echo esc_html($label); ?></strong>
                    <span><?php echo esc_html($description); ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <?php if (isset($shortcuts['subscriptions'], $shortcuts['payment-methods'])) : ?>
            <h3><?php esc_html_e('Updating a card for a subscription?', 'resq-clean-pro'); ?></h3>
            <p><?php esc_html_e('Open Subscriptions, choose View, then select Change payment if that option appears. Use this step for each subscription you want to update. Saving a card under Payment methods may leave a subscription on its previous card.', 'resq-clean-pro'); ?></p>
        <?php endif; ?>
    </section>
    <?php
}
