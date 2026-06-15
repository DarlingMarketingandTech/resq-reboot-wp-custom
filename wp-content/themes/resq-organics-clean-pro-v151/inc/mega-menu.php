<?php
if (!defined('ABSPATH')) { exit; }

function resq_clean_pro_nav_config() {
    $nav = [
        'pets' => [
            'label' => __('For Pets', 'resq-clean-pro'),
            'url' => home_url('/for-pets/'),
            'tagline' => __('Skin, coat, calm, treats, and horse care.', 'resq-clean-pro'),
            'columns' => [
                __('Shop by Product', 'resq-clean-pro') => [
                    ['Skin Treatments', '/product-category/for-pets/skin-treatments/'],
                    ['Shampoo & Conditioner', '/product-category/for-pets/shampoo-conditioner/'],
                    ['Pet CBD', '/product-category/for-pets/pet-cbd/'],
                    ['Treats', '/product-category/for-pets/treats/'],
                    ['Horse Care', '/product-category/for-pets/horse-care/'],
                ],
                __('Shop by Concern', 'resq-clean-pro') => [
                    ['Hot Spots & Itchy Skin', '/product-category/for-pets/hot-spots-itchy-skin/'],
                    ['Dry Paws & Nose', '/product-category/for-pets/dry-paws-nose/'],
                    ['Coat & Grooming', '/product-category/for-pets/coat-grooming/'],
                    ['Calm Support', '/product-category/for-pets/calm-support/'],
                    ['Diabetic-Friendly Treats', '/product-category/for-pets/diabetic-friendly-treats/'],
                ],
                __('Popular Kits', 'resq-clean-pro') => [
                    ['Hot Spot Rescue Kit', '/bundles/hot-spot-rescue-kit/'],
                    ['Coat Care Duo', '/bundles/pet-coat-care-duo/'],
                    ['Canine Calm Kit', '/bundles/canine-calm-starter-kit/'],
                    ['Horse Care Kit', '/bundles/horse-care-kit/'],
                ],
                __('Learn', 'resq-clean-pro') => [
                    ['Dog Hot Spot Guide', '/learn/dog-hot-spots/'],
                    ['Pet CBD Guide', '/learn/pet-cbd-guide/'],
                    ['Manuka Honey for Pets', '/learn/manuka-honey-for-pets/'],
                ],
            ],
        ],
        'people' => [
            'label' => __('For People', 'resq-clean-pro'),
            'url' => home_url('/for-people/'),
            'tagline' => __('Skin, hair, baby care, grooming, and wellness.', 'resq-clean-pro'),
            'columns' => [
                __('Skin Care', 'resq-clean-pro') => [
                    ['Skin Care', '/product-category/for-people/skin-care/'],
                    ['Moisturizers & Treatments', '/product-category/for-people/moisturizers-treatments/'],
                    ['Face & Body Wash', '/product-category/for-people/face-body-wash/'],
                    ['Serums', '/product-category/for-people/serums/'],
                    ['Scrubs', '/product-category/for-people/scrubs/'],
                    ['Baby Skin Care', '/product-category/for-people/baby-skin-care/'],
                ],
                __('Hair Care', 'resq-clean-pro') => [
                    ['Hair Care', '/product-category/for-people/hair-care/'],
                    ['Shampoo', '/product-category/for-people/shampoo/'],
                    ['Conditioner', '/product-category/for-people/conditioner/'],
                    ['Hair Care Duos', '/bundles/hair-care-duo/'],
                ],
                __('Men\'s Grooming', 'resq-clean-pro') => [
                    ['Men\'s Grooming', '/product-category/for-people/mens-grooming/'],
                    ['Men\'s Wash & Shave', '/product-category/for-people/mens-wash-shave/'],
                    ['Men\'s Moisturizer', '/product-category/for-people/mens-moisturizer/'],
                    ['Men\'s Serum', '/product-category/for-people/mens-serum/'],
                    ['Men\'s Scrub', '/product-category/for-people/mens-scrub/'],
                ],
                __('Shop by Concern', 'resq-clean-pro') => [
                    ['Dry Skin', '/product-category/for-people/dry-skin/'],
                    ['Sensitive Skin', '/product-category/for-people/sensitive-skin/'],
                    ['Aging Skin', '/product-category/for-people/aging-skin/'],
                    ['Dry Scalp', '/product-category/for-people/dry-scalp/'],
                    ['Baby Skin Care', '/product-category/for-people/baby-skin-care/'],
                ],
            ],
        ],
        'cbd' => [
            'label' => __('CBD', 'resq-clean-pro'),
            'url' => home_url('/cbd/'),
            'tagline' => __('Human and pet CBD with education-first shopping.', 'resq-clean-pro'),
            'columns' => [
                __('Human CBD', 'resq-clean-pro') => [
                    ['Human CBD', '/product-category/cbd/human-cbd/'],
                    ['CBD Oils', '/product-category/cbd/cbd-oils/'],
                    ['Gummies', '/product-category/cbd/gummies/'],
                    ['Sleep Gummies', '/product-category/cbd/sleep-gummies/'],
                    ['Relief Rub', '/product-category/cbd/relief-rub/'],
                    ['Bath Bombs', '/product-category/cbd/bath-bombs/'],
                    ['Softgels', '/product-category/cbd/softgels/'],
                ],
                __('Pet CBD', 'resq-clean-pro') => [
                    ['Pet CBD', '/product-category/cbd/pet-cbd/'],
                    ['Pet CBD Oils', '/product-category/cbd/pet-cbd-oils/'],
                    ['CBD Dog Treats', '/product-category/cbd/cbd-dog-treats/'],
                    ['Pet Calm Bundles', '/product-category/cbd/cbd-bundles/'],
                ],
                __('Shop by Goal', 'resq-clean-pro') => [
                    ['Calm', '/collections/cbd-calm/'],
                    ['Sleep', '/collections/cbd-sleep/'],
                    ['Relief', '/collections/cbd-relief/'],
                    ['Recovery', '/collections/cbd-recovery/'],
                    ['Daily Wellness', '/collections/cbd-daily-wellness/'],
                    ['Pet Calm Support', '/product-category/for-pets/calm-support/'],
                ],
                __('Learn Before Buying', 'resq-clean-pro') => [
                    ['CBD Guide', '/learn/cbd-guide/'],
                    ['CBD Strength Guide', '/learn/cbd-strength-guide/'],
                    ['CBD for Pets', '/learn/cbd-for-pets/'],
                    ['Lab Results / COAs', '/lab-results/'],
                ],
            ],
        ],
        'bundles' => [
            'label' => __('Bundles', 'resq-clean-pro'),
            'url' => home_url('/bundles/'),
            'tagline' => __('Kits, routines, duos, multipacks, and subscribe offers.', 'resq-clean-pro'),
            'columns' => [
                __('For Pets', 'resq-clean-pro') => [
                    ['Pet Bundles', '/product-category/bundles/pet-bundles/'],
                    ['Hot Spot Rescue Kit', '/bundles/hot-spot-rescue-kit/'],
                    ['Coat Care Duo', '/bundles/pet-coat-care-duo/'],
                    ['Canine Calm Kit', '/bundles/canine-calm-starter-kit/'],
                    ['Treat Multipacks', '/product-category/bundles/multipacks/'],
                ],
                __('For People', 'resq-clean-pro') => [
                    ['People Bundles', '/product-category/bundles/people-bundles/'],
                    ['Skincare Routine', '/bundles/skincare-routine/'],
                    ['Men\'s Grooming Kit', '/bundles/mens-daily-grooming-kit/'],
                    ['Baby Gentle Skin Kit', '/bundles/baby-gentle-skin-kit/'],
                    ['Hair Care Duo', '/bundles/hair-care-duo/'],
                ],
                __('Ways to Save', 'resq-clean-pro') => [
                    ['Subscribe & Save', '/product-category/bundles/subscribe-save/'],
                    ['Multipacks', '/product-category/bundles/multipacks/'],
                    ['Routine Kits', '/product-category/bundles/routine-kits/'],
                    ['Best Value Sizes', '/product-category/bundles/best-value-sizes/'],
                ],
            ],
        ],
        'learn' => [
            'label' => __('Learn', 'resq-clean-pro'),
            'url' => home_url('/learn/'),
            'tagline' => __('Guides, ingredients, CBD education, and usage support.', 'resq-clean-pro'),
            'columns' => [
                __('Pet Guides', 'resq-clean-pro') => [
                    ['Hot Spots', '/learn/dog-hot-spots/'],
                    ['Itchy Skin', '/learn/itchy-skin-support/'],
                    ['Pet CBD', '/learn/pet-cbd-guide/'],
                    ['Diabetic-Friendly Treats', '/learn/diabetic-friendly-dog-treats/'],
                ],
                __('People Guides', 'resq-clean-pro') => [
                    ['Manuka Honey Skincare', '/learn/manuka-honey-skincare/'],
                    ['Sensitive Skin', '/learn/sensitive-skin/'],
                    ['Hair & Scalp', '/learn/hair-scalp-care/'],
                    ['Baby Skin', '/learn/baby-skin-care/'],
                ],
                __('CBD Education', 'resq-clean-pro') => [
                    ['CBD Oil vs Gummies', '/learn/cbd-oil-vs-gummies/'],
                    ['CBN + CBD', '/learn/cbn-cbd-sleep/'],
                    ['CBD Strengths', '/learn/cbd-strength-guide/'],
                    ['Pet CBD Basics', '/learn/cbd-for-pets/'],
                ],
                __('Ingredient Library', 'resq-clean-pro') => [
                    ['Manuka Honey', '/ingredients/manuka-honey/'],
                    ['CBD', '/ingredients/cbd/'],
                    ['CBN', '/ingredients/cbn/'],
                    ['THCv', '/ingredients/thcv/'],
                ],
            ],
        ],
    ];
    return apply_filters('resq_clean_pro_nav_config', $nav);
}

function resq_clean_pro_nav_href($path) {
    if (empty($path)) {
        return home_url('/');
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return home_url($path);
}

function resq_clean_pro_mega_navigation() {
    $nav = resq_clean_pro_nav_config();
    echo '<ul class="primary-menu primary-menu--curated">';
    foreach ($nav as $key => $item) {
        $id = 'mega-' . sanitize_html_class($key);
        echo '<li class="menu-item menu-item-has-mega">';
        printf('<a class="menu-link" href="%s">%s</a>', esc_url($item['url']), esc_html($item['label']));
        printf('<button class="mega-toggle" type="button" aria-expanded="false" aria-controls="%s"><span class="screen-reader-text">%s</span></button>', esc_attr($id), esc_html(sprintf(__('Open %s menu', 'resq-clean-pro'), $item['label'])));
        printf('<div id="%s" class="mega-menu" data-mega-menu>', esc_attr($id));
        echo '<div class="mega-menu__intro">';
        printf('<p class="eyebrow">%s</p>', esc_html($item['label']));
        printf('<p>%s</p>', esc_html($item['tagline']));
        printf('<a class="mega-menu__cta" href="%s">%s</a>', esc_url($item['url']), esc_html__('Explore all', 'resq-clean-pro'));
        echo '</div>';
        echo '<div class="mega-menu__grid">';
        foreach ($item['columns'] as $heading => $links) {
            echo '<div class="mega-menu__column">';
            printf('<h3>%s</h3>', esc_html($heading));
            echo '<ul>';
            foreach ($links as $link) {
                printf('<li><a href="%s">%s</a></li>', esc_url(resq_clean_pro_nav_href($link[1])), esc_html($link[0]));
            }
            echo '</ul></div>';
        }
        echo '</div></div></li>';
    }
    echo '</ul>';
}

function resq_clean_pro_mobile_navigation() {
    $nav = resq_clean_pro_nav_config();
    $cart_count = (class_exists('WooCommerce') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
    ?>
    <div class="resq-mobile-nav" data-mobile-nav-shell aria-hidden="true">
        <button class="resq-mobile-nav__backdrop" type="button" data-mobile-nav-close aria-label="<?php esc_attr_e('Close menu', 'resq-clean-pro'); ?>"></button>
        <aside class="resq-mobile-drawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Mobile store menu', 'resq-clean-pro'); ?>">
            <div class="resq-mobile-drawer__top">
                <div class="resq-mobile-drawer__brand"><?php resq_clean_pro_logo(); ?></div>
                <button class="resq-mobile-close" type="button" data-mobile-nav-close aria-label="<?php esc_attr_e('Close menu', 'resq-clean-pro'); ?>">&times;</button>
            </div>
            <div class="resq-mobile-drawer__body">
                <div class="resq-mobile-actions-card">
                    <?php if (class_exists('WooCommerce')) : ?>
                        <button class="resq-mobile-action" type="button" data-mobile-panel-open="mobile-panel-cart">
                            <span><?php esc_html_e('Your cart', 'resq-clean-pro'); ?></span>
                            <strong class="resq-mobile-cart-count"><?php echo esc_html($cart_count); ?></strong>
                        </button>
                        <a class="resq-mobile-action resq-mobile-action--checkout" href="<?php echo esc_url(wc_get_checkout_url()); ?>">
                            <span><?php esc_html_e('Checkout', 'resq-clean-pro'); ?></span>
                            <strong>&rarr;</strong>
                        </a>
                    <?php endif; ?>
                    <a class="resq-mobile-action" href="<?php echo esc_url(home_url('/?s=')); ?>">
                        <span><?php esc_html_e('Search the store', 'resq-clean-pro'); ?></span>
                        <strong>&rarr;</strong>
                    </a>
                </div>
                <p class="resq-mobile-kicker"><?php esc_html_e('Shop ResQ', 'resq-clean-pro'); ?></p>
                <ul class="resq-mobile-root-list">
                    <?php foreach ($nav as $key => $item) :
                        $panel_id = 'mobile-panel-' . sanitize_html_class($key);
                        ?>
                        <li>
                            <button type="button" class="resq-mobile-root-link" data-mobile-panel-open="<?php echo esc_attr($panel_id); ?>">
                                <span>
                                    <strong><?php echo esc_html($item['label']); ?></strong>
                                    <small><?php echo esc_html($item['tagline']); ?></small>
                                </span>
                                <em>&rarr;</em>
                            </button>
                        </li>
                    <?php endforeach; ?>
                    <li><a class="resq-mobile-root-link" href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>"><span><strong><?php esc_html_e('All Products', 'resq-clean-pro'); ?></strong><small><?php esc_html_e('Browse the full catalog.', 'resq-clean-pro'); ?></small></span><em>&rarr;</em></a></li>
                </ul>
            </div>
            <?php foreach ($nav as $key => $item) :
                $panel_id = 'mobile-panel-' . sanitize_html_class($key);
                ?>
                <section id="<?php echo esc_attr($panel_id); ?>" class="resq-mobile-panel" data-mobile-panel>
                    <div class="resq-mobile-panel__header">
                        <button type="button" data-mobile-panel-back>&larr; <?php esc_html_e('Menu', 'resq-clean-pro'); ?></button>
                        <a href="<?php echo esc_url($item['url']); ?>"><?php esc_html_e('Explore all', 'resq-clean-pro'); ?></a>
                    </div>
                    <div class="resq-mobile-panel__intro">
                        <p class="eyebrow"><?php echo esc_html($item['label']); ?></p>
                        <h2><?php echo esc_html($item['label']); ?></h2>
                        <p><?php echo esc_html($item['tagline']); ?></p>
                    </div>
                    <div class="resq-mobile-panel__scroll">
                        <?php foreach ($item['columns'] as $heading => $links) : ?>
                            <article class="resq-mobile-link-group">
                                <h3><?php echo esc_html($heading); ?></h3>
                                <ul>
                                    <?php foreach ($links as $link) : ?>
                                        <li><a href="<?php echo esc_url(resq_clean_pro_nav_href($link[1])); ?>"><?php echo esc_html($link[0]); ?><span>&rarr;</span></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
            <?php if (class_exists('WooCommerce')) : ?>
                <section id="mobile-panel-cart" class="resq-mobile-panel" data-mobile-panel>
                    <div class="resq-mobile-panel__header">
                        <button type="button" data-mobile-panel-back>&larr; <?php esc_html_e('Menu', 'resq-clean-pro'); ?></button>
                        <a href="<?php echo esc_url(wc_get_cart_url()); ?>"><?php esc_html_e('View cart', 'resq-clean-pro'); ?></a>
                    </div>
                    <div class="resq-mobile-panel__intro">
                        <p class="eyebrow"><?php esc_html_e('Checkout', 'resq-clean-pro'); ?></p>
                        <h2><?php esc_html_e('Your Cart', 'resq-clean-pro'); ?></h2>
                        <p><?php esc_html_e('Review your items, then continue to checkout when ready.', 'resq-clean-pro'); ?></p>
                    </div>
                    <div class="resq-mobile-panel__scroll resq-mobile-mini-cart">
                        <?php woocommerce_mini_cart(); ?>
                    </div>
                </section>
            <?php endif; ?>
        </aside>
    </div>
    <?php
}

/**
 * Clean inline UI icons for the mobile quick navigation.
 */
function resq_clean_pro_nav_icon($name) {
    $icons = [
        'pets' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="7" cy="10" r="2.1"></circle><circle cx="12" cy="7" r="2.1"></circle><circle cx="17" cy="10" r="2.1"></circle><path d="M6.8 18.4c.7-3.2 2.4-5.2 5.2-5.2s4.5 2 5.2 5.2c.2 1-.5 1.9-1.6 1.9H8.4c-1.1 0-1.8-.9-1.6-1.9Z"></path></svg>',
        'people' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="3.2"></circle><path d="M5.8 20c.7-3.8 3-6 6.2-6s5.5 2.2 6.2 6"></path></svg>',
        'cbd' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 20V9"></path><path d="M12 10c-3.2-.4-5.5-2-6.8-5.2 3.7-.4 6.1.9 6.8 5.2Z"></path><path d="M12 12.5c3.3-.5 5.7-2.3 7-5.7-3.9-.4-6.3 1-7 5.7Z"></path></svg>',
        'menu' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 7h14"></path><path d="M5 12h14"></path><path d="M5 17h14"></path></svg>',
    ];

    return isset($icons[$name]) ? $icons[$name] : '';
}

/**
 * Mobile/tablet bottom quick navigation.
 * It launches the same drawer/panel system as the header menu, but keeps the UI quiet and utility-led.
 */
function resq_clean_pro_bottom_app_nav() {
    ?>
    <nav class="resq-bottom-app-nav" data-bottom-app-nav aria-label="<?php esc_attr_e('Quick mobile navigation', 'resq-clean-pro'); ?>">
        <button class="resq-bottom-app-nav__item" type="button" data-mobile-panel-open="mobile-panel-pets">
            <span class="resq-bottom-app-nav__icon" aria-hidden="true"><?php echo resq_clean_pro_nav_icon('pets'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
            <span><?php esc_html_e('Pets', 'resq-clean-pro'); ?></span>
        </button>
        <button class="resq-bottom-app-nav__item" type="button" data-mobile-panel-open="mobile-panel-people">
            <span class="resq-bottom-app-nav__icon" aria-hidden="true"><?php echo resq_clean_pro_nav_icon('people'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
            <span><?php esc_html_e('People', 'resq-clean-pro'); ?></span>
        </button>
        <button class="resq-bottom-app-nav__item" type="button" data-mobile-panel-open="mobile-panel-cbd">
            <span class="resq-bottom-app-nav__icon" aria-hidden="true"><?php echo resq_clean_pro_nav_icon('cbd'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
            <span><?php esc_html_e('CBD', 'resq-clean-pro'); ?></span>
        </button>
        <button class="resq-bottom-app-nav__item resq-bottom-app-nav__item--menu" type="button" aria-expanded="false" aria-controls="resq-mobile-navigation" data-menu-toggle>
            <span class="resq-bottom-app-nav__icon" aria-hidden="true"><?php echo resq_clean_pro_nav_icon('menu'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
            <span><?php esc_html_e('Menu', 'resq-clean-pro'); ?></span>
        </button>
    </nav>
    <?php
}

function resq_clean_pro_mobile_cart_rail_markup($echo = true) {
    if (!class_exists('WooCommerce') || !WC()->cart) {
        return '';
    }

    $count = WC()->cart->get_cart_contents_count();
    $classes = 'resq-mobile-cart-rail' . ($count > 0 ? ' has-items' : ' is-empty');

    ob_start();
    ?>
    <div class="<?php echo esc_attr($classes); ?>" data-mobile-cart-rail>
        <?php if ($count > 0) : ?>
            <button type="button" class="resq-mobile-cart-rail__cart" data-mobile-panel-open="mobile-panel-cart">
                <span><?php esc_html_e('Cart', 'resq-clean-pro'); ?></span>
                <strong class="resq-mobile-cart-count"><?php echo esc_html($count); ?></strong>
            </button>
            <a class="resq-mobile-cart-rail__checkout" href="<?php echo esc_url(wc_get_checkout_url()); ?>">
                <?php esc_html_e('Checkout', 'resq-clean-pro'); ?>
                <span aria-hidden="true">→</span>
            </a>
        <?php endif; ?>
    </div>
    <?php
    $html = ob_get_clean();

    if ($echo) {
        echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    return $html;
}

function resq_clean_pro_mobile_cart_rail() {
    resq_clean_pro_mobile_cart_rail_markup(true);
}
