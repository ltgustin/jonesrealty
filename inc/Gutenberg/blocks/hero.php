<?php
$id = 'hero-' . $block['id'];

$image = get_field('hero_image');
$image_alt = get_post_meta($image['ID'], '_wp_attachment_image_alt', true);
echo '<div id="'.esc_attr($id).'" class="hero full">';
    echo '<div class="hero-inner container wide">';
        echo '<div class="content">';
            echo '<InnerBlocks />';
        echo '</div>';
    echo '</div>';

    echo '<div class="hero-bg">';
        echo '<img src="'.esc_url($image['url']).'" alt="'.esc_attr($image_alt).'" />';
    echo '</div>';
echo '</div>'; // block