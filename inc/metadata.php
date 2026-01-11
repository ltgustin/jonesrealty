<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" >
<link rel="profile" href="https://gmpg.org/xfn/11" />

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

<?php
/* - - - - - - - - - - - - - - - - - - - - - - - - - -
/* COLOR SETTINGS
*/
$color_primary = ltg()->get_ltg_option('ltg_setting_colors_primary');
$color_secondary = ltg()->get_ltg_option('ltg_setting_colors_secondary');
$color_black = ltg()->get_ltg_option('ltg_setting_colors_black');
$color_white = ltg()->get_ltg_option('ltg_setting_colors_white');
$color_gray = ltg()->get_ltg_option('ltg_setting_colors_gray');
$color_gray_dark = ltg()->get_ltg_option('ltg_setting_colors_gray_dark');
?>
<style>
    /* I DON'T LOVE THIS - LETS FIND A BETTER SOLUTION */
    :root { 
        --color_primary: <?php echo esc_attr($color_primary); ?>;
        --color_secondary: <?php echo esc_attr($color_secondary); ?>;
        --color_black: <?php echo esc_attr($color_black); ?>;
        --color_white: <?php echo esc_attr($color_white); ?>;
        --color_gray: <?php echo esc_attr($color_gray); ?>;
        --color_gray_dark: <?php echo esc_attr($color_gray_dark); ?>;
        /* RGB - needed to run rgba in the css */
        --color_primary_rgb: <?php echo esc_attr(ltg()->hex2rgb($color_primary)); ?>;
        --color_secondary_rgb: <?php echo esc_attr(ltg()->hex2rgb($color_secondary)); ?>;
        --color_gray_rgb: <?php echo esc_attr(ltg()->hex2rgb($color_gray)); ?>;
    }
</style>
<?php
do_action('ltg_metadata_end');