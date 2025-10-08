<?php
/**
 * Hero Section Block Pattern 1
 *
 * @package Real_Followers
 * @since 1.0.0
 */

// Enqueue frontend styles
function real_followers_enqueue_hero_styles_6() {
    wp_enqueue_style(
        'real-followers-hero-6',
        get_theme_file_uri('assets/css/hero-section-6.css'),
        array(),
        filemtime(get_theme_file_path('assets/css/hero-section-6.css'))
    );
}
add_action('wp_enqueue_scripts', 'real_followers_enqueue_hero_styles_6');

// Add editor styles
function real_followers_add_editor_styles_6() {
    add_theme_support('editor-styles');
    add_editor_style('assets/css/hero-section-6.css');
}
add_action('after_setup_theme', 'real_followers_add_editor_styles_6');

function real_followers_register_hero_pattern_6() {
    register_block_pattern(
        'real-followers/hero-section-6',
        array(
            'title'       => esc_html__('Hero Section (Yt - Double)', 'real-followers'),
            'description' => esc_html__('A responsive hero section with a heading and pricing tables', 'real-followers'),
            'content'     => '<div class="vc_row wpb_row vc_row-fluid mkdf-section vc_custom mkdf-content-aligment-left"
                style="">
                <div class="clearfix mkdf-full-section-inner">
                  <div class="wpb_column vc_column_container vc_col-sm-1">
                    <div class="vc_column-inner ">
                      <div class="wpb_wrapper"></div>
                    </div>
                  </div>
                  <div class="wpb_column vc_column_container vc_col-sm-10">
                    <div class="vc_column-inner ">
                      <div class="wpb_wrapper">
                        <div class="vc_empty_space" style="height: 40px"><span class="vc_empty_space_inner"></span>
                        </div>
                        <div class="wpb_text_column wpb_content_element ">
                          <div class="wpb_wrapper">
                            <h1
                              style="white-space: normal; border-color: rgba(255, 255, 255, 0); text-decoration: none; font-style: normal; font-family: Oswald; color: #ffffff; font-weight: 400; font-size: 50px; text-shadow: 1px 1px 1px #333333; text-align: center;">
                              Acheter des vues Youtube</h1>
                          </div>
                        </div>
                        <div class="vc_empty_space" style="height: 30px"><span class="vc_empty_space_inner"></span>
                        </div>
                        <div class="wpb_text_column wpb_content_element ">
                          <div class="wpb_wrapper">
                            <div id="go-pricing-table-3557" style="margin-bottom:20px;">
                              <div class="gw-go gw-go-clearfix gw-go-enlarge-current gw-go-5cols" data-id="3557"
                                data-colnum="5"
                                data-equalize="{&quot;body&quot;:1,&quot;footer&quot;:1,&quot;column&quot;:1}"
                                data-views="{&quot;tp&quot;:{&quot;min&quot;:&quot;768&quot;,&quot;max&quot;:&quot;959&quot;,&quot;cols&quot;:&quot;&quot;},&quot;ml&quot;:{&quot;min&quot;:&quot;480&quot;,&quot;max&quot;:&quot;767&quot;,&quot;cols&quot;:&quot;2&quot;},&quot;mp&quot;:{&quot;min&quot;:&quot;&quot;,&quot;max&quot;:&quot;479&quot;,&quot;cols&quot;:&quot;1&quot;}}">
                                <div class="gw-go-col-wrap gw-go-col-wrap-0" data-col-index="0" style="height: 462px;">
                                  <div class="gw-go-col gw-go-clean-style5">
                                    <div class="gw-go-col-inner">
                                      <div class="gw-go-header gw-go-header-standard">
                                        <div class="gw-go-header-top">
                                          <h3>4.9€</h3>
                                        </div>
                                        <div class="gw-go-header-bottom">
                                          <div class="gw-go-price-wrap"><span>1,000</span><small>Vues Youtube</small>
                                          </div>
                                        </div>
                                      </div>
                                      <ul class="gw-go-body">
                                        <li data-row-index="0">
                                          <div class="gw-go-body-cell" style="height: 16px;">Remboursement Garantie
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="1">
                                          <div class="gw-go-body-cell" style="height: 16px;">24/7 Support</div>
                                        </li>
                                        <li data-row-index="2">
                                          <div class="gw-go-body-cell" style="height: 16px;">100% Vrais utilisateurs
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="3">
                                          <div class="gw-go-body-cell" style="height: 16px;">Compatible VEVO</div>
                                        </li>
                                        <li data-row-index="4">
                                          <div class="gw-go-body-cell" style="height: 16px;">Livraison automatisée</div>
                                        </li>
                                      </ul>
                                      <div class="gw-go-footer-wrap">
                                        <div class="gw-go-footer-spacer"></div>
                                        <div class="gw-go-footer" style="height: 42px;">
                                          <div class="gw-go-footer-rows">
                                            <div class="gw-go-footer-row" data-row-index="0">
                                              <div class="gw-go-footer-row-inner"><a
                                                  href="../product/1000-vues-youtube/"
                                                  class="gw-go-btn gw-go-btn-medium">Commander</a></div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="gw-go-col-wrap gw-go-col-wrap-1" data-col-index="1" style="height: 462px;">
                                  <div class="gw-go-col gw-go-clean-style5">
                                    <div class="gw-go-col-inner">
                                      <div class="gw-go-header gw-go-header-standard">
                                        <div class="gw-go-header-top">
                                          <h3>9.9€</h3>
                                        </div>
                                        <div class="gw-go-header-bottom">
                                          <div class="gw-go-price-wrap"><span>2,500</span><small>Vues Youtube</small>
                                          </div>
                                        </div>
                                      </div>
                                      <ul class="gw-go-body">
                                        <li data-row-index="0">
                                          <div class="gw-go-body-cell" style="height: 16px;">Remboursement Garantie
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="1">
                                          <div class="gw-go-body-cell" style="height: 16px;">24/7 Support</div>
                                        </li>
                                        <li data-row-index="2">
                                          <div class="gw-go-body-cell" style="height: 16px;">100% Vrais utilisateurs
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="3">
                                          <div class="gw-go-body-cell" style="height: 16px;">Compatible VEVO</div>
                                        </li>
                                        <li data-row-index="4">
                                          <div class="gw-go-body-cell" style="height: 16px;">Livraison automatisée</div>
                                        </li>
                                      </ul>
                                      <div class="gw-go-footer-wrap">
                                        <div class="gw-go-footer-spacer"></div>
                                        <div class="gw-go-footer" style="height: 42px;">
                                          <div class="gw-go-footer-rows">
                                            <div class="gw-go-footer-row" data-row-index="0">
                                              <div class="gw-go-footer-row-inner"><a
                                                  href="../product/2500-vues-youtube/"
                                                  class="gw-go-btn gw-go-btn-medium">Commander</a></div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="gw-go-col-wrap gw-go-col-wrap-2 gw-go-hover" data-current="1"
                                  data-col-index="2" style="height: 462px;">
                                  <div class="gw-go-col gw-go-clean-style5">
                                    <div class="gw-go-col-inner">
                                      <div class="gw-go-ribbon-right"><img
                                          src="' . esc_url(get_theme_file_uri('/assets/images/ribbon_red_right_new.png')) . '">
                                      </div>
                                      <div class="gw-go-header gw-go-header-standard">
                                        <div class="gw-go-header-top">
                                          <h3>17€</h3>
                                        </div>
                                        <div class="gw-go-header-bottom">
                                          <div class="gw-go-price-wrap"><span>5,000</span><small>Vues Youtube</small>
                                          </div>
                                        </div>
                                      </div>
                                      <ul class="gw-go-body">
                                        <li data-row-index="0">
                                          <div class="gw-go-body-cell" style="height: 16px;">Remboursement Garantie
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="1">
                                          <div class="gw-go-body-cell" style="height: 16px;">24/7 Support</div>
                                        </li>
                                        <li data-row-index="2">
                                          <div class="gw-go-body-cell" style="height: 16px;">100% Vrais utilisateurs
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="3">
                                          <div class="gw-go-body-cell" style="height: 16px;">Compatible VEVO</div>
                                        </li>
                                        <li data-row-index="4">
                                          <div class="gw-go-body-cell" style="height: 16px;">Livraison automatisée</div>
                                        </li>
                                      </ul>
                                      <div class="gw-go-footer-wrap">
                                        <div class="gw-go-footer-spacer"></div>
                                        <div class="gw-go-footer" style="height: 42px;">
                                          <div class="gw-go-footer-rows">
                                            <div class="gw-go-footer-row" data-row-index="0">
                                              <div class="gw-go-footer-row-inner"><a
                                                  href="../product/5000-vues-youtube/"
                                                  class="gw-go-btn gw-go-btn-medium">Commander</a></div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="gw-go-col-wrap gw-go-col-wrap-3" data-col-index="3" style="height: 462px;">
                                  <div class="gw-go-col gw-go-clean-style5">
                                    <div class="gw-go-col-inner">
                                      <div class="gw-go-header gw-go-header-standard">
                                        <div class="gw-go-header-top">
                                          <h3>35€</h3>
                                        </div>
                                        <div class="gw-go-header-bottom">
                                          <div class="gw-go-price-wrap"><span>10,000</span><small>Vues Youtube</small>
                                          </div>
                                        </div>
                                      </div>
                                      <ul class="gw-go-body">
                                        <li data-row-index="0">
                                          <div class="gw-go-body-cell" style="height: 16px;">Remboursement Garantie
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="1">
                                          <div class="gw-go-body-cell" style="height: 16px;">24/7 Support</div>
                                        </li>
                                        <li data-row-index="2">
                                          <div class="gw-go-body-cell" style="height: 16px;">100% Vrais utilisateurs
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="3">
                                          <div class="gw-go-body-cell" style="height: 16px;">Compatible VEVO</div>
                                        </li>
                                        <li data-row-index="4">
                                          <div class="gw-go-body-cell" style="height: 16px;">Livraison automatisée</div>
                                        </li>
                                      </ul>
                                      <div class="gw-go-footer-wrap">
                                        <div class="gw-go-footer-spacer"></div>
                                        <div class="gw-go-footer" style="height: 42px;">
                                          <div class="gw-go-footer-rows">
                                            <div class="gw-go-footer-row" data-row-index="0">
                                              <div class="gw-go-footer-row-inner"><a
                                                  href="../product/10000-vues-youtube/"
                                                  class="gw-go-btn gw-go-btn-medium">Commander</a></div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="gw-go-col-wrap gw-go-col-wrap-4" data-col-index="4" style="height: 462px;">
                                  <div class="gw-go-col gw-go-clean-style5">
                                    <div class="gw-go-col-inner">
                                      <div class="gw-go-ribbon-right"><img
                                          src="' . esc_url(get_theme_file_uri('/assets/images/ribbon_red_right_top.png')) . '">
                                      </div>
                                      <div class="gw-go-header gw-go-header-standard">
                                        <div class="gw-go-header-top">
                                          <h3>69€</h3>
                                        </div>
                                        <div class="gw-go-header-bottom">
                                          <div class="gw-go-price-wrap"><span>25,000</span><small>Vues Youtube</small>
                                          </div>
                                        </div>
                                      </div>
                                      <ul class="gw-go-body">
                                        <li data-row-index="0">
                                          <div class="gw-go-body-cell" style="height: 16px;">Remboursement Garantie
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="1">
                                          <div class="gw-go-body-cell" style="height: 16px;">24/7 Support</div>
                                        </li>
                                        <li data-row-index="2">
                                          <div class="gw-go-body-cell" style="height: 16px;">100% Vrais utilisateurs
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="3">
                                          <div class="gw-go-body-cell" style="height: 16px;">Compatible VEVO</div>
                                        </li>
                                        <li data-row-index="4">
                                          <div class="gw-go-body-cell" style="height: 16px;">Livraison automatisée</div>
                                        </li>
                                      </ul>
                                      <div class="gw-go-footer-wrap">
                                        <div class="gw-go-footer-spacer"></div>
                                        <div class="gw-go-footer" style="height: 42px;">
                                          <div class="gw-go-footer-rows">
                                            <div class="gw-go-footer-row" data-row-index="0">
                                              <div class="gw-go-footer-row-inner"><a
                                                  href="../product/25000-vues-youtube/"
                                                  class="gw-go-btn gw-go-btn-medium">Commander</a></div>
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
                        <div class="wpb_text_column wpb_content_element ">
                          <div class="wpb_wrapper">
                            <div id="go-pricing-table-4798" style="margin-bottom:20px;">
                              <div class="gw-go gw-go-clearfix gw-go-enlarge-current gw-go-5cols" data-id="4798"
                                data-colnum="5"
                                data-equalize="{&quot;body&quot;:1,&quot;footer&quot;:1,&quot;column&quot;:1}"
                                data-views="{&quot;tp&quot;:{&quot;min&quot;:&quot;768&quot;,&quot;max&quot;:&quot;959&quot;,&quot;cols&quot;:&quot;&quot;},&quot;ml&quot;:{&quot;min&quot;:&quot;480&quot;,&quot;max&quot;:&quot;767&quot;,&quot;cols&quot;:&quot;2&quot;},&quot;mp&quot;:{&quot;min&quot;:&quot;&quot;,&quot;max&quot;:&quot;479&quot;,&quot;cols&quot;:&quot;1&quot;}}">
                                <div class="gw-go-col-wrap gw-go-col-wrap-0" data-col-index="0" style="height: 462px;">
                                  <div class="gw-go-col gw-go-clean-style5">
                                    <div class="gw-go-col-inner">
                                      <div class="gw-go-header gw-go-header-standard">
                                        <div class="gw-go-header-top">
                                          <h3>99€</h3>
                                        </div>
                                        <div class="gw-go-header-bottom">
                                          <div class="gw-go-price-wrap"><span>50,000</span><small>Vues Youtube</small>
                                          </div>
                                        </div>
                                      </div>
                                      <ul class="gw-go-body">
                                        <li data-row-index="0">
                                          <div class="gw-go-body-cell" style="height: 16px;">Remboursement Garantie
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="1">
                                          <div class="gw-go-body-cell" style="height: 16px;">24/7 Support</div>
                                        </li>
                                        <li data-row-index="2">
                                          <div class="gw-go-body-cell" style="height: 16px;">100% Vrais utilisateurs
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="3">
                                          <div class="gw-go-body-cell" style="height: 16px;">Compatible VEVO</div>
                                        </li>
                                        <li data-row-index="4">
                                          <div class="gw-go-body-cell" style="height: 16px;">Livraison automatisée</div>
                                        </li>
                                      </ul>
                                      <div class="gw-go-footer-wrap">
                                        <div class="gw-go-footer-spacer"></div>
                                        <div class="gw-go-footer" style="height: 42px;">
                                          <div class="gw-go-footer-rows">
                                            <div class="gw-go-footer-row" data-row-index="0">
                                              <div class="gw-go-footer-row-inner"><a
                                                  href="../product/50000-vues-youtube/"
                                                  class="gw-go-btn gw-go-btn-medium">Commander</a></div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="gw-go-col-wrap gw-go-col-wrap-1 gw-go-hover" data-current="1"
                                  data-col-index="1" style="height: 462px;">
                                  <div class="gw-go-col gw-go-clean-style5">
                                    <div class="gw-go-col-inner">
                                      <div class="gw-go-ribbon-right"><img
                                          src="' . esc_url(get_theme_file_uri('/assets/images/ribbon_red_right_50.png')) . '">
                                      </div>
                                      <div class="gw-go-header gw-go-header-standard">
                                        <div class="gw-go-header-top">
                                          <h3>149€</h3>
                                        </div>
                                        <div class="gw-go-header-bottom">
                                          <div class="gw-go-price-wrap"><span>100,000</span><small>Vues Youtube</small>
                                          </div>
                                        </div>
                                      </div>
                                      <ul class="gw-go-body">
                                        <li data-row-index="0">
                                          <div class="gw-go-body-cell" style="height: 16px;">Remboursement Garantie
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="1">
                                          <div class="gw-go-body-cell" style="height: 16px;">24/7 Support</div>
                                        </li>
                                        <li data-row-index="2">
                                          <div class="gw-go-body-cell" style="height: 16px;">100% Vrais utilisateurs
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="3">
                                          <div class="gw-go-body-cell" style="height: 16px;">Compatible VEVO</div>
                                        </li>
                                        <li data-row-index="4">
                                          <div class="gw-go-body-cell" style="height: 16px;">Livraison automatisée</div>
                                        </li>
                                      </ul>
                                      <div class="gw-go-footer-wrap">
                                        <div class="gw-go-footer-spacer"></div>
                                        <div class="gw-go-footer" style="height: 42px;">
                                          <div class="gw-go-footer-rows">
                                            <div class="gw-go-footer-row" data-row-index="0">
                                              <div class="gw-go-footer-row-inner"><a
                                                  href="../product/100000-vues-youtube/"
                                                  class="gw-go-btn gw-go-btn-medium">Commander</a></div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="gw-go-col-wrap gw-go-col-wrap-2" data-col-index="2" style="height: 462px;">
                                  <div class="gw-go-col gw-go-clean-style5">
                                    <div class="gw-go-col-inner">
                                      <div class="gw-go-header gw-go-header-standard">
                                        <div class="gw-go-header-top">
                                          <h3>399€</h3>
                                        </div>
                                        <div class="gw-go-header-bottom">
                                          <div class="gw-go-price-wrap"><span>250,000</span><small>Vues Youtube</small>
                                          </div>
                                        </div>
                                      </div>
                                      <ul class="gw-go-body">
                                        <li data-row-index="0">
                                          <div class="gw-go-body-cell" style="height: 16px;">Remboursement Garantie
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="1">
                                          <div class="gw-go-body-cell" style="height: 16px;">24/7 Support</div>
                                        </li>
                                        <li data-row-index="2">
                                          <div class="gw-go-body-cell" style="height: 16px;">100% Vrais utilisateurs
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="3">
                                          <div class="gw-go-body-cell" style="height: 16px;">Compatible VEVO</div>
                                        </li>
                                        <li data-row-index="4">
                                          <div class="gw-go-body-cell" style="height: 16px;">Livraison automatisée</div>
                                        </li>
                                      </ul>
                                      <div class="gw-go-footer-wrap">
                                        <div class="gw-go-footer-spacer"></div>
                                        <div class="gw-go-footer" style="height: 42px;">
                                          <div class="gw-go-footer-rows">
                                            <div class="gw-go-footer-row" data-row-index="0">
                                              <div class="gw-go-footer-row-inner"><a
                                                  href="../product/250000-vues-youtube/"
                                                  class="gw-go-btn gw-go-btn-medium">Commander</a></div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="gw-go-col-wrap gw-go-col-wrap-3" data-col-index="3" style="height: 462px;">
                                  <div class="gw-go-col gw-go-clean-style5">
                                    <div class="gw-go-col-inner">
                                      <div class="gw-go-header gw-go-header-standard">
                                        <div class="gw-go-header-top">
                                          <h3>599€</h3>
                                        </div>
                                        <div class="gw-go-header-bottom">
                                          <div class="gw-go-price-wrap"><span>500,000</span><small>Vues Youtube</small>
                                          </div>
                                        </div>
                                      </div>
                                      <ul class="gw-go-body">
                                        <li data-row-index="0">
                                          <div class="gw-go-body-cell" style="height: 16px;">Remboursement Garantie
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="1">
                                          <div class="gw-go-body-cell" style="height: 16px;">24/7 Support</div>
                                        </li>
                                        <li data-row-index="2">
                                          <div class="gw-go-body-cell" style="height: 16px;">100% Vrais utilisateurs
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="3">
                                          <div class="gw-go-body-cell" style="height: 16px;">Compatible VEVO</div>
                                        </li>
                                        <li data-row-index="4">
                                          <div class="gw-go-body-cell" style="height: 16px;">Livraison automatisée</div>
                                        </li>
                                      </ul>
                                      <div class="gw-go-footer-wrap">
                                        <div class="gw-go-footer-spacer"></div>
                                        <div class="gw-go-footer" style="height: 42px;">
                                          <div class="gw-go-footer-rows">
                                            <div class="gw-go-footer-row" data-row-index="0">
                                              <div class="gw-go-footer-row-inner"><a
                                                  href="../product/500000-vues-youtube/"
                                                  class="gw-go-btn gw-go-btn-medium">Commander</a></div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="gw-go-col-wrap gw-go-col-wrap-4" data-col-index="4" style="height: 462px;">
                                  <div class="gw-go-col gw-go-clean-style5">
                                    <div class="gw-go-col-inner">
                                      <div class="gw-go-header gw-go-header-standard">
                                        <div class="gw-go-header-top">
                                          <h3>899€</h3>
                                        </div>
                                        <div class="gw-go-header-bottom">
                                          <div class="gw-go-price-wrap"><span>1,000,000</span><small>Vues
                                              Youtube</small></div>
                                        </div>
                                      </div>
                                      <ul class="gw-go-body">
                                        <li data-row-index="0">
                                          <div class="gw-go-body-cell" style="height: 16px;">Remboursement Garantie
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="1">
                                          <div class="gw-go-body-cell" style="height: 16px;">24/7 Support</div>
                                        </li>
                                        <li data-row-index="2">
                                          <div class="gw-go-body-cell" style="height: 16px;">100% Vrais utilisateurs
                                          </div>
                                        </li>
                                        <li class="gw-go-even" data-row-index="3">
                                          <div class="gw-go-body-cell" style="height: 16px;">Compatible VEVO</div>
                                        </li>
                                        <li data-row-index="4">
                                          <div class="gw-go-body-cell" style="height: 16px;">Livraison automatisée</div>
                                        </li>
                                      </ul>
                                      <div class="gw-go-footer-wrap">
                                        <div class="gw-go-footer-spacer"></div>
                                        <div class="gw-go-footer" style="height: 42px;">
                                          <div class="gw-go-footer-rows">
                                            <div class="gw-go-footer-row" data-row-index="0">
                                              <div class="gw-go-footer-row-inner"><a
                                                  href="../product/1000000-vues-youtube/"
                                                  class="gw-go-btn gw-go-btn-medium">Commander</a></div>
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
                        <div class="vc_empty_space" style="height: 20px"><span class="vc_empty_space_inner"></span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="wpb_column vc_column_container vc_col-sm-1">
                    <div class="vc_column-inner ">
                      <div class="wpb_wrapper"></div>
                    </div>
                  </div>
                </div>
              </div>',
            'categories'  => array('hero', 'call-to-action', 'pricing'),
            'keywords'    => array('hero', 'pricing', 'followers', 'social'),
        )
    );
}
add_action('init', 'real_followers_register_hero_pattern_6');