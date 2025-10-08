<?php
/**
 * Text Banner Block Pattern
 *
 * @package Real_Followers
 * @since 1.0.0
 */

function real_followers_register_text_banner() {
    register_block_pattern(
        'real-followers/text-banner',
        array(
            'title'       => esc_html__( 'Text Banner', 'real-followers' ),
            'description' => esc_html__( 'A banner displaying text', 'real-followers' ),
            'content'     => '<div
                class="vc_row wpb_row vc_row-fluid mkdf-section vc_custom_1461090502162 mkdf-content-aligment-center mkdf-grid-section">
                <div class="clearfix mkdf-section-inner">
                  <div class="mkdf-section-inner-margin clearfix">
                    <div class="vc_column_container vc_col-sm-12 vc_col-lg-12 vc_col-md-12">
                      <div class="vc_column-inner vc_custom_1460887264289">
                        <div class="wpb_wrapper">
                          <div class="mkdf-section-title-holder">
                            <h2 class="mkdf-section-title mkdf-section-title-medium" style="text-align: center">Établissiez une bonne réputation pour votre entreprise &amp; votre image </h2>
                          </div>
                          <div class="mkdf-section-subtitle-holder">
                            <p style="color: #545454;text-align: center" class="mkdf-section-subtitle">De nos jours, tous les artistes, les marques, les entreprises et autres personnalités publiques comprennent l\'importance d\'être présent sur les réseaux sociaux, la question est donc: comment voulez-vous démarquer? RealFollowers.fr est la solution à votre problème. Grâce à notre expertise, nous vous offrons tout les caractéristiques suivantes.</p>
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
add_action('init', 'real_followers_register_text_banner');
