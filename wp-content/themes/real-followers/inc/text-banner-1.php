<?php
/**
 * Text Banner Block Pattern
 *
 * @package Real_Followers
 * @since 1.0.0
 */

function real_followers_register_text_banner_1() {
    register_block_pattern(
        'real-followers/text-banner-1',
        array(
            'title'       => esc_html__( 'Text Banner (1)', 'real-followers' ),
            'description' => esc_html__( 'A banner displaying text', 'real-followers' ),
            'content'     => '<div class="vc_row wpb_row vc_row-fluid mkdf-section vc_custom_1461090502162 mkdf-content-aligment-center mkdf-grid-section">
                                <div class="clearfix mkdf-section-inner">
                                    <div class="mkdf-section-inner-margin clearfix">
                                        <div class="vc_column_container vc_col-sm-12">
                                            <div class="vc_column-inner ">
                                                <div class="wpb_wrapper">
                                                    <div class="mkdf-section-title-holder">
                                                        <h2 class="mkdf-section-title mkdf-section-title-medium" style="color: #6f83b6;text-transform: none;text-align: center">Le monde attire plus de monde </h2>
                                                    </div>
                                                    <div class="mkdf-section-subtitle-holder">
                                                        <p style="color: #545454;text-align: center" class="mkdf-section-subtitle">Acheter des fans Facebook avec des utilisateurs réels et actifs pour booster votre page Facebook et augmenter votre popularité, parce que vos clients vous distinguent d\'abord par votre nombre de fans. Une solution efficace pour augmenter rapidement votre popularité. Nous utilisons des méthodes qui semblent naturel et sans aucun risque pour vos pages et profils.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>',
            'categories'  => array('banner', 'text', 'real-followers'),
            'keywords'    => array('text', 'banner', 'real-followers'),
        )
    );
}
add_action('init', 'real_followers_register_text_banner_1');
