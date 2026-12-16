<?php
/** Contact form. Handled in configure/forms.php. */
$state  = projecttheme_form_state( 'contact' );
$values = $state['values'];
$errors = $state['errors'];

// Links such as "Adopt" open the form with a topic and a first sentence.
if ( ! $values ) {
  $topic  = isset( $_GET['topic'] ) ? sanitize_key( wp_unslash( $_GET['topic'] ) ) : '';
  $animal = isset( $_GET['animal'] ) ? get_page_by_path( sanitize_title( wp_unslash( $_GET['animal'] ) ), OBJECT, 'species' ) : null;
  $values = array( 'topic' => $topic );
  if ( $animal && 'adoption' === $topic ) {
    /* translators: %s: species name */
    $values['message'] = sprintf( __( 'I would like to adopt the %s. Please tell me what happens next.', 'textdomaintomodify' ), $animal->post_title );
  }
}

$invalid = static function ( $field ) use ( $errors ) {
  if ( ! empty( $errors[ $field ] ) ) {
    printf( 'aria-invalid="true" aria-describedby="contact-%s-error"', esc_attr( $field ) );
  }
};
$error = static function ( $field ) use ( $errors ) {
  if ( ! empty( $errors[ $field ] ) ) {
    printf( '<p class="field-error" id="contact-%s-error">%s</p>', esc_attr( $field ), esc_html( $errors[ $field ] ) );
  }
};
?>
<div class="form-panel" id="contact-form">
  <?php if ( $state['message'] ) : ?>
    <p class="form-message <?php echo 'error' === $state['status'] ? 'form-message--error' : ''; ?>" role="<?php echo 'error' === $state['status'] ? 'alert' : 'status'; ?>"><?php echo esc_html( $state['message'] ); ?></p>
  <?php endif; ?>

  <form class="form" method="post" action="#contact-form">
    <?php projecttheme_form_fields( 'contact' ); ?>

    <div>
      <label for="contact-name"><?php esc_html_e( 'Full Name', 'textdomaintomodify' ); ?></label>
      <input id="contact-name" type="text" name="es_name" autocomplete="name" required maxlength="120"
        placeholder="<?php esc_attr_e( 'First and last name', 'textdomaintomodify' ); ?>"
        value="<?php echo esc_attr( $values['name'] ?? '' ); ?>" <?php $invalid( 'name' ); ?>>
      <?php $error( 'name' ); ?>
    </div>

    <div>
      <label for="contact-email"><?php esc_html_e( 'Email Address', 'textdomaintomodify' ); ?></label>
      <input id="contact-email" type="email" name="es_email" autocomplete="email" required maxlength="200"
        placeholder="name@email.com"
        value="<?php echo esc_attr( $values['email'] ?? '' ); ?>" <?php $invalid( 'email' ); ?>>
      <?php $error( 'email' ); ?>
    </div>

    <div>
      <label for="contact-topic"><?php esc_html_e( 'Inquiry Type', 'textdomaintomodify' ); ?></label>
      <select id="contact-topic" name="es_topic" <?php $invalid( 'topic' ); ?>>
        <?php foreach ( projecttheme_contact_topics() as $key => $label ) : ?>
          <option value="<?php echo esc_attr( $key ); ?>" <?php selected( $values['topic'] ?? '', $key ); ?>><?php echo esc_html( $label ); ?></option>
        <?php endforeach; ?>
      </select>
      <?php $error( 'topic' ); ?>
    </div>

    <div>
      <label for="contact-message"><?php esc_html_e( 'Message', 'textdomaintomodify' ); ?></label>
      <textarea id="contact-message" name="es_message" required maxlength="5000" rows="5"
        placeholder="<?php esc_attr_e( 'Tell us how we can help', 'textdomaintomodify' ); ?>" <?php $invalid( 'message' ); ?>><?php echo esc_textarea( $values['message'] ?? '' ); ?></textarea>
      <?php $error( 'message' ); ?>
    </div>

    <p class="form-hint">
      <?php esc_html_e( 'All fields are required. We only use your details to answer you.', 'textdomaintomodify' ); ?>
    </p>

    <button class="btn btn-primary" type="submit"><?php esc_html_e( 'Send Message', 'textdomaintomodify' ); ?></button>
  </form>
</div>
