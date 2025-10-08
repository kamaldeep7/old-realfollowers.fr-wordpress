<!DOCTYPE html>
<html <?php language_attributes(); ?> lang="fr-FR">
    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
        <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
        <meta name="description" content="<?php bloginfo('description'); ?>">
        <meta name="robots" content="noodp">
        <link rel="canonical" href="<?php echo esc_url(home_url('/')); ?>">

        <!-- Open Graph / Facebook -->
        <meta property="og:locale" content="fr_FR">
        <meta property="og:type" content="website">
        <meta property="og:title" content="<?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?>">
        <meta property="og:description" content="<?php bloginfo('description'); ?>">
        <meta property="og:url" content="<?php echo esc_url(home_url('/')); ?>">
        <meta property="og:site_name" content="<?php bloginfo('name'); ?>">
        <meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/assets/images/realfollowers.png">
        
        <!-- Twitter -->
        <meta name="twitter:card" content="summary">
        <meta name="twitter:description" content="<?php bloginfo('description'); ?>">
        <meta name="twitter:title" content="<?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?>">
        <meta name="twitter:image" content="<?php echo get_template_directory_uri(); ?>/assets/images/realfollowers.png">
        
        <?php wp_head(); ?>
        
        <!-- Custom CSS -->
        <style type="text/css" id="optimize_mikado_modules-inline-css">
            .mkdf-grid-1300 .mkdf-drop-down .wide .second>.inner>ul {
                width: 370px;
            }

            .mkdf-woocommerce-page .woocommerce-error {
                display: none;
            }

            input {
                height: 30px;
                font-size: 20px;
            }

            .mkdf-btn.mkdf-btn-medium,
            .post-password-form input[type=submit],
            .woocommerce .button,
            input.wpcf7-form-control.wpcf7-submit {
                min-width: 145px;
                height: 100%;
            }

            .thumbnails {
                text-align: center
            }

            .woocommerce #content div.product div.thumbnails a,
            .woocommerce div.product div.thumbnails a,
            .woocommerce-page #content div.product div.thumbnails a,
            .woocommerce-page div.product div.thumbnails a {
                float: none;
                display: inline-block
            }
        </style>
        <style>
            .page-id-3167 .mkdf-content .mkdf-content-inner>.mkdf-container>.mkdf-container-inner,
            .page-id-3167 .mkdf-content .mkdf-content-inner>.mkdf-full-width>.mkdf-full-width-inner {
                padding: 0 !important;
            }

            .fluidvids {
                width: 100%;
                max-width: 100%;
                position: relative;
            }

            .fluidvids-item {
                position: absolute;
                top: 0px;
                left: 0px;
                width: 100%;
                height: 100%;
            }
        </style>

        <style data-type="vc_shortcodes-custom-css">
            .vc_custom {
                padding-top: 40px !important;
                padding-bottom: 5px !important;
                background: #fbfbfc url(<?php echo esc_url(get_template_directory_uri() . '/assets/images/geteasylikesbackground_bg.png'); ?>) !important;
            }

            .vc_custom_1463240885479 {
                background-color: #262626 !important;
            }

            .vc_custom_1461090502162 {
                padding-top: 45px !important;
                padding-bottom: 45px !important;
                background-color: #f2f2f2 !important;
            }

            .vc_custom_1460894817518 {
                padding-top: 50px !important;
                padding-bottom: 25px !important;
                background-color: #fbfbfc !important;
            }

            .vc_custom_1460894823617 {
                padding-top: 20px !important;
                padding-bottom: 25px !important;
                background-color: #fbfbfc !important;
            }

            .vc_custom_1460908697683 {
                padding-top: 55px !important;
                background-color: #edeeef !important;
            }

            .vc_custom_1466935986858 {
                padding-top: 40px !important;
                padding-bottom: 5px !important;
                background-color: #fbfbfc !important;
            }

            .vc_custom_1460887264289 {
                padding-right: 3% !important;
            }
        </style>
        <noscript>
            <style>
                .wpb_animate_when_almost_visible {
                    opacity: 1;
                }
            </style>
        </noscript>
    </head>

    <body
        <?php body_class('home page-template page-template-full-width page-template-full-width-php page page-id-3167 mkd-core-1.1 woocommerce-js optimizewp-ver-1.2 mkdf-smooth-scroll mkdf-smooth-page-transitions mkdf-mimic-ajax mkdf-grid-1300 mkdf-header-standard mkdf-sticky-header-on-scroll-down-up mkdf-default-mobile-header mkdf-sticky-up-mobile-header mkdf-dropdown-default mkdf-header-style-on-scroll mkdf-side-area-uncovered-from-content wpb-js-composer js-comp-ver-4.11.1 vc_responsive'); ?>
        itemscope
        itemtype="http://schema.org/WebPage"
    >
        <!-- Side Menu -->
        <section class="mkdf-side-menu right" style="overflow-y: hidden; outline: none;" tabindex="0">
            <div class="mkdf-close-side-menu-holder">
                <div class="mkdf-close-side-menu-holder-inner">
                    <a href="#" target="_self" class="mkdf-close-side-menu">
                        <span aria-hidden="true" class="icon_close"></span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Loading Animation -->
        <div class="mkdf-smooth-transition-loader mkdf-mimic-ajax" style="display: none;">
            <div class="mkdf-st-loader">
                <div class="mkdf-st-loader1">
                    <div class="two_rotating_circles">
                        <div class="dot1"></div>
                        <div class="dot2"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mkdf-wrapper">
            <div class="mkdf-wrapper-inner">

                <!-- Top Bar -->
                <div class="mkdf-top-bar">
                    <div class="mkdf-grid">
                        <div class="mkdf-vertical-align-containers mkdf-33-66">
                            <div class="mkdf-position-left mkdf-top-bar-widget-area">
                                <div class="mkdf-position-left-inner mkdf-top-bar-widget-area-inner">
                                    <div class="widget widget_text mkdf-top-bar-widget">
                                        <div class="mkdf-top-bar-widget-inner">
                                            <div class="textwidget">
                                                <span style="color:#ffffff">Live Chat Support: <span style="color:#FF7E00">Lundi - Dimanche : 24h/24h</span></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mkdf-position-right mkdf-top-bar-widget-area">
                                <div class="mkdf-position-right-inner mkdf-top-bar-widget-area-inner">
                                    <div class="widget widget_text mkdf-top-bar-widget">
                                        <div class="mkdf-top-bar-widget-inner">
                                            <div class="textwidget">
                                                <span style="color:#ffffff">
                                                    <div class="mkdf-icon-list-item mkdf-icon-list-item-default-font-family">
                                                        <div class="mkdf-icon-list-icon-holder">
                                                            <div class="mkdf-icon-list-icon-holder-inner clearfix">
                                                                <i class="mkdf-icon-font-awesome fa fa-envelope-o" style="font-size:17px"></i>
                                                            </div>
                                                        </div>
                                                        <p class="mkdf-icon-list-text" style="font-weight: 600;padding-left: 10px">support@realfollowers.fr</p>
                                                    </div>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="widget widget_text mkdf-top-bar-widget">
                                        <div class="mkdf-top-bar-widget-inner">
                                            <div class="textwidget">
                                                <p><a href="<?php echo esc_url(home_url('/contact')); ?>">Support</a></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Header -->
                <header class="mkdf-page-header">
                    <div class="mkdf-menu-area">
                        <div class="mkdf-grid">
                            <div class="mkdf-vertical-align-containers">
                                <div class="mkdf-position-left">
                                    <div class="mkdf-position-left-inner">
                                        <div class="mkdf-logo-wrapper">
                                            <a href="<?php echo esc_url(home_url('/')); ?>" style="height: 24px;">
                                                <img height="48" width="398" class="mkdf-normal-logo" src="<?php echo get_template_directory_uri(); ?>/assets/images/realfollowers.png" alt="<?php bloginfo('name'); ?>">
                                                <img height="48" width="398" class="mkdf-dark-logo" src="<?php echo get_template_directory_uri(); ?>/assets/images/realfollowers.png" alt="dark logo">
                                                <img height="48" width="398" class="mkdf-light-logo" src="<?php echo get_template_directory_uri(); ?>/assets/images/realfollowers.png" alt="light logo">
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="mkdf-position-right">
                                    <div class="mkdf-position-right-inner">
                                        <nav class="mkdf-main-menu mkdf-drop-down mkdf-default-nav">
                                            <ul id="menu-main-menu-2" class="clearfix">
                                                <li id="nav-menu-item-3414" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children mkdf-menu-item-with-icon has_sub narrow">
                                                    <a href="<?php echo esc_url(home_url('/')); ?>">
                                                        <span class="item_outer">
                                                            <span class="item_inner">
                                                                <span class="menu_icon_wrapper">
                                                                    <i class="fa-brands fa-square-facebook"></i>
                                                                </span>
                                                                <span class="item_text">Facebook</span>
                                                            </span>
                                                            <span class="plus"></span>
                                                        </span>
                                                    </a>

                                                    <div class="second" style="height: 0px;">
                                                        <div class="inner">
                                                            <ul>
                                                                <li id="nav-menu-item-3427" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children sub">
                                                                    <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">POUR PAGE</span></span><span class="plus"></span><i class="mkd_menu_arrow fa fa-angle-right"></i></span></a>
                                                                    <ul>
                                                                        <li id="nav-menu-item-3642" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                            <a href="<?php echo esc_url(home_url('/acheter-des-fans-facebook/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Fans Réels &amp; Actifs</span></span><span class="plus"></span></span></a>
                                                                        </li>
                                                                        <li id="nav-menu-item-4712" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                            <a href="<?php echo esc_url(home_url('/acheter-des-fans-facebook-francais/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Fans 100% Français</span></span><span class="plus"></span></span></a>
                                                                        </li>
                                                                        <li id="nav-menu-item-4711" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                            <a href="<?php echo esc_url(home_url('/acheter-des-fans-facebook-europeens/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Fans 100% Européens</span></span><span class="plus"></span></span></a>
                                                                        </li>
                                                                        <li id="nav-menu-item-4352" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                            <a href="<?php echo esc_url(home_url('/acheter-des-revues-facebook-5-etoiles/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Notes 5 Etoiles</span></span><span class="plus"></span></span></a>
                                                                        </li>
                                                                    </ul>
                                                                </li>

                                                                <li id="nav-menu-item-3429" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children sub">
                                                                    <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">PHOTO/POST/VIDEO</span></span><span class="plus"></span><i class="mkd_menu_arrow fa fa-angle-right"></i></span></a>
                                                                    <ul>
                                                                        <li id="nav-menu-item-4354" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                            <a href="<?php echo esc_url(home_url('/acheter-des-likes-facebook/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Likes Réels</span></span><span class="plus"></span></span></a>
                                                                        </li>
                                                                        <li id="nav-menu-item-4359" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                            <a href="<?php echo esc_url(home_url('/acheter-des-vues-facebook/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Vues Vidéo (Réels)</span></span><span class="plus"></span></span></a>
                                                                        </li>
                                                                        <li id="nav-menu-item-4357" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                            <a href="<?php echo esc_url(home_url('/acheter-des-partages-facebook/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Partages</span></span><span class="plus"></span></span></a>
                                                                        </li>
                                                                    </ul>
                                                                </li>

                                                                <li id="nav-menu-item-3436" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children sub">
                                                                    <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">POUR SITE INTERNET</span></span><span class="plus"></span><i class="mkd_menu_arrow fa fa-angle-right"></i></span></a>
                                                                    <ul>
                                                                        <li id="nav-menu-item-4350" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                            <a href="<?php echo esc_url(home_url('/acheter-likes-facebook-site/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Likes (Compteur pour Site)</span></span><span class="plus"></span></span></a>
                                                                        </li>
                                                                    </ul>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>

                                                <li id="nav-menu-item-3415" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children mkdf-menu-item-with-icon has_sub narrow">
                                                    <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="menu_icon_wrapper"><i class="fa-brands fa-twitter"></i></span><span class="item_text">Twitter</span></span><span class="plus"></span></span></a>
                                                    <div class="second" style="height: 0px;">
                                                        <div class="inner">
                                                            <ul>
                                                                <li id="nav-menu-item-4360" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                    <a href="<?php echo esc_url(home_url('/acheter-des-followers-twitter/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Followers</span></span><span class="plus"></span></span></a>
                                                                </li>
                                                                <li id="nav-menu-item-4361" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                    <a href="<?php echo esc_url(home_url('/acheter-des-retweets-twitter/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Retweets</span></span><span class="plus"></span></span></a>
                                                                </li>
                                                                <li id="nav-menu-item-4362" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                    <a href="<?php echo esc_url(home_url('/acheter-des-likes-twitter/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Likes</span></span><span class="plus"></span></span></a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>

                                                <li id="nav-menu-item-3416" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children mkdf-menu-item-with-icon has_sub narrow">
                                                    <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="menu_icon_wrapper"><i class="fa-brands fa-square-instagram"></i></span><span class="item_text">Instagram</span></span><span class="plus"></span></span></a>
                                                    <div class="second" style="height: 0px;">
                                                        <div class="inner">
                                                            <ul>
                                                                <li id="nav-menu-item-4364" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                    <a href="<?php echo esc_url(home_url('/acheter-des-followers-instagram/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Followers</span></span><span class="plus"></span></span></a>
                                                                </li>
                                                                <li id="nav-menu-item-4365" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                    <a href="<?php echo esc_url(home_url('/acheter-des-likes-instagram/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Likes</span></span><span class="plus"></span></span></a>
                                                                </li>
                                                                <li id="nav-menu-item-4367" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                    <a href="<?php echo esc_url(home_url('/acheter-des-commentaires-instagram/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Commentaires</span></span><span class="plus"></span></span></a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>

                                                <li id="nav-menu-item-3417" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children mkdf-menu-item-with-icon has_sub narrow">
                                                    <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="menu_icon_wrapper"><i class="fa-brands fa-youtube"></i></span><span class="item_text">Youtube</span></span><span class="plus"></span></span></a>
                                                    <div class="second" style="height: 0px;">
                                                        <div class="inner">
                                                            <ul>
                                                                <li id="nav-menu-item-4374" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                    <a href="<?php echo esc_url(home_url('/acheter-des-vues-youtube/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Vues</span></span><span class="plus"></span></span></a>
                                                                </li>
                                                                <li id="nav-menu-item-4372" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                    <a href="<?php echo esc_url(home_url('/acheter-des-likes-youtube/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Likes</span></span><span class="plus"></span></span></a>
                                                                </li>
                                                                <li id="nav-menu-item-4371" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                    <a href="<?php echo esc_url(home_url('/acheter-des-abonnes-youtube/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Abonnés</span></span><span class="plus"></span></span></a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>

                                                <li id="nav-menu-item-3419" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children mkdf-menu-item-with-icon has_sub narrow">
                                                    <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="menu_icon_wrapper"><i class="fa-brands fa-square-vimeo"></i></span><span class="item_text">Vimeo</span></span><span class="plus"></span></span></a>
                                                    <div class="second" style="height: 0px;">
                                                        <div class="inner">
                                                            <ul>
                                                                <li id="nav-menu-item-4375" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                    <a href="<?php echo esc_url(home_url('/acheter-des-vues-vimeo/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Vues</span></span><span class="plus"></span></span></a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>

                                                <li id="nav-menu-item-3412" class="menu-item menu-item-type-post_type menu-item-object-page mkdf-menu-item-with-icon narrow">
                                                    <a href="<?php echo esc_url(home_url('/my-account/')); ?>"><span class="item_outer"><span class="item_inner"><span class="menu_icon_wrapper"><i class="menu_icon fa-sign-in fa"></i></span><span class="item_text">Mon Compte</span></span><span class="plus"></span></span></a>
                                                </li>
                                            </ul>
                                        </nav>

                                        <div class="mkdf-main-menu-widget-area">
                                            <div class="mkdf-main-menu-widget-area-inner">
                                                <div id="mkdf_woocommerce_dropdown_cart-2" class="widget widget_mkdf_woocommerce_dropdown_cart mkdf-right-from-main-menu-widget">
                                                    <div class="mkdf-right-from-main-menu-widget-inner">
                                                        <div class="mkdf-shopping-cart-outer">
                                                            <div class="mkdf-shopping-cart-inner">
                                                                <div class="mkdf-shopping-cart-header">
                                                                    <a class="mkdf-header-cart" href="<?php echo esc_url(home_url('/cart/')); ?>">
                                                                        <span class="mkdf-cart-icon"></span> <span class="mkdf-cart-count">0</span>
                                                                    </a>
                                                                    <div class="mkdf-shopping-cart-dropdown">
                                                                        <ul>
                                                                            <li class="mkdf-empty-cart">Aucun produit dans le Panier.</li>
                                                                        </ul>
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

                    <!-- Sticky Header -->
                    <div class="mkdf-sticky-header">
                        <div class="mkdf-sticky-holder">
                            <div class="mkdf-grid">
                                <div class="mkdf-vertical-align-containers">
                                    <div class="mkdf-position-left">
                                        <div class="mkdf-position-left-inner">
                                            <div class="mkdf-logo-wrapper"> 
                                                <a href="<?php echo esc_url(home_url('/')); ?>" style="height: 24px;">
                                                    <img height="48" width="398" class="mkdf-normal-logo" src="<?php echo get_template_directory_uri(); ?>/assets/images/realfollowers-sticky.png" alt="<?php bloginfo('name'); ?>">
                                                    <img height="48" width="398" class="mkdf-dark-logo" src="<?php echo get_template_directory_uri(); ?>/assets/images/realfollowers.png" alt="dark logo">
                                                    <img height="48" width="398" class="mkdf-light-logo" src="<?php echo get_template_directory_uri(); ?>/assets/images/realfollowers.png" alt="light logo">
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mkdf-position-right">
                                        <div class="mkdf-position-right-inner">
                                            <nav class="mkdf-main-menu mkdf-drop-down mkdf-sticky-nav">
                                                <ul id="menu-main-menu-3" class="clearfix">
                                                    <li id="sticky-nav-menu-item-3414" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children mkdf-menu-item-with-icon has_sub narrow">
                                                        <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="menu_icon_wrapper"><i class="fa-brands fa-square-facebook"></i></span><span class="item_text">Facebook</span></span><span class="plus"></span></span></a>
                                                        <div class="second" style="height: 0px;">
                                                            <div class="inner">
                                                                <ul>
                                                                    <li id="sticky-nav-menu-item-3427" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children sub">
                                                                        <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">POUR PAGE</span></span><span class="plus"></span><i class="mkd_menu_arrow fa fa-angle-right"></i></span></a>
                                                                        <ul>
                                                                            <li id="sticky-nav-menu-item-3642" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                                <a href="<?php echo esc_url(home_url('/acheter-des-fans-facebook/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Fans Réels &amp; Actifs</span></span><span class="plus"></span></span></a>
                                                                            </li>
                                                                            <li id="sticky-nav-menu-item-4712" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                                <a href="<?php echo esc_url(home_url('/acheter-des-fans-facebook-francais/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Fans 100% Français</span></span><span class="plus"></span></span></a>
                                                                            </li>
                                                                            <li id="sticky-nav-menu-item-4711" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                                <a href="<?php echo esc_url(home_url('/acheter-des-fans-facebook-europeens/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Fans 100% Européens</span></span><span class="plus"></span></span></a>
                                                                            </li>
                                                                            <li id="sticky-nav-menu-item-4352" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                                <a href="<?php echo esc_url(home_url('/acheter-des-revues-facebook-5-etoiles/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Notes 5 Etoiles</span></span><span class="plus"></span></span></a>
                                                                            </li>
                                                                        </ul>
                                                                    </li>

                                                                    <li id="sticky-nav-menu-item-3429" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children sub">
                                                                        <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">PHOTO/POST/VIDEO</span></span><span class="plus"></span><i class="mkd_menu_arrow fa fa-angle-right"></i></span></a>
                                                                        <ul>
                                                                            <li id="sticky-nav-menu-item-4354" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                                <a href="<?php echo esc_url(home_url('/acheter-des-likes-facebook/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Likes Réels</span></span><span class="plus"></span></span></a>
                                                                            </li>
                                                                            <li id="sticky-nav-menu-item-4359" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                                <a href="<?php echo esc_url(home_url('/acheter-des-vues-facebook/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Vues Vidéo (Réels)</span></span><span class="plus"></span></span></a>
                                                                            </li>
                                                                            <li id="sticky-nav-menu-item-4357" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                                <a href="<?php echo esc_url(home_url('/acheter-des-partages-facebook/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Partages</span></span><span class="plus"></span></span></a>
                                                                            </li>
                                                                        </ul>
                                                                    </li>

                                                                    <li id="sticky-nav-menu-item-3436" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children sub">
                                                                        <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">POUR SITE INTERNET</span></span><span class="plus"></span><i class="mkd_menu_arrow fa fa-angle-right"></i></span></a>
                                                                        <ul>
                                                                            <li id="sticky-nav-menu-item-4350" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                                <a href="<?php echo esc_url(home_url('/acheter-likes-facebook-site/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Likes (Compteur pour Site)</span></span><span class="plus"></span></span></a>
                                                                            </li>
                                                                        </ul>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>

                                                    <li id="sticky-nav-menu-item-3415" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children mkdf-menu-item-with-icon has_sub narrow">
                                                        <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="menu_icon_wrapper"><i class="fa-brands fa-square-twitter"></i></span><span class="item_text">Twitter</span></span><span class="plus"></span></span></a>
                                                        <div class="second" style="height: 0px;">
                                                            <div class="inner">
                                                                <ul>
                                                                    <li id="sticky-nav-menu-item-4360" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                        <a href="<?php echo esc_url(home_url('/acheter-des-followers-twitter/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Followers</span></span><span class="plus"></span></span></a>
                                                                    </li>
                                                                    <li id="sticky-nav-menu-item-4361" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                        <a href="<?php echo esc_url(home_url('/acheter-des-retweets-twitter/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Retweets</span></span><span class="plus"></span></span></a>
                                                                    </li>
                                                                    <li id="sticky-nav-menu-item-4362" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                        <a href="<?php echo esc_url(home_url('/acheter-des-likes-twitter/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Likes</span></span><span class="plus"></span></span></a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>

                                                    <li id="sticky-nav-menu-item-3416" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children mkdf-menu-item-with-icon has_sub narrow">
                                                        <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="menu_icon_wrapper"><i class="fa-brands fa-square-instagram"></i></span><span class="item_text">Instagram</span></span><span class="plus"></span></span></a>
                                                        <div class="second" style="height: 0px;">
                                                            <div class="inner">
                                                                <ul>
                                                                    <li id="sticky-nav-menu-item-4364" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                        <a href="<?php echo esc_url(home_url('/acheter-des-followers-instagram/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Followers</span></span><span class="plus"></span></span></a>
                                                                    </li>
                                                                    <li id="sticky-nav-menu-item-4365" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                        <a href="<?php echo esc_url(home_url('/acheter-des-likes-instagram/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Likes</span></span><span class="plus"></span></span></a>
                                                                    </li>
                                                                    <li id="sticky-nav-menu-item-4367" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                        <a href="<?php echo esc_url(home_url('/acheter-des-commentaires-instagram/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Commentaires</span></span><span class="plus"></span></span></a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>

                                                    <li id="sticky-nav-menu-item-3417" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children mkdf-menu-item-with-icon has_sub narrow">
                                                        <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="menu_icon_wrapper"><i class="fa-brands fa-youtube"></i></span><span class="item_text">Youtube</span></span><span class="plus"></span></span></a>
                                                        <div class="second" style="height: 0px;">
                                                            <div class="inner">
                                                                <ul>
                                                                    <li id="sticky-nav-menu-item-4374" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                        <a href="<?php echo esc_url(home_url('/acheter-des-vues-youtube/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Vues</span></span><span class="plus"></span></span></a>
                                                                    </li>
                                                                    <li id="sticky-nav-menu-item-4372" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                        <a href="<?php echo esc_url(home_url('/acheter-des-likes-youtube/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Likes</span></span><span class="plus"></span></span></a>
                                                                    </li>
                                                                    <li id="sticky-nav-menu-item-4371" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                        <a href="<?php echo esc_url(home_url('/acheter-des-abonnes-youtube/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Abonnés</span></span><span class="plus"></span></span></a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>

                                                    <li id="sticky-nav-menu-item-3419" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children mkdf-menu-item-with-icon has_sub narrow">
                                                        <a href="<?php echo esc_url(home_url('/')); ?>"><span class="item_outer"><span class="item_inner"><span class="menu_icon_wrapper"><i class="fa-brands fa-square-vimeo"></i></span><span class="item_text">Vimeo</span></span><span class="plus"></span></span></a>
                                                        <div class="second" style="height: 0px;">
                                                            <div class="inner">
                                                                <ul>
                                                                    <li id="sticky-nav-menu-item-4375" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                                        <a href="<?php echo esc_url(home_url('/acheter-des-vues-vimeo/')); ?>"><span class="item_outer"><span class="item_inner"><span class="item_text">Vues</span></span><span class="plus"></span></span></a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>

                                                    <li id="sticky-nav-menu-item-3412" class="menu-item menu-item-type-post_type menu-item-object-page mkdf-menu-item-with-icon narrow">
                                                        <a href="<?php echo esc_url(home_url('/my-account/')); ?>"><span class="item_outer"><span class="item_inner"><span class="menu_icon_wrapper"><i class="menu_icon fa-sign-in fa"></i></span><span class="item_text">Mon Compte</span></span><span class="plus"></span></span></a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- mobile header -->
                <header class="mkdf-mobile-header">
                    <div class="mkdf-mobile-header-inner">
                        <div class="mkdf-mobile-header-holder">
                            <div class="mkdf-grid">
                                <div class="mkdf-vertical-align-containers">

                                    <!-- hamburger icon -->
                                    <div class="mkdf-mobile-menu-opener">
                                        <a href="javascript:void(0)"> <span
                                            class="mkdf-mobile-opener-icon-holder"> <i class="mkdf-icon-font-awesome fa fa-bars"></i> </span>
                                        </a>
                                    </div>

                                    <div class="mkdf-position-center">
                                        <div class="mkdf-position-center-inner">
                                            <div class="mkdf-mobile-logo-wrapper"> 
                                                <a href="<?php echo esc_url(home_url('/')); ?>" style="height: 24px"> 
                                                    <img height="48" width="398" src="<?php echo get_template_directory_uri(); ?>/assets/images/realfollowers.png" alt="<?php bloginfo('name'); ?>">
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mkdf-position-right">
                                        <div class="mkdf-position-right-inner"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <nav class="mkdf-mobile-nav">
                            <div class="mkdf-grid">
                                <ul id="menu-main-menu-4">
                                    <li id="mobile-menu-item-3414" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children has_sub">
                                        <a href="<?php echo esc_url(home_url('/')); ?>"><span>Facebook</span></a><span class="mobile_arrow"><i class="mkdf-sub-arrow fa fa-angle-right"></i><i class="fa fa-angle-down"></i></span>
                                        <ul class="sub_menu">
                                            <li id="mobile-menu-item-3427" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children has_sub">
                                                <a href="<?php echo esc_url(home_url('/')); ?>"><span>POUR PAGE</span></a><span class="mobile_arrow"><i class="mkdf-sub-arrow fa fa-angle-right"></i><i class="fa fa-angle-down"></i></span>
                                                <ul class="sub_menu">
                                                    <li id="mobile-menu-item-3642" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                        <a href="<?php echo esc_url(home_url('/acheter-des-fans-facebook/')); ?>"><span>Fans Réels &amp; Actifs</span></a>
                                                    </li>
                                                    <li id="mobile-menu-item-4712" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                        <a href="<?php echo esc_url(home_url('/acheter-des-fans-facebook-francais/')); ?>"><span>Fans 100% Français</span></a>
                                                    </li>
                                                    <li id="mobile-menu-item-4711" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                        <a href="<?php echo esc_url(home_url('/acheter-des-fans-facebook-europeens/')); ?>"><span>Fans 100% Européens</span></a>
                                                    </li>
                                                    <li id="mobile-menu-item-4352" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                        <a href="<?php echo esc_url(home_url('/acheter-des-revues-facebook-5-etoiles/')); ?>"><span>Notes 5 Etoiles</span></a>
                                                    </li>
                                                </ul>
                                            </li>

                                            <li id="mobile-menu-item-3429" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children has_sub">
                                                <a href="<?php echo esc_url(home_url('/')); ?>"><span>PHOTO/POST/VIDEO</span></a><span class="mobile_arrow"><i class="mkdf-sub-arrow fa fa-angle-right"></i><i class="fa fa-angle-down"></i></span>
                                                <ul class="sub_menu">
                                                    <li id="mobile-menu-item-4354" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                        <a href="<?php echo esc_url(home_url('/acheter-des-likes-facebook/')); ?>"><span>Likes Réels</span></a>
                                                    </li>
                                                    <li id="mobile-menu-item-4359" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                        <a href="<?php echo esc_url(home_url('/acheter-des-vues-facebook/')); ?>"><span>Vues Vidéo (Réels)</span></a>
                                                    </li>
                                                    <li id="mobile-menu-item-4357" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                        <a href="<?php echo esc_url(home_url('/acheter-des-partages-facebook/')); ?>"><span>Partage (Réels)</span></a>
                                                    </li>
                                                </ul>
                                            </li>

                                            <li id="mobile-menu-item-3436" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children has_sub">
                                                <a href="<?php echo esc_url(home_url('/')); ?>"><span>POUR SITE INTERNET</span></a><span class="mobile_arrow"><i class="mkdf-sub-arrow fa fa-angle-right"></i><i class="fa fa-angle-down"></i></span>
                                                <ul class="sub_menu">
                                                    <li id="mobile-menu-item-4350" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                        <a href="<?php echo esc_url(home_url('/acheter-likes-facebook-site/')); ?>"><span>Likes (Compteur pour Site)</span></a>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>

                                    <li id="mobile-menu-item-3415" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children has_sub">
                                        <a href="<?php echo esc_url(home_url('/')); ?>"><span>Twitter</span></a><span class="mobile_arrow"><i class="mkdf-sub-arrow fa fa-angle-right"></i><i class="fa fa-angle-down"></i></span>
                                        <ul class="sub_menu">
                                            <li id="mobile-menu-item-4360" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                <a href="<?php echo esc_url(home_url('/acheter-des-followers-twitter/')); ?>"><span>Followers</span></a>
                                            </li>
                                            <li id="mobile-menu-item-4361" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                <a href="<?php echo esc_url(home_url('/acheter-des-retweets-twitter/')); ?>"><span>Retweets</span></a>
                                            </li>
                                            <li id="mobile-menu-item-4362" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                <a href="<?php echo esc_url(home_url('/acheter-des-likes-twitter/')); ?>"><span>Likes</span></a>
                                            </li>
                                        </ul>
                                    </li>

                                    <li id="mobile-menu-item-3416" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children has_sub">
                                        <a href="<?php echo esc_url(home_url('/')); ?>"><span>Instagram</span></a><span class="mobile_arrow"><i class="mkdf-sub-arrow fa fa-angle-right"></i><i class="fa fa-angle-down"></i></span>
                                        <ul class="sub_menu">
                                            <li id="mobile-menu-item-4364" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                <a href="<?php echo esc_url(home_url('/acheter-des-followers-instagram/')); ?>"><span>Followers</span></a>
                                            </li>
                                            <li id="mobile-menu-item-4365" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                <a href="<?php echo esc_url(home_url('/acheter-des-likes-instagram/')); ?>"><span>Likes</span></a>
                                            </li>
                                            <li id="mobile-menu-item-4367" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                <a href="<?php echo esc_url(home_url('/acheter-des-commentaires-instagram/')); ?>"><span>Commentaires</span></a>
                                            </li>
                                        </ul>
                                    </li>

                                    <li id="mobile-menu-item-3417" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children has_sub">
                                        <a href="<?php echo esc_url(home_url('/')); ?>"><span>Youtube</span></a><span class="mobile_arrow"><i class="mkdf-sub-arrow fa fa-angle-right"></i><i class="fa fa-angle-down"></i></span>
                                        <ul class="sub_menu">
                                            <li id="mobile-menu-item-4374" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                <a href="<?php echo esc_url(home_url('/acheter-des-vues-youtube/')); ?>"><span>Vues</span></a>
                                            </li>
                                            <li id="mobile-menu-item-4372" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                <a href="<?php echo esc_url(home_url('/acheter-des-likes-youtube/')); ?>"><span>Likes</span></a>
                                            </li>
                                            <li id="mobile-menu-item-4371" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                <a href="<?php echo esc_url(home_url('/acheter-des-abonnes-youtube/')); ?>"><span>Abonnés</span></a>
                                            </li>
                                        </ul>
                                    </li>

                                    <li id="mobile-menu-item-3419" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children has_sub">
                                        <a href="<?php echo esc_url(home_url('/')); ?>"><span>Vimeo</span></a><span class="mobile_arrow"><i class="mkdf-sub-arrow fa fa-angle-right"></i><i class="fa fa-angle-down"></i></span>
                                        <ul class="sub_menu">
                                            <li id="mobile-menu-item-4375" class="menu-item menu-item-type-post_type menu-item-object-page">
                                                <a href="<?php echo esc_url(home_url('/acheter-des-vues-vimeo/')); ?>"><span>Vues</span></a>
                                            </li>
                                        </ul>
                                    </li>

                                    <li id="mobile-menu-item-3412" class="menu-item menu-item-type-post_type menu-item-object-page">
                                        <a href="<?php echo esc_url(home_url('/my-account/')); ?>"><span>Mon Compte</span></a>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </header>

                <!-- scroll to top button -->
                <a id="mkdf-back-to-top" href="#">
                    <span class="mkdf-icon-stack"><i class="fa-solid fa-chevron-up"></i></span>
                    <span class="mkdf-back-to-top-inner">
                        <span class="mkdf-back-to-top-text">Top</span>
                    </span>
                </a>

                <?php
                    /**
                     * real_followers_after_header hook.
                     */
                    do_action('real_followers_after_header');
                ?>
