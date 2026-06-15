<?php
/**
 * Plugin Name: ResQ Core Functionality
 * Plugin URI: https://resqorganics.com/
 * Description: ResQ-specific WooCommerce product fields, merchandising helpers, compliance notes, CBD flags, and frontend shortcodes for the ResQ Organics clean rebuild.
 * Version: 1.2.0
 * Author: Darling MarTech
 * Text Domain: resq-core
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * WC requires at least: 7.0
 * WC tested up to: 9.0
 */

if (!defined('ABSPATH')) {
    exit;
}

define('RESQ_CORE_VERSION', '1.2.0');
define('RESQ_CORE_FILE', __FILE__);
define('RESQ_CORE_DIR', plugin_dir_path(__FILE__));
define('RESQ_CORE_URL', plugin_dir_url(__FILE__));

require_once RESQ_CORE_DIR . 'includes/class-resq-core.php';
require_once RESQ_CORE_DIR . 'includes/class-resq-core-import-export.php';

function resq_core() {
    return ResQ_Core_Functionality::instance();
}

add_action('plugins_loaded', 'resq_core');
register_activation_hook(RESQ_CORE_FILE, ['ResQ_Core_Functionality', 'activate']);
register_deactivation_hook(RESQ_CORE_FILE, ['ResQ_Core_Functionality', 'deactivate']);

function resq_core_get_meta($product_id, $key, $default = '') {
    return resq_core()->get_meta($product_id, $key, $default);
}

function resq_core_get_meta_lines($product_id, $key, $fallback = []) {
    return resq_core()->get_meta_lines($product_id, $key, $fallback);
}

function resq_core_is_cbd_product($product_id) {
    return resq_core()->is_cbd_product($product_id);
}

function resq_core_get_fbt_product_ids($product_id) {
    return resq_core()->get_product_id_list($product_id, '_resq_frequently_bought_together');
}
