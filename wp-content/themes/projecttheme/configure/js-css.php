<?php

/**
 * Enqueue the theme's directly editable CSS and JavaScript files.
 *
 * The CSS files are loaded one by one instead of through @import in theme.css.
 * The browser can then fetch them in parallel, which shows the page sooner.
 */
function projecttheme_css_files() {
	return array( 'constants', 'fonts', 'base', 'typography', 'header', 'menu', 'footer', 'forms', 'components', 'pages' );
}

function projecttheme_asset_version( $file ) {
	$path = get_template_directory() . $file;

	return file_exists( $path ) ? filemtime( $path ) : null;
}

function projecttheme_enqueue_assets() {
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style(
		'projecttheme-bootstrap-style',
		$theme_uri . '/assets/css/bootstrap.min.css',
		array(),
		projecttheme_asset_version( '/assets/css/bootstrap.min.css' )
	);

	$previous = 'projecttheme-bootstrap-style';
	foreach ( projecttheme_css_files() as $name ) {
		$file = '/assets/css/' . $name . '.css';
		wp_enqueue_style( 'projecttheme-' . $name, $theme_uri . $file, array( $previous ), projecttheme_asset_version( $file ) );
		$previous = 'projecttheme-' . $name;
	}

	// Only loaded by the modules that need it (accordion, tabs, slider).
	wp_register_script(
		'projecttheme-bootstrap-script',
		$theme_uri . '/assets/js/bootstrap.bundle.min.js',
		array(),
		projecttheme_asset_version( '/assets/js/bootstrap.bundle.min.js' ),
		true
	);

	wp_enqueue_script(
		'projecttheme-main',
		$theme_uri . '/assets/js/main.js',
		array(),
		projecttheme_asset_version( '/assets/js/main.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'projecttheme_enqueue_assets', 10 );

function projecttheme_main_script_as_module( $tag, $handle, $src ) {
	if ( 'projecttheme-main' !== $handle ) {
		return $tag;
	}

	return '<script type="module" src="' . esc_url( $src ) . '"></script>' . "\n";
}
add_filter( 'script_loader_tag', 'projecttheme_main_script_as_module', 10, 3 );

/** Loads the two fonts visible at the top of every page as early as possible. */
function projecttheme_preload_fonts() {
	foreach ( array( 'playfair-display-latin-700-normal', 'playfair-latin-500-normal' ) as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_template_directory_uri() . '/assets/fonts/' . $font . '.woff2' )
		);
	}
	// The filter buttons need JavaScript, so hide them without it.
	echo '<noscript><style>[data-species-filter],.filter-status{display:none}</style></noscript>' . "\n";
	echo '<meta name="theme-color" content="#2c3d2b">' . "\n";
}
add_action( 'wp_head', 'projecttheme_preload_fonts', 1 );

function cleaning_wordpress() {
	// removing all WP css files enqueued by default
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'wc-block-style' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'cleaning_wordpress', 100 );
