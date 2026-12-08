<?php
/**
 * Sample program seeder.
 *
 * @package University_Programs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function university_seed_programs() {
	$terms = array(
		'undergraduate' => 'Undergraduate',
		'postgraduate'  => 'Postgraduate',
	);
	foreach ( $terms as $slug => $name ) {
		if ( ! term_exists( $name, 'program-type' ) ) {
			wp_insert_term( $name, 'program-type', array( 'slug' => $slug ) );
		}
	}

	$programs = array(
		array( 'BSc Computer Science', 'undergraduate', '3 Years', '2025-26' ),
		array( 'BA Business Management', 'undergraduate', '3 Years', '2025-26' ),
		array( 'BEng Civil Engineering', 'undergraduate', '4 Years', '2025-26' ),
		array( 'BSc Psychology', 'undergraduate', '3 Years', '2025-26' ),
		array( 'BA International Relations', 'undergraduate', '3 Years', '2025-26' ),
		array( 'MSc Data Science', 'postgraduate', '1 Year', '2025-26' ),
		array( 'MBA Global Management', 'postgraduate', '1 Year', '2025-26' ),
		array( 'MEng Sustainable Engineering', 'postgraduate', '2 Years', '2025-26' ),
		array( 'MA Media and Communication', 'postgraduate', '1 Year', '2025-26' ),
		array( 'MSc Public Health', 'postgraduate', '1 Year', '2025-26' ),
	);

	foreach ( $programs as $index => $program ) {
		$existing_query = new WP_Query(
			array(
				'post_type'      => 'program',
				'post_status'    => 'any',
				'title'          => $program[0],
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( $existing_query->have_posts() ) {
			$post_id = (int) $existing_query->posts[0];
		} else {
			$post_id = wp_insert_post(
				array(
					'post_title'   => $program[0],
					'post_name'    => sanitize_title( $program[0] ),
					'post_type'    => 'program',
					'post_status'  => 'publish',
					'post_content' => 'This programme combines academic depth, practical experience, and independent enquiry to prepare graduates for a changing professional world.',
					'menu_order'   => $index + 1,
				),
				true
			);
		}
		if ( is_wp_error( $post_id ) ) {
			continue;
		}
		wp_set_object_terms( $post_id, $program[1], 'program-type', false );
		update_post_meta( $post_id, 'academic_year', $program[3] );
		update_post_meta( $post_id, 'duration', $program[2] );
		update_post_meta(
			$post_id,
			'content_sections',
			array(
				array(
					'title'       => 'What you will study',
					'description' => 'Explore core concepts, specialist areas, and practical learning through workshops, projects, and guided independent study.',
					'image'       => 0,
				),
				array(
					'title'       => 'Career pathways',
					'description' => 'Graduates develop the knowledge and transferable skills to pursue specialist and leadership roles across relevant industries.',
					'image'       => 0,
				),
			)
		);
	}

	flush_rewrite_rules();
}

add_action( 'after_switch_theme', 'university_seed_programs' );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'university seed',
		function () {
			university_seed_programs();
			WP_CLI::success( 'Seeded 10 university programmes.' );
		}
	);
}
