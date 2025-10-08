<?php
/**
 * Hero Section Block Pattern
 *
 * @package Real_Followers
 * @since 1.0.0
 */

// Enqueue frontend styles
function real_followers_enqueue_hero_styles() {
  wp_enqueue_style(
      'real-followers-hero',
      get_theme_file_uri('assets/css/hero-section.css'),
      array(),
      filemtime(get_theme_file_path('assets/css/hero-section.css'))
  );
}
add_action('wp_enqueue_scripts', 'real_followers_enqueue_hero_styles');

// Add editor styles
function real_followers_add_editor_styles() {
  add_theme_support('editor-styles');
  add_editor_style('assets/css/hero-section.css');
}
add_action('after_setup_theme', 'real_followers_add_editor_styles');

function real_followers_register_hero_pattern() {
    register_block_pattern(
        'real-followers/hero-section',
        array(
            'title'       => esc_html__( 'Hero Section (Home)', 'real-followers' ),
            'description' => esc_html__( 'A responsive hero section with a heading and pricing tables', 'real-followers' ),
            'content'     => '<div
                class="vc_row wpb_row vc_row-fluid mkdf-section vc_custom mkdf-content-aligment-center mkdf-grid-section">
                <div class="clearfix mkdf-section-inner">
                  <div class="mkdf-section-inner-margin clearfix">
                    <div class="wpb_column vc_column_container vc_col-sm-1 vc_col-lg-1 vc_col-md-1 vc_hidden-md">
                      <div class="vc_column-inner">
                        <div class="wpb_wrapper"></div>
                      </div>
                    </div>
                    <div class="wpb_column vc_column_container vc_col-sm-10 vc_col-lg-10 vc_col-md-12">
                      <div class="vc_column-inner">
                        <div class="wpb_wrapper">
                          <div class="wpb_text_column wpb_content_element">
                            <div class="wpb_wrapper">
                              <h1 style="text-align: center; line-heigh: 1.5em; white-space: normal; border-color: rgba(255, 255, 255, 0); text-decoration: none; font-style: normal; font-family: Oswald; color: #ffffff; font-weight: 400; font-size: 50px; text-shadow: 1px 1px 1px #333333;">Acheter des Followers Instagram, Vues Youtube, Fans Facebook</h1>
                            </div>
                          </div>
                          <div class="wpb_text_column wpb_content_element">
                            <div class="wpb_wrapper">
                              <div style="text-align: center;">
                                
                                <div id="go-pricing-table-3676" style="margin-bottom:20px;">
                                  <div
                                    class="gw-go gw-go-clearfix gw-go-enlarge-current gw-go-disable-box-shadow gw-go-4cols"
                                    data-id="3676" data-colnum="4"
                                    data-equalize="{&quot;column&quot;:&quot;1&quot;,&quot;body&quot;:&quot;1&quot;,&quot;footer&quot;:&quot;1&quot;}"
                                    data-views="{&quot;tp&quot;:{&quot;min&quot;:&quot;768&quot;,&quot;max&quot;:&quot;959&quot;,&quot;cols&quot;:&quot;&quot;},&quot;ml&quot;:{&quot;min&quot;:&quot;480&quot;,&quot;max&quot;:&quot;767&quot;,&quot;cols&quot;:&quot;2&quot;},&quot;mp&quot;:{&quot;min&quot;:&quot;&quot;,&quot;max&quot;:&quot;479&quot;,&quot;cols&quot;:&quot;1&quot;}}">
                                    <div class="gw-go-col-wrap gw-go-col-wrap-0 gw-go-disable-enlarge" data-col-index="0" style="height: 525px;">
                                      <div class="gw-go-col gw-go-clean-style4 gw-go-shadow3">
                                        <div class="gw-go-col-inner">
                                          <div class="gw-go-header gw-go-header-standard" style="font-size: 30px;"><br><br><span style="color:#FFFFFF">15€</span><br><br><img src="' . esc_url(get_theme_file_uri('/assets/images/Facebook.jpg')) . '" title="acheter des fans facebook" alt="acheter des fans facebook" class="gw-go-responsive-img-resize"></div>
                                          <ul class="gw-go-body">
                                            <li data-row-index="0">
                                              <div class="gw-go-body-cell" style="height: 116px;">500<br><span style="font-size: 18px;">Acheter des Fans Facebook</span><br></div>
                                            </li>
                                            <li class="gw-go-even" data-row-index="1">
                                              <div class="gw-go-body-cell" style="height: 16px;">Remboursement Garantie</div>
                                            </li>
                                            <li data-row-index="2">
                                              <div class="gw-go-body-cell" style="height: 16px;">Vrais Utilisateurs</div>
                                            </li>
                                            <li class="gw-go-even" data-row-index="3">
                                              <div class="gw-go-body-cell" style="height: 16px;">Livraison Automatisée</div>
                                            </li>
                                          </ul>
                                          <div class="gw-go-footer-wrap">
                                            <div class="gw-go-footer-spacer"></div>
                                            <div class="gw-go-footer" style="height: 54px;">
                                              <div class="gw-go-footer-rows">
                                                <div class="gw-go-footer-row" data-row-index="0">
                                                  <div class="gw-go-footer-row-inner"><a href="' . esc_url(home_url('/')) . '" class="gw-go-btn gw-go-btn-large">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Commander&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></div>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="gw-go-col-wrap gw-go-col-wrap-1 gw-go-disable-enlarge" data-col-index="1" style="height: 525px;">
                                      <div class="gw-go-col gw-go-clean-style4 gw-go-shadow2">
                                        <div class="gw-go-col-inner">
                                          <div class="gw-go-header gw-go-header-standard" style="font-size: 30px;"><br><br><span style="color:#FFFFFF">19€</span><br><br><img src="' . esc_url(get_theme_file_uri('/assets/images/Twitter.jpg')) . '" title="acheter des followers twitter" alt="acheter des followers twitter" class="gw-go-responsive-img-resize"></div>
                                          <ul class="gw-go-body">
                                            <li data-row-index="0">
                                              <div class="gw-go-body-cell" style="height: 116px;">1,000<br><span style="font-size: 18px;">Acheter des Followers Twitter</span></div>
                                            </li>
                                            <li class="gw-go-even" data-row-index="1">
                                              <div class="gw-go-body-cell" style="height: 16px;">Remboursement Garantie</div>
                                            </li>
                                            <li data-row-index="2">
                                              <div class="gw-go-body-cell" style="height: 16px;">Vrais Utilisateurs</div>
                                            </li>
                                            <li class="gw-go-even" data-row-index="3">
                                              <div class="gw-go-body-cell" style="height: 16px;">Livraison Automatisée</div>
                                            </li>
                                          </ul>
                                          <div class="gw-go-footer-wrap">
                                            <div class="gw-go-footer-spacer"></div>
                                            <div class="gw-go-footer" style="height: 54px;">
                                              <div class="gw-go-footer-rows">
                                                <div class="gw-go-footer-row" data-row-index="0">
                                                  <div class="gw-go-footer-row-inner"><a href="' . esc_url(home_url('/')) . '" class="gw-go-btn gw-go-btn-large">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Commander&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></div>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="gw-go-col-wrap gw-go-col-wrap-2 gw-go-disable-enlarge" data-col-index="2" style="height: 525px;">
                                      <div class="gw-go-col gw-go-clean-style4 gw-go-shadow2">
                                        <div class="gw-go-col-inner">
                                          <div class="gw-go-header gw-go-header-standard" style="font-size: 30px;"><br><br><span style="color:#FFFFFF">17€</span><br><br><img src="' . esc_url(get_theme_file_uri('/assets/images/Youtube.jpg')) . '" title="acheter des vues youtube" alt="acheter des vues youtube" class="gw-go-responsive-img-resize"></div>
                                          <ul class="gw-go-body">
                                            <li data-row-index="0">
                                              <div class="gw-go-body-cell" style="height: 116px;">1,000<br><span style="font-size: 18px;">Acheter des Vues Youtube</span></div>
                                            </li>
                                            <li class="gw-go-even" data-row-index="1">
                                              <div class="gw-go-body-cell" style="height: 16px;">Remboursement Garantie</div>
                                            </li>
                                            <li data-row-index="2">
                                              <div class="gw-go-body-cell" style="height: 16px;">Vrais Utilisateurs</div>
                                            </li>
                                            <li class="gw-go-even" data-row-index="3">
                                              <div class="gw-go-body-cell" style="height: 16px;">Livraison Automatisée</div>
                                            </li>
                                          </ul>
                                          <div class="gw-go-footer-wrap">
                                            <div class="gw-go-footer-spacer"></div>
                                            <div class="gw-go-footer" style="height: 54px;">
                                              <div class="gw-go-footer-rows">
                                                <div class="gw-go-footer-row" data-row-index="0">
                                                  <div class="gw-go-footer-row-inner"><a href="' . esc_url(home_url('/')) . '" class="gw-go-btn gw-go-btn-large">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Commander&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></div>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="gw-go-col-wrap gw-go-col-wrap-3 gw-go-disable-enlarge"
                                      data-col-index="3" style="height: 525px;">
                                      <div class="gw-go-col gw-go-clean-style4 gw-go-shadow2">
                                        <div class="gw-go-col-inner">
                                          <div class="gw-go-header gw-go-header-standard" style="font-size: 30px;"><br><br><span style="color:#FFFFFF">23€</span><br><br><img src="' . esc_url(get_theme_file_uri('/assets/images/Instagram.jpg')) . '" title="acheter des followers instagram" alt="acheter des followers instagram" class="gw-go-responsive-img-resize"></div>
                                          <ul class="gw-go-body">
                                            <li data-row-index="0">
                                              <div class="gw-go-body-cell" style="height: 116px;">2,500<br><span style="font-size: 18px;">Acheter Followers Instagram</span></div>
                                            </li>
                                            <li class="gw-go-even" data-row-index="1">
                                              <div class="gw-go-body-cell" style="height: 16px;">Remboursement Garantie</div>
                                            </li>
                                            <li data-row-index="2">
                                              <div class="gw-go-body-cell" style="height: 16px;">Vrais Utilisateurs</div>
                                            </li>
                                            <li class="gw-go-even" data-row-index="3">
                                              <div class="gw-go-body-cell" style="height: 16px;">Livraison Automatisée</div>
                                            </li>
                                          </ul>
                                          <div class="gw-go-footer-wrap">
                                            <div class="gw-go-footer-spacer"></div>
                                            <div class="gw-go-footer" style="height: 54px;">
                                              <div class="gw-go-footer-rows">
                                                <div class="gw-go-footer-row" data-row-index="0">
                                                  <div class="gw-go-footer-row-inner">
                                                    <a href="' . esc_url(home_url('/')) . '" class="gw-go-btn gw-go-btn-large">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Commander&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="wpb_column vc_column_container vc_col-sm-1 vc_col-lg-1 vc_col-md-1 vc_hidden-md">
                      <div class="vc_column-inner">
                        <div class="wpb_wrapper"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
',
            'categories'  => array( 'hero', 'call-to-action', 'pricing' ),
            'keywords'    => array( 'hero', 'pricing', 'followers', 'social' ),
        )
    );
}
add_action( 'init', 'real_followers_register_hero_pattern' );