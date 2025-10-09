<?php
/**
 * Social Media Section Block Pattern
 *
 * @package Real_Followers
 * @since 1.0.0
 */

// Enqueue frontend styles
function real_followers_enqueue_social_media_section_styles() {
  wp_enqueue_style(
      'real-followers-social-media-section',
      get_theme_file_uri('assets/css/social-media-section.css'),
      array(),
      filemtime(get_theme_file_path('assets/css/social-media-section.css'))
  );
}
add_action('wp_enqueue_scripts', 'real_followers_enqueue_social_media_section_styles');

// Add editor styles
function real_followers_add_social_media_section_editor_styles() {
  add_theme_support('editor-styles');
  add_editor_style('assets/css/social-media-section.css');
}
add_action('after_setup_theme', 'real_followers_add_social_media_section_editor_styles');

function real_followers_register_social_media_section() {
    register_block_pattern(
        'real-followers/social-media-section',
        array(
            'title'       => esc_html__( 'Social Media Section', 'real-followers' ),
            'description' => esc_html__( 'A section displaying social media icons', 'real-followers' ),
            'content'     => '<div
                class="vc_row wpb_row vc_row-fluid mkdf-section vc_custom_1466935986858 mkdf-content-aligment-center mkdf-grid-section">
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
                              <h2 style="text-align: center; font-weight: normal; color: #666;">Acheter des Followers
                              </h2>
                              <h2 style="text-align: center; font-size: 1.4em; font-weight: normal; color: #777;">
                                Acheter des Followers, Acheter des Vues, Acheter des Likes,&nbsp;Acheter des Abonnés.
                              </h2>
                            </div>
                          </div>
                          <div class="wpb_text_column wpb_content_element">
                            <div class="wpb_wrapper">
                              <div id="go-pricing-table-4853" style="margin-bottom:20px;">
                                <div
                                  class="gw-go gw-go-clearfix gw-go-enlarge-current gw-go-disable-box-shadow gw-go-4cols"
                                  data-id="4853" data-colnum="4"
                                  data-equalize="{&quot;column&quot;:&quot;1&quot;,&quot;body&quot;:&quot;1&quot;,&quot;footer&quot;:&quot;1&quot;}"
                                  data-views="{&quot;tp&quot;:{&quot;min&quot;:&quot;768&quot;,&quot;max&quot;:&quot;959&quot;,&quot;cols&quot;:&quot;&quot;},&quot;ml&quot;:{&quot;min&quot;:&quot;480&quot;,&quot;max&quot;:&quot;767&quot;,&quot;cols&quot;:&quot;2&quot;},&quot;mp&quot;:{&quot;min&quot;:&quot;&quot;,&quot;max&quot;:&quot;479&quot;,&quot;cols&quot;:&quot;1&quot;}}">
                                  <div class="gw-go-col-wrap gw-go-col-wrap-0 gw-go-disable-enlarge" data-col-index="0">
                                    <div class="gw-go-col gw-go-clean-style4">
                                      <div class="gw-go-col-inner">
                                        <div class="gw-go-header gw-go-header-standard" style="font-size: 30px;">
                                          <br><br><br><img src="' . esc_url(get_theme_file_uri('/assets/images/Facebook.jpg')) . '" title="acheter des likes"
                                            alt="acheter des likes" class="gw-go-responsive-img-resize"><br><br><br><br>
                                        </div>
                                        <ul class="gw-go-body">
                                          <li data-row-index="0">
                                            <div class="gw-go-body-cell"><br><a
                                                href="' . esc_url(home_url('/acheter-des-fans-facebook/')) . '">
                                                <h2 style="font-size:16px; font-weight:normal; color:#3B589C">Acheter
                                                  des Fans Facebook</h2>
                                              </a><br></div>
                                          </li>
                                        </ul>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="gw-go-col-wrap gw-go-col-wrap-1 gw-go-disable-enlarge" data-col-index="1">
                                    <div class="gw-go-col gw-go-clean-style4">
                                      <div class="gw-go-col-inner">
                                        <div class="gw-go-header gw-go-header-standard" style="font-size: 30px;">
                                          <br><br><br><img src="' . esc_url(get_theme_file_uri('/assets/images/Twitter.jpg')) . '" title="acheter des followers" alt="acheter des followers"
                                            class="gw-go-responsive-img-resize"><br><br><br><br></div>
                                        <ul class="gw-go-body">
                                          <li data-row-index="0">
                                            <div class="gw-go-body-cell"><br><a
                                                href="' . esc_url(home_url('/acheter-des-followers-twitter/')) . '">
                                                <h2 style="font-size:16px; font-weight:normal; color:#5EAADE">Acheter
                                                  des Followers Twitter</h2>
                                              </a><br></div>
                                          </li>
                                        </ul>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="gw-go-col-wrap gw-go-col-wrap-2 gw-go-disable-enlarge" data-col-index="2">
                                    <div class="gw-go-col gw-go-clean-style4">
                                      <div class="gw-go-col-inner">
                                        <div class="gw-go-header gw-go-header-standard" style="font-size: 30px;">
                                          <br><br><br><img src="' . esc_url(get_theme_file_uri('/assets/images/Youtube.jpg')) . '?2147"
                                            title="acheter des vues" alt="acheter des vues"
                                            class="gw-go-responsive-img-resize"><br><br><br><br></div>
                                        <ul class="gw-go-body">
                                          <li data-row-index="0">
                                            <div class="gw-go-body-cell"><br><a
                                                href="' . esc_url(home_url('/acheter-des-vues-youtube/')) . '">
                                                <h2 style="font-size:16px; font-weight:normal; color:#EE2829">Acheter des Vues Youtube</h2>
                                              </a><br></div>
                                          </li>
                                        </ul>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="gw-go-col-wrap gw-go-col-wrap-3 gw-go-disable-enlarge" data-col-index="3">
                                    <div class="gw-go-col gw-go-clean-style4">
                                      <div class="gw-go-col-inner">
                                        <div class="gw-go-header gw-go-header-standard" style="font-size: 30px;">
                                          <br><br><br><img src="' . esc_url(get_theme_file_uri('/assets/images/Instagram.jpg')) . '"
                                            title="acheter des followers et likes instagram"
                                            alt="acheter des followers et likes instagram"
                                            class="gw-go-responsive-img-resize"><br><br><br><br></div>
                                        <ul class="gw-go-body">
                                          <li data-row-index="0">
                                            <div class="gw-go-body-cell"><br>
                                              <a href="' . esc_url(home_url('/acheter-des-followers-instagram/')) . '">
                                                <h2 style="font-size:15px; font-weight:normal; color:#D3C1AD">Acheter des Followers Instagram</h2>
                                              </a>
                                              <br>
                                            </div>
                                          </li>
                                        </ul>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="vc_empty_space" style="height: 18px">
                            <span class="vc_empty_space_inner"></span>
                          </div>

                          <div class="wpb_text_column wpb_content_element">
                            <div class="wpb_wrapper">

                              <div class="wpsm_panel-group" id="wpsm_accordion_4877">
                                <div class="wpsm_panel wpsm_panel-default">
                                  <div class="wpsm_panel-heading" role="tab">
                                    <h4 class="wpsm_panel-title"><a data-toggle="collapse" data-parent="#wpsm_accordion_4877" href="#ac_4877_collapse1"><span class="ac_open_cl_icon fa fa-plus"></span><span class="ac_title_class">Pourquoi acheter des followers Instagram ? </span></a></h4>
                                  </div>

                                  <div id="ac_4877_collapse1" class="wpsm_panel-collapse collapse">
                                    <div class="wpsm_panel-body">
                                      <p style="text-align: left;">Instagram est une application étonnante pour partager des photos avec d\'autres personnes dans le monde entier. Instagram est accessible par des millions de personnes de chaque coin du monde. Tout le monde peut utiliser Instagram pour leurs fins personnelles et professionnelles. Vous pourriez impressionner des milliers de personnes en affichant une seule photo. Les plates-formes de réseaux sociaux comme Instagram offrent une occasion unique pour les entreprises et les organisations pour promouvoir leur image, marque et produits, pour au final, augmenter leurs profits par le biais d\'un partage de contenu avec un public plus large.</p>
                                      <p style="text-align: left;">Promouvoir une entreprise ou une personnalité via Instagram peut produire des résultats rapidement et satisfaisant. Instagram a été fait d\'une manière très travaillé pour vous permettre d\'atteindre votre public cible instantanément. Afin d\'augmenter votre visibilité et votre crédibilité, vous devez impérativement gagner plus de followers sur Instagram. Déposer une photo unique et de qualité est un facteur clé pour attirer plus de gens vers votre profil Instagram.</p>
                                      <p style="text-align: left;">Cependant gagner plus de followers et de likes sur Instagram est un processus difficile et lent. Parfois, il faut attendre plus d\'une année pour atteindre un nombre convenable de followers. De plus, rien ne garantit que les résultats seront au rendez-vous. En suivant les anciennes techniques de promotion, vous n\'atteindriez jamais votre objectif sur le marketing des réseaux sociaux, parce que la concurrence est très présente.</p>
                                      <p style="text-align: left;">Il est donc évident que Instagram est un système puissant pour atteindre plus de gens. En ayant plus de followers sur Instagram, vous pourriez facilement sensibiliser plus de gens. Ajouté à cela, si votre page ou profil dispose d\'un grand nombre d\'adeptes, il se retrouvera dans les classements de recherche plus près de la tête de la liste, encore une fois, permet toujours plus de gens à voir. Cela signifie qu\'une fois que votre nombre de followers atteint un certain point de basculement, il y aura boule de neige et vos nombres de followers et likes croîtrons organiquement. Votre profile instagram devient donc largement auto-entretenu, en supposant que vous gardez votre contenu frais, intéressant et partageable à perpétuité.</p>
                                      <p style="text-align: left;">Or, obtenir vos premiers followers de base est extrêmement difficile pour plusieurs raisons, sauf si vous avez déjà une base d\'abonnés importante sur d\'autres médias sociaux, et qu\'il vous est possible de les convaincre de vous rejoindre sur votre profile instagram.</p>
                                      <p style="text-align: left;">Cependant, il y a une solution à ce problème; il est tout à fait possible de commencer votre marketing sur Instagram avec un nombre important de followers, il vous suffit d\'<b>acheter des followers Instagram</b> , chez RealFollowers nous vous proposons de vrais Followers Instagram pour votre profile Instagram. Notre réseau de followers maintiennent une activité continue sur leur profile respectif, afin d\'assurer une crédibilité de vos followers.</p>
                                      <p style="text-align: left;">Si vous décidez d’<b>acheter des followers instagram</b>, vous obtiendrez non seulement plus de followers, mais aussi plus de commentaires, de mention "j’aimes" sur vos photos, grâce au soutien de nombreux de followers. Avec notre garantie de remboursement à 100%, vous pouvez <b>acheter des followers Instagram</b> en toute sécurité. Nous avons plusieurs forfaits pour les particuliers et pour les entreprises.</p>
                                      <p style="text-align: left;">Acheter des followers Instagram dès aujourd\'hui - Vous ne serez pas déçu !</p>
                                    </div>
                                  </div>
                                </div>

                                <div class="wpsm_panel wpsm_panel-default">
                                  <div class="wpsm_panel-heading" role="tab">
                                    <h4 class="wpsm_panel-title"><a class="collapsed" data-toggle="collapse" data-parent="#wpsm_accordion_4877" href="#ac_4877_collapse2"><span class="ac_open_cl_icon fa fa-plus"></span><span class="ac_title_class">Pourquoi acheter des vues Youtube ? </span></a></h4>
                                  </div>

                                  <div id="ac_4877_collapse2" class="wpsm_panel-collapse collapse">
                                    <div class="wpsm_panel-body">
                                      <p style="text-align: left;">YouTube est la meilleur plates-forme disponibles aujourd\'hui pour le visionnage gratuit de vidéo en ligne. Youtube possède plus d\'un milliard d\'utilisateurs actifs répartis sur 75 pays dans le monde entier. C\'est par ailleurs l\'un des meilleurs outils de marketing, mais c\'est aussi un outil très utilisé pour faire de l\'argent sur Internet.</p>
                                      <p style="text-align: left;">YouTube peut dont ouvrir de nombreuses portes pour les artistes à la recherche d\'un important contrat d\'enregistrement, les modèles qui cherchent des possibilités d\'emploi, et même des acteurs à la recherche d\'un plus grand rôle.</p>
                                      <p style="text-align: left;">Youtube reste donc un outil extrement puissant pour commercialiser et promouvoir une marque ou un produit en utilisant des stratégies de marketing créatives. Les vues sur YouTube sont importantes pour les artiste, musiciens et les entreprises. Depuis la naissance de ce site massif de partage de vidéos, YouTube à transformer des dizaine de milliers d\'individus normaux en superstars et célébrités en une seule nuit.</p>
                                      <p style="text-align: left;">Cependant, que vous soyez un podcasteur ou une entreprise, votre succès est non seulement mesurée par la qualité de vos vidéos, mais aussi, par le nombre de personnes qui regardent et suivent vos vidéos. Et il est très difficile au début d\'attirer des personnes sur votre chaine ou vidéo. Même avec un début sur Youtube avec des vidéos exceptionnelles sur votre chaîne, personne ne visionnera vos vidéo à l\'exception de quelques personnes, car la plupart des utilisateurs qui cherchent une vidéo ont une attirance pour les vidéos les plus pertinentes, c\'est à dire les vidéos avec un grand nombre de vues, car ces vues donnent à la vidéo et à son contenu de la crédibilité.</p>
                                      <p style="text-align: left;">Donc comment rendre une vidéo populaire sur Youtube au début ? Ne vous inquiétez pas, il y a une solution - vous pouvez <b>acheter des vues youtube</b>.</p>
                                      <span style="text-align: left;"><h4>Pourquoi acheter des vues Youtube sur RealFollowers.fr ?</h4></span>
                                      <p style="text-align: left;">RealFollowers est la solution à tous les problèmes que beaucoup de YouTubers ont toujours fait face. Depuis le début de RealFollowers, nous avons boosté et commercialisé avec succès certaines des vidéos les plus virales, incluant des vidéos musicales, des bandes annonces de films, des vidéos podcasts et même des vidéos publicitaire. Nous avons aidé plusieurs chanteur à obtenir d\'important contrat avec un Label de musique, des comédiens à apparaitre dans des séries télévisés, et des modèles à apparaitre en couverture de magazines.</p>
                                      <p style="text-align: left;">C\'est ce que nous faisons de mieux chez RealFollowers ! Ne vous fiez pas autre sites pour acheter des vues YouTube qui n\'offrent que la plus faible qualité de vues. Ici, nous offrons que des vues 100% réels. <b>Acheter des vues youtube</b> dès aujourd\'hui sur RealFollowers, vous ne le regretterez pas, c\'est promis !</p>
                                    </div>
                                  </div>
                                </div>

                                <div class="wpsm_panel wpsm_panel-default">
                                  <div class="wpsm_panel-heading" role="tab">
                                    <h4 class="wpsm_panel-title"><a class="collapsed" data-toggle="collapse" data-parent="#wpsm_accordion_4877" href="#ac_4877_collapse3"><span class="ac_open_cl_icon fa fa-plus"></span><span class="ac_title_class">Pourquoi acheter des fans Facebook ? </span></a></h4>
                                  </div>

                                  <div id="ac_4877_collapse3" class="wpsm_panel-collapse collapse">
                                    <div class="wpsm_panel-body">
                                      <p style="text-align: left;">Facebook est le plus grand et le plus populaire des réseaux sociaux dans le monde. Le géant Facebook a changé assez rapidement la façon dont nous traitons notre traitons notre vie privée sur internet, y compris la communication, la promotion et la gestion globale de nos vies et comment nous les partageons avec la famille, les amis et collègues de travail.</p>
                                      <p style="text-align: left;">Nous utilisons les pages Facebook pour promouvoir des produits et services, des activités, des groupes ou une personne. Pour montrer son soutien pour sa page, ou son appréciation pour des produits ou services offerts par le propriétaire de la page, un visiteur peut devenir "Fan" de la page. Le nombre de personne de "Fans" ou de "Likes" est très important pour faire de la promotion car c\'est la preuve de la popularité de ce que représente la page. Avoir plus de likes facebook est assez intéressant, car cela vous aidera à obtenir encore plus de fans sur votre page Facebook. Dans ce monde où la concurrence est rude et agressif, vous ne souhaitez pas être avec un nombre très faible de Likes sur votre page Facebook, sinon vous apparaîtrez comme nouveau dans votre domaine et indigne de confiance et d\'attention de la part des visiteurs ou des clients potentiels.</p>
                                      <p style="text-align: left;"></p>
                                      <p style="text-align: left;">Chez RealFollowers.fr, nous pouvons vous aider à augmenter votre nombre de Likes sur votre page Facebook. Acheter des likes Facebook, pour donner à votre entreprise, groupe ou marque la crédibilité que vous méritez. Cela stimulera par ailleurs les autres potentiel visiteurs à développer vos nombre de likes Facebook organiquement gràce à l\'effet de boule de neige.</p>
                                      <p></p>
                                      <span style="text-align: left;"><h4>Pourquoi acheter des likes facebook chez RealFollowers.fr ?</h4></span>
                                      <p style="text-align: left;">Si vous commencez votre recherche sur Internet, vous obtiendrez plusieurs fournisseurs de services, qui sont prêts à vendre des Likes facebook. Alors, pourquoi devriez-vous nous choisir nous? Eh bien, c\'est parce que nous vous offrons de <b>vrais Likes Facebook</b>, par opposition à ceux automatisés ou bot que délivre la majorité de nos concurrents. Acheter des likes Facebook, chez RealFollowers, c\'est la garantie d\'avoir la meilleur qualité sur le marché mais aussi une garantie de remboursement à 100% en cas de perte de Likes.</p>
                                      <p style="text-align: left;">Avec nous, vous ne devez pas vous soucier de faire pénaliser ou bannir de Facebook, parce que les Likes que nous vous livrons proviennent de compte réels, nous responctons donc la charte Facebook.</p>
                                      <p style="text-align: left;">Alors qu\'attendez-vous pour <b>acheter des likes Facebook</b> ?</p>
                                    </div>
                                  </div>
                                </div>

                                <div class="wpsm_panel wpsm_panel-default">
                                  <div class="wpsm_panel-heading" role="tab">
                                    <h4 class="wpsm_panel-title"><a class="collapsed" data-toggle="collapse" data-parent="#wpsm_accordion_4877" href="#ac_4877_collapse4"><span class="ac_open_cl_icon fa fa-plus"></span><span class="ac_title_class">Pourquoi acheter des followers Twitter ? </span></a></h4>
                                  </div>

                                  <div id="ac_4877_collapse4" class="wpsm_panel-collapse collapse">
                                    <div class="wpsm_panel-body"> <span style="font-size:14px;">
                                        <p style="text-align: left;"><span style="color: #555555;">Toute personne ayant même un peu ayant un peu de connaissances sur les réseaux sociaux ne peut pas nier l\'influence de Twitter sur la scène Internet. Il est, en effet, l\'une des plateformes la plus popluraire sure le web.</span></p>
                                        <p style="text-align: left;"><span style="color: #555555;">Twitter est une platforme très utilisée en ligne. C\'est un moyen très attrayant et divertissant qui a attiré des millions d\'utilisateurs partout dans le monde et en très grand nombre. Le message posté sur Twitter par ses membres est appelé "Tweet". Le "Retweet", quant à lui, signifie partager un tweet avec ses followers, et c\'est une caractéristique très productive de Twitter. Grâce àu Retweets, vous pouvez facilement et rapidement partager toute informations à un grand nombre d\'utilisateurs en un seul clic. Ainsi, Twitter est plein de services exclusifs et caractéristiques étonnantes pour améliorer la communication et pour rester en contact avec ses fans ou clients.</span></p>
                                        <p style="text-align: left;"><span style="color: #555555;">Vous pouvez penser que Twitter est juste une façon d\'envoyer et de recevoir des messages ou tweets, mais en réalité, c\'est aussi un excellent outil de marketing. Twitter est non seulement utilisé à des fins de divertissement, mais il peut être aussi utilisé comme un outil complet et efficace de marketing dans le but promouvoir des produits et services.</span></p>
                                        <p style="text-align: left;"><span style="color: #555555;">Twitter joue aussi un rôle essentiel dans la création, l\'augmentation et la fidélisation de votre base de clients. Il est aussi utilisé pour améliorer le classement de votre site sur les moteurs de recherche et pour augmenter la popularité de votre marque. Twitter, est sans aucun doute, un acteur de premier plan, et il est utilisé partout dans le monde, ce qui signifie que vous pouvez atteindre un nombre incalculable de clients potentiels grâce à Twitter. Vous pouvez faire de la publicité illimitée dans le entier par le biais de cette platforme si vous l\'utilisez correctement. Tout ce que vous devez faire est de vous populariser vous-même sur cette plate-forme. Mais, ce n\'est pas une tâche aussi facile que vous pouvez vous le croire, parce que la popularité sur Titter est proportionnelement lié au nombre de Followers. Cependant, lorsque vous <b>achetez des followers twitter</b>, vous pouvez facilement augmenter ce nombre.</span></p>
                                        <p style="text-align: left;"><span style="color: #555555;">Par conséquent, l\'objectif principale de tout utilisateur ou marque promoteur sur Twitter est d\'obtenir un grand nombre de followers sur Twitter. Maintenant, c\'est la partie la plus délicate; vous ne pouvez pas rassembler un grand nombre de followers par vous-même, sauf si vous avez beaucoup de temps libre et si vous n\'êtes pas pressé de lancer votre marque ou un produit. Il vous faudra beaucoup de temps, d\'effort et de la persévérance de votre part. Cependant, vous pouvez simplement choisir <b>d\'acheter des followers twitter</b> qui est une option beaucoup plus facile et plus rapide.</span></p>
                                        <p style="text-align: left;"><span style="color: #555555;">Rappelez-vous toujours que plus le nombre de followers de votre marque est grand, et plus les gens vont en entendre parler. Cependant dans la plupart des cas, il est très difficile au début d\'obtenir des followers naturellement. Voilà pourquoi vous devez <b>acheter followers Twitter ,</b> pour aider à stimuler votre marketing social.</span></p>
                                        <p style="text-align: left;"><span style="color: #555555;">En utilisant les méthodes sûrs de RealFollowers, acheter des followers Twitter, n\'a jamais été aussi simple. Vous pouvez avoir le montant de followers que vous souhaitez et ce, très rapidement et en toute sécurité. Il ya des milliers de site sur internet qui vendent des followers Twitter et il peut être très difficile pour vous de choisir. Voilà pourquoi nous avons décider de créer la société RealFollowers. Si vous <b>acheter des followers twitter</b>, nous fairons en sorte de vous fournir la meilleur qualité de followers twitter disponible sur le marché, tout en vous offrant une garantie d\'indémnisation à 100% en cas de pertes de followers. Nous nous engageons aussi à livrer toutes les commandes en moins de 12 heures.</span></p>
                                        <p style="text-align: left;"><span style="color: #555555;">Acheter des followers twitter - Vous ne serez pas déçu !</span></p>
                                      </span>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="vc_empty_space" style="height: 34px"><span class="vc_empty_space_inner"></span>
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
              </div>',
            'categories'  => array('social-media', 'section', 'real-followers'),
            'keywords'    => array('social-media', 'section', 'real-followers'),
        )
    );
}
add_action('init', 'real_followers_register_social_media_section');
