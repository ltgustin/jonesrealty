<?php

class Post{

    public $p = "_ltg_";
    public $post_type = "post";

    function __construct() {
        //add_action( 'acf/init', array($this,'post_acf_register_fields') );

        // filter
        add_action( 'wp_ajax_ltg_filter_ajax', array($this, 'ltg_filter_ajax' ));
        add_action( 'wp_ajax_nopriv_ltg_filter_ajax', array($this, 'ltg_filter_ajax' ));

        // load more
        add_action( 'wp_ajax_load_more_ajax', array($this, 'load_more_ajax' ));
        add_action( 'wp_ajax_nopriv_load_more_ajax', array($this, 'load_more_ajax' ));
    }

    function post_acf_register_fields(){
        if( ! function_exists('acf_add_local_field_group') )
            return;

        acf_add_local_field_group(array(
            'key' => 'custom_'.$this->post_type.'_meta_fields_acf',
            'title' => 'Post Custom Fields',
            'fields' => array(
                array(
                    'key' => $this->p.$this->post_type.'_custom_field_name',
                    'label' => 'Custom Field Name',
                    'name' => 'custom_field_name',
                    'type' => 'text',
                    'instructions' => 'Instructions go here',
                    'required' => 0,
                    'default_value' => '',
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'post',
                    ),
                ),
            ),
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'left',
            'instruction_placement' => 'label',
            'hide_on_screen' => '',
            'active' => true,
            'show_in_rest' => 0,
        ));    
    }

    /* - - - - - - - - - - - - - - - - - - - - - - - - - -
    /* AJAX
    */

    function ltg_filter_ajax() {
        $posts_html = '';
        $ppp = 6;
        $orderby = 'menu_order';
        $order = 'ASC';
        $query = isset($_POST['query']) ? sanitize_text_field( wp_unslash($_POST['query'])) : '';
        $post_type = $_POST['post_type'];
        global $wp_query;

        // post
        if($post_type == 'post') {
            $orderby = 'date';
            $order = 'DESC';
            $params['post__not_in'] = get_option( 'sticky_posts' );
        }

        // HERE YOU CAN DO PT SPECIFIC PARAM ADDITIONS
        if($post_type == 'POST_TYPE') {
            $ppp = -1;
        }

        $params = array(
            'post_type'      => $post_type,
            'posts_per_page' => $ppp,
            'orderby'        => $orderby,
            'order'          => $order,    
            'post_status'    => 'publish',
        ); 

        if($query != 'all') {
            if($post_type == 'post') {
                $params['tax_query'] = array(
                    array( 
                        'taxonomy' => 'category',
                        'field'    => 'id',
                        'terms'    => $query,
                    )
                );
            } 
            // ALTERNATIVE FOR PTS
            /*
            else {
                $params['meta_query'] = array(
                    array( 
                        'key' => '_ltg_META_KEY_HERE', 
                        'value' => $query, 
                        'compare' => 'LIKE'
                    )
                );
            }
            */
        }
                
        query_posts($params);
        
        if( have_posts() ) : 
            ob_start();

            while( have_posts() ): the_post();
                if($post_type == 'post') {
                    get_template_part( 'templates/loop/loop' );
                } else {
                    get_template_part( 'templates/loop/loop', $post_type );
                }
            endwhile;
             
            $posts_html .= ob_get_contents();
            ob_end_clean();
        else:
            $posts_html .= '<p>Nothing found</p>';
        endif;

        echo wp_json_encode( array(
            'posts' => wp_json_encode( $wp_query->query_vars ),
            'max_page' => $wp_query->max_num_pages,
            'found_posts' => $wp_query->found_posts,
            'content' => $posts_html
        ));

        die();
    }

    function load_more_ajax(){
        $params = json_decode(stripslashes($_POST['query']), true);
        $params['paged'] = $_POST['page'] + 1;
        $params['post_status'] = 'publish';
        $params['post_type'] = $_POST['post_type'];
     
        // Post
        if($params['post_type'] == 'post'){
            // $params['post__not_in'] = get_option( 'sticky_posts' );
            query_posts( $params );
            if( have_posts() ) :
                while( have_posts() ): the_post();
                    get_template_part('templates/loop/loop');
                endwhile;
            endif;
        } else {
            // add in custom params for cpts if needed in here
            // HERE

            // onto the query
            query_posts( $params );
            if( have_posts() ) :
                while( have_posts() ): the_post();
                    get_template_part('templates/loop/loop', $params['post_type']);
                endwhile;
            endif;
        }
     
        die();
    }
}