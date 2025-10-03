<?php
/**
 * Real Followers functions and definitions
 */

// Initialize theme setup
add_action('after_setup_theme', function() {
    // Add theme support for automatic feed links
    add_theme_support('automatic-feed-links');
    
    // Add support for title tag
    add_theme_support('title-tag');
    
    // Add support for post thumbnails
    add_theme_support('post-thumbnails');
    
    // Add support for HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
});

// Register navigation menus
function real_followers_menus() {
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'real-followers'),
        'footer' => esc_html__('Footer Menu', 'real-followers'),
    ));
    
    // Debug: Check if menu is registered
    if (current_user_can('manage_options') && !has_nav_menu('primary')) {
        add_action('admin_notices', function() {
            echo '<div class="notice notice-warning"><p>Primary menu location is not assigned. Please assign a menu to the Primary Menu location in <a href="' . admin_url('nav-menus.php?action=locations') . '">Appearance > Menus > Manage Locations</a>.</p></div>';
        });
    }
}
add_action('init', 'real_followers_menus');

// Enqueue scripts and styles
function real_followers_scripts() {    
    // Font Awesome for icons
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', array(), '6.0.0');
    
    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap', array(), null);
    
    // Main theme styles
    wp_enqueue_style('real-followers-main', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0.0');
    
    // Enqueue JavaScript files
    wp_enqueue_script('back-to-top', get_template_directory_uri() . '/assets/js/back-to-top.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('ru7j_1', get_template_directory_uri() . '/assets/js/ru7j_1.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('ru7j_2', get_template_directory_uri() . '/assets/js/ru7j_2.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('ru7j_3', get_template_directory_uri() . '/assets/js/ru7j_3.js', array('jquery'), '1.0.0', true);

    // Localize scripts if needed (add any necessary data here)
    wp_localize_script('back-to-top', 'realFollowers', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'themeUrl' => get_template_directory_uri()
    ));
}
add_action('wp_enqueue_scripts', 'real_followers_scripts');
