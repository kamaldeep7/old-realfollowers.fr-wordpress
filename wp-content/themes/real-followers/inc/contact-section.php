<?php
/**
 * Contact Section Block Pattern
 */

function real_followers_register_contact_section_pattern() {
    register_block_pattern(
        'real-followers/contact-section',
        array(
            'title'       => esc_html__('Contact Section', 'real-followers'),
            'description' => esc_html_x('A responsive contact section with form and information', 'Block pattern description', 'real-followers'),
            'content'     => '<!-- wp:html -->
            <div class="vc_row wpb_row vc_row-fluid mkdf-section mkdf-content-aligment-left">
                <div class="clearfix mkdf-full-section-inner">
                    <div class="wpb_column vc_column_container vc_col-sm-2">
                        <div class="vc_column-inner">
                            <div class="wpb_wrapper"></div>
                        </div>
                    </div>
                    <div class="wpb_column vc_column_container vc_col-sm-5">
                        <div class="vc_column-inner">
                            <div class="wpb_wrapper">
                                <div class="vc_empty_space" style="height: 32px"><span class="vc_empty_space_inner"></span></div>
                                
                                <div class="wpb_text_column wpb_content_element">
                                    <div class="wpb_wrapper">
                                        <h3>' . esc_html__('S\'il vous plaît utiliser le formulaire ci-dessous pour nous contacter', 'real-followers') . '</h3>
                                        <p>' . esc_html__('Vous recevrez une réponse rapide et complète de notre part.', 'real-followers') . '</p>
                                    </div>
                                </div>
                                
                                <div class="vc_empty_space" style="height: 45px"><span class="vc_empty_space_inner"></span></div>
                                
                                <div class="wpb_text_column wpb_content_element">
                                    <div class="wpb_wrapper">
                                        <div class="wpcf7">
                                            <form class="wpcf7-form">
                                                <p>' . esc_html__('Your Name (required)', 'real-followers') . '<br>
                                                    <span class="wpcf7-form-control-wrap your-name">
                                                        <input type="text" name="your-name" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false">
                                                    </span>
                                                </p>
                                                <p>' . esc_html__('Your Email (required)', 'real-followers') . '<br>
                                                    <span class="wpcf7-form-control-wrap your-email">
                                                        <input type="email" name="your-email" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-email" aria-required="true" aria-invalid="false">
                                                    </span>
                                                </p>
                                                <p>' . esc_html__('Subject', 'real-followers') . '<br>
                                                    <span class="wpcf7-form-control-wrap your-subject">
                                                        <input type="text" name="your-subject" value="" size="40" class="wpcf7-form-control wpcf7-text" aria-invalid="false">
                                                    </span>
                                                </p>
                                                <p>' . esc_html__('Your Message', 'real-followers') . '<br>
                                                    <span class="wpcf7-form-control-wrap your-message">
                                                        <textarea name="your-message" cols="40" rows="10" class="wpcf7-form-control wpcf7-textarea" aria-invalid="false"></textarea>
                                                    </span>
                                                </p>
                                                <p>
                                                    <input type="submit" value="' . esc_attr__('Send', 'real-followers') . '" class="wpcf7-form-control wpcf7-submit">
                                                    <span class="ajax-loader"></span>
                                                </p>
                                                <div class="wpcf7-response-output wpcf7-display-none"></div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="vc_empty_space" style="height: 45px"><span class="vc_empty_space_inner"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="wpb_column vc_column_container vc_col-sm-3">
                        <div class="vc_column-inner">
                            <div class="wpb_wrapper">
                                <div class="vc_empty_space" style="height: 95px"><span class="vc_empty_space_inner"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="wpb_column vc_column_container vc_col-sm-3">
                        <div class="vc_column-inner">
                            <div class="wpb_wrapper">
                                <div class="wpb_text_column wpb_content_element">
                                    <div class="wpb_wrapper">
                                        <p><strong>RealFollower</strong> est une société sympathique et compétente; nous nous efforçons de répondre à toutes vos questions le plus rapidement possible.</p>
                                        <p>Notre <strong>Foire Aux Questions</strong> est conçu pour répondre aux questions les plus fréquentes instantanément.</p>
                                        <p>Si vous ne trouvez pas vos réponses dans la <strong>F.A.Q</strong> ou si vous avez des commentaires ou des suggestions, nous vous invitons à nous contacter directement via le formulaire sur la gauche.</p>
                                        <p>Vous pouvez également utiliser le Live Chat, ou nous envoyer un message directement à <strong>support@realfollowers.fr</strong></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="wpb_column vc_column_container vc_col-sm-2">
                        <div class="vc_column-inner">
                            <div class="wpb_wrapper"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /wp:html -->',
            'categories'  => array('contact', 'real-followers'),
            'keywords'    => array('contact', 'form', 'real-followers', 'support'),
        )
    );
}
add_action('init', 'real_followers_register_contact_section_pattern');