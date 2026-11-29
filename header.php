<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="http://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<?php
// On pages that start with a full-bleed hero the header floats on top of the image.
$header_overlay = function_exists( 'projecttheme_page_starts_with_hero' ) && projecttheme_page_starts_with_hero();
?>
<body <?php body_class( $header_overlay ? 'has-hero-header' : '' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'textdomaintomodify' ); ?></a>
<div id="page" class="site">

  <header id="masthead" class="site-header">
    <div class="site-header__bar">
      <div class="site-branding">
        <?php get_template_part( 'template-parts/components/logo' ); ?>
      </div><!-- .site-branding -->

      <nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Main menu', 'textdomaintomodify' ); ?>">
          <button
            class="menu-toggle"
            type="button"
            aria-controls="menu-main"
            aria-expanded="false"
          >
            <span class="menu-toggle-label"><?php esc_html_e( 'Menu', 'textdomaintomodify' ); ?></span>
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
              'depth'           => 1,
            )
          );
          ?>
      </nav><!-- #site-navigation -->
    </div>
  </header><!-- #masthead -->

  <div id="content" class="site-content">
