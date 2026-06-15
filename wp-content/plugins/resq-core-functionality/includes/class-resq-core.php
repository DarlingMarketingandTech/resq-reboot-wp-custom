<?php
if (!defined('ABSPATH')) {
    exit;
}

final class ResQ_Core_Functionality {
    private static $instance = null;

    private $select_fields = [];
    private $textarea_fields = [];
    private $text_fields = [];
    private $checkbox_fields = [];
    private $product_selector_fields = [];
    private $variation_text_fields = [];
    private $variation_checkbox_fields = [];

    public static function instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }


    public static function activate() {
        $instance = self::instance();
        $instance->register_taxonomies();
        $instance->seed_default_terms();
        flush_rewrite_rules();
    }

    public static function deactivate() {
        flush_rewrite_rules();
    }

    private function seed_default_terms() {
        $term_groups = [
            'resq_audience' => ['For Pets', 'Dogs', 'Cats', 'Horses', 'For People', 'Skin Care', 'Hair Care', "Men's Grooming", 'Baby Care', 'Human CBD', 'Pet CBD'],
            'resq_concern' => ['Hot Spots & Itchy Skin', 'Dry Paws & Nose', 'Coat & Grooming', 'Calm Support', 'Diabetic-Friendly Treats', 'Dry Skin', 'Sensitive Skin', 'Aging Skin', 'Dry Scalp', 'Baby Skin Care', 'Sleep', 'Relief', 'Recovery'],
            'resq_routine' => ['Hot Spot Rescue Kit', 'Coat Care Duo', 'Canine Calm Kit', "Women's Skincare Routine", "Men's Daily Grooming Kit", 'Baby Gentle Skin Kit', 'Hair Care Duo', 'CBD Relief Routine'],
        ];
        foreach ($term_groups as $taxonomy => $terms) {
            if (!taxonomy_exists($taxonomy)) {
                continue;
            }
            foreach ($terms as $term) {
                if (!term_exists($term, $taxonomy)) {
                    wp_insert_term($term, $taxonomy);
                }
            }
        }
    }

    private function __construct() {
        $this->define_fields();

        add_action('init', [$this, 'load_textdomain']);
        add_action('init', [$this, 'register_taxonomies']);
        add_action('before_woocommerce_init', [$this, 'declare_hpos_compatibility']);
        add_action('admin_notices', [$this, 'woocommerce_missing_notice']);
        add_action('admin_enqueue_scripts', [$this, 'admin_assets']);
        add_action('wp_enqueue_scripts', [$this, 'frontend_assets']);

        add_filter('woocommerce_product_data_tabs', [$this, 'add_product_data_tab']);
        add_action('woocommerce_product_data_panels', [$this, 'render_product_data_panel']);
        add_action('woocommerce_process_product_meta', [$this, 'save_product_meta']);
        add_action('woocommerce_product_after_variable_attributes', [$this, 'render_variation_fields'], 10, 3);
        add_action('woocommerce_save_product_variation', [$this, 'save_variation_fields'], 10, 2);
        add_filter('woocommerce_available_variation', [$this, 'add_variation_data'], 10, 3);

        add_filter('manage_edit-product_columns', [$this, 'add_product_columns']);
        add_action('manage_product_posts_custom_column', [$this, 'render_product_columns'], 10, 2);

        add_action('admin_menu', [$this, 'register_admin_page']);

        add_shortcode('resq_product_badges', [$this, 'shortcode_product_badges']);
        add_shortcode('resq_benefits', [$this, 'shortcode_benefits']);
        add_shortcode('resq_fbt', [$this, 'shortcode_fbt']);
        add_shortcode('resq_compliance_note', [$this, 'shortcode_compliance_note']);
        add_shortcode('resq_variation_story', [$this, 'shortcode_variation_story']);

        add_action('woocommerce_before_add_to_cart_button', [$this, 'fallback_variation_story'], 18);
        add_action('woocommerce_after_single_product_summary', [$this, 'fallback_fbt_section'], 13);
        add_action('woocommerce_after_single_product_summary', [$this, 'fallback_compliance_note'], 17);
        add_action('wp_footer', [$this, 'fallback_age_gate_markup']);
        add_action('woocommerce_review_order_before_submit', [$this, 'checkout_compliance_notice'], 8);
    }

    public function load_textdomain() {
        load_plugin_textdomain('resq-core', false, dirname(plugin_basename(RESQ_CORE_FILE)) . '/languages');
    }

    public function declare_hpos_compatibility() {
        if (class_exists('Automattic\\WooCommerce\\Utilities\\FeaturesUtil')) {
            Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', RESQ_CORE_FILE, true);
        }
    }

    private function define_fields() {
        $this->select_fields = [
            '_resq_audience' => [
                'label' => __('Primary audience', 'resq-core'),
                'description' => __('Main shopper doorway for theme badges, product cards, and collection logic.', 'resq-core'),
                'options' => [
                    '' => __('Select audience', 'resq-core'),
                    'For Pets' => __('For Pets', 'resq-core'),
                    'Dogs' => __('Dogs', 'resq-core'),
                    'Cats' => __('Cats', 'resq-core'),
                    'Horses' => __('Horses', 'resq-core'),
                    'For People' => __('For People', 'resq-core'),
                    'Skin Care' => __('Skin Care', 'resq-core'),
                    'Hair Care' => __('Hair Care', 'resq-core'),
                    'Men\'s Grooming' => __('Men\'s Grooming', 'resq-core'),
                    'Baby Care' => __('Baby Care', 'resq-core'),
                    'Human CBD' => __('Human CBD', 'resq-core'),
                    'Pet CBD' => __('Pet CBD', 'resq-core'),
                ],
            ],
            '_resq_product_role' => [
                'label' => __('Product role', 'resq-core'),
                'description' => __('How this product functions in merchandising.', 'resq-core'),
                'options' => [
                    '' => __('Select role', 'resq-core'),
                    'Hero Product' => __('Hero Product', 'resq-core'),
                    'Routine Step' => __('Routine Step', 'resq-core'),
                    'Replenishment' => __('Replenishment', 'resq-core'),
                    'Bundle Anchor' => __('Bundle Anchor', 'resq-core'),
                    'Cross-Sell' => __('Cross-Sell', 'resq-core'),
                    'Education Anchor' => __('Education Anchor', 'resq-core'),
                    'Seasonal Offer' => __('Seasonal Offer', 'resq-core'),
                ],
            ],
            '_resq_pdp_template' => [
                'label' => __('Preferred PDP template', 'resq-core'),
                'description' => __('Used by the theme for future layout decisions.', 'resq-core'),
                'options' => [
                    '' => __('Default', 'resq-core'),
                    'human-skincare' => __('Human skincare', 'resq-core'),
                    'men-grooming' => __('Men\'s grooming', 'resq-core'),
                    'baby-care' => __('Baby care', 'resq-core'),
                    'hair-care' => __('Hair care', 'resq-core'),
                    'pet-topical' => __('Pet topical', 'resq-core'),
                    'pet-grooming' => __('Pet grooming', 'resq-core'),
                    'human-cbd' => __('Human CBD', 'resq-core'),
                    'pet-cbd' => __('Pet CBD', 'resq-core'),
                    'treats' => __('Treats', 'resq-core'),
                    'horse-care' => __('Horse care', 'resq-core'),
                    'bundle' => __('Bundle / kit', 'resq-core'),
                ],
            ],
            '_resq_claim_risk' => [
                'label' => __('Claim review risk', 'resq-core'),
                'description' => __('Internal risk cue for regulated or sensitive product language.', 'resq-core'),
                'options' => [
                    '' => __('Not reviewed', 'resq-core'),
                    'low' => __('Low', 'resq-core'),
                    'medium' => __('Medium', 'resq-core'),
                    'high' => __('High', 'resq-core'),
                ],
            ],
        ];

        $this->textarea_fields = [
            '_resq_badges' => [
                'label' => __('Product badges', 'resq-core'),
                'placeholder' => "Best Seller\nManuka Honey\nSensitive Skin",
                'description' => __('One badge per line. The theme shows the first few on cards and product pages.', 'resq-core'),
            ],
            '_resq_benefit_bullets' => [
                'label' => __('Benefit bullets', 'resq-core'),
                'placeholder' => "Supports dry skin routines\nGentle enough for daily care\nIngredient-forward formula",
                'description' => __('One buyer-facing benefit per line. Keep regulated claims conservative.', 'resq-core'),
            ],
            '_resq_ingredient_highlights' => [
                'label' => __('Ingredient highlights', 'resq-core'),
                'placeholder' => __('Manuka Honey, Organic Aloe, hemp-derived CBD, botanical oils...', 'resq-core'),
                'description' => __('Theme panel: Ingredient Intelligence.', 'resq-core'),
            ],
            '_resq_usage_instructions' => [
                'label' => __('Usage instructions', 'resq-core'),
                'placeholder' => __('Apply to clean skin. Use as part of a simple daily routine...', 'resq-core'),
                'description' => __('Theme panel: How to Use.', 'resq-core'),
            ],
            '_resq_disclaimer_text' => [
                'label' => __('Disclaimer / compliance note', 'resq-core'),
                'placeholder' => __('Statements have not been evaluated by the FDA. Products are not intended to diagnose, treat, cure, or prevent disease.', 'resq-core'),
                'description' => __('Shown on CBD, medium-risk, and high-risk products when populated.', 'resq-core'),
            ],
            '_resq_pet_caution_text' => [
                'label' => __('Pet caution note', 'resq-core'),
                'placeholder' => __('For animal use only. Consult your veterinarian if your pet is pregnant, nursing, taking medication, or has a medical condition.', 'resq-core'),
                'description' => __('Optional pet-specific safety note.', 'resq-core'),
            ],
            '_resq_size_ladder_labels' => [
                'label' => __('Size ladder labels', 'resq-core'),
                'placeholder' => "Trial size\nDaily routine\nBest value",
                'description' => __('Optional labels for variation/size storytelling.', 'resq-core'),
            ],
        ];

        $this->text_fields = [
            '_resq_related_learn_url' => [
                'label' => __('Related Learn URL', 'resq-core'),
                'placeholder' => '/learn/manuka-honey-skincare/',
                'description' => __('Links product pages to a guide or ingredient article.', 'resq-core'),
                'type' => 'url',
            ],
            '_resq_unit_size' => [
                'label' => __('Display unit / size', 'resq-core'),
                'placeholder' => '2 oz, 4 fl oz, 30 gummies',
                'description' => __('Optional size note for cards, bundles, and price helpers.', 'resq-core'),
                'type' => 'text',
            ],
            '_resq_unit_metric_value' => [
                'label' => __('Metric value', 'resq-core'),
                'placeholder' => '2',
                'description' => __('Numeric helper for price-per-unit logic, e.g. 2 for 2 oz.', 'resq-core'),
                'type' => 'number',
            ],
            '_resq_unit_metric_label' => [
                'label' => __('Metric label', 'resq-core'),
                'placeholder' => 'oz, fl oz, count, mg CBD',
                'description' => __('Unit label for price helpers.', 'resq-core'),
                'type' => 'text',
            ],
            '_resq_cbd_mg_total' => [
                'label' => __('Total CBD mg', 'resq-core'),
                'placeholder' => '1000',
                'description' => __('Optional CBD strength helper for oils, gummies, and rubs.', 'resq-core'),
                'type' => 'number',
            ],
        ];

        $this->checkbox_fields = [
            '_resq_cbd_flag' => [
                'label' => __('CBD product', 'resq-core'),
                'description' => __('Marks this product for CBD-specific notices, menus, and age-gate behavior.', 'resq-core'),
            ],
            '_resq_requires_age_gate' => [
                'label' => __('Requires age gate', 'resq-core'),
                'description' => __('Shows the CBD age confirmation surface in supported themes.', 'resq-core'),
            ],
            '_resq_subscription_fit' => [
                'label' => __('Subscription candidate', 'resq-core'),
                'description' => __('Internal cue for Subscribe & Save merchandising.', 'resq-core'),
            ],
            '_resq_bundle_fit' => [
                'label' => __('Bundle candidate', 'resq-core'),
                'description' => __('Internal cue for kits, duos, and routine offers.', 'resq-core'),
            ],
            '_resq_best_value_flag' => [
                'label' => __('Best value flag', 'resq-core'),
                'description' => __('Optional badge cue for larger sizes or multipacks.', 'resq-core'),
            ],
        ];

        $this->product_selector_fields = [
            '_resq_frequently_bought_together' => [
                'label' => __('Frequently Bought Together', 'resq-core'),
                'description' => __('Choose companion products for Amazon-style routine merchandising.', 'resq-core'),
            ],
            '_resq_similar_products' => [
                'label' => __('Similar / alternate products', 'resq-core'),
                'description' => __('Curated alternatives beyond WooCommerce upsells.', 'resq-core'),
            ],
            '_resq_bundle_components' => [
                'label' => __('Bundle components', 'resq-core'),
                'description' => __('Products that belong inside this bundle or kit.', 'resq-core'),
            ],
        ];

        $this->variation_text_fields = [
            '_resq_variation_size_label' => [
                'label' => __('Size label', 'resq-core'),
                'description' => __('Example: Trial Size, Daily Routine, Best Value, Stronger Support.', 'resq-core'),
                'placeholder' => __('Best Value', 'resq-core'),
                'type' => 'text',
                'wrapper_class' => 'form-row form-row-first',
            ],
            '_resq_variation_value_badge' => [
                'label' => __('Value badge', 'resq-core'),
                'description' => __('Short badge shown when this variation is selected.', 'resq-core'),
                'placeholder' => __('Most Popular', 'resq-core'),
                'type' => 'text',
                'wrapper_class' => 'form-row form-row-last',
            ],
            '_resq_variation_short_note' => [
                'label' => __('Variation note', 'resq-core'),
                'description' => __('Buyer-facing helper copy for this size, strength, flavor, or count.', 'resq-core'),
                'placeholder' => __('Good first size for daily use.', 'resq-core'),
                'type' => 'text',
                'wrapper_class' => 'form-row form-row-full',
            ],
            '_resq_variation_supply_duration' => [
                'label' => __('Supply duration', 'resq-core'),
                'description' => __('Example: 30-day supply, 60-day supply, 12 washes.', 'resq-core'),
                'placeholder' => __('30-day supply', 'resq-core'),
                'type' => 'text',
                'wrapper_class' => 'form-row form-row-first',
            ],
            '_resq_variation_price_per_unit_label' => [
                'label' => __('Price-per-unit label', 'resq-core'),
                'description' => __('Optional display helper such as $8.75/oz or $0.05/mg CBD. Keep as text to avoid rounding surprises.', 'resq-core'),
                'placeholder' => __('$8.75/oz', 'resq-core'),
                'type' => 'text',
                'wrapper_class' => 'form-row form-row-last',
            ],
            '_resq_variation_unit_size' => [
                'label' => __('Variation unit size', 'resq-core'),
                'description' => __('Example: 2 oz, 4 fl oz, 30 gummies, 1000mg.', 'resq-core'),
                'placeholder' => __('4 oz', 'resq-core'),
                'type' => 'text',
                'wrapper_class' => 'form-row form-row-first',
            ],
            '_resq_variation_cbd_mg_total' => [
                'label' => __('Total CBD mg', 'resq-core'),
                'description' => __('Total CBD milligrams for this variation.', 'resq-core'),
                'placeholder' => __('1000', 'resq-core'),
                'type' => 'number',
                'wrapper_class' => 'form-row form-row-last',
            ],
            '_resq_variation_cbd_mg_per_serving' => [
                'label' => __('CBD mg per serving', 'resq-core'),
                'description' => __('Optional per-serving CBD strength.', 'resq-core'),
                'placeholder' => __('25', 'resq-core'),
                'type' => 'number',
                'wrapper_class' => 'form-row form-row-first',
            ],
            '_resq_variation_serving_count' => [
                'label' => __('Serving count', 'resq-core'),
                'description' => __('Optional number of servings, gummies, or uses.', 'resq-core'),
                'placeholder' => __('30', 'resq-core'),
                'type' => 'number',
                'wrapper_class' => 'form-row form-row-last',
            ],
        ];

        $this->variation_checkbox_fields = [
            '_resq_variation_best_value_flag' => [
                'label' => __('Best value variation', 'resq-core'),
                'description' => __('Marks this variation as the value anchor for size ladders.', 'resq-core'),
            ],
            '_resq_variation_recommended_flag' => [
                'label' => __('Recommended variation', 'resq-core'),
                'description' => __('Marks this variation as the suggested default choice in theme displays.', 'resq-core'),
            ],
        ];
    }

    public function woocommerce_missing_notice() {
        if (current_user_can('activate_plugins') && !class_exists('WooCommerce')) {
            echo '<div class="notice notice-warning"><p><strong>ResQ Core Functionality</strong> is designed for WooCommerce. Install and activate WooCommerce before editing ResQ product fields.</p></div>';
        }
    }

    public function register_taxonomies() {
        $common_args = [
            'public' => true,
            'show_ui' => true,
            'show_admin_column' => true,
            'show_in_rest' => true,
            'hierarchical' => true,
            'rewrite' => false,
        ];

        register_taxonomy('resq_audience', ['product'], array_merge($common_args, [
            'labels' => [
                'name' => __('ResQ Audiences', 'resq-core'),
                'singular_name' => __('ResQ Audience', 'resq-core'),
                'menu_name' => __('ResQ Audiences', 'resq-core'),
                'all_items' => __('All audiences', 'resq-core'),
                'edit_item' => __('Edit audience', 'resq-core'),
                'add_new_item' => __('Add new audience', 'resq-core'),
            ],
            'rewrite' => ['slug' => 'audience'],
        ]));

        register_taxonomy('resq_concern', ['product'], array_merge($common_args, [
            'labels' => [
                'name' => __('ResQ Concerns', 'resq-core'),
                'singular_name' => __('ResQ Concern', 'resq-core'),
                'menu_name' => __('ResQ Concerns', 'resq-core'),
                'all_items' => __('All concerns', 'resq-core'),
                'edit_item' => __('Edit concern', 'resq-core'),
                'add_new_item' => __('Add new concern', 'resq-core'),
            ],
            'rewrite' => ['slug' => 'concern'],
        ]));

        register_taxonomy('resq_routine', ['product'], array_merge($common_args, [
            'labels' => [
                'name' => __('ResQ Routines', 'resq-core'),
                'singular_name' => __('ResQ Routine', 'resq-core'),
                'menu_name' => __('ResQ Routines', 'resq-core'),
                'all_items' => __('All routines', 'resq-core'),
                'edit_item' => __('Edit routine', 'resq-core'),
                'add_new_item' => __('Add new routine', 'resq-core'),
            ],
            'rewrite' => ['slug' => 'routine'],
        ]));
    }

    public function admin_assets($hook) {
        $screen = get_current_screen();
        if (!$screen || !in_array($screen->id, ['product', 'edit-product', 'woocommerce_page_resq-core'], true)) {
            return;
        }
        wp_enqueue_style('resq-core-admin', RESQ_CORE_URL . 'assets/css/admin.css', [], RESQ_CORE_VERSION);
        wp_enqueue_script('resq-core-admin', RESQ_CORE_URL . 'assets/js/admin.js', ['jquery'], RESQ_CORE_VERSION, true);
    }

    public function frontend_assets() {
        wp_enqueue_style('resq-core-frontend', RESQ_CORE_URL . 'assets/css/frontend.css', [], RESQ_CORE_VERSION);
        wp_enqueue_script('resq-core-frontend', RESQ_CORE_URL . 'assets/js/frontend.js', [], RESQ_CORE_VERSION, true);
    }

    public function add_product_data_tab($tabs) {
        $tabs['resq_core'] = [
            'label' => __('ResQ Core', 'resq-core'),
            'target' => 'resq_core_product_data',
            'class' => [],
            'priority' => 65,
        ];
        return $tabs;
    }

    public function render_product_data_panel() {
        global $post;
        if (!$post) {
            return;
        }
        echo '<div id="resq_core_product_data" class="panel woocommerce_options_panel resq-core-panel hidden">';
        echo '<div class="resq-core-intro"><h2>' . esc_html__('ResQ merchandising fields', 'resq-core') . '</h2><p>' . esc_html__('These fields feed the custom ResQ theme, product cards, collection pages, compliance surfaces, and future bundle logic.', 'resq-core') . '</p></div>';

        echo '<div class="options_group resq-core-grid">';
        foreach ($this->select_fields as $id => $field) {
            woocommerce_wp_select([
                'id' => $id,
                'label' => $field['label'],
                'description' => $field['description'],
                'desc_tip' => true,
                'options' => $field['options'],
            ]);
        }
        echo '</div>';

        echo '<div class="options_group resq-core-checkboxes">';
        foreach ($this->checkbox_fields as $id => $field) {
            woocommerce_wp_checkbox([
                'id' => $id,
                'label' => $field['label'],
                'description' => $field['description'],
            ]);
        }
        echo '</div>';

        echo '<div class="options_group resq-core-grid">';
        foreach ($this->text_fields as $id => $field) {
            woocommerce_wp_text_input([
                'id' => $id,
                'label' => $field['label'],
                'placeholder' => $field['placeholder'],
                'description' => $field['description'],
                'desc_tip' => true,
                'type' => $field['type'],
                'custom_attributes' => $field['type'] === 'number' ? ['step' => 'any', 'min' => '0'] : [],
            ]);
        }
        echo '</div>';

        echo '<div class="options_group resq-core-wide-fields">';
        foreach ($this->textarea_fields as $id => $field) {
            woocommerce_wp_textarea_input([
                'id' => $id,
                'label' => $field['label'],
                'placeholder' => $field['placeholder'],
                'description' => $field['description'],
                'desc_tip' => true,
                'rows' => 5,
            ]);
        }
        echo '</div>';

        echo '<div class="options_group resq-core-product-selectors">';
        foreach ($this->product_selector_fields as $id => $field) {
            $this->render_product_selector($post->ID, $id, $field);
        }
        echo '</div>';

        wp_nonce_field('resq_core_save_product_meta', 'resq_core_nonce');
        echo '</div>';
    }

    private function render_product_selector($post_id, $id, $field) {
        $ids = $this->get_product_id_list($post_id, $id);
        echo '<p class="form-field resq-core-product-search">';
        echo '<label for="' . esc_attr($id) . '">' . esc_html($field['label']) . '</label>';
        echo '<select class="wc-product-search" multiple="multiple" style="width: 50%;" id="' . esc_attr($id) . '" name="' . esc_attr($id) . '[]" data-placeholder="' . esc_attr__('Search for products...', 'resq-core') . '" data-action="woocommerce_json_search_products_and_variations">';
        foreach ($ids as $product_id) {
            $product = wc_get_product($product_id);
            if (!$product) {
                continue;
            }
            echo '<option value="' . esc_attr($product_id) . '" selected="selected">' . esc_html(wp_strip_all_tags($product->get_formatted_name())) . '</option>';
        }
        echo '</select>';
        echo wc_help_tip($field['description']);
        echo '</p>';
    }

    public function save_product_meta($post_id) {
        if (!isset($_POST['resq_core_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['resq_core_nonce'])), 'resq_core_save_product_meta')) {
            return;
        }
        if (!current_user_can('edit_product', $post_id)) {
            return;
        }

        foreach ($this->select_fields as $id => $field) {
            $value = isset($_POST[$id]) ? sanitize_text_field(wp_unslash($_POST[$id])) : '';
            $allowed = array_keys($field['options']);
            if (!in_array($value, $allowed, true)) {
                $value = '';
            }
            $this->save_meta_value($post_id, $id, $value);
        }

        foreach ($this->checkbox_fields as $id => $field) {
            $value = isset($_POST[$id]) ? 'yes' : 'no';
            $this->save_meta_value($post_id, $id, $value);
        }

        foreach ($this->text_fields as $id => $field) {
            $value = isset($_POST[$id]) ? wp_unslash($_POST[$id]) : '';
            $value = $field['type'] === 'url' ? esc_url_raw($value) : sanitize_text_field($value);
            $this->save_meta_value($post_id, $id, $value);
        }

        foreach ($this->textarea_fields as $id => $field) {
            $value = isset($_POST[$id]) ? sanitize_textarea_field(wp_unslash($_POST[$id])) : '';
            $this->save_meta_value($post_id, $id, $value);
        }

        foreach ($this->product_selector_fields as $id => $field) {
            $values = isset($_POST[$id]) ? (array) wp_unslash($_POST[$id]) : [];
            $values = array_values(array_unique(array_filter(array_map('absint', $values))));
            $values = array_diff($values, [$post_id]);
            $this->save_meta_value($post_id, $id, implode(',', $values));
        }
    }

    private function save_meta_value($post_id, $key, $value) {
        if ($value === '' || $value === [] || $value === null) {
            delete_post_meta($post_id, $key);
            return;
        }
        update_post_meta($post_id, $key, $value);
    }

    public function render_variation_fields($loop, $variation_data, $variation) {
        if (!$variation || empty($variation->ID)) {
            return;
        }
        $variation_id = absint($variation->ID);
        echo '<div class="resq-core-variation-fields"><p class="form-row form-row-full"><strong>' . esc_html__('ResQ variation merchandising', 'resq-core') . '</strong><span class="description"> ' . esc_html__('Optional helper fields for size ladders, CBD strengths, supply duration, and best-value messaging.', 'resq-core') . '</span></p>';
        foreach ($this->variation_text_fields as $key => $field) {
            $value = get_post_meta($variation_id, $key, true);
            $custom_attributes = [];
            if ($field['type'] === 'number') {
                $custom_attributes = ['step' => 'any', 'min' => '0'];
            }
            woocommerce_wp_text_input([
                'id' => $key . '_' . $variation_id,
                'name' => $key . '[' . $variation_id . ']',
                'value' => $value,
                'label' => $field['label'],
                'placeholder' => $field['placeholder'],
                'description' => $field['description'],
                'desc_tip' => true,
                'type' => $field['type'],
                'wrapper_class' => $field['wrapper_class'],
                'custom_attributes' => $custom_attributes,
            ]);
        }
        foreach ($this->variation_checkbox_fields as $key => $field) {
            $value = get_post_meta($variation_id, $key, true);
            woocommerce_wp_checkbox([
                'id' => $key . '_' . $variation_id,
                'name' => $key . '[' . $variation_id . ']',
                'value' => $value,
                'label' => $field['label'],
                'description' => $field['description'],
                'wrapper_class' => 'form-row form-row-first',
            ]);
        }
        echo '</div>';
    }

    public function save_variation_fields($variation_id, $loop) {
        if (!current_user_can('edit_product', $variation_id)) {
            return;
        }
        foreach ($this->variation_text_fields as $key => $field) {
            $raw = isset($_POST[$key][$variation_id]) ? wp_unslash($_POST[$key][$variation_id]) : '';
            $value = $field['type'] === 'number' ? $this->sanitize_decimalish($raw) : sanitize_text_field($raw);
            $this->save_meta_value($variation_id, $key, $value);
        }
        foreach ($this->variation_checkbox_fields as $key => $field) {
            $value = isset($_POST[$key][$variation_id]) ? 'yes' : 'no';
            $this->save_meta_value($variation_id, $key, $value);
        }
    }

    private function sanitize_decimalish($value) {
        $value = is_scalar($value) ? (string) $value : '';
        $value = preg_replace('/[^0-9\.]/', '', $value);
        if ($value === '') {
            return '';
        }
        return wc_format_decimal($value);
    }

    public function add_variation_data($data, $product, $variation) {
        if (!$variation || !is_a($variation, 'WC_Product_Variation')) {
            return $data;
        }
        $data['resq'] = $this->get_variation_story($variation->get_id());
        return $data;
    }

    private function get_variation_story($variation_id) {
        $story = [];
        foreach ($this->variation_text_fields as $key => $field) {
            $value = get_post_meta($variation_id, $key, true);
            if ($value !== '' && $value !== null) {
                $story[$key] = $value;
            }
        }
        foreach ($this->variation_checkbox_fields as $key => $field) {
            $story[$key] = get_post_meta($variation_id, $key, true) === 'yes' ? 'yes' : 'no';
        }
        return $story;
    }

    public function shortcode_variation_story($atts) {
        $product_id = $this->get_current_product_id($atts);
        return $this->render_variation_story_shell($product_id);
    }

    public function fallback_variation_story() {
        if (function_exists('resq_clean_pro_variation_story')) {
            return;
        }
        global $product;
        if (!$product) {
            return;
        }
        echo $this->render_variation_story_shell($product->get_id());
    }

    private function render_variation_story_shell($product_id) {
        if (!class_exists('WooCommerce')) {
            return '';
        }
        $product = wc_get_product($product_id);
        if (!$product || !$product->is_type('variable')) {
            return '';
        }
        return '<section class="resq-core-variation-story" data-resq-variation-story hidden>' .
            '<p class="resq-core-eyebrow" data-resq-variation-badge></p>' .
            '<h3 data-resq-variation-label></h3>' .
            '<p data-resq-variation-note></p>' .
            '<ul data-resq-variation-facts></ul>' .
        '</section>';
    }

    public function add_product_columns($columns) {
        $new = [];
        foreach ($columns as $key => $label) {
            $new[$key] = $label;
            if ($key === 'name') {
                $new['resq_audience_meta'] = __('ResQ audience', 'resq-core');
                $new['resq_claim_risk'] = __('Claim risk', 'resq-core');
            }
        }
        return $new;
    }

    public function render_product_columns($column, $post_id) {
        if ($column === 'resq_audience_meta') {
            $audience = $this->get_meta($post_id, '_resq_audience', '');
            echo $audience ? esc_html($audience) : '&mdash;';
        }
        if ($column === 'resq_claim_risk') {
            $risk = $this->get_meta($post_id, '_resq_claim_risk', '');
            echo $risk ? '<span class="resq-risk resq-risk-' . esc_attr($risk) . '">' . esc_html(ucfirst($risk)) . '</span>' : '&mdash;';
        }
    }

    public function register_admin_page() {
        if (!class_exists('WooCommerce')) {
            return;
        }
        add_submenu_page(
            'woocommerce',
            __('ResQ Core', 'resq-core'),
            __('ResQ Core', 'resq-core'),
            'manage_woocommerce',
            'resq-core',
            [$this, 'render_admin_page']
        );
    }

    public function render_admin_page() {
        echo '<div class="wrap resq-core-admin-page">';
        echo '<h1>' . esc_html__('ResQ Core Functionality', 'resq-core') . '</h1>';
        echo '<p>' . esc_html__('This plugin adds the editable product metadata used by the ResQ Organics Clean Pro theme and future custom WooCommerce merchandising logic.', 'resq-core') . '</p>';
        echo '<div class="resq-core-cards">';
        $cards = [
            [__('Product editor fields', 'resq-core'), __('Audience, role, PDP template, badges, benefits, ingredient story, usage, compliance, CBD flags, and helper values.', 'resq-core')],
            [__('Amazon-style merchandising', 'resq-core'), __('Frequently Bought Together, similar products, and bundle component selectors are available on every product.', 'resq-core')],
            [__('Store architecture taxonomies', 'resq-core'), __('Use ResQ Audiences, ResQ Concerns, and ResQ Routines to power guided collections without duplicating products.', 'resq-core')],
            [__('Theme-ready shortcodes', 'resq-core'), __('Use [resq_product_badges], [resq_benefits], [resq_fbt], and [resq_compliance_note] where helpful.', 'resq-core')],
        ];
        foreach ($cards as $card) {
            echo '<article><h2>' . esc_html($card[0]) . '</h2><p>' . esc_html($card[1]) . '</p></article>';
        }
        echo '</div>';
        echo '<h2>' . esc_html__('Meta keys used by the theme', 'resq-core') . '</h2>';
        echo '<code>_resq_audience</code> <code>_resq_product_role</code> <code>_resq_badges</code> <code>_resq_benefit_bullets</code> <code>_resq_ingredient_highlights</code> <code>_resq_usage_instructions</code> <code>_resq_frequently_bought_together</code> <code>_resq_disclaimer_text</code> <code>_resq_claim_risk</code> <code>_resq_requires_age_gate</code> <code>_resq_cbd_flag</code> <code>_resq_variation_size_label</code> <code>_resq_variation_best_value_flag</code> <code>_resq_variation_supply_duration</code> <code>_resq_variation_cbd_mg_total</code>';
        echo '</div>';
    }

    public function get_meta($product_id, $key, $default = '') {
        $value = get_post_meta($product_id, $key, true);
        return ($value !== '' && $value !== null) ? $value : $default;
    }

    public function get_meta_lines($product_id, $key, $fallback = []) {
        $raw = $this->get_meta($product_id, $key, '');
        if (!$raw) {
            return $fallback;
        }
        if (is_array($raw)) {
            return array_values(array_filter(array_map('trim', $raw)));
        }
        $lines = preg_split('/\r\n|\r|\n|\|/', (string) $raw);
        return array_values(array_filter(array_map('trim', $lines)));
    }

    public function get_product_id_list($product_id, $key) {
        $raw = $this->get_meta($product_id, $key, '');
        if (is_array($raw)) {
            return array_values(array_filter(array_map('absint', $raw)));
        }
        return array_values(array_filter(array_map('absint', preg_split('/,|\|/', (string) $raw))));
    }

    public function is_cbd_product($product_id) {
        $cbd_flag = strtolower((string) $this->get_meta($product_id, '_resq_cbd_flag', ''));
        $gate_flag = strtolower((string) $this->get_meta($product_id, '_resq_requires_age_gate', ''));
        if (in_array($cbd_flag, ['yes', '1', 'true'], true) || in_array($gate_flag, ['yes', '1', 'true'], true)) {
            return true;
        }
        $audience = strtolower((string) $this->get_meta($product_id, '_resq_audience', ''));
        if (strpos($audience, 'cbd') !== false) {
            return true;
        }
        $terms = get_the_terms($product_id, 'product_cat');
        if (!$terms || is_wp_error($terms)) {
            return false;
        }
        foreach ($terms as $term) {
            $haystack = strtolower($term->slug . ' ' . $term->name);
            if (strpos($haystack, 'cbd') !== false || strpos($haystack, 'hemp') !== false) {
                return true;
            }
        }
        return false;
    }

    private function get_current_product_id($atts = []) {
        if (!empty($atts['product_id'])) {
            return absint($atts['product_id']);
        }
        global $product;
        if ($product && is_a($product, 'WC_Product')) {
            return $product->get_id();
        }
        return get_the_ID();
    }

    public function shortcode_product_badges($atts) {
        $atts = shortcode_atts(['product_id' => 0, 'limit' => 4], $atts, 'resq_product_badges');
        $product_id = $this->get_current_product_id($atts);
        $badges = $this->get_badges($product_id, absint($atts['limit']));
        if (!$badges) {
            return '';
        }
        $html = '<div class="resq-core-badges">';
        foreach ($badges as $badge) {
            $html .= '<span>' . esc_html($badge) . '</span>';
        }
        return $html . '</div>';
    }

    private function get_badges($product_id, $limit = 4) {
        $badges = $this->get_meta_lines($product_id, '_resq_badges', []);
        if ($this->is_cbd_product($product_id)) {
            $badges[] = 'CBD';
        }
        if ($this->get_meta($product_id, '_resq_subscription_fit', '') === 'yes') {
            $badges[] = 'Subscribe & Save';
        }
        if ($this->get_meta($product_id, '_resq_bundle_fit', '') === 'yes') {
            $badges[] = 'Bundle Eligible';
        }
        if ($this->get_meta($product_id, '_resq_best_value_flag', '') === 'yes') {
            $badges[] = 'Best Value';
        }
        $audience = $this->get_meta($product_id, '_resq_audience', '');
        if ($audience) {
            $badges[] = $audience;
        }
        $badges = array_values(array_unique(array_filter($badges)));
        return array_slice($badges, 0, max(1, $limit));
    }

    public function shortcode_benefits($atts) {
        $atts = shortcode_atts(['product_id' => 0, 'limit' => 5], $atts, 'resq_benefits');
        $product_id = $this->get_current_product_id($atts);
        $benefits = array_slice($this->get_meta_lines($product_id, '_resq_benefit_bullets', []), 0, absint($atts['limit']));
        if (!$benefits) {
            return '';
        }
        $html = '<ul class="resq-core-benefits">';
        foreach ($benefits as $benefit) {
            $html .= '<li>' . esc_html($benefit) . '</li>';
        }
        return $html . '</ul>';
    }

    public function shortcode_fbt($atts) {
        $atts = shortcode_atts(['product_id' => 0, 'title' => __('Frequently Bought Together', 'resq-core')], $atts, 'resq_fbt');
        $product_id = $this->get_current_product_id($atts);
        return $this->render_fbt_html($product_id, $atts['title']);
    }

    private function render_fbt_html($product_id, $title = '') {
        if (!class_exists('WooCommerce')) {
            return '';
        }
        $ids = $this->get_product_id_list($product_id, '_resq_frequently_bought_together');
        if (!$ids) {
            return '';
        }
        $html = '<section class="resq-core-fbt"><p class="resq-core-eyebrow">' . esc_html__('Routine builder', 'resq-core') . '</p>';
        $html .= '<h2>' . esc_html($title ?: __('Frequently Bought Together', 'resq-core')) . '</h2><div class="resq-core-fbt-grid">';
        foreach (array_slice($ids, 0, 4) as $id) {
            $product = wc_get_product($id);
            if (!$product) {
                continue;
            }
            $html .= '<a class="resq-core-mini-product" href="' . esc_url(get_permalink($id)) . '">';
            $html .= $product->get_image('woocommerce_thumbnail');
            $html .= '<span>' . esc_html($product->get_name()) . '</span>';
            $html .= '<strong>' . wp_kses_post($product->get_price_html()) . '</strong>';
            $html .= '</a>';
        }
        return $html . '</div></section>';
    }

    public function shortcode_compliance_note($atts) {
        $atts = shortcode_atts(['product_id' => 0], $atts, 'resq_compliance_note');
        $product_id = $this->get_current_product_id($atts);
        return $this->render_compliance_html($product_id);
    }

    private function render_compliance_html($product_id) {
        $custom = $this->get_meta($product_id, '_resq_disclaimer_text', '');
        $risk = strtolower((string) $this->get_meta($product_id, '_resq_claim_risk', ''));
        $pet = $this->get_meta($product_id, '_resq_pet_caution_text', '');
        $is_cbd = $this->is_cbd_product($product_id);
        if (!$custom && !$pet && !$is_cbd && !in_array($risk, ['medium', 'high'], true)) {
            return '';
        }
        $copy = $custom ?: __('Statements on this page should be reviewed for compliance. CBD products and wellness products are not intended to diagnose, treat, cure, or prevent disease.', 'resq-core');
        $html = '<section class="resq-core-compliance"><p class="resq-core-eyebrow">' . esc_html__('Important note', 'resq-core') . '</p><p>' . esc_html($copy) . '</p>';
        if ($pet) {
            $html .= '<p>' . esc_html($pet) . '</p>';
        }
        return $html . '</section>';
    }

    public function fallback_fbt_section() {
        if (function_exists('resq_clean_pro_fbt_section')) {
            return;
        }
        global $product;
        if (!$product) {
            return;
        }
        echo $this->render_fbt_html($product->get_id());
    }

    public function fallback_compliance_note() {
        if (function_exists('resq_clean_pro_compliance_note')) {
            return;
        }
        global $product;
        if (!$product) {
            return;
        }
        echo $this->render_compliance_html($product->get_id());
    }

    public function fallback_age_gate_markup() {
        if (function_exists('resq_clean_pro_age_gate_markup') || !class_exists('WooCommerce')) {
            return;
        }
        $needs_gate = false;
        if (is_product()) {
            $needs_gate = $this->is_cbd_product(get_the_ID());
        }
        if (!$needs_gate) {
            return;
        }
        echo '<div class="resq-core-age-gate" data-resq-core-age-gate hidden><div class="resq-core-age-gate-panel" role="dialog" aria-modal="true" aria-labelledby="resq-core-age-title"><p class="resq-core-eyebrow">CBD Wellness</p><h2 id="resq-core-age-title">Please confirm your age</h2><p>This product may include hemp-derived CBD. Confirm that you meet the age requirement for your location before continuing.</p><div class="resq-core-age-actions"><button type="button" class="button" data-resq-core-age-accept>I confirm</button><a class="button" href="' . esc_url(home_url('/')) . '">Leave page</a></div></div></div>';
    }

    public function checkout_compliance_notice() {
        if (!class_exists('WooCommerce') || !WC()->cart) {
            return;
        }
        $has_sensitive = false;
        foreach (WC()->cart->get_cart() as $cart_item) {
            if (empty($cart_item['product_id'])) {
                continue;
            }
            $product_id = absint($cart_item['product_id']);
            $risk = strtolower((string) $this->get_meta($product_id, '_resq_claim_risk', ''));
            if ($this->is_cbd_product($product_id) || in_array($risk, ['medium', 'high'], true)) {
                $has_sensitive = true;
                break;
            }
        }
        if (!$has_sensitive) {
            return;
        }
        echo '<div class="resq-core-checkout-note"><strong>' . esc_html__('Important product note:', 'resq-core') . '</strong> ' . esc_html__('Please review product usage directions and disclaimers before completing your order. Wellness products are not intended to diagnose, treat, cure, or prevent disease.', 'resq-core') . '</div>';
    }
}
