<?php
/**
 * Custom Post Type: Species
 *
 * One entry per animal. Fields (status, region, facts) come from the ACF
 * group "Species" in acf-json/group_species_fields.json.
 */
function projecttheme_register_species() {
	$labels = array(
		'name'               => _x( 'Species', 'Post type general name', 'projecttheme' ),
		'singular_name'      => _x( 'Species', 'Post type singular name', 'projecttheme' ),
		'add_new_item'       => __( 'Add New Species', 'projecttheme' ),
		'edit_item'          => __( 'Edit Species', 'projecttheme' ),
		'new_item'           => __( 'New Species', 'projecttheme' ),
		'view_item'          => __( 'View Species', 'projecttheme' ),
		'all_items'          => __( 'All Species', 'projecttheme' ),
		'search_items'       => __( 'Search Species', 'projecttheme' ),
		'not_found'          => __( 'No species found.', 'projecttheme' ),
		'not_found_in_trash' => __( 'No species found in Trash.', 'projecttheme' ),
		'featured_image'     => __( 'Species photo', 'projecttheme' ),
	);

	register_post_type(
		'species',
		array(
			'labels'        => $labels,
			'public'        => true,
			'menu_position' => 20,
			'menu_icon'     => 'dashicons-pets',
			'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'has_archive'   => false, // The "Gallery" page is the overview.
			'rewrite'       => array( 'slug' => 'species', 'with_front' => false ),
			'show_in_rest'  => true,
		)
	);
}
add_action( 'init', 'projecttheme_register_species' );

/** Conservation status: key => label and CSS modifier. */
function projecttheme_status_options() {
	return array(
		'critical'   => __( 'Critically Endangered', 'textdomaintomodify' ),
		'endangered' => __( 'Endangered', 'textdomaintomodify' ),
		'vulnerable' => __( 'Vulnerable', 'textdomaintomodify' ),
	);
}

function projecttheme_status_badge( $species_id ) {
	$options = projecttheme_status_options();
	$status  = get_field( 'status', $species_id );
	if ( ! isset( $options[ $status ] ) ) {
		return '';
	}

	$region = get_field( 'region', $species_id );

	return sprintf(
		'<span class="badge-status badge-status--%s">%s%s</span>',
		esc_attr( $status ),
		esc_html( $options[ $status ] ),
		$region ? ' &bull; ' . esc_html( $region ) : ''
	);
}

/** Marks "Gallery" as the active menu item on species detail pages. */
function projecttheme_species_menu_class( $classes, $item ) {
	$gallery = get_page_by_path( 'gallery' );
	if ( is_singular( 'species' ) && $gallery && (int) $item->object_id === $gallery->ID ) {
		$classes[] = 'current-page-ancestor';
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'projecttheme_species_menu_class', 10, 2 );
