<?php
/**
 * Template Name: ResQ Collection Landing
 * Description: Reusable collection landing page for audience, concern, or routine pages.
 */
get_header();
while (have_posts()) : the_post();
?>
<section class="page-hero collection-template-hero">
    <p class="eyebrow"><?php esc_html_e('Guided collection', 'resq-clean-pro'); ?></p>
    <h1><?php the_title(); ?></h1>
    <?php if (has_excerpt()) : ?><p><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
    <div class="hero__actions">
        <a class="button button-primary" href="#collection-products"><?php esc_html_e('Shop products', 'resq-clean-pro'); ?></a>
        <a class="button button-ghost" href="<?php echo esc_url(home_url('/learn/')); ?>"><?php esc_html_e('Read guides', 'resq-clean-pro'); ?></a>
    </div>
</section>
<section class="section-wrap entry-content"><?php the_content(); ?></section>
<section id="collection-products" class="section-wrap collection-product-slot">
    <?php resq_clean_pro_section_header('Product slot', 'Add products with a WooCommerce block or shortcode', 'Use a product grid, category block, or ResQ Core-powered collection once the plugin is built.'); ?>
    <?php if (class_exists('WooCommerce')) { echo do_shortcode('[products limit="4" columns="4" visibility="visible"]'); } ?>
</section>
<section class="section-wrap learn-preview">
    <?php resq_clean_pro_section_header('Learn nearby', 'Support the collection with education', 'Add a related guide, ingredient story, or problem-solution article to reduce buyer hesitation.'); ?>
</section>
<?php endwhile; get_footer(); ?>
