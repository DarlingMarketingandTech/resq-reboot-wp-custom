<?php
/**
 * Template Name: ResQ Bundles Landing
 * Description: Bundle and routine merchandising page.
 */
get_header();
while (have_posts()) : the_post();
?>
<section class="page-hero bundles-hero">
    <p class="eyebrow"><?php esc_html_e('Bundles and savings', 'resq-clean-pro'); ?></p>
    <h1><?php the_title(); ?></h1>
    <p><?php echo esc_html(has_excerpt() ? get_the_excerpt() : __('Routine kits, duos, multipacks, and Subscribe & Save offers designed to increase AOV while making shopping simpler.', 'resq-clean-pro')); ?></p>
</section>
<section class="section-wrap bundle-card-grid">
    <?php
    $bundles = [
        ['Pet Hot Spot Rescue Kit', 'Skin treatment plus grooming support for problem-solution shopping.', 'For Pets'],
        ['Pet Coat Care Duo', 'Shampoo and conditioner as a simple grooming routine.', 'For Pets'],
        ['Canine Calm Starter Kit', 'Pet CBD and treat/tincture path with compliance space.', 'Pet CBD'],
        ['Sensitive Skin Routine', 'Wash, moisturizer, and serum positioning for people.', 'For People'],
        ['Men\'s Daily Grooming Kit', 'Wash, shave, moisturizer, serum, and scrub path.', 'For People'],
        ['CBD Relief Routine', 'Goal-based CBD bundle with age gate and disclaimer zones.', 'CBD'],
    ];
    foreach ($bundles as $bundle) {
        echo '<article class="bundle-card"><span>' . esc_html($bundle[2]) . '</span><h2>' . esc_html($bundle[0]) . '</h2><p>' . esc_html($bundle[1]) . '</p><a class="text-link" href="#">' . esc_html__('Ready for plugin mapping', 'resq-clean-pro') . '</a></article>';
    }
    ?>
</section>
<section class="section-wrap entry-content"><?php the_content(); ?></section>
<?php endwhile; get_footer(); ?>
