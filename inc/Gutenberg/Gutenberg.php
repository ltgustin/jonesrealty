<?php
if ( !defined('ABSPATH') ){ die(); } //Exit if accessed directly

if ( !trait_exists('Gutenberg') ){
    trait Gutenberg {
        public function hooks(){
            if ( function_exists('register_block_type') ){
                add_action('after_setup_theme', array($this,'ltg_gutenberg_use_theme_colors'));

                // custom blocks here
                add_action('init', array($this, 'ltg_add_custom_block_styles'));
                add_action('acf/init', array($this,'ltg_acf_init_block_types'));
            }
        }

        function ltg_acf_init_block_types() {
            if( function_exists('acf_register_block_type') ) {

                acf_register_block_type(array(
                    'name'              => 'hero',
                    'title'             => 'Hero',
                    'description'       => 'A custom hero block.',
                    'render_template'   => 'inc/Gutenberg/blocks/hero.php',
                    'category'          => 'design',
                    'icon'              => 'star-filled',
                    'keywords'          => array( 'hero' ),
                    'mode'              => 'preview',
                    'supports'          => array(
                        'anchor' => false,
                        'align' => false,
                        'jsx' => true,
                    ),
                ));

                acf_register_block_type(array(
                    'name'              => 'ctas',
                    'title'             => 'CTAs',
                    'description'       => 'A custom CTAs block.',
                    'render_template'   => 'inc/Gutenberg/blocks/ctas.php',
                    'category'          => 'design',
                    'icon'              => 'star-filled',
                    'keywords'          => array( 'ctas' ),
                    'mode'              => 'edit',
                    'supports'          => array(
                        'anchor' => true,
                        'align' => false,
                    ),
                ));
            }
        }

        function ltg_add_custom_block_styles() {
            
            // register_block_style('core/column', [
            //     'name' => 'border-left',
            //     'label' => 'Border Left',
            // ]);
        }

        /* - - - - - - - - - - - - - - - - - - - - - - - - - -
        /* THEME COLORS OVERRIDE
        */
        function ltg_gutenberg_use_theme_colors() {
            add_theme_support( 'disable-custom-colors' );
            add_theme_support( 'editor-gradient-presets', array() );
            add_theme_support( 'disable-custom-gradients' );
            // add_theme_support('align-wide');
            
            $color_primary = ltg()->get_ltg_option('ltg_setting_colors_primary');
            $color_secondary = ltg()->get_ltg_option('ltg_setting_colors_secondary');
            $color_tertiary = ltg()->get_ltg_option('ltg_setting_colors_tertiary');
            $color_black = ltg()->get_ltg_option('ltg_setting_colors_black');
            $color_white = ltg()->get_ltg_option('ltg_setting_colors_white');
            $color_gray = ltg()->get_ltg_option('ltg_setting_colors_gray');

            add_theme_support(
                'editor-color-palette', array(
                    array(
                        'name'  => esc_html__( 'Primary', 'ltg' ),
                        'slug' => 'primary',
                        'color' => $color_primary,
                    ),
                    array(
                        'name'  => esc_html__( 'Secondary', 'ltg' ),
                        'slug' => 'secondary',
                        'color' => $color_secondary,
                    ),
                    array(
                        'name'  => esc_html__( 'Tertiary', 'ltg' ),
                        'slug' => 'tertiary',
                        'color' => $color_tertiary,
                    ),
                    array(
                        'name'  => esc_html__( 'White', 'ltg' ),
                        'slug' => 'white',
                        'color' => $color_white,
                    ),
                    array(
                        'name'  => esc_html__( 'Black', 'ltg' ),
                        'slug' => 'black',
                        'color' => $color_black,
                    ),
                    array(
                        'name'  => esc_html__( 'Gray', 'ltg' ),
                        'slug' => 'gray',
                        'color' => $color_gray,
                    ),
                )
            );

            add_theme_support( 'editor-font-sizes', array(
                array(
                    'name' => __( 'Small', 'ltg' ),
                    'size' => 12,
                    'slug' => 'small'
                ),
                array(
                    'name' => __( 'Regular', 'ltg' ),
                    'size' => 18,
                    'slug' => 'regular'
                ),
                array(
                    'name' => __( 'Large', 'ltg' ),
                    'size' => 24,
                    'slug' => 'large'
                ),
            ) );
        }
    } // gutenberg
} // if trait