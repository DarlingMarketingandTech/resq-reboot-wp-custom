<?php
if (!defined('ABSPATH')) { exit; }

function resq_clean_pro_customize_register($wp_customize) {
    $wp_customize->add_section('resq_theme_messaging', [
        'title' => __('ResQ Store Messaging', 'resq-clean-pro'),
        'priority' => 32,
    ]);

    $wp_customize->add_setting('resq_promo_bar_text', [
        'default' => __('Clean therapeutic care for people, pets, and CBD wellness routines.', 'resq-clean-pro'),
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('resq_promo_bar_text', [
        'label' => __('Promo Bar Text', 'resq-clean-pro'),
        'section' => 'resq_theme_messaging',
        'type' => 'text',
    ]);

    $wp_customize->add_setting('resq_show_promo_bar', [
        'default' => true,
        'sanitize_callback' => function($value) { return (bool) $value; },
    ]);
    $wp_customize->add_control('resq_show_promo_bar', [
        'label' => __('Show Promo Bar', 'resq-clean-pro'),
        'section' => 'resq_theme_messaging',
        'type' => 'checkbox',
    ]);
}
add_action('customize_register', 'resq_clean_pro_customize_register');
