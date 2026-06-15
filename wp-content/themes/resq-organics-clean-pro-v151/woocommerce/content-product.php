<?php
defined('ABSPATH') || exit;
global $product;
if (empty($product) || !$product->is_visible()) { return; }
?>
<li <?php wc_product_class('resq-product-card', $product); ?>>
    <a href="<?php the_permalink(); ?>" class="resq-product-card__media" aria-label="<?php echo esc_attr($product->get_name()); ?>">
        <?php resq_clean_pro_badge_markup($product->get_id(), 3); ?>
        <?php echo $product->get_image('woocommerce_thumbnail'); ?>
    </a>
    <div class="resq-product-card__body">
        <?php
        $audience = resq_clean_pro_meta($product->get_id(), '_resq_audience', '');
        if ($audience) { printf('<span class="resq-product-card__audience">%s</span>', esc_html($audience)); }
        ?>
        <h2 class="woocommerce-loop-product__title"><a href="<?php the_permalink(); ?>"><?php echo esc_html($product->get_name()); ?></a></h2>
        <?php do_action('woocommerce_after_shop_loop_item_title'); ?>
        <div class="resq-product-card__actions">
            <?php woocommerce_template_loop_add_to_cart(); ?>
            <a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e('Details', 'resq-clean-pro'); ?></a>
        </div>
    </div>
</li>
