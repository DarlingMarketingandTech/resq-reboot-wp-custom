<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * ResQ CSV Import / Export bridge.
 *
 * Makes the ResQ Core product and variation meta fields first-class WooCommerce CSV columns.
 * WooCommerce can already import/export arbitrary Meta: columns, but this bridge makes the
 * mapping screen predictable and ensures values are sanitized consistently during import.
 */
final class ResQ_Core_Import_Export_Bridge {
    private static $instance = null;

    private $fields = [];

    public static function instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->define_fields();

        add_filter('woocommerce_product_export_column_names', [$this, 'add_export_columns']);
        add_filter('woocommerce_product_export_product_default_columns', [$this, 'add_export_columns']);
        add_filter('woocommerce_csv_product_import_mapping_options', [$this, 'add_import_mapping_options']);
        add_filter('woocommerce_csv_product_import_mapping_default_columns', [$this, 'add_import_mapping_defaults']);
        add_filter('woocommerce_product_importer_parsed_data', [$this, 'normalize_parsed_import_data'], 10, 2);
        add_filter('woocommerce_product_import_pre_insert_product_object', [$this, 'apply_imported_meta_to_product'], 10, 2);
        add_action('admin_menu', [$this, 'register_admin_page'], 20);

        foreach ($this->fields as $meta_key => $field) {
            add_filter('woocommerce_product_export_product_column_' . $field['column_id'], [$this, 'export_column_value'], 10, 2);
        }
    }

    private function define_fields() {
        $this->fields = [
            '_resq_audience' => ['label' => 'Primary audience', 'type' => 'select'],
            '_resq_product_role' => ['label' => 'Product role', 'type' => 'select'],
            '_resq_pdp_template' => ['label' => 'Preferred PDP template', 'type' => 'select'],
            '_resq_claim_risk' => ['label' => 'Claim review risk', 'type' => 'select'],
            '_resq_cbd_flag' => ['label' => 'CBD product', 'type' => 'checkbox'],
            '_resq_requires_age_gate' => ['label' => 'Requires age gate', 'type' => 'checkbox'],
            '_resq_subscription_fit' => ['label' => 'Subscription candidate', 'type' => 'checkbox'],
            '_resq_bundle_fit' => ['label' => 'Bundle candidate', 'type' => 'checkbox'],
            '_resq_best_value_flag' => ['label' => 'Best value flag', 'type' => 'checkbox'],
            '_resq_related_learn_url' => ['label' => 'Related Learn URL', 'type' => 'url'],
            '_resq_unit_size' => ['label' => 'Display unit / size', 'type' => 'text'],
            '_resq_unit_metric_value' => ['label' => 'Metric value', 'type' => 'number'],
            '_resq_unit_metric_label' => ['label' => 'Metric label', 'type' => 'text'],
            '_resq_cbd_mg_total' => ['label' => 'Total CBD mg', 'type' => 'number'],
            '_resq_badges' => ['label' => 'Product badges', 'type' => 'textarea'],
            '_resq_benefit_bullets' => ['label' => 'Benefit bullets', 'type' => 'textarea'],
            '_resq_ingredient_highlights' => ['label' => 'Ingredient highlights', 'type' => 'textarea'],
            '_resq_usage_instructions' => ['label' => 'Usage instructions', 'type' => 'textarea'],
            '_resq_disclaimer_text' => ['label' => 'Disclaimer / compliance note', 'type' => 'textarea'],
            '_resq_pet_caution_text' => ['label' => 'Pet caution note', 'type' => 'textarea'],
            '_resq_size_ladder_labels' => ['label' => 'Size ladder labels', 'type' => 'textarea'],
            '_resq_frequently_bought_together' => ['label' => 'Frequently Bought Together IDs', 'type' => 'id_list'],
            '_resq_similar_products' => ['label' => 'Similar / alternate product IDs', 'type' => 'id_list'],
            '_resq_bundle_components' => ['label' => 'Bundle component IDs', 'type' => 'id_list'],
            '_resq_variation_size_label' => ['label' => 'Variation size label', 'type' => 'text', 'variation' => true],
            '_resq_variation_value_badge' => ['label' => 'Variation value badge', 'type' => 'text', 'variation' => true],
            '_resq_variation_short_note' => ['label' => 'Variation note', 'type' => 'text', 'variation' => true],
            '_resq_variation_supply_duration' => ['label' => 'Variation supply duration', 'type' => 'text', 'variation' => true],
            '_resq_variation_price_per_unit_label' => ['label' => 'Variation price-per-unit label', 'type' => 'text', 'variation' => true],
            '_resq_variation_unit_size' => ['label' => 'Variation unit size', 'type' => 'text', 'variation' => true],
            '_resq_variation_cbd_mg_total' => ['label' => 'Variation total CBD mg', 'type' => 'number', 'variation' => true],
            '_resq_variation_cbd_mg_per_serving' => ['label' => 'Variation CBD mg per serving', 'type' => 'number', 'variation' => true],
            '_resq_variation_serving_count' => ['label' => 'Variation serving count', 'type' => 'number', 'variation' => true],
            '_resq_variation_best_value_flag' => ['label' => 'Best value variation', 'type' => 'checkbox', 'variation' => true],
            '_resq_variation_recommended_flag' => ['label' => 'Recommended variation', 'type' => 'checkbox', 'variation' => true],
        ];

        foreach ($this->fields as $meta_key => $field) {
            $this->fields[$meta_key]['column_id'] = $this->column_id_for_key($meta_key);
            $this->fields[$meta_key]['export_label'] = 'Meta: ' . $meta_key;
        }
    }

    private function column_id_for_key($meta_key) {
        return 'resq_meta_' . ltrim($meta_key, '_');
    }

    public function add_export_columns($columns) {
        foreach ($this->fields as $field) {
            if (!isset($columns[$field['column_id']])) {
                $columns[$field['column_id']] = $field['export_label'];
            }
        }
        return $columns;
    }

    public function export_column_value($value, $product) {
        if (!$product || !is_a($product, 'WC_Product')) {
            return $value;
        }

        $filter = current_filter();
        $prefix = 'woocommerce_product_export_product_column_';
        $column_id = strpos($filter, $prefix) === 0 ? substr($filter, strlen($prefix)) : '';
        $meta_key = $this->meta_key_for_column_id($column_id);
        if (!$meta_key) {
            return $value;
        }

        $meta_value = $product->get_meta($meta_key, true);
        if (is_array($meta_value)) {
            $meta_value = implode('|', array_filter(array_map('trim', $meta_value)));
        }
        return $meta_value;
    }

    private function meta_key_for_column_id($column_id) {
        foreach ($this->fields as $meta_key => $field) {
            if ($field['column_id'] === $column_id) {
                return $meta_key;
            }
        }
        return '';
    }

    public function add_import_mapping_options($options) {
        foreach ($this->fields as $meta_key => $field) {
            $options[$meta_key] = 'ResQ: ' . $field['label'];
        }
        return $options;
    }

    public function add_import_mapping_defaults($columns) {
        foreach ($this->fields as $meta_key => $field) {
            $aliases = [
                $meta_key,
                'meta:' . $meta_key,
                'Meta: ' . $meta_key,
                $field['export_label'],
                'ResQ: ' . $field['label'],
                $field['label'],
            ];
            foreach ($aliases as $alias) {
                $columns[$alias] = $meta_key;
            }
        }
        return $columns;
    }

    public function normalize_parsed_import_data($parsed_data, $importer) {
        foreach ($this->fields as $meta_key => $field) {
            if (!array_key_exists($meta_key, $parsed_data)) {
                continue;
            }
            $value = $this->sanitize_import_value($parsed_data[$meta_key], $field['type']);
            if ($value === '') {
                unset($parsed_data[$meta_key]);
                continue;
            }
            if (!isset($parsed_data['meta_data']) || !is_array($parsed_data['meta_data'])) {
                $parsed_data['meta_data'] = [];
            }
            $parsed_data['meta_data'][] = [
                'key' => $meta_key,
                'value' => $value,
            ];
            unset($parsed_data[$meta_key]);
        }
        return $parsed_data;
    }

    public function apply_imported_meta_to_product($product, $data) {
        if (!$product || !is_a($product, 'WC_Product')) {
            return $product;
        }

        foreach ($this->fields as $meta_key => $field) {
            $value = null;
            if (isset($data[$meta_key])) {
                $value = $data[$meta_key];
            } elseif (!empty($data['meta_data']) && is_array($data['meta_data'])) {
                foreach ($data['meta_data'] as $meta) {
                    if (!is_array($meta) || !isset($meta['key']) || $meta['key'] !== $meta_key) {
                        continue;
                    }
                    $value = isset($meta['value']) ? $meta['value'] : '';
                    break;
                }
            }

            if ($value === null) {
                continue;
            }

            $sanitized = $this->sanitize_import_value($value, $field['type']);
            if ($sanitized === '') {
                $product->delete_meta_data($meta_key);
            } else {
                $product->update_meta_data($meta_key, $sanitized);
            }
        }

        return $product;
    }

    private function sanitize_import_value($value, $type) {
        if (is_array($value)) {
            $value = implode('|', array_filter(array_map('trim', $value)));
        }
        $value = is_scalar($value) ? trim((string) $value) : '';
        if ($value === '') {
            return '';
        }

        switch ($type) {
            case 'checkbox':
                return in_array(strtolower($value), ['1', 'yes', 'true', 'y', 'on', 'checked'], true) ? 'yes' : 'no';
            case 'number':
                $value = preg_replace('/[^0-9\.]/', '', $value);
                return $value === '' ? '' : wc_format_decimal($value);
            case 'url':
                return esc_url_raw($value);
            case 'textarea':
                $value = str_replace(['\r\n', '\r'], "\n", $value);
                return sanitize_textarea_field($value);
            case 'id_list':
                $ids = preg_split('/,|\|/', $value);
                $ids = array_values(array_unique(array_filter(array_map('absint', $ids))));
                return implode(',', $ids);
            case 'select':
            case 'text':
            default:
                return sanitize_text_field($value);
        }
    }

    public function register_admin_page() {
        if (!class_exists('WooCommerce')) {
            return;
        }
        add_submenu_page(
            'woocommerce',
            __('ResQ Import / Export', 'resq-core'),
            __('ResQ Import / Export', 'resq-core'),
            'manage_woocommerce',
            'resq-core-import-export',
            [$this, 'render_admin_page']
        );
    }

    public function render_admin_page() {
        echo '<div class="wrap resq-core-admin-page resq-core-import-export-page">';
        echo '<h1>' . esc_html__('ResQ Import / Export Bridge', 'resq-core') . '</h1>';
        echo '<p>' . esc_html__('These columns are registered with the WooCommerce CSV importer/exporter so ResQ Core product fields and variation fields can move cleanly through CSV files.', 'resq-core') . '</p>';
        echo '<p><strong>' . esc_html__('Recommended import header format:', 'resq-core') . '</strong> <code>Meta: _resq_audience</code> <code>Meta: _resq_badges</code> <code>Meta: _resq_variation_size_label</code></p>';
        echo '<table class="widefat striped"><thead><tr><th>' . esc_html__('CSV header', 'resq-core') . '</th><th>' . esc_html__('Maps to meta key', 'resq-core') . '</th><th>' . esc_html__('Type', 'resq-core') . '</th></tr></thead><tbody>';
        foreach ($this->fields as $meta_key => $field) {
            echo '<tr><td><code>' . esc_html($field['export_label']) . '</code></td><td><code>' . esc_html($meta_key) . '</code></td><td>' . esc_html($field['type']) . '</td></tr>';
        }
        echo '</tbody></table>';
        echo '</div>';
    }
}

ResQ_Core_Import_Export_Bridge::instance();
