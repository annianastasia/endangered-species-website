<?php
/** Template: Species detail page ("Learn More") */
get_header(); ?>

<main id="main" class="site-main" tabindex="-1">
  <?php
  while ( have_posts() ) :
    the_post();
    $facts = array(
      __( 'Scientific name', 'textdomaintomodify' ) => get_field( 'scientific_name' ),
      __( 'Range', 'textdomaintomodify' )           => get_field( 'range' ),
      __( 'Habitat', 'textdomaintomodify' )         => get_field( 'habitat' ),
      __( 'Main threats', 'textdomaintomodify' )    => get_field( 'threats' ),
    );
    ?>
    <section class="section section--bg-none py-10">
      <div class="container-lg">
        <a class="back-link" href="<?php echo esc_url( projecttheme_page_url( 'gallery' ) ); ?>"><?php esc_html_e( 'Back to the species gallery', 'textdomaintomodify' ); ?></a>

        <article class="species-detail">
          <?php
          the_post_thumbnail(
            'large',
            array(
              'class'         => 'species-detail__photo',
              'loading'       => 'eager',
              'fetchpriority' => 'high',
              'sizes'         => '(min-width: 1440px) 500px, (min-width: 992px) 36vw, 88vw',
            )
          );
          ?>
          <div>
            <?php echo projecttheme_status_badge( get_the_ID() ); // phpcs:ignore -- escaped in the helper ?>
            <h1><?php the_title(); ?></h1>
            <p class="lead"><?php echo esc_html( get_field( 'summary' ) ); ?></p>

            <dl class="species-facts">
              <?php foreach ( array_filter( $facts ) as $label => $value ) : ?>
                <div>
                  <dt><?php echo esc_html( $label ); ?></dt>
                  <dd><?php echo 'Scientific name' === $label ? '<i lang="la">' . esc_html( $value ) . '</i>' : esc_html( $value ); ?></dd>
                </div>
              <?php endforeach; ?>
            </dl>

            <div class="rte"><?php the_content(); ?></div>

            <div class="btn-row mt-5">
              <a class="btn btn-primary" href="<?php echo esc_url( projecttheme_contact_url( 'adoption', get_the_ID() ) ); ?>">
                <?php
                /* translators: %s: species name */
                echo esc_html( sprintf( __( 'Adopt: %s', 'textdomaintomodify' ), get_the_title() ) );
                ?>
              </a>
            </div>
          </div>
        </article>
      </div>
    </section>
  <?php endwhile; ?>
</main>

<?php get_footer();
