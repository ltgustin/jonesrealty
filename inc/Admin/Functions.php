<?php
if (!defined('ABSPATH')){ die(); } //Exit if accessed directly

if (!trait_exists('Functions')) {
    trait Functions {
        /**
        /* TABLE OF CONTENTS
        //
        THEME SETUP
            ADD THEME SUPPORTS
            HEADER SIZE
            IMAGE SIZES
            REGISTER NAV MENUS
        IMAGE SIZE NAME CHANGES
        LOGIN STYLE ENQUEUE
        ADDING SKIP LINK
        CUSTOM BODY CLASSES
        OPEN GRAPH SIZE
        REMOVE DASHBOARD METABOXES
        REMOVES APPEARANCE WIDGETS
        HIDE MENUS FROM NON-ADMIN
        SIDEBAR PARAMETERS
        POST TYPE ARCHIVE MENU ITEMS
        DISABLE COMMENTS - if checked
        GRAVITY FORMS
        CUSTOM EXCERPT
        YOAST BREADCRUMBS
        SOCIAL MEDIA GET
        LTG TITLE
        MODAL START
        MODAL END
        //
        */

        public function hooks() {
            add_action('after_setup_theme', array($this, 'theme_setup'));

            add_filter('image_size_names_choose', array($this, 'image_size_normal_names'));
            add_action('login_enqueue_scripts', array($this,'login_css_ltg'));

            add_filter('wpseo_opengraph_image_size', array($this,'set_custom_open_graph_image_size'));
            add_filter('wpseo_twitter_image_size', array($this,'set_custom_open_graph_image_size'));

            add_action('wp_body_open', array($this,'ltg_skip_link'), 5);

            add_filter('body_class', array($this,'ltg_custom_body_classes'));

            add_action('admin_init', array($this, 'ltg_remove_menu_pages'));
            add_filter('dynamic_sidebar_params', array($this,'sidebar_params_ltg'),1);

            add_action('admin_head-nav-menus.php', array($this,'inject_cpt_archives_menu_meta_box'));

            // if disable comments
            if($this->get_ltg_option('ltg_setting_CommentsOff')) :
                // functions below
                add_action('admin_init', array($this, 'ltg_disable_comments_main'));
                
                // Close comments on the front-end
                add_filter('comments_open', '__return_false', 20, 2);
                add_filter('pings_open', '__return_false', 20, 2);

                // Hide existing comments
                add_filter('comments_array', '__return_empty_array', 10, 2);
            endif;

            // gform
            add_filter('gform_next_button', array($this,'form_submit_button'), 10, 2);
            add_filter('gform_previous_button', array($this,'form_submit_button'), 10, 2);
            add_filter('gform_submit_button', array($this,'form_submit_button'), 10, 2);
            add_action('gform_field_css_class', array($this,'custom_gfield_classes'), 10, 3);
            add_filter('gform_ajax_spinner_url', array($this,'gf_spinner_replace'), 10, 2);
            add_filter('gform_tabindex', array($this,'return_negative'));
            add_filter('gform_get_form_filter', array($this,'replace_gform_title_element'));
        }
        
        /**
        /* THEME SETUP
        */
        public function theme_setup() {
            load_theme_textdomain( 'ltg' );
            // ADD THEME SUPPORTS
            add_theme_support( 'post-thumbnails' );
            add_theme_support( 'html5', array('comment-list', 'comment-form', 'search-form', 'caption', 'gallery', 'script', 'style' ));
            add_theme_support( 'title-tag' );
            add_theme_support( 'automatic-feed-links' );
            // Add support for full and wide align images.
            add_theme_support( 'align-wide' );
            // Add support for editor styles.
            add_theme_support( 'editor-styles' );
            // Enqueue editor styles.
            add_editor_style( 'style-editor.css' );
            // Add support for responsive embedded content.
            add_theme_support( 'responsive-embeds' );

            // HEADER SIZE
            add_theme_support( 'custom-header', array(
                'width'            => 1600,
                'height'           => 248,
                'header-text'      => false,
                'random-default'   => true,
            ));

            add_post_type_support('page', array('excerpt')); // allow pages to have excerpts too !

            //Removals
            add_filter('wpseo_json_ld_output', '__return_false'); // removing Yoast Schema Data from displaying
            add_filter('wpseo_og_image', '__return_false'); // removing Yoast og:image
            remove_action('wp_head', 'feed_links_extra', 3); //Remove the links to the extra feeds such as category feeds
            add_action('wp_dashboard_setup', array($this, 'remove_dashboard_metaboxes')); // removes dashboard widgets
            add_action('widgets_init', array($this,'unregister_default_widgets')); // removes some widgets

            // IMAGE SIZES
            add_image_size('square', 512, 512, 1);
            add_image_size('open_graph_large', 1200, 630, 1);
            add_image_size('open_graph_small', 600, 315, 1);

            add_image_size( 'cta', 300, 300, true );
            add_image_size( 'menu_image', 300, 250, true );
            
            add_image_size( 'carousel', 650, 650, true );

            // REGISTER NAV MENUS
            register_nav_menus( array(
                'primary'   => __('Primary Menu', 'ltg' ),
                'secondary' => __('Secondary Menu', 'ltg' ),
                'mobile'    => __('Mobile Menu', 'ltg' ),
            ));
        }

        /**
        /* IMAGE SIZE NAME CHANGES
        */
        public function image_size_normal_names($sizes){
            return array_merge($sizes, array(
                'square' => 'Square',
                'open_graph_large' => 'Open Graph (Large)',
                'open_graph_small' => 'Open Graph (Small)',
            ));
        }

        /**
        /* LOGIN STYLE ENQUEUE
        */
        public function login_css_ltg() {
            wp_enqueue_style( 'custom_login', get_bloginfo('template_url').'/admin-styles.css' );
        }

        /**
        /* ADDING SKIP LINK
        */
        public function ltg_skip_link() {
            echo '<a class="skip-to-content screen-reader-text" href="#maincontent">' . esc_html__( 'Skip to the content', 'ltg' ) . '</a>';
        }

        /**
        /* CUSTOM BODY CLASSES
        */
        public function ltg_custom_body_classes( $classes ) {
            if (is_singular()) :
                $classes[] = 'singular';
                // ADD MORE HERE
            endif;

            return $classes;
        }

        /**
        /* OPEN GRAPH SIZE
        */
        function set_custom_open_graph_image_size( $img_size ) {
            return 'open_graph_large';
        }

        /**
        /* REMOVE DASHBOARD METABOXES
        */
        public function remove_dashboard_metaboxes() {
            remove_meta_box('dashboard_primary', 'dashboard', 'side'); //Wordpress News
            remove_meta_box('dashboard_secondary', 'dashboard', 'side');
            remove_meta_box('dashboard_plugins', 'dashboard', 'normal');
            remove_meta_box('dashboard_incoming_links', 'dashboard', 'normal');
            remove_meta_box('dashboard_quick_press', 'dashboard', 'side');
            // remove_meta_box('dashboard_right_now', 'dashboard', 'normal');
            remove_meta_box('dashboard_activity', 'dashboard', 'normal');
            remove_action('welcome_panel', 'wp_welcome_panel');
        }

        /**
        /* REMOVES APPEARANCE WIDGETS
        */
        public function unregister_default_widgets() {
            unregister_widget('WP_Widget_Calendar');
            unregister_widget('WP_Widget_Archives');
            unregister_widget('WP_Widget_Links');
            unregister_widget('WP_Widget_Meta');
            unregister_widget('WP_Widget_Recent_Posts');
            unregister_widget('WP_Widget_Recent_Comments');
            unregister_widget('WP_Widget_Media_Audio');
            // unregister_widget('WP_Widget_Media_Video');
            unregister_widget('WP_Widget_RSS');
            unregister_widget('WP_Widget_Tag_Cloud');
        }

        /**
        /* HIDE MENUS FROM NON-ADMIN
        */
        public function ltg_remove_menu_pages() {
            global $user_ID;

            if ($user_ID !== 1) {
                remove_menu_page('edit.php?post_type=block_lab'); // blocklab
            }

            if($this->get_ltg_option('ltg_setting_CommentsOff')) {
                remove_menu_page('edit-comments.php'); // comments
            }
        }

        /**
        /* SIDEBAR PARAMETERS
        */
        public function sidebar_params_ltg($params) {
            $params[0]['before_widget'] = '<div id="'.$params[0]['widget_id'].'" class="'. str_replace("-{$params[1]['number']}", '', $params[0]['widget_id']) .' module clearfix '. sanitize_title($params[0]['widget_name']) .'">';
            $params[0]['after_widget'] = '</div>';
            $params[0]['before_title'] = '<span class="widget-title">';
            $params[0]['after_title'] = '</span>';

            return $params;
        }


        /**
        /* POST TYPE ARCHIVE MENU ITEMS
        */
        // ADDING METABOX
        public function inject_cpt_archives_menu_meta_box() {
            add_meta_box( 'add-cpt', __( 'Archive Pages' ), array($this,'wp_nav_menu_cpt_archives_meta_box'), 'nav-menus', 'side', 'default' );
        }
        // RENDER THE METABOX
        public function wp_nav_menu_cpt_archives_meta_box($object) {
            ?>
                <div id="posttype-archive-pages" class="posttypediv">
                    <div id="tabs-panel-archive-pages" class="tabs-panel tabs-panel-active">
                        <p>These will link your users directly to your post type archives (if the post type allows)</p>
                        <ul id="archive-pages" class="categorychecklist form-no-clear">
                        <?php
                        //loop through all registered content types that have 'has-archive' enabled 
                        $post_types = get_post_types(array('has_archive' => true));
                        if($post_types){
                            $counter = -1;
                            foreach($post_types as $post_type){
                                $post_type_obj = get_post_type_object($post_type);
                                $post_type_archive_url = get_post_type_archive_link($post_type);
                                $post_type_name = $post_type_obj->labels->singular_name;
                                ?>
                                <li>
                                    <label class="menu-item-title">
                                        <input type="checkbox" class="menu-item-checkbox" name="menu-item[<?php echo esc_attr($counter); ?>][menu-item-object-id]" value="-1"/>Archive Page: <?php echo esc_html($post_type_name); ?>
                                    </label>
                                    <input type="hidden" class="menu-item-type" name="menu-item[<?php echo esc_attr($counter); ?>][menu-item-type]" value="custom"/>
                                    <input type="hidden" class="menu-item-title" name="menu-item[<?php echo esc_attr($counter); ?>][menu-item-title]" value="<?php echo esc_attr($post_type_name); ?>"/>
                                    <input type="hidden" class="menu-item-url" name="menu-item[<?php echo esc_attr($counter); ?>][menu-item-url]" value="<?php echo esc_url($post_type_archive_url); ?>"/>
                                    <input type="hidden" class="menu-item-classes" name="menu-item[<?php echo esc_attr($counter); ?>][menu-item-classes]"/>
                                </li>
                                <?php
                                $counter--;
                                }
                            }?>     
                        </ul>
                    </div>
                    <p class="button-controls">
                        <span class="add-to-menu">
                            <input type="submit" class="button-secondary submit-add-to-menu right" value="<?php esc_attr_e('Add to Menu', 'archive-pages-to-menu') ?>" name="add-post-type-menu-item" id="submit-posttype-archive-pages">
                            <span class="spinner"></span>
                        </span>
                    </p>
                </div>
                <?php
        }

        /**
        /* DISABLE COMMENTS - if checked
        */
        public function ltg_disable_comments_main() {
            // Redirect any user trying to access comments page
            global $pagenow;
            
            if ($pagenow === 'edit-comments.php') {
                wp_redirect(admin_url());
                exit;
            }

            // Remove comments metabox from dashboard
            remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

            // Disable support for comments and trackbacks in post types
            foreach (get_post_types() as $post_type) {
                if (post_type_supports($post_type, 'comments')) {
                    remove_post_type_support($post_type, 'comments');
                    remove_post_type_support($post_type, 'trackbacks');
                }
            }
        }

        /**
        /* GRAVITY FORMS
        */
       
        // GFORM SUBMIT INPUT TO A BUTTON
        public function form_submit_button( $button, $form ) {
            $dom = new DOMDocument();
            $dom->loadHTML( $button );
            $input = $dom->getElementsByTagName( 'input' )->item(0);
            $new_button = $dom->createElement( 'button' );
            $new_button_span = $dom->createElement( 'span' );
            $new_button_span->appendChild( $dom->createTextNode( $input->getAttribute( 'value' ) ) );
            $new_button->appendChild( $new_button_span );
            $input->removeAttribute( 'value' );
            foreach( $input->attributes as $attribute ) {
                    $new_button->setAttribute( $attribute->name, $attribute->value );
            }
            $current_classes = $new_button->getAttribute( 'class' );
            $current_classes = str_replace(' button', '', $current_classes );
            $current_classes .= ' btn';
            $new_button->setAttribute( 'class', $current_classes );
            $input->parentNode->replaceChild( $new_button, $input ); 
            return $dom->saveHtml( $new_button );
        }
        // CUSTOM GFIELD CLASSES BASED ON THE TYPE (to the li)
        public function custom_gfield_classes($classes, $field, $form){
            if ( $field->type !== 'hidden' ) {
                    $classes .= ' ' . $field['type'];
            }
            if((isset($field['inputs']) && is_array($field['inputs'])) || ( is_array($field['type']) && in_array($field['type'], array('select', 'radio', 'fileupload'), TRUE) )) {
                    $classes .= ' multi';
            }
            return $classes;
        }
        // SET DEFAULT GFORM AJAX SPINNER
        public function gf_spinner_replace( $image_src, $form ) {
            return  'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
        }
        // SET TABINDEX TO -1
        public function return_negative(){
            return -1;
        }
        // REPLACE GFORM TITLE WITH A SPAN
        public function replace_gform_title_element( $form_html ){
            return preg_replace("/<h3 class='gform_title'>(.*)<\/h3>/", "<strong class='gform_title'>$1</strong>", $form_html);
        }

        /**
        /* CUSTOM EXCERPT
        */
        public function ltg_excerpt($limit) {
            $excerpt = explode(' ', get_the_excerpt(), $limit);
            if (count($excerpt)>=$limit) {
                array_pop($excerpt);
                $excerpt = implode(" ",$excerpt).'...';
            } else {
                $excerpt = implode(" ",$excerpt);
            }
                $excerpt = preg_replace('`[[^]]*]`','',$excerpt);
            return $excerpt;
        }

        /**
        /* YOAST BREADCRUMBS
        */
        public function ltg_yoast_breadcrumbs() {
            if (function_exists('yoast_breadcrumb')) : yoast_breadcrumb('<div class="crumbs container">','</div>'); endif;
        }

        /**
        /* SOCIAL MEDIA GET
        */
        public function get_social_media() {
            $social_array = array('f','t','l','y','i','p');
            $social_array_final = array();

            $i = 0;
            foreach($social_array as $s) :
                $social_check = $this->get_ltg_option('social_'.$s);
                if($social_check) {
                    $social_array_final[$i]['url'] = $social_check;
                    $social_array_final[$i]['class'] = $s;
                }
            $i++; endforeach;

            if(!$social_array_final) return;

            ob_start();            
            echo '<ul class="social-nav nav">';
                foreach($social_array_final as $social):
                    echo '<li><a class="'.esc_attr($social['class']).'" target="_blank" href="'.esc_url($social['url']).'">'.esc_html(strtoupper($social['class'])).'</a></li>';
                endforeach;
            echo '</ul>';
            $content = ob_get_contents();
            ob_end_clean();
            echo wp_kses_post($content);
        }

        /**
        /* SOCIAL SHARE
        */
       public function share($networks=array('facebook','twitter','email','pinterest','linkedin'), $id=false) {
            if ( empty($id) ){
                $id = get_the_id();
            }

            $encoded_url = urlencode(get_permalink($id)); 
            $encoded_title = urlencode(get_the_title($id));

            echo '<ul class="social-share">';

                foreach($networks as $network) :
                    if(in_array($network, array('facebook','fb'), TRUE)) :
                        echo '<li><a href="https://www.facebook.com/sharer.php?u='.$encoded_url.'" class="nw" rel="noopener">
                        <span class="icon">F</span></a></li>';
                    endif;

                    if(in_array($network, array('twitter','tw'), TRUE)) :
                        echo '<li><a href="https://twitter.com/intent/tweet?text='.esc_attr($encoded_title).'&url='.$encoded_url.'" class="nw" rel="noopener"><span class="icon">T</span></a></li>';
                    endif;

                    if(in_array($network, array('email','em'), TRUE)) :
                        echo '<li><a target="_blank" rel="noopener" href="mailto:?subject='.esc_attr(get_the_title($id)).'&body='.$encoded_url.'"><span class="icon">E</span></a></li>';
                    endif;

                    if(in_array($network, array('pinterest','pin'), TRUE)) :
                        echo '<li><a href="http://pinterest.com/pin/create/button/?url='.$encoded_url.'" class="nw" rel="noopener"><span class="icon">P</span></a></li>';
                    endif;

                    if(in_array($network, array('linkedin','li'), TRUE)) :
                        echo '<li><a href="https://www.linkedin.com/sharing/share-offsite/?url='.$encoded_url.'" class="nw" rel="noopener"><span class="icon">L</span></a></li>';
                    endif;
                endforeach;
            echo '</ul>';
       }

       /**
       /* ltg TITLE
       */
       public function ltg_title() {
            $intro_title = get_post_meta(get_the_ID(), '_ltg_custom_page_custom_heading',true);

            echo '<h1 class="intro-page-title">';
                if (is_singular()) {
                    if($intro_title) {
                        echo esc_html($intro_title);
                    } else {
                        echo esc_html(get_the_title());
                    }
                } elseif (is_search()) {
                    echo 'Search results for ';
                    echo '<span class="search-terms">"';
                    echo get_search_query();
                    echo '"</span>';
                // is taxonomy page
                } elseif (is_tax() || is_category() || is_tag()) {
                    echo single_term_title('',false);
                // post type archives
                } elseif (is_post_type_archive()) {
                    echo post_type_archive_title('', false);
                // blog page
                } elseif (is_home()) {
                    $posts_page = get_option( 'page_for_posts' );
                    $intro_title = get_post_meta($posts_page, '_ltg_custom_page_custom_heading',true);
                    if($intro_title) {
                        echo esc_html($intro_title);
                    } else {
                        echo esc_html(get_post($posts_page)->post_title);
                    }
                } elseif (is_404()) {
                    echo 'Page Not Found';
                } elseif (is_year()) {
                    echo get_the_date('Y');
                } elseif (is_month()) {
                    echo get_the_date('F Y');
                } elseif (is_day()) {
                    echo get_the_date();
                }
            echo '</h1>';
       }

        /**
        * MODAL START
        * id = the modal id, this allows you to have multiple on a page
        * titleText = the title. OPTIONAL ()
        * embed = adds a wrapping element around the body, allows for scalable iframes. the content should ONLY be a youtube/vimeo iframe
        * padding = false will remove padding - should only be used with embeds
        */
        public function ltg_modal_start($id='modal1', $titleText=null, $embed=false, $padding=true) {
            $titleID = '';

            $padding = $padding ? '' : 'no-padding ';

            if($titleText) :
                $titleID = str_replace(' ', '_', strtolower($titleText));
                $title = '<div class="modal__title" id="'.$titleID.'">'.$titleText.'</div>';
            endif;

            $start = '<div id="'.$id.'" class="modal" aria-hidden="true">';
            $start .= '<div class="modal__overlay" tabindex="-1" data-micromodal-close>';
                $start .= '<div class="'.$padding.'modal__container" role="dialog" aria-modal="true" aria-labelledby="'.$titleID.'">';
                // header
                if($titleText) :
                    $start .= $title;
                endif;

                $start .= '<button class="modal__close" aria-label="Close modal" data-micromodal-close>X</button>';

                $start .= '<div class="modal__content" id="'.$titleID.'_content">';

                if($embed) :
                    $start .= '<div class="iframe-container">';
                endif;

            return $start;
        }

        /**
        * MODAL END
        */
        public function ltg_modal_end($embed=false) {
            $end = '';
            if($embed) :
                $end .= '</div>';
            endif;
            $end .= '</div></div></div></div>';
            return $end;
        }

       /**
       /* HEX TO RGB
       */
        function hex2rgb($hex) {
            $hex = str_replace("#", "", $hex);

            if(strlen($hex) === 3) {
                $r = hexdec(substr($hex,0,1).substr($hex,0,1));
                $g = hexdec(substr($hex,1,1).substr($hex,1,1));
                $b = hexdec(substr($hex,2,1).substr($hex,2,1));
            } else {
                $r = hexdec(substr($hex,0,2));
                $g = hexdec(substr($hex,2,2));
                $b = hexdec(substr($hex,4,2));
            }
            $rgb = array($r, $g, $b);
            return implode(",", $rgb); // returns the rgb values separated by commas
            // return $rgb; // returns an array with the rgb values
        }
    }
}