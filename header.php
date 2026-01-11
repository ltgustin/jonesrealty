<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <?php
    esc_url(get_template_part('inc/metadata'));
    wp_head();
    ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
<header class="header-wrap">

  <div class="header container wide">

    <div class="logo">
        <a href="<?php bloginfo('url'); ?>" title="<?php bloginfo('name'); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/logo.svg" alt="<?php bloginfo('name'); ?>" />
        </a>
    </div>

     <div class="hamburger">
        <div class="icon"></div>
      </div>

    <div class="nav-wrap">
        <?php
        echo '<nav aria-label="Primary Navigation" role="navigation">';
        if (has_nav_menu('primary')) {
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'main-nav nav',
                    'items_wrap'     => '<ul id="%1$s" class="%2$s" role="menubar">%3$s</ul>',
                )
            );
        }
        echo '</nav>';
    ?>
    </div>

    </div><!-- container -->

</header><!-- header -->

<a name="maincontent" id="maincontent"></a>

<main role="main" class="content-overflow">