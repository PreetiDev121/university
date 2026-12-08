<?php
/**
 * Theme setup and custom programs module.
 *
 * @package University_Programs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'UNIVERSITY_PROGRAMS_VERSION', '1.0.0' );

add_filter( 'upload_mimes', function ( $mimes ) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
} );

require_once get_template_directory() . '/inc/tracking.php';
require_once get_template_directory() . '/inc/rest.php';
require_once get_template_directory() . '/inc/admin-meta.php';
require_once get_template_directory() . '/inc/admin-dashboard.php';
require_once get_template_directory() . '/inc/seeder.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => __( 'Primary Navigation', 'university-programs' ) ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'university-programs', get_template_directory_uri() . '/assets/css/style.css', array(), UNIVERSITY_PROGRAMS_VERSION );
	wp_enqueue_script( 'university-programs-front', get_template_directory_uri() . '/assets/js/frontend.js', array(), UNIVERSITY_PROGRAMS_VERSION, true );
	if ( function_exists( 'wp_enqueue_script_module' ) ) {
		wp_enqueue_script_module( 'university-programs-interactivity', get_template_directory_uri() . '/assets/js/interactivity.js', array( '@wordpress/interactivity' ), UNIVERSITY_PROGRAMS_VERSION );
	}
	wp_localize_script(
		'university-programs-front',
		'universitiyProgramsConfig',
		array(
			'restUrl' => esc_url_raw( rest_url( 'wp/v2/program' ) ),
			'trackUrl' => esc_url_raw( rest_url( 'programs/v1/track' ) ),
		)
	);
} );

add_action( 'init', function () {
	register_post_type(
		'program',
		array(
			'label'         => __( 'Programs', 'university-programs' ),
			'labels'        => array(
				'name'          => __( 'Programs', 'university-programs' ),
				'singular_name' => __( 'Program', 'university-programs' ),
				'menu_name'     => __( 'Programs', 'university-programs' ),
				'add_new_item'  => __( 'Add New Program', 'university-programs' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'show_in_menu'  => false,
			'has_archive'   => false,
			'menu_icon'     => 'dashicons-welcome-learn-more',
			'menu_position' => 20,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
			'rewrite'       => array( 'slug' => 'programmes', 'with_front' => false ),
		)
	);

	register_taxonomy(
		'program-type',
		'program',
		array(
			'label'        => __( 'Program Types', 'university-programs' ),
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite'      => false,
			'labels'       => array(
				'name'          => __( 'Program Types', 'university-programs' ),
				'singular_name' => __( 'Program Type', 'university-programs' ),
			),
		)
	);

	add_rewrite_rule( '^programmes/?$', 'index.php?programmes_archive=1', 'top' );
	add_rewrite_rule( '^programmes/(undergraduate|postgraduate)/?$', 'index.php?programmes_archive=1&programmes_type=$matches[1]', 'top' );
	add_rewrite_tag( '%programmes_archive%', '1' );
	add_rewrite_tag( '%programmes_type%', '([^&]+)' );
} );

add_action( 'init', function () {
	if ( ! term_exists( 'Undergraduate', 'program-type' ) ) {
		wp_insert_term( 'Undergraduate', 'program-type', array( 'slug' => 'undergraduate' ) );
	}
	if ( ! term_exists( 'Postgraduate', 'program-type' ) ) {
		wp_insert_term( 'Postgraduate', 'program-type', array( 'slug' => 'postgraduate' ) );
	}
} );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'programmes_archive';
	$vars[] = 'programmes_type';
	return $vars;
} );

add_filter( 'template_include', function ( $template ) {
	if ( get_query_var( 'programmes_archive' ) ) {
		return get_template_directory() . '/archive-program.php';
	}
	return $template;
} );

add_filter( 'document_title_parts', function ( $parts ) {
	$type = get_query_var( 'programmes_type' );
	if ( get_query_var( 'programmes_archive' ) ) {
		$parts['title'] = $type ? ucfirst( $type ) . ' Programmes' : 'All Programmes';
	}
	return $parts;
} );

function university_program_card( $post_id = 0, $context = 'programme-listing' ) {
	get_template_part(
		'template-parts/program-card',
		null,
		array(
			'post_id' => $post_id ? (int) $post_id : get_the_ID(),
			'context' => sanitize_key( $context ),
		)
	);
}

function university_program_track_attr( $event, $label, $section = 'programme-listing', $component = 'componentLink' ) {
	echo ' ' . university_track_attr( $event, $label, $section, $component );
}
