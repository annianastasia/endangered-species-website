<?php
/**
 * Species card.
 *
 * $args: id (int), feature (bool), image (attachment id), text (string),
 *        secondary (array url/title), eager (bool)
 */
$species_id = (int) ( $args['id'] ?? 0 );
$feature    = ! empty( $args['feature'] );
$image_id   = (int) ( ( $args['image'] ?? 0 ) ?: get_post_thumbnail_id( $species_id ) );
$name       = get_the_title( $species_id );
$text       = ( $args['text'] ?? '' ) ?: get_field( 'summary', $species_id );
$secondary  = $args['secondary'] ?? array();
$sizes      = $feature
  ? '(min-width: 1440px) 768px, (min-width: 1100px) 54vw, 85vw'
  : '(min-width: 1440px) 352px, (min-width: 1200px) 25vw, (min-width: 800px) 42vw, 85vw';
?>
<article class="species-card <?php echo $feature ? 'species-card--feature' : ''; ?>">
  <div class="species-card__heading">
    <h3><?php echo esc_html( $name ); ?></h3>
    <div><?php echo projecttheme_status_badge( $species_id ); // phpcs:ignore -- escaped in the helper ?></div>
  </div>

  <?php
  echo wp_get_attachment_image(
    $image_id,
    'large',
    false,
    array(
      'class'    => 'species-card__photo',
      'sizes'    => $sizes,
      'loading'  => 'lazy',
      'decoding' => 'async',
    )
  );
  ?>

  <p class="species-card__text"><?php echo esc_html( $text ); ?></p>

  <div class="species-card__actions">
    <?php if ( $secondary ) : ?>
      <a class="btn btn-secondary" href="<?php echo esc_url( $secondary['url'] ); ?>"><?php echo esc_html( $secondary['title'] ); ?><span class="visually-hidden"><?php echo esc_html( sprintf( ' %s %s', __( 'for the', 'textdomaintomodify' ), $name ) ); ?></span></a>
    <?php else : ?>
      <a class="btn btn-secondary" href="<?php echo esc_url( get_permalink( $species_id ) ); ?>"><?php esc_html_e( 'Learn More', 'textdomaintomodify' ); ?><span class="visually-hidden"><?php echo esc_html( sprintf( ' %s %s', __( 'about the', 'textdomaintomodify' ), $name ) ); ?></span></a>
    <?php endif; ?>
    <a class="btn btn-primary" href="<?php echo esc_url( projecttheme_contact_url( 'adoption', $species_id ) ); ?>"><?php esc_html_e( 'Adopt', 'textdomaintomodify' ); ?><span class="visually-hidden"><?php echo esc_html( sprintf( ' %s %s', __( 'the', 'textdomaintomodify' ), $name ) ); ?></span></a>
  </div>
</article>
