<?php get_header(); ?>
<section class="hero hero-premium hero-split">
    <div class="hero__content">
        <p class="eyebrow"><?php esc_html_e('People care. Pet care. CBD, clearly separated.', 'resq-clean-pro'); ?></p>
        <h1><?php esc_html_e('Clean therapeutic care, organized around how customers actually shop.', 'resq-clean-pro'); ?></h1>
        <p><?php esc_html_e('Guide shoppers by pet, person, CBD goal, concern, and routine without duplicating inventory or turning the store into a maze.', 'resq-clean-pro'); ?></p>
        <div class="hero__actions">
            <a class="button button-primary" href="<?php echo esc_url(home_url('/for-pets/')); ?>"><?php esc_html_e('Shop for pets', 'resq-clean-pro'); ?></a>
            <a class="button button-ghost" href="<?php echo esc_url(home_url('/for-people/')); ?>"><?php esc_html_e('Shop for people', 'resq-clean-pro'); ?></a>
        </div>
    </div>
    <div class="hero-merch-card" aria-label="Store architecture highlights">
        <div><span>01</span><strong><?php esc_html_e('Separate mega menus', 'resq-clean-pro'); ?></strong><p><?php esc_html_e('For Pets, For People, CBD, Bundles, Learn.', 'resq-clean-pro'); ?></p></div>
        <div><span>02</span><strong><?php esc_html_e('Amazon-style merchandising', 'resq-clean-pro'); ?></strong><p><?php esc_html_e('Similar products, routine kits, and frequently bought together sections.', 'resq-clean-pro'); ?></p></div>
        <div><span>03</span><strong><?php esc_html_e('Education-first trust', 'resq-clean-pro'); ?></strong><p><?php esc_html_e('Guides, ingredient stories, COA slots, and safe compliance notes.', 'resq-clean-pro'); ?></p></div>
    </div>
</section>

<section class="section-wrap pathway-section">
    <?php resq_clean_pro_section_header('Start here', 'Choose the shopping path that matches intent', 'The same canonical WooCommerce product can appear across multiple paths, while the inventory stays clean.'); ?>
    <div class="pathway-grid pathway-grid--five">
        <?php
        resq_clean_pro_feature_card('For Pets', 'Skin, coat, calm, treats, and horse care without mixing pet shoppers into human skincare.', home_url('/for-pets/'), 'Pet care');
        resq_clean_pro_feature_card('For People', 'Skin care, hair care, baby care, and grooming without CBD cluttering the basics.', home_url('/for-people/'), 'People care');
        resq_clean_pro_feature_card('CBD', 'Human and pet CBD get their own education, age gate, lab result, and goal-based shopping path.', home_url('/cbd/'), 'CBD wellness');
        resq_clean_pro_feature_card('Bundles', 'Kits, duos, multipacks, and Subscribe & Save offers for higher AOV.', home_url('/bundles/'), 'Savings');
        resq_clean_pro_feature_card('Learn', 'Ingredient guides and problem-solution content that supports search and conversion.', home_url('/learn/'), 'Education');
        ?>
    </div>
</section>

<section class="section-wrap concern-shop">
    <?php resq_clean_pro_section_header('Shop by concern', 'Help the customer name the problem first', 'Concern-based landing pages should connect education, product cards, bundles, and safe claim language.'); ?>
    <div class="concern-grid">
        <?php
        $concerns = [
            ['Dog Hot Spots', '/collections/hot-spots-itchy-skin/'],
            ['Dry Paws & Nose', '/collections/dry-paws-nose/'],
            ['Sensitive Skin', '/collections/sensitive-skin/'],
            ['Dry Scalp', '/collections/dry-scalp/'],
            ['Calm Support', '/collections/pet-calm-support/'],
            ['Sleep Support', '/collections/cbd-sleep/'],
            ['Baby Skin Care', '/collections/baby-skin-care/'],
            ['Best Value Routines', '/collections/best-value/'],
        ];
        foreach ($concerns as $concern) {
            printf('<a href="%s">%s</a>', esc_url(home_url($concern[1])), esc_html($concern[0]));
        }
        ?>
    </div>
</section>

<?php if (class_exists('WooCommerce')) : ?>
<section class="section-wrap featured-products">
    <?php resq_clean_pro_section_header('Featured care', 'Product cards built for benefits, badges, and routines', 'These cards are ready to consume future ResQ Core fields like badges, benefit bullets, audience, and product role.'); ?>
    <?php echo do_shortcode('[products limit="4" columns="4" orderby="date" order="DESC" visibility="visible"]'); ?>
</section>
<?php endif; ?>

<section class="section-wrap routine-band">
    <div class="routine-band__copy">
        <p class="eyebrow"><?php esc_html_e('Bundles and routines', 'resq-clean-pro'); ?></p>
        <h2><?php esc_html_e('A better way to raise average order value without shouting discounts.', 'resq-clean-pro'); ?></h2>
        <p><?php esc_html_e('The theme includes visual slots for routine kits, duos, multipacks, Subscribe & Save messaging, and frequently bought together cards. The plugin will control the product relationships later.', 'resq-clean-pro'); ?></p>
        <a class="button button-primary" href="<?php echo esc_url(home_url('/bundles/')); ?>"><?php esc_html_e('Explore bundles', 'resq-clean-pro'); ?></a>
    </div>
    <div class="routine-grid">
        <article><span>Pet</span><h3><?php esc_html_e('Hot Spot Rescue Kit', 'resq-clean-pro'); ?></h3><p><?php esc_html_e('Skin treatment plus grooming support.', 'resq-clean-pro'); ?></p></article>
        <article><span>People</span><h3><?php esc_html_e('Sensitive Skin Routine', 'resq-clean-pro'); ?></h3><p><?php esc_html_e('Wash, moisturizer, and serum path.', 'resq-clean-pro'); ?></p></article>
        <article><span>CBD</span><h3><?php esc_html_e('Relief Routine', 'resq-clean-pro'); ?></h3><p><?php esc_html_e('Goal-based CBD offer with disclaimer space.', 'resq-clean-pro'); ?></p></article>
    </div>
</section>

<section class="section-wrap cbd-trust-panel">
    <div>
        <p class="eyebrow"><?php esc_html_e('CBD deserves its own room', 'resq-clean-pro'); ?></p>
        <h2><?php esc_html_e('Separate CBD navigation keeps education, compliance, and buyer confidence clean.', 'resq-clean-pro'); ?></h2>
    </div>
    <div class="trust-pill-grid">
        <span><?php esc_html_e('Age-gate ready', 'resq-clean-pro'); ?></span>
        <span><?php esc_html_e('COA placeholder', 'resq-clean-pro'); ?></span>
        <span><?php esc_html_e('Human vs pet separation', 'resq-clean-pro'); ?></span>
        <span><?php esc_html_e('Safe claim zones', 'resq-clean-pro'); ?></span>
    </div>
</section>

<section class="section-wrap learn-preview">
    <?php resq_clean_pro_section_header('Learn Center', 'A store that teaches before it sells', 'SEO guides should feed product discovery and routine recommendations.'); ?>
    <div class="learn-grid">
        <?php
        resq_clean_pro_article_card('Dog Hot Spots and Itchy Skin', 'Guide pet shoppers from symptom awareness into topical care and grooming kits.', home_url('/learn/dog-hot-spots/'), 'Pet guide');
        resq_clean_pro_article_card('Manuka Honey Skincare', 'Explain ingredient value for people, pets, and sensitive skin routines.', home_url('/learn/manuka-honey-skincare/'), 'Ingredient');
        resq_clean_pro_article_card('CBD Strength Guide', 'Help CBD shoppers choose format, strength, and goal path with compliant language.', home_url('/learn/cbd-strength-guide/'), 'CBD');
        ?>
    </div>
</section>
<?php get_footer(); ?>
