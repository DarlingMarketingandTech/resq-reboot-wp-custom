<?php get_header(); ?>
<?php while (have_posts()) : the_post(); ?>
<article <?php post_class('single-article section-wrap'); ?>>
    <header class="single-article__header">
        <p class="eyebrow"><?php esc_html_e('Learn', 'resq-clean-pro'); ?></p>
        <h1><?php the_title(); ?></h1>
        <p><?php echo esc_html(get_the_date()); ?></p>
    </header>
    <?php if (has_post_thumbnail()) : ?><div class="single-article__image"><?php the_post_thumbnail('large'); ?></div><?php endif; ?>
    <div class="entry-content"><?php the_content(); ?></div>
</article>
<?php endwhile; ?>
<?php get_footer(); ?>
