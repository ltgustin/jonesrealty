<?php
$id = 'cta_half-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

$className = 'block cta-half';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

$prefix = 'cta_half_';

echo '<div id="'.esc_attr($id).'" class="'.esc_attr($className).'">';

    $bg = get_field($prefix.'bg');
    
echo '</div>'; // block