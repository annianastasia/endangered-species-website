<?php get_header(); ?>

<main id="main" class="site-main" tabindex="-1">
  <section class="section section--bg-none py-10">
    <div class="container-lg">
      <h1 class="page-title"><?php esc_html_e( 'This page has gone missing', 'textdomaintomodify' ); ?></h1>
      <p class="lead"><?php esc_html_e( 'The address may be wrong, or the page has moved.', 'textdomaintomodify' ); ?></p>
      <div class="btn-row">
        <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'textdomaintomodify' ); ?></a>
        <a class="btn btn-secondary" href="<?php echo esc_url( projecttheme_page_url( 'gallery' ) ); ?>"><?php esc_html_e( 'See the species gallery', 'textdomaintomodify' ); ?></a>
      </div>
    </div>
  </section>
</main>

<?php get_footer();
