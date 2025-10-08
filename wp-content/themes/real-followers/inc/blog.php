<?php
/**
 * Text Banner Block Pattern
 *
 * @package Real_Followers
 * @since 1.0.0
 */

function real_followers_register_blog() {
    register_block_pattern(
        'real-followers/blog',
        array(
            'title'       => esc_html__( 'Blog', 'real-followers' ),
            'description' => esc_html__( 'A banner displaying blog', 'real-followers' ),
            'content'     => '<div class="mkdf-content">
        <div class="mkdf-content-inner">
          <div class="mkdf-container">
            <div class="mkdf-container-inner">
              <div class="mkdf-blog-holder mkdf-blog-type-standard " data-blog-type="standard">
                <article id="post-4912"
                  class="post-4912 post type-post status-publish format-standard hentry category-social-media category-youtube tag-video-virale tag-youtube">
                  <div class="mkdf-post-content">
                    <div class="mkdf-post-text">
                      <div class="mkdf-post-text-inner">
                        <div class="mkdf-post-info">
                          <div class="mkdf-post-info-date"><time itemprop="datePublished" datetime="2016-08-02">2 août 2016</time></div>
                          <div class="mkdf-blog-like mkdf-post-info-item"><a href="#" class="mkdf-like" id="mkdf-like-4912-157" title="Like this"><i class="fa-regular fa-heart"></i><span>0</span></a></div>
                          <div class="mkdf-post-info-comments-holder mkdf-post-info-item"><a class="mkdf-post-info-comments" href="https://realfollowers.fr/8-conseils-creer-video-virale-youtube/#respond"><span class="mkdf-post-info-comments-icon"><i class="fa-regular fa-comment"></i> </span><span itemprop="commentCount">0</span></a></div>
                          <div class="mkdf-post-info-category mkdf-post-info-item">
                            <i class="fa-solid fa-hashtag"></i><a
                              href="https://realfollowers.fr/category/social-media/"
                              rel="category tag">Social Media</a>, <a
                              href="https://realfollowers.fr/category/social-media/youtube/"
                              rel="category tag">Youtube</a>
                          </div>
                        </div>
                        <h2 itemprop="headline" class="mkdf-post-title">
                          <a itemprop="url"
                            href="https://realfollowers.fr/8-conseils-creer-video-virale-youtube/"
                            title="8 conseils pour créer une vidéo virale sur YouTube">8 conseils pour créer une vidéo virale sur YouTube</a>
                        </h2>
                        <p itemprop="description" class="mkdf-post-excerpt">YouTube est l\'agora animée du Web, où il est possible de capturer tous moments hilarants de la vie de tout les jours: D\'adorable animaux, des enfants qui disent des chose des plus stupides, des vidéos talk-show, des sketches comiques, des parodies délirantes...</p>
                      </div>
                      <div class="mkdf-author-desc clearfix">
                        <div class="mkdf-image-name"><div class="mkdf-author-image"><a href="https://realfollowers.fr/author/derision/"><img alt="" src="http://1.gravatar.com/avatar/42f21d2aff894a09b9bf741caffebc25?s=102&amp;d=mm&amp;r=g" class="avatar avatar-102 photo" height="102" width="102"></a></div><div class="mkdf-author-name-holder"><h5 class="mkdf-author-name"><a href="https://realfollowers.fr/author/derision/"><span>by</span><span itemprop="author">realfollowers</span></a></h5></div></div>
                        <div class="mkdf-share-icons">
                          <span class="mkdf-share-label">Share</span>
                          <div class="mkdf-social-share-holder mkdf-list">
                            <ul>
                              <li class="mkdf-facebook-share"><a class="mkdf-share-link" href="#" onclick="window.open("https://www.facebook.com/sharer.php?s=100&amp;p[title]=8+conseils+pour+cr%C3%A9er+une+vid%C3%A9o+virale+sur+YouTube&amp;p[summary]=YouTube+est+l%26%238217%3Bagora+anim%C3%A9e+du+Web%2C+o%C3%B9+il+est+possible+de+capturer+tous+moments+hilarants+de+la+vie+de+tout+les+jours%3A+D%26%238217%3Badorable+animaux%2C+des+enfants+qui+disent+des+chose+des+plus+stupides%2C+des+vid%C3%A9os+talk-show%2C+des+sketches+comiques%2C+des...&amp;p[url]=https%3A%2F%2Frealfollowers.fr%2F2016%2F08%2F02%2F8-conseils-creer-video-virale-youtube%2F&amp;p[images][0]=", "sharer", "toolbar=0,status=0,width=620,height=280");"><i class="fa-brands fa-facebook-f"></i></a></li>
                              <li class="mkdf-twitter-share"><a class="mkdf-share-link" href="#" onclick="window.open("https://twitter.com/home?status=https://realfollowers.fr/8-conseils-creer-video-virale-youtube/", "popupwindow", "scrollbars=yes,width=800,height=400");popUp.focus();return false;"><i class="fa-brands fa-twitter"></i></a></li>
                              <li class="mkdf-linkedin-share"><a class="mkdf-share-link" href="#" onclick="popUp=window.open("https://linkedin.com/shareArticle?mini=true&amp;url=https%3A%2F%2Frealfollowers.fr%2F2016%2F08%2F02%2F8-conseils-creer-video-virale-youtube%2F&amp;title=8+conseils+pour+cr%C3%A9er+une+vid%C3%A9o+virale+sur+YouTube", "popupwindow", "scrollbars=yes,width=800,height=400");popUp.focus();return false;"><i class="fa-brands fa-linkedin-in"></i></a></li>
                              <li class="mkdf-pinterest-share"><a class="mkdf-share-link" href="#" onclick="popUp=window.open("https://pinterest.com/pin/create/button/?url=https%3A%2F%2Frealfollowers.fr%2F2016%2F08%2F02%2F8-conseils-creer-video-virale-youtube%2F&amp;description=8 conseils pour créer une vidéo virale sur YouTube&amp;media=", "popupwindow", "scrollbars=yes,width=800,height=400");popUp.focus();return false;"><i class="fa-brands fa-pinterest-p"></i></a></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </article>
                <div class="mkdf-pagination-helper"></div>
              </div>
            </div>
          </div>
        </div>
      </div>',
            'categories'  => array('banner', 'blog', 'section', 'real-followers'),
            'keywords'    => array('blog', 'banner', 'section', 'real-followers'),
        )
    );
}
add_action('init', 'real_followers_register_blog');
