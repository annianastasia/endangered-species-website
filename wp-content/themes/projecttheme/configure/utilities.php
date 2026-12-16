<?php

/** URL of a page by its slug, with the home page as a safe fallback. */
function projecttheme_page_url( $slug ) {
	$page = get_page_by_path( $slug );

	return $page ? get_permalink( $page ) : home_url( '/' );
}

/** Link to the contact form with a preselected topic and species. */
function projecttheme_contact_url( $topic, $species_id = 0 ) {
	$args = array( 'topic' => $topic );
	if ( $species_id ) {
		$args['animal'] = get_post_field( 'post_name', $species_id );
	}

	return add_query_arg( $args, projecttheme_page_url( 'contact' ) ) . '#contact-form';
}

/** Icons used in the feature cards. Decorative, so hidden from screen readers. */
function projecttheme_icon( $name ) {
	$icons = array(
		'habitat'   => '<path d="M16 28V14"/><path d="M16 18C9 18 6 14 6 7c7 0 10 4 10 11Z"/><path d="M16 22c0-6 3-9 10-9 0 6-3 9-10 9Z"/>',
		'patrol'    => '<path d="M16 4l10 4v8c0 6-4 10-10 12C10 26 6 22 6 16V8l10-4Z"/><path d="M11.5 16l3.2 3.2 6-6.4"/>',
		'community' => '<circle cx="11" cy="11" r="4"/><circle cx="22" cy="12" r="3"/><path d="M4 26c0-5 3-8 7-8s7 3 7 8"/><path d="M21 19c4 0 7 2 7 7"/>',
	);
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return '<svg width="40" height="40" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
}
