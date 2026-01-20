<?php

// Theme setup
function appscrip_theme_setup() {
    register_nav_menus([
        'primary' => __('Primary Menu', 'appscrip'),
    ]);
}
add_action('after_setup_theme', 'appscrip_theme_setup');

// Enqueue styles and scripts
function appscrip_enqueue_assets() {
    wp_enqueue_style(
        'appscrip-main-style',
        get_template_directory_uri() . '/assets/css/main.css',
        [],
        '1.0'
    );

    wp_enqueue_script(
        'appscrip-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.0',
        true // load in footer
    );
}
add_action('wp_enqueue_scripts', 'appscrip_enqueue_assets');
