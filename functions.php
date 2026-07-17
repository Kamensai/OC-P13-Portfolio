<?php

include_once get_template_directory() . '/includes/ajax_projet.php';

function sai_theme_setup() {
    add_theme_support('title-tag');

    register_nav_menus(
        array(
            'main-menu' => __('Menu principal', 'sai-theme'),
            'footer-menu' => __('Menu du footer', 'sai-theme'),
        )
    );
}

add_action('after_setup_theme', 'sai_theme_setup');

function sai_add_meta_description() {
    if (is_front_page()) {
        echo '<meta name="description" content="Portfolio de Saïsana Khamvongsa, développeur Wordpress.">' . "\n";
    }
}

add_action('wp_head', 'sai_add_meta_description');

function sai_theme() {

    wp_enqueue_style(
        'sai-theme-style',
        get_stylesheet_directory_uri() . '/assets/css/theme.css',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/css/theme.css')
    );

    wp_enqueue_script(
        'sai-menu-mobile',
        get_stylesheet_directory_uri() . '/assets/js/menu-mobile.js',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/js/menu-mobile.js'),
        true
    );

     wp_enqueue_script(
        'sai-modal-contact',
        get_stylesheet_directory_uri() . '/assets/js/modal-contact.js',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/js/modal-contact.js'),
        true
    );

    wp_enqueue_script(
        'sai-lightbox',
        get_stylesheet_directory_uri() . '/assets/js/lightbox.js',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/js/lightbox.js'),
        true
    );

}

add_action('wp_enqueue_scripts', 'sai_theme');

