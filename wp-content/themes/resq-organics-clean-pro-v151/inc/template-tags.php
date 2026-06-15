<?php
if (!defined('ABSPATH')) { exit; }

function resq_clean_pro_page_title() {
    if (is_home() && !is_front_page()) {
        single_post_title();
    } elseif (is_archive()) {
        the_archive_title();
    } elseif (is_search()) {
        printf(esc_html__('Search results for: %s', 'resq-clean-pro'), '<span>' . esc_html(get_search_query()) . '</span>');
    } elseif (is_404()) {
        esc_html_e('Page not found', 'resq-clean-pro');
    } else {
        the_title();
    }
}

function resq_clean_pro_card_link($path) {
    return esc_url(home_url($path));
}

function resq_clean_pro_section_header($eyebrow, $title, $copy = '') {
    echo '<div class="section-heading">';
    if ($eyebrow) { printf('<p class="eyebrow">%s</p>', esc_html($eyebrow)); }
    if ($title) { printf('<h2>%s</h2>', esc_html($title)); }
    if ($copy) { printf('<p>%s</p>', esc_html($copy)); }
    echo '</div>';
}

function resq_clean_pro_feature_card($title, $copy, $url = '#', $label = '') {
    printf('<a class="feature-card" href="%s">', esc_url($url));
    if ($label) { printf('<span>%s</span>', esc_html($label)); }
    printf('<h3>%s</h3>', esc_html($title));
    printf('<p>%s</p>', esc_html($copy));
    echo '</a>';
}

function resq_clean_pro_article_card($title, $copy, $url, $tag = 'Guide') {
    printf('<a class="learn-card" href="%s">', esc_url($url));
    printf('<span>%s</span>', esc_html($tag));
    printf('<h3>%s</h3>', esc_html($title));
    printf('<p>%s</p>', esc_html($copy));
    echo '<strong>' . esc_html__('Read guide', 'resq-clean-pro') . '</strong>';
    echo '</a>';
}
