<?php
/**
 * Click tracking helper.
 *
 * @package University_Programs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function university_track_attr( $event, $label, $section = 'programme-listing', $component = 'componentLink' ) {
	$event     = in_array( $event, array( 'link', 'button' ), true ) ? $event : 'link';
	$label     = sanitize_title( $label );
	$section   = sanitize_text_field( $section );
	$component = sanitize_text_field( $component );

	$payload = array(
		'type'         => 'click',
		'event'        => $event,
		$event         => array( 'label' => $label ),
		'content_data' => array(
			'sectionName' => $section,
			'uiComponent' => $component,
		),
	);

	return 'data-track="' . esc_attr( wp_json_encode( $payload ) ) . '"';
}
