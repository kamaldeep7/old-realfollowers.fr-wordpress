<?php
/**
 * Features Section Block Pattern
 */

function real_followers_register_features_section() {
    // Register block pattern
    register_block_pattern(
        'real-followers/features-section',
        array(
            'title'       => esc_html__('Features Section', 'real-followers'),
            'description' => esc_html_x('A responsive features section with icons and text', 'Block pattern description', 'real-followers'),
            'content'     => '<div
                class="vc_row wpb_row vc_row-fluid mkdf-section vc_custom_1460894817518 mkdf-content-aligment-center mkdf-grid-section">
                <div class="clearfix mkdf-section-inner">
                  <div class="mkdf-section-inner-margin clearfix">
                    <div class="wpb_column vc_column_container vc_col-sm-4 vc_col-lg-4 vc_col-md-4">
                      <div class="vc_column-inner">
                        <div class="wpb_wrapper">
                          <div data-animation="1" class="mkdf-iwt clearfix mkdf-iwt-icon-top mkdf-iwt-icon-tiny">
                            <div class="mkdf-iwt-icon-holder"> <span class="mkdf-iwt-icon-holder-inner"> <img
                                  width="114" height="113"
                                  src="' . esc_url(get_theme_file_uri('/assets/images/safe_and_guarantee-1.png')) . '"
                                  class="attachment-full size-full" alt="acheter des followers sur twitter"
                                  srcset="' . esc_url(get_theme_file_uri('/assets/images/safe_and_guarantee-1.png')) . ' 114w, ' . esc_url(get_theme_file_uri('/assets/images/safe_and_guarantee-1-96x96.png')) . ' 96w"
                                  sizes="(max-width: 114px) 100vw, 114px"> </span></div>
                            <div class="mkdf-iwt-content-holder">
                              <div class="mkdf-iwt-title-holder">
                                <h6 style="color: #545454;text-transform: capitalize;font-weight: 600">Followers &amp; Fans réels garantie</h6>
                              </div>
                              <div class="mkdf-iwt-text-holder">
                                <p>Nos fans &amp; followers sont 100% réels et actifs qui publie régulièrement. Cela nous permet d/’offrir un service de qualité et d/’assurer la crédibilité de vos fans.</p>
                              </div>
                            </div>
                          </div>
                          <div class="vc_empty_space" style="height: 40px"><span class="vc_empty_space_inner"></span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="wpb_column vc_column_container vc_col-sm-4 vc_col-lg-4 vc_col-md-4">
                      <div class="vc_column-inner">
                        <div class="wpb_wrapper">
                          <div data-animation="1" class="mkdf-iwt clearfix mkdf-iwt-icon-top mkdf-iwt-icon-tiny">
                            <div class="mkdf-iwt-icon-holder"> <span class="mkdf-iwt-icon-holder-inner"> <img
                                  width="117" height="113"
                                  src="' . esc_url(get_theme_file_uri('/assets/images/secure_follower_buy.png')) . '"
                                  class="attachment-full size-full" alt="acheter des vues sur youtube"> </span></div>
                            <div class="mkdf-iwt-content-holder">
                              <div class="mkdf-iwt-title-holder">
                                <h6 style="color: #545454;text-transform: capitalize;font-weight: 600">Les méthodes les plus sûres</h6>
                              </div>
                              <div class="mkdf-iwt-text-holder">
                                <p>Nos services sont garantis sans risque pour vos profils sociaux, en raison du fait que nos services répondent aux conditions d’utilisation des réseaux sociaux. Donc, il n’y a absolument aucun risque pour vos pages et profils.</p>
                              </div>
                            </div>
                          </div>
                          <div class="vc_empty_space" style="height: 40px"><span class="vc_empty_space_inner"></span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="wpb_column vc_column_container vc_col-sm-4 vc_col-lg-4 vc_col-md-4">
                      <div class="vc_column-inner">
                        <div class="wpb_wrapper">
                          <div data-animation="1" class="mkdf-iwt clearfix mkdf-iwt-icon-top mkdf-iwt-icon-tiny">
                            <div class="mkdf-iwt-icon-holder"> <span class="mkdf-iwt-icon-holder-inner"> <img
                                  width="112" height="113"
                                  src="' . esc_url(get_theme_file_uri('/assets/images/grow_business-e1460883589125.png')) . '"
                                  class="attachment-full size-full" alt="acheter des likes sur facebook"
                                  srcset="' . esc_url(get_theme_file_uri('/assets/images/grow_business-e1460883589125.png')) . ' 112w, ' . esc_url(get_theme_file_uri('/assets/images/grow_business-e1460883589125-96x96.png')) . ' 96w"
                                  sizes="(max-width: 112px) 100vw, 112px"> </span></div>
                            <div class="mkdf-iwt-content-holder">
                              <div class="mkdf-iwt-title-holder">
                                <h6 style="color: #545454;text-transform: capitalize;font-weight: 600">Popularité Et Renommée</h6>
                              </div>
                              <div class="mkdf-iwt-text-holder">
                                <p>L’augmentation de votre nombre de fans améliore l’image de votre marque et stimule votre classement. Ce qui peut se traduire par une croissance phénoménale de votre popularité, du trafic sur votre site ainsi que les ventes.</p>
                              </div>
                            </div>
                          </div>
                          <div class="vc_empty_space" style="height: 40px"><span class="vc_empty_space_inner"></span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div
                class="vc_row wpb_row vc_row-fluid mkdf-section vc_custom_1460894823617 mkdf-content-aligment-center mkdf-grid-section">
                <div class="clearfix mkdf-section-inner">
                  <div class="mkdf-section-inner-margin clearfix">
                    <div class="wpb_column vc_column_container vc_col-sm-4 vc_col-lg-4 vc_col-md-4">
                      <div class="vc_column-inner">
                        <div class="wpb_wrapper">
                          <div data-animation="1" class="mkdf-iwt clearfix mkdf-iwt-icon-top mkdf-iwt-icon-tiny">
                            <div class="mkdf-iwt-icon-holder"> <span class="mkdf-iwt-icon-holder-inner"> <img
                                  width="118" height="113"
                                  src="' . esc_url(get_theme_file_uri('/assets/images/fast_delivery-1.png')) . '"
                                  class="attachment-full size-full" alt="acheter des fans facebook"> </span></div>
                            <div class="mkdf-iwt-content-holder">
                              <div class="mkdf-iwt-title-holder">
                                <h6 style="color: #545454;text-transform: capitalize;font-weight: 600"> Livraison rapide</h6>
                              </div>
                              <div class="mkdf-iwt-text-holder">
                                <p>Nous traitons les commandes très rapidement, tout en visant à offrir des campagnes à un rythme naturel pour des résultats optimaux. Toutes les commandes sont généralement livrées dans un délai de 1 heure, généralement moins (15 minutes)</p>
                              </div>
                            </div>
                          </div>
                          <div class="vc_empty_space" style="height: 40px"><span class="vc_empty_space_inner"></span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="wpb_column vc_column_container vc_col-sm-4 vc_col-lg-4 vc_col-md-4">
                      <div class="vc_column-inner">
                        <div class="wpb_wrapper">
                          <div data-animation="1" class="mkdf-iwt clearfix mkdf-iwt-icon-top mkdf-iwt-icon-tiny">
                            <div class="mkdf-iwt-icon-holder"> <span class="mkdf-iwt-icon-holder-inner"> <img
                                  width="111" height="113"
                                  src="' . esc_url(get_theme_file_uri('/assets/images/competitive_price-1.png')) . '"
                                  class="attachment-full size-full" alt="acheter des likes sur facebook"> </span></div>
                            <div class="mkdf-iwt-content-holder">
                              <div class="mkdf-iwt-title-holder">
                                <h6 style="color: #545454;text-transform: capitalize;font-weight: 600">Prix compétitifs</h6>
                              </div>
                              <div class="mkdf-iwt-text-holder">
                                <p>Dites non aux publicités Facebook qui coûtent habituellement une fortune. Augmentez vos fans sur Facebook par centaines ou milliers. Choisissez le forfait qui convient le mieux à vos besoins de marketing et vous êtes prêt à aller.</p>
                              </div>
                            </div>
                          </div>
                          <div class="vc_empty_space" style="height: 40px"><span class="vc_empty_space_inner"></span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="wpb_column vc_column_container vc_col-sm-4 vc_col-lg-4 vc_col-md-4">
                      <div class="vc_column-inner">
                        <div class="wpb_wrapper">
                          <div data-animation="1" class="mkdf-iwt clearfix mkdf-iwt-icon-top mkdf-iwt-icon-tiny">
                            <div class="mkdf-iwt-icon-holder"> <span class="mkdf-iwt-icon-holder-inner"> <img
                                  width="113" height="113"
                                  src="' . esc_url(get_theme_file_uri('/assets/images/simple_process-1.png')) . '"
                                  class="attachment-full size-full" alt="acheter des followers sur instagram"
                                  srcset="' . esc_url(get_theme_file_uri('/assets/images/simple_process-1.png')) . ' 113w, ' . esc_url(get_theme_file_uri('/assets/images/simple_process-1-96x96.png')) . ' 96w"
                                  sizes="(max-width: 113px) 100vw, 113px"> </span></div>
                            <div class="mkdf-iwt-content-holder">
                              <div class="mkdf-iwt-title-holder">
                                <h6 style="color: #545454;text-transform: capitalize;font-weight: 600">Aucun detail de connexion requis</h6>
                              </div>
                              <div class="mkdf-iwt-text-holder">
                                <p>Vous pouvez acheter chez nous sans divulguer vos informations de connexion. L’accès à votre compte n’a pas à traiter la commande, il suffit seulement de fournir l’URL de votre page.</p>
                              </div>
                            </div>
                          </div>
                          <div class="vc_empty_space" style="height: 40px"><span class="vc_empty_space_inner"></span></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>',
            'categories'  => array('features', 'real-followers'),
            'keywords'    => array('features', 'services', 'columns', 'real-followers'),
        )
    );
}
add_action('init', 'real_followers_register_features_section');