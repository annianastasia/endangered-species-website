<footer id="colophon" class="site-footer">
  <div class="container-lg">
    <div class="footer-columns">
      <div>
        <?php get_template_part( 'template-parts/components/logo' ); ?>
        <p><?php esc_html_e( 'Working together to protect fragile ecosystems and the wildlife that depends on them.', 'textdomaintomodify' ); ?></p>
      </div>

      <nav aria-labelledby="footer-explore">
        <h2 id="footer-explore" class="footer-heading"><?php esc_html_e( 'Explore', 'textdomaintomodify' ); ?></h2>
        <?php
        wp_nav_menu(
          array(
            'theme_location' => 'menu-footer',
            'menu_id'        => 'menu-footer',
            'menu_class'     => 'footer-menu',
            'container'      => false,
            'depth'          => 1,
            'fallback_cb'    => false,
          )
        );
        ?>
      </nav>

      <section id="newsletter" aria-labelledby="footer-newsletter">
        <h2 id="footer-newsletter" class="footer-heading"><?php esc_html_e( 'Field notes, once a month', 'textdomaintomodify' ); ?></h2>
        <?php get_template_part( 'template-parts/components/newsletter-form' ); ?>
      </section>
    </div>

    <div class="footer-note">
      <p><?php esc_html_e( 'Student project at FH JOANNEUM. The organisation shown here is fictional.', 'textdomaintomodify' ); ?></p>
      <ul>
        <?php
        foreach ( array( 'imprint', 'privacy-policy' ) as $slug ) :
          $legal_page = get_page_by_path( $slug );
          if ( $legal_page && 'publish' === $legal_page->post_status ) :
            ?>
            <li><a href="<?php echo esc_url( get_permalink( $legal_page ) ); ?>"><?php echo esc_html( get_the_title( $legal_page ) ); ?></a></li>
            <?php
          endif;
        endforeach;
        ?>
      </ul>
    </div>
  </div>
</footer><!-- #colophon -->

<?php wp_footer(); ?>

</body>
</html>
