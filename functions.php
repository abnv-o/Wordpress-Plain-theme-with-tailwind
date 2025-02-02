<?php

// Register Theme Support for Menus and Thumbnails
function custom_theme_setup() {
    // Enable menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'your-theme-textdomain'),
        'footer'  => __('Footer Menu', 'your-theme-textdomain'),
    ));

    // Enable post thumbnails
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'custom_theme_setup');


// Register Custom Post Type for Reviews
function create_reviews_post_type() {
    $labels = array(
        'name'               => 'Reviews',
        'singular_name'      => 'Review',
        'menu_name'          => 'Reviews',
        'name_admin_bar'     => 'Review',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Review',
        'new_item'           => 'New Review',
        'edit_item'          => 'Edit Review',
        'view_item'          => 'View Review',
        'all_items'          => 'All Reviews',
        'search_items'       => 'Search Reviews',
        'not_found'          => 'No reviews found.',
        'not_found_in_trash' => 'No reviews found in Trash.',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'reviews' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'supports'           => array( 'title', 'editor', 'thumbnail' ), // Enable title, content, and thumbnail
    );

    register_post_type( 'reviews', $args );
}
add_action('init', 'create_reviews_post_type');


// Register Custom Post Type for Instagram Posts
function create_instagram_post_type() {
    $labels = array(
        'name'               => 'Instagram Posts',
        'singular_name'      => 'Instagram Post',
        'menu_name'          => 'Instagram Posts',
        'name_admin_bar'     => 'Instagram Post',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Instagram Post',
        'new_item'           => 'New Instagram Post',
        'edit_item'          => 'Edit Instagram Post',
        'view_item'          => 'View Instagram Post',
        'all_items'          => 'All Instagram Posts',
        'search_items'       => 'Search Instagram Posts',
        'not_found'          => 'No Instagram posts found.',
        'not_found_in_trash' => 'No Instagram posts found in Trash.',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'instagram-posts' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'supports'           => array( 'title', 'thumbnail', 'editor' ),
    );

    register_post_type( 'instagram_post', $args );
}
add_action('init', 'create_instagram_post_type');

