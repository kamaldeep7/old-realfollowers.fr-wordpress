<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 */

get_header();

if (is_front_page() || is_home()) {
    // For homepage, include the home content directly
    if (locate_template('home.php') != '') {
        get_template_part('home');
    } else {
        // Default home content
        echo '<main id="primary" class="site-main">';
        echo '<h1>' . get_bloginfo('name') . '</h1>';
        echo '<p>' . get_bloginfo('description') . '</p>';
        echo '</main>';
    }
} else {
    // For other pages
    echo '<main id="primary" class="site-main">';
    
    if (have_posts()) {
        if (is_home() && !is_front_page()) {
            echo '<header>';
            echo '<h1 class="page-title">' . single_post_title('', false) . '</h1>';
            echo '</header>';
        }

        // Start the Loop
        while (have_posts()) {
            the_post();
            echo '<article id="post-' . get_the_ID() . '" ' . post_class() . '>';
            echo '<header class="entry-header">';
            the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>');
            echo '<div class="entry-meta">';
            echo '<span class="posted-on">' . get_the_date() . '</span>';
            echo '</div>';
            echo '</header>';

            echo '<div class="entry-content">';
            if (has_post_thumbnail()) {
                echo '<div class="post-thumbnail">';
                the_post_thumbnail();
                echo '</div>';
            }
            the_excerpt();
            echo '</div>';
            echo '</article>';
        }

        // Posts navigation
        the_posts_navigation();
    } else {
        // No content
        echo '<p>No content found.</p>';
    }
    
    echo '</main>';
}

get_sidebar();
get_footer();