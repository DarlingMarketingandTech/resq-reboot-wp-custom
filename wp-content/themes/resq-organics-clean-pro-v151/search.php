<?php get_header(); ?>
<section class="page-hero page-hero--compact">
    <p class="eyebrow"><?php esc_html_e('Search', 'resq-clean-pro'); ?></p>
    <h1><?php printf(esc_html__('Search results for: %s', 'resq-clean-pro'), esc_html(get_search_query())); ?></h1>
    <?php get_search_form(); ?>
</section>
<section class="section-wrap content-list">
    <?php if (have_posts()) : ?>
        <div class="post-grid">
            <?php while (have_posts()) : the_post(); get_template_part('template-parts/content'); endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <p><?php esc_html_e('No results yet. Try searching for CBD, Manuka Honey, hot spots, shampoo, or sensitive skin.', 'resq-clean-pro'); ?></p>
    <?php endif; ?>
</section>
<?php get_footer(); ?>
