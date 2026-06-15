<?php
/**
 * Template Name: ResQ CBD Landing
 * Description: CBD landing page with separate human and pet paths, goal-based navigation, and compliance surfaces.
 */
get_header();
while (have_posts()) : the_post();
?>
<section class="page-hero cbd-page-hero">
    <p class="eyebrow"><?php esc_html_e('CBD Wellness', 'resq-clean-pro'); ?></p>
    <h1><?php the_title(); ?></h1>
    <p><?php echo esc_html(has_excerpt() ? get_the_excerpt() : __('Human and pet CBD shopping separated by product type, wellness goal, education, and compliance needs.', 'resq-clean-pro')); ?></p>
    <div class="hero__actions">
        <a class="button button-primary" href="<?php echo esc_url(home_url('/product-category/cbd/human-cbd/')); ?>"><?php esc_html_e('Human CBD', 'resq-clean-pro'); ?></a>
        <a class="button button-ghost" href="<?php echo esc_url(home_url('/product-category/cbd/pet-cbd/')); ?>"><?php esc_html_e('Pet CBD', 'resq-clean-pro'); ?></a>
    </div>
</section>
<section class="section-wrap cbd-path-grid">
    <?php resq_clean_pro_feature_card('Human CBD', 'Oils, gummies, sleep gummies, relief rub, bath bombs, and softgels.', home_url('/product-category/cbd/human-cbd/'), 'People'); ?>
    <?php resq_clean_pro_feature_card('Pet CBD', 'Pet CBD oils, CBD dog treats, and pet calm bundles.', home_url('/product-category/cbd/pet-cbd/'), 'Pets'); ?>
    <?php resq_clean_pro_feature_card('Shop by Goal', 'Calm, sleep, relief, recovery, daily wellness, and pet calm support.', home_url('/collections/cbd-calm/'), 'Goals'); ?>
</section>
<section class="section-wrap resq-compliance-note resq-compliance-note--large">
    <p class="eyebrow"><?php esc_html_e('Compliance-ready surface', 'resq-clean-pro'); ?></p>
    <p><?php esc_html_e('Use this area for disclaimers, age-gate context, state restrictions, lab-result links, and safe education. Final CBD copy should be reviewed before launch.', 'resq-clean-pro'); ?></p>
</section>
<section class="section-wrap entry-content"><?php the_content(); ?></section>
<?php endwhile; get_footer(); ?>
