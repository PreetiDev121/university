<?php
/**
 * Tracking REST endpoint.
 *
 * @package University_Programs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'rest_api_init', function () {
	register_rest_route(
		'programs/v1',
		'/track',
		array(
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'callback'            => 'university_programs_track_event',
		)
	);
} );

function university_programs_track_event( WP_REST_Request $request ) {
	$raw = $request->get_body();
	if ( strlen( $raw ) > 16384 ) {
		return new WP_Error( 'tracking_body_too_large', __( 'Tracking payload is too large.', 'university-programs' ), array( 'status' => 413 ) );
	}

	$payload = json_decode( $raw, true );
	if ( ! is_array( $payload ) ) {
		return new WP_Error( 'tracking_invalid_json', __( 'Invalid JSON payload.', 'university-programs' ), array( 'status' => 400 ) );
	}
	if ( ( $payload['type'] ?? '' ) !== 'click' ) {
		return new WP_Error( 'tracking_invalid_type', __( 'Invalid click payload.', 'university-programs' ), array( 'status' => 400 ) );
	}

	$event = $payload['event'] ?? '';
	if ( ! in_array( $event, array( 'link', 'button' ), true ) ) {
		return new WP_Error( 'tracking_invalid_event', __( 'Invalid tracking event.', 'university-programs' ), array( 'status' => 400 ) );
	}
	if ( ! isset( $payload[ $event ]['label'] ) ) {
		return new WP_Error( 'tracking_missing_label', __( 'Missing tracking label.', 'university-programs' ), array( 'status' => 400 ) );
	}
	$label = sanitize_title( (string) $payload[ $event ]['label'] );
	if ( '' === $label || strlen( $label ) > 50 ) {
		return new WP_Error( 'tracking_invalid_label', __( 'Invalid tracking label.', 'university-programs' ), array( 'status' => 400 ) );
	}

	$content = $payload['content_data'] ?? array();
	$section = isset( $content['sectionName'] ) ? sanitize_text_field( (string) $content['sectionName'] ) : '';
	$component = isset( $content['uiComponent'] ) ? sanitize_text_field( (string) $content['uiComponent'] ) : '';
	if ( '' === $section || '' === $component || strlen( $section ) > 100 || strlen( $component ) > 100 ) {
		return new WP_Error( 'tracking_invalid_content', __( 'Invalid tracking content.', 'university-programs' ), array( 'status' => 400 ) );
	}

	$clean = array(
		'type'         => 'click',
		'event'        => $event,
		$event         => array( 'label' => $label ),
		'content_data' => array(
			'sectionName' => $section,
			'uiComponent' => $component,
		),
	);

	$upload = wp_upload_dir();
	$log_directory = apply_filters( 'university_programs_tracking_log_directory', trailingslashit( $upload['basedir'] ) . 'logs' );
	if ( ! is_dir( $log_directory ) ) {
		wp_mkdir_p( $log_directory );
	}
	if ( is_dir( $log_directory ) ) {
		file_put_contents( trailingslashit( $log_directory ) . 'index.php', "<?php\n// Silence is golden.\n", LOCK_EX );
		file_put_contents( trailingslashit( $log_directory ) . '.htaccess', "Options -Indexes\nRequire all denied\n", LOCK_EX );
	}
	$log_path = apply_filters( 'university_programs_tracking_log_path', trailingslashit( $log_directory ) . 'data-track.log' );

	$page_url = '/';
	if ( ! empty( $_SERVER['HTTP_REFERER'] ) ) {
		$referrer = wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ) );
		$page_url = isset( $referrer['path'] ) ? sanitize_text_field( $referrer['path'] ) : '/';
	}
	$line = array(
		'timestamp' => gmdate( 'c' ),
		'page_url'  => $page_url,
		'payload'   => $clean,
	);
	$result = file_put_contents( $log_path, wp_json_encode( $line ) . PHP_EOL, FILE_APPEND | LOCK_EX );
	if ( false === $result ) {
		return new WP_Error( 'tracking_log_write_failed', __( 'Could not write tracking event.', 'university-programs' ), array( 'status' => 500 ) );
	}
	return rest_ensure_response( array( 'ok' => true ) );
}
