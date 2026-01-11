<?php
class HomePage{
    public $p = "_ltg_";
    public $post_type = "home_page";

    function __construct() {
        // add_action( 'acf/init', array($this,'homepage_acf_register_fields') );
    }

    function homepage_acf_register_fields(){
        if( ! function_exists('acf_add_local_field_group') )
            return;

        acf_add_local_field_group(array(
            'key' => 'custom_homepage_meta_fields_acf',
            'title' => 'Home Custom Fields',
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
                        'param' => 'page_type',
                        'operator' => '==',
                        'value' => 'front_page',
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
}