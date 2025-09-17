<?php
/**
 * Plain WordPress Theme functions and definitions
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup
 */
function plain_theme_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('custom-logo');
    add_theme_support('customize-selective-refresh-widgets');

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'plain-theme'),
        'footer'  => __('Footer Menu', 'plain-theme'),
    ));
}
add_action('after_setup_theme', 'plain_theme_setup');

/**
 * Enqueue scripts and styles
 */
function plain_theme_scripts() {
    // Enqueue main stylesheet
    wp_enqueue_style('plain-theme-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Enqueue Tailwind CSS from CDN (for development)
    wp_enqueue_style('tailwind-css', 'https://cdn.tailwindcss.com', array(), '3.4.0');
    
    // Enqueue main JavaScript
    wp_enqueue_script('plain-theme-script', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'plain_theme_scripts');

/**
 * Register widget areas
 */
function plain_theme_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'plain-theme'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here.', 'plain-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
}
add_action('widgets_init', 'plain_theme_widgets_init');

/**
 * Custom excerpt length
 */
function plain_theme_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'plain_theme_excerpt_length');

/**
 * Custom excerpt more
 */
function plain_theme_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'plain_theme_excerpt_more');