<?php
/**
 * Hero Section Block Pattern
 *
 * @package Real_Followers
 * @since 1.0.0
 */

function real_followers_register_description_section() {
    register_block_pattern(
        'real-followers/description-section',
        array(
            'title'       => esc_html__( 'Description Section (Home)', 'real-followers' ),
            'description' => esc_html__( 'A responsive hero section with a heading and pricing tables', 'real-followers' ),
            'content'     => '<div class="vc_row wpb_row vc_row-fluid mkdf-section vc_custom_1451471591874 mkdf-content-aligment-center mkdf-grid-section"
                                style="">
                                <div class="clearfix mkdf-section-inner">
                                    <div class="mkdf-section-inner-margin clearfix">
                                        <div class="wpb_column vc_column_container vc_col-sm-12">
                                            <div class="vc_column-inner ">
                                                <div class="wpb_wrapper">
                                                    <div class="wpb_text_column wpb_content_element ">
                                                        <div class="wpb_wrapper">
                                                            <div class="mkdf-testimonial-author">
                                                                <div
                                                                    class="mkdf-iwt clearfix mkdf-iwt-icon-left mkdf-iwt-icon-tiny">
                                                                    <!-- <div class="mkdf-iwt-icon-holder"
                                                                        style="text-align: left;">
                                                                        <p><img class="attachment-full"
                                                                                title="acheter des fans facebook"
                                                                                src="' . esc_url(get_theme_file_uri('/assets/images/facebook_fan_followers_likes.png')) . '"
                                                                                alt="acheter des fans facebook"
                                                                                width="128" height="128"></p>
                                                                    </div> -->
                                                                    <div class="mkdf-iwt-content-holder" style="text-align: left; padding: 0; margin: 0;">
                                                                        <h2 class="mkdf-iwt-title-holder">Pourquoi devrais-je acheter des fans&nbsp;Facebook ?</h2>
                                                                        <div class="mkdf-iwt-text-holder" style="color: #545454; font-family: Poppins;">
                                                                            <p style="color: #545454;">Aujourd’hui, il est plus que nécessaire d’être présent sur Facebook, le réseau social numéro 1, pour promouvoir son image. Il peut être difficile de recueillir des likes, fans&nbsp;au début. Les entreprises qui affiche&nbsp;un faible nombre de&nbsp;fans&nbsp;peut laisser suggérer que votre activité est récente&nbsp;ou peu connu. Acheter des&nbsp;fans&nbsp;Facebook vous permettra d’attirer naturellement de nouveaux fans d’une manière exponentielle, grâce à l’effet boule de neige.</p>
                                                                            <p style="color: #545454;">Alors, quelles sont les principales raisons d’acheter des likes réels sur Facebook?</p>
                                                                            <p><span style="color: #545454;">1. </span><span style="color: #ff7e00;">Augmenter votre nombre de fans</span><span style="color: #545454;">&nbsp;– Quand une personne&nbsp;aime&nbsp;une page facebook, il ou elle est essentiellement d’accord avec le contenu de la&nbsp;page. Chaque fois qu’une mise à jour est faite sur la page, toutes les&nbsp;fans&nbsp;recevront un message avec la nouvelle mise à jour. Cela signifie qu’ils sont par une partie par défaut de la base d’abonnés de la société. Lorsqu’un utilisateur Facebook voit une page avec un grand nombre de fans il&nbsp;visite automatiquement la page pour vérifier si le contenu les intéresse. Si elle fait appel à eux, ils vont cliquer sur le bouton Like et ils seront abonnés à la page</span></p>
                                                                            <p style="color: #545454;">2. <span style="color: #ff7e00;">Popularité de la marque&nbsp;</span>– Lorsque les entreprises, les acteurs et les célébrités achète des fans,&nbsp;leur premier objectif est d’améliorer la popularité de la marque et de leur entreprise. Comme mentionné ci-dessus, quand les gens voient beaucoup de fans, leur curiosité est attisée. Ils vont vérifier automatiquement la page et informer les autres s’ils aiment la page. Cela garantit que la popularité de la marque et de pages augmente et se propage via le bouton “Like” et “Partager”. A mesure que cela se répand, de plus en plus d’individu vont visiter votre page et stimuler le compteur de popularité de la marque.</p>
                                                                            <p style="color: #545454;">3. <span style="color: #ff7e00;">Augmenter le nombre de visiteurs</span> – Toutes les entreprises ont leur propre site Web. Leur page Facebook fait partie d’un seul morceau de leur présence en ligne globale. Quand une entreprise choisit d’acheter des fans&nbsp;Facebook, ils assurent automatiquement que leur site Web obtient un nombre conséquent&nbsp;de visiteurs. L’augmentation du trafic signifie un meilleur classement dans les moteurs de recherche et l’augmentation des revenu.. Cela signifie aussi que la société sera en mesure de récupérer l’investissement réalisé&nbsp;du début.</p>
                                                                            <p style="color: #545454;">4. <span style="color: #ff7e00;">Une meilleure interaction avec votre&nbsp;base d’abonnés</span>&nbsp;–&nbsp;A mesure que votre&nbsp;liste de fans augmente, votre&nbsp;marque sera en mesure d’améliorer son produit. Cela peut être fait en demandant des commentaires et suggestions à vos fan directement. De meilleurs produits conduisent à une meilleure interaction et une augmentation des revenus pour l’entreprise</p>
                                                                            <p style="color: #545454;">Comme vous pouvez le voir, lorsque vous achetez des fans&nbsp;Facebook, votre entreprise sera considérer comme digne de confiance par beaucoup, qui bénéficiera grandement de l’augmentation des revenus.</p>
                                                                            <p>Si vous avez des questions, s’il vous plaît utiliser le chat en&nbsp;ligne&nbsp;ou visitez notre page de <a href="../contact">contact</a>.</p>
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
                            </div>',
            'categories'  => array( 'hero', 'description-section', 'section' ),
            'keywords'    => array( 'hero', 'description-section', 'section' ),
        )
    );
}
add_action( 'init', 'real_followers_register_description_section' );