<?php
$id = 'ctas-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

$className = 'block ctas';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

$ctas = get_field('ctas');

echo '<div id="'.esc_attr($id).'" class="'.esc_attr($className).'">';

    if( $ctas ) :
        foreach( $ctas as $cta ) :
            $icon = $cta['icon'] ?: null;
            $title = $cta['title'] ?: null;
            $subtitle = $cta['subtitle'] ?: null;
            $text = $cta['text'] ?: null;
            echo '<div class="cta">';
                if( $icon ) :
                    echo '<img src="'. $icon['url'] .'" alt="'. $title .'" />';
                endif;
                if( $title ) :
                    echo '<h2>'. $title .'</h2>';
                endif;
                if( $subtitle ) :
                    echo '<h3>'. $subtitle .'</h3>';
                endif;
                if( $text ) :
                    echo '<p class="no-animate">'. $text .'</p>';
                endif;
            echo '</div>';
        endforeach;
    endif;
    
echo '</div>'; // block