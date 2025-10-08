<?php
/**
 * Payment Banner Block Pattern
 *
 * @package Real_Followers
 * @since 1.0.0
 */

function real_followers_register_payment_banner() {
    register_block_pattern(
        'real-followers/payment-banner',
        array(
            'title'       => esc_html__( 'Payment Methods Banner', 'real-followers' ),
            'description' => esc_html__( 'A banner displaying payment method icons', 'real-followers' ),
            'content'     => '<div
                class="vc_row wpb_row vc_row-fluid mkdf-section vc_custom_1463240885479 mkdf-content-aligment-center">
                <div class="clearfix mkdf-full-section-inner">
                  <div class="vc_column_container vc_col-sm-12">
                    <div class="vc_column-inner">
                      <div class="wpb_wrapper">
                        <div class="vc_empty_space" style="height: 17px"><span class="vc_empty_space_inner"></span>
                        </div>
                        <div class="wpb_single_image wpb_content_element vc_align_center">
                          <figure class="wpb_wrapper vc_figure">
                            <div class="vc_single_image-wrapper vc_box_border_grey"><img width="792" height="100"
                                src="' . esc_url(get_theme_file_uri('/assets/images/payement_methods_geteasylikes.png')) . '"
                                class="vc_single_image-img attachment-full" alt="acheter des followers sur instagram"
                                srcset="' . esc_url(get_theme_file_uri('/assets/images/payement_methods_geteasylikes.png')) . ' 792w, ' . esc_url(get_theme_file_uri('/assets/images/payement_methods_geteasylikes-300x38.png')) . ' 300w, ' . esc_url(get_theme_file_uri('/assets/images/payement_methods_geteasylikes-768x97.png')) . ' 768w"
                                sizes="(max-width: 792px) 100vw, 792px"></div>
                          </figure>
                        </div>
                        <div class="vc_empty_space" style="height: 17px"><span class="vc_empty_space_inner"></span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>',
            'categories'  => array('banner', 'payment', 'real-followers'),
            'keywords'    => array('payment', 'banner', 'methods', 'real-followers'),
        )
    );
}
add_action('init', 'real_followers_register_payment_banner');
