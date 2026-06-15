<article <?php post_class('post-card'); ?>>
    <a href="<?php the_permalink(); ?>" class="post-card__media">
        <?php if (has_post_thumbnail()) { the_post_thumbnail('medium_large'); } ?>
    </a>
    <div class="post-card__body">
        <span><?php echo esc_html(get_the_date()); ?></span>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <p><?php echo esc_html(resq_clean_pro_excerpt(22)); ?></p>
        <a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e('Read more', 'resq-clean-pro'); ?></a>
    </div>
</article>
