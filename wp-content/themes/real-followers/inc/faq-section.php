<?php
/**
 * FAQ Section Block Pattern - Clean Version
 */

function real_followers_register_faq_section() {
    register_block_pattern(
        'real-followers/faq-section',
        array(
            'title'       => esc_html__('FAQ Section', 'real-followers'),
            'description' => esc_html_x('A clean responsive FAQ section with collapsible items', 'Block pattern description', 'real-followers'),
            'content'     => '<!-- wp:group {"align":"full","className":"faq-section","layout":{"type":"constrained"}} -->
            <div class="wp-block-group alignfull faq-section">
                <!-- wp:group {"align":"wide","className":"faq-container"} -->
                <div class="wp-block-group alignwide faq-container">
                    <!-- wp:group {"className":"faq-item"} -->
                    <div class="wp-block-group faq-item">
                        <!-- wp:heading {"level":4,"className":"faq-question"} -->
                        <h4 class="faq-question">Est-ce que mes données personnelles restent confidentielles ?</h4>
                        <!-- /wp:heading -->
                        <!-- wp:paragraph {"className":"faq-answer"} -->
                        <p class="faq-answer">Absolument, nous prenons très au sérieux votre vie privée. Tous nos services sont 100% sûrs et anonymes, Personne ne saura jamais que vous avez commandé chez nous (à moins que vous ne leur disiez).</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:group {"className":"faq-item"} -->
                    <div class="wp-block-group faq-item">
                        <!-- wp:heading {"level":4,"className":"faq-question"} -->
                        <h4 class="faq-question">Les Followers & Abonnés sont-ils réels & actifs ?</h4>
                        <!-- /wp:heading -->
                        <!-- wp:paragraph {"className":"faq-answer"} -->
                        <p class="faq-answer">Oui, ils le sont, tous les Followers & Abonnés sont 100% réels et actifs ! Contrairement à beaucoup de nos concurrents, nous n\'utilisons pas de faux comptes pour fournir des followers. Nos followers peuvent répondre, tweeter, et interagir activement afin d\'augmenter votre crédibilité, et donc facilement passer des tests qui peuvent révéler si vos followers sont oui ou non faux.</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:group {"className":"faq-item"} -->
                    <div class="wp-block-group faq-item">
                        <!-- wp:heading {"level":4,"className":"faq-question"} -->
                        <h4 class="faq-question">Est-ce que mon mot de passe est nécessaire pour passer commande ?</h4>
                        <!-- /wp:heading -->
                        <!-- wp:paragraph {"className":"faq-answer"} -->
                        <p class="faq-answer">Absolument pas, votre mot de passe n\'est pas nécessaire et ne vous sera jamais demandé pour acheter sur RealFollowers.fr</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:group {"className":"faq-item"} -->
                    <div class="wp-block-group faq-item">
                        <!-- wp:heading {"level":4,"className":"faq-question"} -->
                        <h4 class="faq-question">Quel est le délai de livraison des commandes ?</h4>
                        <!-- /wp:heading -->
                        <!-- wp:paragraph {"className":"faq-answer"} -->
                        <p class="faq-answer">Toutes les commandes sont automatisées. Le délai moyen de livraison est de 30 minutes (7/7).</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:group {"className":"faq-item"} -->
                    <div class="wp-block-group faq-item">
                        <!-- wp:heading {"level":4,"className":"faq-question"} -->
                        <h4 class="faq-question">Est-ce que je risque de perdre mes followers / abonnés ?</h4>
                        <!-- /wp:heading -->
                        <!-- wp:paragraph {"className":"faq-answer"} -->
                        <p class="faq-answer">Les abonnés achetés sur RealFollowers ne disparaîtront pas. Comme nous utilisons les meilleures méthodes sur un réseau de très haute qualité, vous pouvez être rassuré que vos Followers & Abonnés resteront à vie. Cependant, dans le cas peu probable où vous remarquez une baisse de vos Followers, nous nous engageons à restituer la totalité des Followers gratuitement.</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:group {"className":"faq-item"} -->
                    <div class="wp-block-group faq-item">
                        <!-- wp:heading {"level":4,"className":"faq-question"} -->
                        <h4 class="faq-question">Comment puis-je demander un remboursement ?</h4>
                        <!-- /wp:heading -->
                        <!-- wp:paragraph {"className":"faq-answer"} -->
                        <p class="faq-answer">Tous nos services comprennent une garantie de remboursement à 100%. Si vous n\'êtes pas satisfait de nos services, il suffit d\'utiliser le chat en direct ou de nous contacter sur support@realfollowers.fr, et nous procéderons à un remboursement intégral dans les plus brefs délais.</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:group {"className":"faq-item"} -->
                    <div class="wp-block-group faq-item">
                        <!-- wp:heading {"level":4,"className":"faq-question"} -->
                        <h4 class="faq-question">Plus de questions ?</h4>
                        <!-- /wp:heading -->
                        <!-- wp:paragraph {"className":"faq-answer"} -->
                        <p class="faq-answer">Si oui, veuillez contacter notre équipe via le Live Chat, ou par courriel à support@realfollowers.fr</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:html -->
            <style>
                .faq-section {
                    padding: 4rem 0;
                    background: #fff;
                }
                .faq-container {
                    max-width: 800px;
                    margin: 0 auto;
                }
                .faq-item {
                    margin-bottom: 1.5rem;
                    border-bottom: 1px solid #eee;
                    padding-bottom: 1.5rem;
                }
                .faq-question {
                    margin: 0 0 0.5rem 0;
                    cursor: pointer;
                    position: relative;
                    padding-right: 2rem;
                }
                .faq-question:after {
                    content: "+";
                    position: absolute;
                    right: 0;
                    top: 50%;
                    transform: translateY(-50%);
                    font-size: 1.5rem;
                    line-height: 1;
                    transition: transform 0.3s ease;
                }
                .faq-answer {
                    margin: 0;
                    max-height: 0;
                    overflow: hidden;
                    transition: max-height 0.3s ease, margin 0.3s ease;
                }
                .faq-item.active .faq-answer {
                    margin: 0.5rem 0 0 0;
                    max-height: 1000px;
                }
                .faq-item.active .faq-question:after {
                    content: "−";
                    transform: translateY(-50%) rotate(180deg);
                }
                @media (max-width: 600px) {
                    .faq-container {
                        padding: 0 1rem;
                    }
                    .faq-question {
                        font-size: 1.1rem;
                        line-height: 1.4;
                    }
                }
            </style>
            
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const faqItems = document.querySelectorAll(".faq-item");
                    
                    // Function to handle FAQ item click
                    function handleFaqClick(item) {
                        // Close all other items
                        faqItems.forEach(otherItem => {
                            if (otherItem !== item && otherItem.classList.contains("active")) {
                                otherItem.classList.remove("active");
                            }
                        });
                        // Toggle current item
                        item.classList.toggle("active");
                    }
                    
                    // Add click event to each FAQ item
                    faqItems.forEach(item => {
                        const question = item.querySelector(".faq-question");
                        if (question) {
                            question.addEventListener("click", () => handleFaqClick(item));
                        }
                    });
                    
                    // Open first FAQ by default
                    if (faqItems.length > 0) {
                        faqItems[0].classList.add("active");
                    }
                });
            </script>
            <!-- /wp:html -->',
            'categories'  => array('faq', 'real-followers'),
            'keywords'    => array('faq', 'questions', 'real-followers', 'help'),
        )
    );
}
add_action('init', 'real_followers_register_faq_section');
