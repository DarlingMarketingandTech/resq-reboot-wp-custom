<?php get_header(); ?>
<?php while (have_posts()) : the_post(); ?>
<article <?php post_class('standard-page'); ?>>
    <section class="page-hero page-hero--compact">
        <p class="eyebrow"><?php esc_html_e('ResQ Organics', 'resq-clean-pro'); ?></p>
        <h1><?php the_title(); ?></h1>
        <?php if (has_excerpt()) : ?><p><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
    </section>
    <div class="section-wrap entry-content"><?php the_content(); ?></div>
</article>
<?php endwhile; ?>
<?php get_footer(); ?>
