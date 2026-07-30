<?php
/**
 * FinAcc Consulting CargoWise Theme Functions
 *
 * @package FinAcc_Theme
 */

function finacc_enqueue_assets() {
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();

    // Enqueue Google Fonts
    wp_enqueue_style('finacc-google-fonts', 'https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap', array(), null);

    // Enqueue main stylesheet with cache-busting timestamp
    $css_version = file_exists($theme_dir . '/style.css') ? filemtime($theme_dir . '/style.css') : time();
    wp_enqueue_style('finacc-style', get_stylesheet_uri(), array('finacc-google-fonts'), $css_version);

    // Enqueue main javascript with cache-busting timestamp
    $js_version = file_exists($theme_dir . '/assets/js/main.js') ? filemtime($theme_dir . '/assets/js/main.js') : time();
    wp_enqueue_script('finacc-main-js', $theme_uri . '/assets/js/main.js', array(), $js_version, true);
}
add_action('wp_enqueue_scripts', 'finacc_enqueue_assets');

// Add theme support
function finacc_theme_support() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
}
add_action('after_setup_theme', 'finacc_theme_support');
