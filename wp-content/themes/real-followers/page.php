<?php
/**
 * The default template for displaying pages
 *
 * @package RealFollowers
 */

get_header();

// Start the Loop
if (have_posts()) :
    while (have_posts()) : the_post();
        // Get the featured image if exists
        $featured_img = '';
        if (has_post_thumbnail()) {
            $featured_img = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
            $featured_img = $featured_img ? $featured_img[0] : '';
        }
?>

<div id="mkdf-page" class="clearfix">
    <div class="mkdf-content">
        <div class="mkdf-content-inner">
            <div class="mkdf-full-width">
                <div class="mkdf-full-width-inner">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    endwhile;
endif;

get_footer();
