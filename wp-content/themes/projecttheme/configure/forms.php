<?php
/**
 * Contact and newsletter form.
 *
 * Messages are sent by email to the admin address (Settings > General) and
 * are not stored in the database. Protected by a nonce and a hidden spam trap.
 */
function projecttheme_contact_topics() {
	return array(
		'adoption'    => __( 'Species adoption', 'textdomaintomodify' ),
		'donation'    => __( 'Donation', 'textdomaintomodify' ),
		'partnership' => __( 'Partnership', 'textdomaintomodify' ),
		'school'      => __( 'School visit', 'textdomaintomodify' ),
		'other'       => __( 'Something else', 'textdomaintomodify' ),
	);
}

/** Current state of a form: status (''|sent|error), message, values, errors. */
function projecttheme_form_state( $form, $new_state = null ) {
	static $states = array();
	if ( null !== $new_state ) {
		$states[ $form ] = $new_state;
	}

	$state = $states[ $form ] ?? array();
	if ( ! $state && isset( $_GET['sent'] ) && sanitize_key( wp_unslash( $_GET['sent'] ) ) === $form ) {
		$state = array(
			'status'  => 'sent',
			'message' => 'contact' === $form
				? __( 'Thank you. Your message has been sent.', 'textdomaintomodify' )
				: __( 'Thank you. Your address has been passed on to us.', 'textdomaintomodify' ),
		);
	}

	return $state + array( 'status' => '', 'message' => '', 'values' => array(), 'errors' => array() );
}

/** Hidden fields shared by both forms. */
function projecttheme_form_fields( $form ) {
	// No field IDs here: both forms can be on the same page.
	printf( '<input type="hidden" name="es_form" value="%s">', esc_attr( $form ) );
	printf( '<input type="hidden" name="es_nonce" value="%s">', esc_attr( wp_create_nonce( 'projecttheme_' . $form ) ) );
	echo '<div class="form-trap" aria-hidden="true"><input type="text" name="es_website" tabindex="-1" autocomplete="off" title="Leave empty"></div>';
}

function projecttheme_handle_forms() {
	if ( empty( $_POST['es_form'] ) ) {
		return;
	}

	$form = sanitize_key( wp_unslash( $_POST['es_form'] ) );
	if ( ! in_array( $form, array( 'contact', 'newsletter' ), true ) ) {
		return;
	}

	$values = array(
		'name'    => sanitize_text_field( wp_unslash( $_POST['es_name'] ?? '' ) ),
		'email'   => sanitize_text_field( wp_unslash( $_POST['es_email'] ?? '' ) ),
		'topic'   => sanitize_key( wp_unslash( $_POST['es_topic'] ?? '' ) ),
		'message' => sanitize_textarea_field( wp_unslash( $_POST['es_message'] ?? '' ) ),
	);
	$state  = array( 'status' => 'error', 'values' => $values, 'errors' => array() );
	$nonce  = sanitize_text_field( wp_unslash( $_POST['es_nonce'] ?? '' ) );

	if ( ! wp_verify_nonce( $nonce, 'projecttheme_' . $form ) ) {
		$state['message'] = __( 'This page was open for too long. Please send the form again.', 'textdomaintomodify' );
		projecttheme_form_state( $form, $state );
		return;
	}

	$done = add_query_arg( 'sent', $form, remove_query_arg( array( 'sent', 'topic', 'animal' ) ) ) . ( 'contact' === $form ? '#contact-form' : '#newsletter' );

	// Bots fill in the hidden field. They get the normal answer, but no email is sent.
	if ( ! empty( $_POST['es_website'] ) ) {
		wp_safe_redirect( $done );
		exit;
	}

	if ( ! is_email( $values['email'] ) ) {
		$state['errors']['email'] = __( 'Enter an email address like name@email.com.', 'textdomaintomodify' );
	}

	$topics = projecttheme_contact_topics();
	if ( 'contact' === $form ) {
		if ( '' === $values['name'] ) {
			$state['errors']['name'] = __( 'Enter your name.', 'textdomaintomodify' );
		}
		if ( ! isset( $topics[ $values['topic'] ] ) ) {
			$state['errors']['topic'] = __( 'Choose an inquiry type.', 'textdomaintomodify' );
		}
		if ( '' === $values['message'] ) {
			$state['errors']['message'] = __( 'Write a message.', 'textdomaintomodify' );
		}
	}

	if ( $state['errors'] ) {
		$state['message'] = __( 'Please check the marked fields.', 'textdomaintomodify' );
		projecttheme_form_state( $form, $state );
		return;
	}

	if ( 'contact' === $form ) {
		$subject = sprintf( '[%s] %s', get_bloginfo( 'name' ), $topics[ $values['topic'] ] );
		$body    = sprintf( "Name: %s\nEmail: %s\nInquiry: %s\n\n%s", $values['name'], $values['email'], $topics[ $values['topic'] ], $values['message'] );
	} else {
		$subject = sprintf( '[%s] Newsletter', get_bloginfo( 'name' ) );
		$body    = sprintf( "New newsletter subscription: %s", $values['email'] );
	}

	if ( ! wp_mail( get_option( 'admin_email' ), $subject, $body, array( 'Reply-To: ' . $values['email'] ) ) ) {
		$state['message'] = __( 'The message could not be sent. Please try again later.', 'textdomaintomodify' );
		projecttheme_form_state( $form, $state );
		return;
	}

	wp_safe_redirect( $done );
	exit;
}
add_action( 'template_redirect', 'projecttheme_handle_forms', 5 );
