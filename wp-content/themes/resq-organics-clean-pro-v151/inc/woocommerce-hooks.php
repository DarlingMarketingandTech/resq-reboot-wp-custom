<?php
if (!defined('ABSPATH')) { exit; }

if (!class_exists('WooCommerce')) { return; }

remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);
remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);

add_filter('woocommerce_show_page_title', '__return_false');
add_filter('loop_shop_columns', function() { return 3; });

add_action('woocommerce_before_shop_loop', 'resq_clean_pro_collection_intro', 4);
function resq_clean_pro_collection_intro() {
    if (!(is_shop() || is_product_category() || is_product_tag())) { return; }
    $title = woocommerce_page_title(false);
    $copy = '';
    $eyebrow = __('Guided shopping', 'resq-clean-pro');
    if (is_product_category() || is_product_tag()) {
        $term = get_queried_object();
        $copy = $term && !empty($term->description) ? wp_strip_all_tags($term->description) : '';
        $eyebrow = __('ResQ collection', 'resq-clean-pro');
    } else {
        $copy = __('Browse canonical WooCommerce products through clean cards, badges, benefits, and routine-oriented merchandising.', 'resq-clean-pro');
    }
    echo '<section class="collection-intro">';
    printf('<p class="eyebrow">%s</p>', esc_html($eyebrow));
    printf('<h1>%s</h1>', esc_html($title));
    if ($copy) { printf('<p>%s</p>', esc_html($copy)); }
    echo '<div class="collection-intro__chips"><span>Shop by product</span><span>Shop by concern</span><span>Bundle eligible</span><span>Learn nearby</span></div>';
    echo '</section>';
}

add_action('woocommerce_before_shop_loop_item_title', 'resq_clean_pro_loop_badges', 8);
function resq_clean_pro_loop_badges() {
    resq_clean_pro_badge_markup(get_the_ID(), 3);
}

add_action('woocommerce_after_shop_loop_item_title', 'resq_clean_pro_loop_rating_inline', 4);
function resq_clean_pro_loop_rating_inline() {
    global $product;
    if (!$product) { return; }
    $rating = $product->get_average_rating();
    $count = $product->get_rating_count();
    if (!$rating || !$count) { return; }
    printf('<div class="resq-rating"><span>%.1f</span><em>%s</em></div>', esc_html($rating), esc_html(sprintf(_n('%s review', '%s reviews', $count, 'resq-clean-pro'), number_format_i18n($count))));
}

add_action('woocommerce_after_shop_loop_item_title', 'resq_clean_pro_loop_benefits', 12);
function resq_clean_pro_loop_benefits() {
    $fallback = [];
    if (resq_clean_pro_is_cbd_product(get_the_ID())) {
        $fallback = [__('Goal-based wellness support', 'resq-clean-pro'), __('Education-first CBD shopping', 'resq-clean-pro')];
    }
    $benefits = resq_clean_pro_meta_lines(get_the_ID(), '_resq_benefit_bullets', $fallback);
    $benefits = array_slice($benefits, 0, 2);
    if (!$benefits) { return; }
    echo '<ul class="resq-loop-benefits">';
    foreach ($benefits as $item) { printf('<li>%s</li>', esc_html($item)); }
    echo '</ul>';
}

add_action('woocommerce_single_product_summary', 'resq_clean_pro_single_audience_band', 4);
function resq_clean_pro_single_audience_band() {
    global $product;
    if (!$product) { return; }
    $audience = resq_clean_pro_meta($product->get_id(), '_resq_audience', '');
    $role = resq_clean_pro_meta($product->get_id(), '_resq_product_role', '');
    echo '<div class="resq-pdp-kicker">';
    resq_clean_pro_badge_markup($product->get_id(), 4);
    if ($audience || $role) {
        printf('<p>%s%s%s</p>', esc_html($audience), ($audience && $role ? ' / ' : ''), esc_html($role));
    }
    echo '</div>';
}

add_action('woocommerce_single_product_summary', 'resq_clean_pro_single_benefits', 21);
function resq_clean_pro_single_benefits() {
    global $product;
    if (!$product) { return; }
    $fallback = [
        __('Clean daily care with a therapeutic positioning.', 'resq-clean-pro'),
        __('Designed to fit into a simple routine.', 'resq-clean-pro'),
        __('Ingredient-forward product storytelling ready for ResQ Core fields.', 'resq-clean-pro'),
    ];
    $benefits = array_slice(resq_clean_pro_meta_lines($product->get_id(), '_resq_benefit_bullets', $fallback), 0, 5);
    echo '<div class="resq-pdp-benefits"><p class="eyebrow">' . esc_html__('Core Benefits', 'resq-clean-pro') . '</p><ul>';
    foreach ($benefits as $item) { printf('<li>%s</li>', esc_html($item)); }
    echo '</ul></div>';
}

add_action('woocommerce_after_single_product_summary', 'resq_clean_pro_product_panels', 8);
function resq_clean_pro_product_panels() {
    global $product;
    if (!$product) { return; }
    $id = $product->get_id();
    $ingredients = resq_clean_pro_meta($id, '_resq_ingredient_highlights', __('Add ingredient highlights in the future ResQ Core plugin. This panel is ready for Manuka Honey, Organic Aloe, CBD, CBN, botanicals, and formula notes.', 'resq-clean-pro'));
    $usage = resq_clean_pro_meta($id, '_resq_usage_instructions', __('Add usage instructions in the future ResQ Core plugin. Keep pet, baby, CBD, and sensitive skin guidance clear and conservative.', 'resq-clean-pro'));
    $learn_url = resq_clean_pro_meta($id, '_resq_related_learn_url', home_url('/learn/'));
    echo '<section class="resq-product-panels">';
    printf('<article><p class="eyebrow">%s</p><h2>%s</h2><p>%s</p></article>', esc_html__('Ingredient Intelligence', 'resq-clean-pro'), esc_html__('What makes it work', 'resq-clean-pro'), esc_html($ingredients));
    printf('<article><p class="eyebrow">%s</p><h2>%s</h2><p>%s</p></article>', esc_html__('How to Use', 'resq-clean-pro'), esc_html__('Simple daily ritual', 'resq-clean-pro'), esc_html($usage));
    printf('<article><p class="eyebrow">%s</p><h2>%s</h2><p>%s</p><a class="text-link" href="%s">%s</a></article>', esc_html__('Learn nearby', 'resq-clean-pro'), esc_html__('Education supports conversion', 'resq-clean-pro'), esc_html__('Connect this product to a guide, ingredient page, or use-case article.', 'resq-clean-pro'), esc_url($learn_url), esc_html__('Open related guide', 'resq-clean-pro'));
    echo '</section>';
}

add_action('woocommerce_after_single_product_summary', 'resq_clean_pro_fbt_section', 12);
function resq_clean_pro_fbt_section() {
    global $product;
    if (!$product) { return; }
    $ids = resq_clean_pro_meta($product->get_id(), '_resq_frequently_bought_together', '');
    if (!$ids) {
        echo '<section class="resq-fbt resq-fbt--placeholder"><p class="eyebrow">' . esc_html__('Frequently Bought Together', 'resq-clean-pro') . '</p><h2>' . esc_html__('Ready for routine merchandising', 'resq-clean-pro') . '</h2><p>' . esc_html__('The future ResQ Core plugin will let you choose companion products from the WooCommerce product editor.', 'resq-clean-pro') . '</p></section>';
        return;
    }
    $ids = array_filter(array_map('absint', preg_split('/,|\|/', $ids)));
    if (!$ids) { return; }
    echo '<section class="resq-fbt"><p class="eyebrow">' . esc_html__('Frequently Bought Together', 'resq-clean-pro') . '</p><h2>' . esc_html__('Build a better routine', 'resq-clean-pro') . '</h2><div class="resq-fbt-grid">';
    foreach (array_slice($ids, 0, 4) as $id) {
        $p = wc_get_product($id);
        if (!$p) { continue; }
        echo '<a class="resq-mini-product" href="' . esc_url(get_permalink($id)) . '">';
        echo $p->get_image('woocommerce_thumbnail');
        echo '<span>' . esc_html($p->get_name()) . '</span>';
        echo '<strong>' . wp_kses_post($p->get_price_html()) . '</strong>';
        echo '</a>';
    }
    echo '</div></section>';
}

add_action('woocommerce_after_single_product_summary', 'resq_clean_pro_compliance_note', 16);
function resq_clean_pro_compliance_note() {
    global $product;
    if (!$product) { return; }
    $id = $product->get_id();
    $custom = resq_clean_pro_meta($id, '_resq_disclaimer_text', '');
    $risk = strtolower(resq_clean_pro_meta($id, '_resq_claim_risk', ''));
    $is_cbd = resq_clean_pro_is_cbd_product($id);
    if (!$custom && !$is_cbd && !in_array($risk, ['medium', 'high'], true)) { return; }
    $copy = $custom ?: __('Statements on this page should be reviewed for compliance. CBD products and wellness products are not intended to diagnose, treat, cure, or prevent disease.', 'resq-clean-pro');
    printf('<section class="resq-compliance-note"><p class="eyebrow">%s</p><p>%s</p></section>', esc_html__('Important note', 'resq-clean-pro'), esc_html($copy));
}
