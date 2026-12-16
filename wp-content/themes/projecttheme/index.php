<?php
/** Fallback template for everything without its own file (search, archives). */
get_header(); ?>

<main id="main" class="site-main" tabindex="-1">
  <section class="section section--bg-none py-10">
    <div class="container-lg">
      <h1 class="page-title"><?php echo is_search() ? esc_html__( 'Search results', 'textdomaintomodify' ) : esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>

      <?php if ( have_posts() ) : ?>
        <ul class="rte">
          <?php
          while ( have_posts() ) :
            the_post();
            the_title( '<li><a href="' . esc_url( get_permalink() ) . '">', '</a></li>' );
          endwhile;
          ?>
        </ul>
      <?php else : ?>
        <p><?php esc_html_e( 'Nothing found here.', 'textdomaintomodify' ); ?></p>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer();
