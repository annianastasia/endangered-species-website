<?php
/** Template: Default Page */
get_header(); ?>

<main id="main" class="site-main" tabindex="-1">
  <?php
  while ( have_posts() ) :
    the_post();

    if ( function_exists( 'have_rows' ) && have_rows( 'page_modules' ) ) {
      // Renders all ACF modules of the page.
      get_template_part( 'templates/render', 'page-modules' );
    } else {
      // Fallback: classic editor content.
      echo '<section class="section section--bg-none py-10"><div class="container-lg">';
      the_title( '<h1 class="page-title">', '</h1>' );
      echo '<div class="rte">';
      the_content();
      echo '</div></div></section>';
    }
  endwhile;
  ?>
</main>

<?php get_footer();
