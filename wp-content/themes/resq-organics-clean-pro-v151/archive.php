<?php get_header(); ?>
<section class="page-hero page-hero--compact">
    <p class="eyebrow"><?php esc_html_e('Archive', 'resq-clean-pro'); ?></p>
    <h1><?php resq_clean_pro_page_title(); ?></h1>
    <?php the_archive_description('<p>', '</p>'); ?>
</section>
<section class="section-wrap content-list">
    <?php if (have_posts()) : ?>
        <div class="post-grid">
            <?php while (have_posts()) : the_post(); get_template_part('template-parts/content'); endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <p><?php esc_html_e('Nothing found yet.', 'resq-clean-pro'); ?></p>
    <?php endif; ?>
</section>
<?php get_footer(); ?>
