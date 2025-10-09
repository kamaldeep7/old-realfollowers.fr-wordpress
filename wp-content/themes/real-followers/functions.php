<?php
/**
 * Real Followers functions and definitions
 */

// Include block patterns
require get_template_directory() . '/inc/hero-banner.php';
require get_template_directory() . '/inc/payment-banner.php';
require get_template_directory() . '/inc/text-banner.php';
require get_template_directory() . '/inc/text-banner-1.php';

require get_template_directory() . '/inc/hero-section.php';     // normal home
require get_template_directory() . '/inc/hero-section-1.php';   // facebook
require get_template_directory() . '/inc/hero-section-2.php';   // twitter
require get_template_directory() . '/inc/hero-section-3.php';   // instagram
require get_template_directory() . '/inc/hero-section-4.php';   // vimeo
require get_template_directory() . '/inc/hero-section-5.php';   // youtube - single
require get_template_directory() . '/inc/hero-section-6.php';   // youtube - double
require get_template_directory() . '/inc/faq-section.php';
require get_template_directory() . '/inc/contact-section.php';
require get_template_directory() . '/inc/help-section.php';
require get_template_directory() . '/inc/social-media-section.php';
require get_template_directory() . '/inc/description-section.php';
require get_template_directory() . '/inc/my-account.php';
require get_template_directory() . '/inc/blog.php';
require get_template_directory() . '/inc/features-block.php';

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
    
    // Add support for editor styles
    add_theme_support('editor-styles');
    
    // Enqueue editor styles
    add_editor_style('style.css');
    
    // Add support for full and wide align blocks
    add_theme_support('align-wide');
});

// Register navigation menus
// function real_followers_menus() {
//     register_nav_menus(array(
//         'primary' => esc_html__('Primary Menu', 'real-followers'),
//         'footer' => esc_html__('Footer Menu', 'real-followers'),
//     ));

//     // Debug: Check if menu is registered
//     if (current_user_can('manage_options') && !has_nav_menu('primary')) {
//         add_action('admin_notices', function() {
//             echo '<div class="notice notice-warning"><p>Primary menu location is not assigned. Please assign a menu to the Primary Menu location in <a href="' . admin_url('nav-menus.php?action=locations') . '">Appearance > Menus > Manage Locations</a>.</p></div>';
//         });
//     }
// }
// add_action('init', 'real_followers_menus');

// Enqueue scripts and styles
function real_followers_scripts() {
    // Enqueue theme stylesheet
    wp_enqueue_style('real-followers-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
    
    // Enqueue block editor styles
    wp_enqueue_style('real-followers-editor-style', get_template_directory_uri() . '/editor-style.css', array(), wp_get_theme()->get('Version'));

    // Font Awesome for icons
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css', array(), '6.2.1');

    // Google Fonts
    wp_enqueue_style('optimize-mikado-google-fonts', 'https://fonts.googleapis.com/css?family=Raleway:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i|Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i|Pacifico:400', array(), null);
    wp_enqueue_style('oswald-font', 'https://fonts.googleapis.com/css2?family=Oswald:wght@400&display=swap', array(), null);

    // Main theme styles
    wp_enqueue_style('real-followers-main', get_template_directory_uri() . '/style.css', array(), '1.0.0');

    // Enqueue JavaScript files
    wp_enqueue_script('ru7j_1', get_template_directory_uri() . '/assets/js/ru7j_1.js', array('jquery'), '1.0.0', false);
    wp_enqueue_script('ru7j_2', get_template_directory_uri() . '/assets/js/ru7j_2.js', array('jquery'), '1.0.0', false);
    wp_enqueue_script('ru7j_3', get_template_directory_uri() . '/assets/js/ru7j_3.js', array('jquery'), '1.0.0', false);
}
add_action('wp_enqueue_scripts', 'real_followers_scripts');
