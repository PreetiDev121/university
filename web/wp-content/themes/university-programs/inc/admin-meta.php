<?php
/**
 * Program metadata and React admin UI.
 *
 * @package University_Programs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	register_post_meta(
		'program',
		'academic_year',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);
	register_post_meta(
		'program',
		'duration',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);
	register_post_meta(
		'program',
		'content_sections',
		array(
			'type'              => 'array',
			'single'            => true,
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array(
						'type'       => 'object',
						'properties' => array(
							'title'       => array( 'type' => 'string' ),
							'description' => array( 'type' => 'string' ),
							'image'       => array( 'type' => 'integer' ),
						),
					),
				),
			),
			'sanitize_callback' => 'university_sanitize_content_sections',
			'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);
} );

function university_sanitize_content_sections( $sections ) {
	if ( ! is_array( $sections ) ) {
		return array();
	}
	$clean = array();
	foreach ( array_slice( $sections, 0, 20 ) as $section ) {
		if ( ! is_array( $section ) ) {
			continue;
		}
		$title_value       = $section['title'] ?? '';
		$description_value = $section['description'] ?? '';
		$image_value       = $section['image'] ?? 0;
		$title             = is_scalar( $title_value ) ? sanitize_text_field( (string) $title_value ) : '';
		$description       = is_scalar( $description_value ) ? wp_kses_post( (string) $description_value ) : '';
		$image             = is_scalar( $image_value ) ? absint( $image_value ) : 0;
		if ( $image && ! wp_attachment_is_image( $image ) ) {
			$image = 0;
		}
		$clean[]     = array(
			'title'       => $title,
			'description' => $description,
			'image'       => $image,
		);
	}
	return $clean;
}

add_action( 'add_meta_boxes', function () {
	add_meta_box(
		'university-program-meta',
		__( 'Program Information', 'university-programs' ),
		'university_render_program_meta_box',
		'program',
		'normal',
		'high'
	);
} );

add_filter(
	'rest_pre_insert_program',
	function ( $prepared_post, $request ) {
		$meta = $request->get_param( 'meta' );
		if ( ! is_array( $meta ) ) {
			return $prepared_post;
		}

		if ( isset( $meta['academic_year'] ) ) {
			$academic_year = sanitize_text_field( $meta['academic_year'] );
			if ( '' !== $academic_year && ! preg_match( '/^\d{4}(?:[-\/]\d{2,4})?$/', $academic_year ) ) {
				return new WP_Error(
					'invalid_program_academic_year',
					__( 'Enter an academic year such as 2025-26.', 'university-programs' ),
					array( 'status' => 400 )
				);
			}
		}

		if ( isset( $meta['duration'] ) && strlen( sanitize_text_field( $meta['duration'] ) ) > 80 ) {
			return new WP_Error(
				'invalid_program_duration',
				__( 'Duration must be 80 characters or fewer.', 'university-programs' ),
				array( 'status' => 400 )
			);
		}

		if ( isset( $meta['content_sections'] ) ) {
			if ( ! is_array( $meta['content_sections'] ) || count( $meta['content_sections'] ) > 20 ) {
				return new WP_Error(
					'invalid_program_sections',
					__( 'A programme can have no more than 20 content sections.', 'university-programs' ),
					array( 'status' => 400 )
				);
			}
			foreach ( $meta['content_sections'] as $index => $section ) {
				if ( ! is_array( $section ) ) {
					return new WP_Error(
						'invalid_program_section',
						sprintf(
							/* translators: %d is the content section position. */
							__( 'Content section %d is invalid.', 'university-programs' ),
							$index + 1
						),
						array( 'status' => 400 )
					);
				}
				$title = sanitize_text_field( $section['title'] ?? '' );
				if ( '' === $title ) {
					return new WP_Error(
						'invalid_program_section_title',
						sprintf(
							/* translators: %d is the content section position. */
							__( 'Enter a title for content section %d.', 'university-programs' ),
							$index + 1
						),
						array( 'status' => 400 )
					);
				}
				if ( strlen( $title ) > 160 ) {
					return new WP_Error(
						'invalid_program_section_title_length',
						sprintf(
							/* translators: %d is the content section position. */
							__( 'The title for content section %d must be 160 characters or fewer.', 'university-programs' ),
							$index + 1
						),
						array( 'status' => 400 )
					);
				}
				$description = $section['description'] ?? '';
				$description = is_scalar( $description ) ? (string) $description : '';
				if ( '' === trim( wp_strip_all_tags( $description ) ) ) {
					return new WP_Error(
						'invalid_program_section_description',
						sprintf(
							/* translators: %d is the content section position. */
							__( 'Enter a description for content section %d.', 'university-programs' ),
							$index + 1
						),
						array( 'status' => 400 )
					);
				}
				if ( strlen( wp_kses_post( $description ) ) > 5000 ) {
					return new WP_Error(
						'invalid_program_section_length',
						sprintf(
							/* translators: %d is the content section position. */
							__( 'The description for content section %d must be 5000 characters or fewer.', 'university-programs' ),
							$index + 1
						),
						array( 'status' => 400 )
					);
				}
			}
		}

		return $prepared_post;
	},
	10,
	2
);

function university_render_program_meta_box( $post ) {
	echo '<div id="university-program-meta-root" class="university-program-meta-root"></div>';
}

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen || 'program' !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	$asset_file = get_template_directory() . '/build/program-meta.asset.php';
	$asset      = file_exists( $asset_file ) ? require $asset_file : array( 'dependencies' => array(), 'version' => UNIVERSITY_PROGRAMS_VERSION );
	$post_id    = get_the_ID();
	$sections   = university_sanitize_content_sections( get_post_meta( $post_id, 'content_sections', true ) );
	foreach ( $sections as &$section ) {
		$section['image_url'] = $section['image'] ? wp_get_attachment_image_url( $section['image'], 'medium' ) : '';
	}
	unset( $section );
	wp_enqueue_style( 'university-program-admin', get_template_directory_uri() . '/assets/css/admin.css', array(), UNIVERSITY_PROGRAMS_VERSION );
	wp_enqueue_script(
		'university-program-meta',
		get_template_directory_uri() . '/build/program-meta.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);
	wp_localize_script(
		'university-program-meta',
		'universityProgramMeta',
		array(
			'postId'          => $post_id,
			'restPath'        => '/wp/v2/program/' . absint( $post_id ),
			'nonce'           => wp_create_nonce( 'wp_rest' ),
			'academicYear'    => get_post_meta( $post_id, 'academic_year', true ),
			'duration'        => get_post_meta( $post_id, 'duration', true ),
			'contentSections' => $sections,
		)
	);
} );
