<?php
/** Newsletter form in the footer. Handled in configure/forms.php. */
$state = projecttheme_form_state( 'newsletter' );
$error = $state['errors']['email'] ?? '';
?>
<?php if ( $state['message'] ) : ?>
  <p class="form-message <?php echo 'error' === $state['status'] ? 'form-message--error' : ''; ?>" role="<?php echo 'error' === $state['status'] ? 'alert' : 'status'; ?>"><?php echo esc_html( $state['message'] ); ?></p>
<?php endif; ?>

<?php if ( 'sent' !== $state['status'] ) : ?>
<form class="form form--newsletter" method="post" action="#newsletter">
  <?php projecttheme_form_fields( 'newsletter' ); ?>
  <div>
    <label class="visually-hidden" for="newsletter-email"><?php esc_html_e( 'Your email address', 'textdomaintomodify' ); ?></label>
    <input id="newsletter-email" type="email" name="es_email" autocomplete="email" required
      placeholder="<?php esc_attr_e( 'Your email address', 'textdomaintomodify' ); ?>"
      value="<?php echo esc_attr( $state['values']['email'] ?? '' ); ?>"
      <?php if ( $error ) : ?>aria-invalid="true" aria-describedby="newsletter-email-error"<?php endif; ?>>
    <?php if ( $error ) : ?>
      <p class="field-error" id="newsletter-email-error"><?php echo esc_html( $error ); ?></p>
    <?php endif; ?>
  </div>
  <button class="btn btn-primary" type="submit"><?php esc_html_e( 'Subscribe', 'textdomaintomodify' ); ?></button>
</form>
<?php endif; ?>
