
  </div><!-- #content -->

  <footer id="colophon" class="site-footer">
    <div class="footer-content">

      <div class="footer-brand">
        <div class="footer-logo">
          <?php get_template_part( 'template-parts/components/logo' ); ?>
        </div>
        <?php get_template_part( 'template-parts/components/social-icons' ); ?>
      </div>

      <div class="footer-columns">
        <nav class="footer-links" aria-label="<?php esc_attr_e( 'Explore', 'textdomaintomodify' ); ?>">
          <p class="footer-links__title"><?php esc_html_e( 'Explore', 'textdomaintomodify' ); ?></p>
          <?php
          wp_nav_menu(
            array(
              'theme_location' => 'menu-main',
              'menu_id'        => 'menu-footer-explore',
              'menu_class'     => 'footer-menu',
              'container'      => false,
              'depth'          => 1,
            )
          );
          ?>
        </nav>

        <nav class="footer-links" aria-label="<?php esc_attr_e( 'Resources', 'textdomaintomodify' ); ?>">
          <p class="footer-links__title"><?php esc_html_e( 'Resources', 'textdomaintomodify' ); ?></p>
          <?php
          wp_nav_menu(
            array(
              'theme_location' => 'menu-footer',
              'menu_id'        => 'menu-footer',
              'menu_class'     => 'footer-menu',
              'container'      => false,
              'depth'          => 1,
            )
          );
          ?>
        </nav>

        <div class="footer-text t-body-small">
          <p>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . get_theme_mod( 'projecttheme_footer_copyright', 'ABOVE / BELOW' ) ); ?></p>
          <p><?php echo esc_html( get_theme_mod( 'projecttheme_footer_note', 'An independent university project exploring Alpine landscapes, culture and everyday life.' ) ); ?></p>
        </div>
      </div>

    </div>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
