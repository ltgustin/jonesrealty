<?php

class Page{

    public $p = "_ltg_";
    public $post_type = "custom_page";

    function __construct() {
        add_action( 'acf/init', array($this,'page_acf_register_fields') );
    }

    function page_acf_register_fields() {
        if( ! function_exists('acf_add_local_field_group') )
                return;

        acf_add_local_field_group(array(
            'key' => 'custom_page_meta_fields_acf',
            'title' => 'Page Fields',
            'fields' => array(
                array(
                    'key' => 'custom_heading',
                    'label' => 'Custom Title (H1)',
                    'name' => 'custom_heading',
                    'type' => 'text',
                    'instructions' => 'Optional - Displays on the page instead of the Title',
                ),
                array(
                    'key' => 'custom_subheading',
                    'label' => 'Sub Heading (H2)',
                    'name' => 'custom_subheading',
                    'type' => 'text',
                    'instructions' => 'Optional - Displays as a Sub Heading at the top of the content',
                ),
                array(
                    'key' => 'custom_image',
                    'label' => 'Header Image Override',
                    'name' => 'custom_image',
                    'type' => 'image',
                    'return_format' => 'id',
                    'preview_size' => 'thumbnail',
                    'library' => 'all',
                    'min_width' => '',
                    'min_height' => '',
                    'max_width' => '',
                    'max_height' => '',
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'page',
                    ),
                ),
            ),
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'left',
            'instruction_placement' => 'label',
            'active' => true,
            'show_in_rest' => 0,
        ));
    }
}