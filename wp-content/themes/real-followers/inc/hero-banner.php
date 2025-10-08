<?php
/**
 * Hero Banner Block Pattern
 */

 function real_followers_register_hero_banner() {
    register_block_pattern(
        'real-followers/hero-banner',
        array(
            'title'       => esc_html__('Hero Banner', 'real-followers'),
            'description' => esc_html_x('A clean, responsive hero banner section with a title', 'Block pattern description', 'real-followers'),
            'content'     => '
            <div class="vc_row wpb_row vc_row-fluid mkdf-section vc_custom_hero_banner mkdf-content-aligment-left" style="background-image: url(' . esc_url(get_theme_file_uri("assets/images/geteasylikesbackground_bg.png")) . ')">
                <div class="clearfix mkdf-full-section-inner">
                    <div class="wpb_column vc_column_container vc_col-sm-2 vc_col-has-fill">
                        <div class="vc_column-inner">
                            <div class="wpb_wrapper"></div>
                        </div>
                    </div>

                    <div class="wpb_column vc_column_container vc_col-sm-8">
                        <div class="vc_column-inner">
                            <div class="wpb_wrapper">
                                <div class="wpb_text_column wpb_content_element">
                                    <div class="wpb_wrapper">
                                        <h1 style="text-align: center; font-family: Oswald; color: #ffffff; font-weight: 400; font-size: 50px; text-shadow: 1px 1px 1px #333333; margin: 0; padding: 40px 0 30px;">
                                            ' . esc_html__('Foires Aux Questions', 'real-followers') . '
                                        </h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="wpb_column vc_column_container vc_col-sm-2 vc_col-has-fill">
                        <div class="vc_column-inner">
                            <div class="wpb_wrapper"></div>
                        </div>
                    </div>
                </div>
            </div>',
            'categories'  => array('banner', 'hero', 'real-followers'),
            'keywords'    => array('hero', 'banner', 'header', 'real-followers'),
        )
    );
}
add_action('init', 'real_followers_register_hero_banner');