<?php
/**
 * Text Banner Block Pattern
 *
 * @package Real_Followers
 * @since 1.0.0
 */

function real_followers_register_my_account() {
    register_block_pattern(
        'real-followers/my-account',
        array(
            'title'       => esc_html__( 'My Account', 'real-followers' ),
            'description' => esc_html__( 'A banner displaying my account', 'real-followers' ),
            'content'     => '<div class="mkdf-content">
        <div class="mkdf-content-inner">
          <div class="mkdf-container">
            <div class="mkdf-container-inner clearfix">
              <div class="woocommerce">
                <h2>Connexion</h2>
                <form method="post" class="login">
                  <p class="form-row form-row-wide">
                    <label for="username">Identifiant ou adresse de messagerie <span class="required">*</span></label>
                    <input type="text" class="input-text" name="username" id="username" value=""
                      data-ddg-inputtype="credentials.username">
                  </p>
                  <p class="form-row form-row-wide">
                    <label for="password">Mot de passe <span class="required">*</span></label>
                    <input class="input-text" type="password" name="password" id="password"
                      data-ddg-inputtype="credentials.password.current">
                  </p>
                  <p class="form-row">
                    <input type="hidden" id="_wpnonce" name="_wpnonce" value="aabd7b1f99"><input type="hidden"
                      name="_wp_http_referer" value="../my-account/"> <input type="submit" class="button" name="login"
                      value="Connexion">
                    <label for="rememberme" class="inline">
                      <input name="rememberme" type="checkbox" id="rememberme" value="forever"> Se souvenir de moi
                    </label>
                  </p>
                  <p class="lost_password">
                    <!-- <a href="../my-account/lost-password/">Mot de passe perdu&nbsp;?</a> -->
                    <a href="#">Mot de passe perdu&nbsp;?</a>
                  </p>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>',
            'categories'  => array('banner', 'my-account', 'section', 'real-followers'),
            'keywords'    => array('my-account', 'banner', 'section', 'real-followers'),
        )
    );
}
add_action('init', 'real_followers_register_my_account');
