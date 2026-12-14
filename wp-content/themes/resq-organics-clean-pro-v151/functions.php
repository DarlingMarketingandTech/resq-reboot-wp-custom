<?php
/**
 * ResQ Organics Clean Pro theme functions.
 *
 * Frontend architecture belongs here. Product editor fields, bundle logic,
 * compliance rules, and data management belong in the future ResQ Core plugin.
 */
if (!defined('ABSPATH')) { exit; }

define('RESQ_CLEAN_PRO_VERSION', '1.5.0');
define('RESQ_CLEAN_PRO_DIR', get_template_directory());
define('RESQ_CLEAN_PRO_URI', get_template_directory_uri());

function resq_clean_pro_setup() {
    load_theme_textdomain('resq-clean-pro', RESQ_CLEAN_PRO_DIR . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height' => 96,
        'width' => 320,
        'flex-height' => true,
        'flex-width' => true,
    ]);
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_editor_style('assets/css/main.css');

    add_theme_support('woocommerce', [
        'thumbnail_image_width' => 420,
        'single_image_width' => 720,
        'product_grid' => [
            'default_rows' => 3,
            'min_rows' => 1,
            'max_rows' => 8,
            'default_columns' => 3,
            'min_columns' => 2,
            'max_columns' => 4,
        ],
    ]);
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    register_nav_menus([
        'primary' => __('Primary Menu', 'resq-clean-pro'),
        'footer' => __('Footer Menu', 'resq-clean-pro'),
    ]);
}
add_action('after_setup_theme', 'resq_clean_pro_setup');

function resq_clean_pro_assets() {
    wp_enqueue_style('resq-clean-pro-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600;700;800&display=swap', [], null);
    wp_enqueue_style('resq-clean-pro-main', RESQ_CLEAN_PRO_URI . '/assets/css/main.css', [], RESQ_CLEAN_PRO_VERSION);
    wp_enqueue_script('resq-clean-pro-main', RESQ_CLEAN_PRO_URI . '/assets/js/main.js', [], RESQ_CLEAN_PRO_VERSION, true);
}
add_action('wp_enqueue_scripts', 'resq_clean_pro_assets');

function resq_clean_pro_body_classes($classes) {
    $classes[] = 'resq-clean-pro';
    if (class_exists('WooCommerce') && (is_woocommerce() || is_cart() || is_checkout() || is_account_page())) {
        $classes[] = 'resq-woo-page';
    }
    if (class_exists('WooCommerce') && is_product()) {
        $classes[] = 'resq-product-page';
    }
    return $classes;
}
add_filter('body_class', 'resq_clean_pro_body_classes');

function resq_clean_pro_excerpt($length = 24, $post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    $excerpt = get_the_excerpt($post_id);
    if (!$excerpt) {
        $post = get_post($post_id);
        $excerpt = $post ? wp_strip_all_tags($post->post_content) : '';
    }
    return wp_trim_words($excerpt, $length, '...');
}

function resq_clean_pro_meta($post_id, $key, $default = '') {
    $value = get_post_meta($post_id, $key, true);
    return ($value !== '' && $value !== null) ? $value : $default;
}

function resq_clean_pro_meta_lines($post_id, $key, $fallback = []) {
    $raw = resq_clean_pro_meta($post_id, $key, '');
    if (!$raw) { return $fallback; }
    if (is_array($raw)) { return array_values(array_filter(array_map('trim', $raw))); }
    $lines = preg_split('/\r\n|\r|\n|\|/', (string) $raw);
    return array_values(array_filter(array_map('trim', $lines)));
}

function resq_clean_pro_logo() {
    if (has_custom_logo()) {
        the_custom_logo();
        return;
    }
    printf(
        '<a class="site-logo-text" href="%s" rel="home"><span>ResQ</span><small>Organics</small></a>',
        esc_url(home_url('/'))
    );
}

function resq_clean_pro_primary_badges($post_id, $limit = 3) {
    $manual = resq_clean_pro_meta_lines($post_id, '_resq_badges', []);
    $audience = resq_clean_pro_meta($post_id, '_resq_audience', '');
    $role = resq_clean_pro_meta($post_id, '_resq_product_role', '');
    $cbd = resq_clean_pro_is_cbd_product($post_id);

    $badges = [];
    foreach ($manual as $badge) { $badges[] = $badge; }
    if ($cbd) { $badges[] = 'CBD'; }
    if ($audience && count($badges) < $limit) { $badges[] = $audience; }
    if ($role && count($badges) < $limit) { $badges[] = $role; }

    $badges = array_values(array_unique(array_filter($badges)));
    return array_slice($badges, 0, $limit);
}

function resq_clean_pro_badge_markup($post_id, $limit = 3) {
    $badges = resq_clean_pro_primary_badges($post_id, $limit);
    if (!$badges) { return; }
    echo '<div class="resq-badges" aria-label="Product highlights">';
    foreach ($badges as $badge) {
        printf('<span>%s</span>', esc_html($badge));
    }
    echo '</div>';
}

function resq_clean_pro_is_cbd_product($product_id = null) {
    $product_id = $product_id ?: get_the_ID();
    $manual = strtolower((string) get_post_meta($product_id, '_resq_requires_age_gate', true));
    $cbd_flag = strtolower((string) get_post_meta($product_id, '_resq_cbd_flag', true));
    if (in_array($manual, ['yes', '1', 'true'], true) || in_array($cbd_flag, ['yes', '1', 'true'], true)) { return true; }

    $terms = get_the_terms($product_id, 'product_cat');
    if (!$terms || is_wp_error($terms)) { return false; }
    foreach ($terms as $term) {
        if (stripos($term->slug, 'cbd') !== false || stripos($term->name, 'CBD') !== false || stripos($term->name, 'hemp') !== false) {
            return true;
        }
    }
    return false;
}

function resq_clean_pro_age_gate_markup() {
    if (!class_exists('WooCommerce')) { return; }
    $needs_gate = false;
    if (is_product()) { $needs_gate = resq_clean_pro_is_cbd_product(get_the_ID()); }
    if (is_product_category() || is_shop()) {
        $term = get_queried_object();
        if ($term && isset($term->slug)) {
            $needs_gate = (stripos($term->slug, 'cbd') !== false || stripos($term->name, 'CBD') !== false || stripos($term->name, 'hemp') !== false);
        }
    }
    if (!$needs_gate) { return; }
    ?>
    <div class="resq-age-gate" data-resq-age-gate hidden>
        <div class="resq-age-gate__panel" role="dialog" aria-modal="true" aria-labelledby="resq-age-title">
            <p class="eyebrow"><?php esc_html_e('CBD Wellness', 'resq-clean-pro'); ?></p>
            <h2 id="resq-age-title"><?php esc_html_e('Please confirm your age', 'resq-clean-pro'); ?></h2>
            <p><?php esc_html_e('This page may include hemp-derived CBD wellness products. Confirm that you meet the age requirement for your location before continuing.', 'resq-clean-pro'); ?></p>
            <div class="resq-age-gate__actions">
                <button class="button button-primary" type="button" data-resq-age-accept><?php esc_html_e('I confirm', 'resq-clean-pro'); ?></button>
                <a class="button button-ghost" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Leave page', 'resq-clean-pro'); ?></a>
            </div>
        </div>
    </div>
    <?php
}
add_action('wp_footer', 'resq_clean_pro_age_gate_markup');



/**
 * Keep cart counts fresh after AJAX add-to-cart events.
 */
function resq_clean_pro_cart_count_fragments($fragments) {
    if (!class_exists('WooCommerce') || !WC()->cart) {
        return $fragments;
    }
    $count = WC()->cart->get_cart_contents_count();
    $fragments['strong.resq-cart-count'] = '<strong class="resq-cart-count">' . esc_html($count) . '</strong>';
    $fragments['strong.resq-mobile-cart-count'] = '<strong class="resq-mobile-cart-count">' . esc_html($count) . '</strong>';
    $fragments['span.resq-bottom-cart-count'] = '<span class="resq-bottom-cart-count">' . esc_html($count) . '</span>';
    if (function_exists('resq_clean_pro_mobile_cart_rail_markup')) {
        $fragments['.resq-mobile-cart-rail'] = resq_clean_pro_mobile_cart_rail_markup(false);
    }
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'resq_clean_pro_cart_count_fragments');

require RESQ_CLEAN_PRO_DIR . '/inc/template-tags.php';
require RESQ_CLEAN_PRO_DIR . '/inc/mega-menu.php';
require RESQ_CLEAN_PRO_DIR . '/inc/woocommerce-hooks.php';
require RESQ_CLEAN_PRO_DIR . '/inc/customizer.php';
require RESQ_CLEAN_PRO_DIR . '/inc/account.php';
