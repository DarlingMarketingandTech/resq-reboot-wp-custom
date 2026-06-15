<?php
/**
 * Template Name: ResQ Learn Hub
 * Description: Education hub for pet guides, people guides, CBD education, and ingredient library.
 */
get_header();
while (have_posts()) : the_post();
?>
<section class="page-hero learn-hub-hero">
    <p class="eyebrow"><?php esc_html_e('Learn Center', 'resq-clean-pro'); ?></p>
    <h1><?php the_title(); ?></h1>
    <p><?php echo esc_html(has_excerpt() ? get_the_excerpt() : __('Ingredient education, CBD guidance, pet skin support, and routine-building guides for ResQ shoppers.', 'resq-clean-pro')); ?></p>
</section>
<section class="section-wrap learn-hub-grid">
    <div class="learn-column"><h2><?php esc_html_e('Pet Guides', 'resq-clean-pro'); ?></h2><?php resq_clean_pro_article_card('Dog Hot Spots', 'Topical support, grooming routines, and safe language for itchy skin.', home_url('/learn/dog-hot-spots/'), 'Pet'); ?><?php resq_clean_pro_article_card('Pet CBD Basics', 'Help shoppers understand format, strength, and calm support.', home_url('/learn/pet-cbd-guide/'), 'CBD'); ?></div>
    <div class="learn-column"><h2><?php esc_html_e('People Guides', 'resq-clean-pro'); ?></h2><?php resq_clean_pro_article_card('Manuka Honey Skincare', 'Ingredient story for sensitive, dry, and routine-based skin care.', home_url('/learn/manuka-honey-skincare/'), 'Ingredient'); ?><?php resq_clean_pro_article_card('Hair & Scalp Care', 'Connect shampoo and conditioner to scalp and hair-care routines.', home_url('/learn/hair-scalp-care/'), 'People'); ?></div>
    <div class="learn-column"><h2><?php esc_html_e('CBD Education', 'resq-clean-pro'); ?></h2><?php resq_clean_pro_article_card('CBD Oil vs Gummies', 'Guide format selection without overclaiming.', home_url('/learn/cbd-oil-vs-gummies/'), 'CBD'); ?><?php resq_clean_pro_article_card('CBD Strength Guide', 'A clear path for strengths, servings, and buyer confidence.', home_url('/learn/cbd-strength-guide/'), 'CBD'); ?></div>
    <div class="learn-column"><h2><?php esc_html_e('Ingredient Library', 'resq-clean-pro'); ?></h2><?php resq_clean_pro_article_card('Manuka Honey', 'Explain why this ingredient anchors ResQ positioning.', home_url('/ingredients/manuka-honey/'), 'Ingredient'); ?><?php resq_clean_pro_article_card('CBD, CBN, THCv', 'Create separate ingredient pages for regulated wellness education.', home_url('/ingredients/cbd/'), 'Ingredient'); ?></div>
</section>
<section class="section-wrap entry-content"><?php the_content(); ?></section>
<?php endwhile; get_footer(); ?>
