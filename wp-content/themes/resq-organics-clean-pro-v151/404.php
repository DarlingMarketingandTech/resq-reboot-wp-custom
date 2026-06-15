<?php get_header(); ?>
<section class="page-hero page-hero--compact">
    <p class="eyebrow"><?php esc_html_e('Lost trail', 'resq-clean-pro'); ?></p>
    <h1><?php esc_html_e('This page wandered off.', 'resq-clean-pro'); ?></h1>
    <p><?php esc_html_e('Try one of the main shopping paths below.', 'resq-clean-pro'); ?></p>
    <div class="hero__actions">
        <a class="button button-primary" href="<?php echo esc_url(home_url('/for-pets/')); ?>"><?php esc_html_e('For Pets', 'resq-clean-pro'); ?></a>
        <a class="button button-ghost" href="<?php echo esc_url(home_url('/for-people/')); ?>"><?php esc_html_e('For People', 'resq-clean-pro'); ?></a>
        <a class="button button-ghost" href="<?php echo esc_url(home_url('/cbd/')); ?>"><?php esc_html_e('CBD', 'resq-clean-pro'); ?></a>
    </div>
</section>
<?php get_footer(); ?>
