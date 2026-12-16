<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'textdomaintomodify' ); ?></a>

<header id="masthead" class="site-header">
  <?php get_template_part( 'template-parts/components/logo' ); ?>

  <nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Main', 'textdomaintomodify' ); ?>">
    <button class="menu-toggle" type="button" aria-controls="menu-main-container" aria-expanded="false">
      <span class="visually-hidden"><?php esc_html_e( 'Menu', 'textdomaintomodify' ); ?></span>
      <span class="menu-toggle-icon" aria-hidden="true">
        <span></span>
        <span></span>
        <span></span>
      </span>
    </button>
    <?php
    wp_nav_menu(
      array(
        'theme_location'  => 'menu-main',
        'menu_id'         => 'menu-main',
        'menu_class'      => 'main-menu',
        'container_class' => 'main-menu-container',
        'container_id'    => 'menu-main-container',
        'depth'           => 1,
        'fallback_cb'     => false,
      )
    );
    ?>
  </nav><!-- #site-navigation -->
</header><!-- #masthead -->
