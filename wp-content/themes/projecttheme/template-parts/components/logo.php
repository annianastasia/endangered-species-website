<?php
/**
 * Site logo component: the name set in two lines, as in the Figma header.
 * The first word goes on line one, the rest on line two.
 */
$words = explode( ' ', get_bloginfo( 'name' ), 2 );
?>
<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
  <?php foreach ( $words as $word ) : ?>
    <span><?php echo esc_html( $word ); ?> </span>
  <?php endforeach; ?>
</a>
