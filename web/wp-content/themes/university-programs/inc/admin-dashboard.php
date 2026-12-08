<?php
/**
 * Custom Program CPT dashboard.
 *
 * @package University_Programs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_menu_page(
			__( 'Programs', 'university-programs' ),
			__( 'Programs', 'university-programs' ),
			'edit_posts',
			'university-programs-dashboard',
			'university_render_program_dashboard',
			'dashicons-welcome-learn-more',
			25
		);
		add_submenu_page(
			'university-programs-dashboard',
			__( 'Add New Program', 'university-programs' ),
			__( 'Add New', 'university-programs' ),
			'edit_posts',
			'post-new.php?post_type=program'
		);
		add_submenu_page(
			'university-programs-dashboard',
			__( 'Program Types', 'university-programs' ),
			__( 'Program Types', 'university-programs' ),
			'manage_categories',
			'edit-tags.php?taxonomy=program-type&post_type=program'
		);
	}
);

add_action(
	'admin_enqueue_scripts',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || 'toplevel_page_university-programs-dashboard' !== $screen->id ) {
			return;
		}

		$style_path = get_template_directory() . '/assets/css/admin-dashboard.css';
		$version    = file_exists( $style_path ) ? (string) filemtime( $style_path ) : UNIVERSITY_PROGRAMS_VERSION;
		wp_enqueue_style(
			'university-program-dashboard',
			get_template_directory_uri() . '/assets/css/admin-dashboard.css',
			array(),
			$version
		);
	}
);

function university_render_program_dashboard() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You are not allowed to manage programmes.', 'university-programs' ) );
	}

	$search       = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	$type         = isset( $_GET['program_type'] ) ? sanitize_key( wp_unslash( $_GET['program_type'] ) ) : '';
	$status       = isset( $_GET['program_status'] ) ? sanitize_key( wp_unslash( $_GET['program_status'] ) ) : 'all';
	$current_page = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
	$statuses     = array(
		'publish' => __( 'Published', 'university-programs' ),
		'draft'   => __( 'Draft', 'university-programs' ),
		'pending' => __( 'Pending review', 'university-programs' ),
		'private' => __( 'Private', 'university-programs' ),
		'future'  => __( 'Scheduled', 'university-programs' ),
	);
	if ( ! current_user_can( 'read_private_posts' ) ) {
		unset( $statuses['private'] );
	}
	if ( 'all' !== $status && ! isset( $statuses[ $status ] ) ) {
		$status = 'all';
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'program-type',
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $terms ) ) {
		$terms = array();
	}
	$term_slugs = wp_list_pluck( $terms, 'slug' );
	if ( $type && ! in_array( $type, $term_slugs, true ) ) {
		$type = '';
	}

	$query_args = array(
		'post_type'      => 'program',
		'post_status'    => 'all' === $status ? array_keys( $statuses ) : $status,
		'perm'           => 'readable',
		'posts_per_page' => 10,
		'paged'          => $current_page,
		'orderby'        => 'title',
		'order'          => 'ASC',
		's'              => $search,
	);
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		$query_args['author'] = get_current_user_id();
	}
	if ( $type ) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'program-type',
				'field'    => 'slug',
				'terms'    => $type,
			),
		);
	}

	$program_query = new WP_Query( $query_args );
	$count_args = array(
		'post_type'      => 'program',
		'post_status'    => array_keys( $statuses ),
		'perm'           => 'readable',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	);
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		$count_args['author'] = get_current_user_id();
	}
	$count_query = new WP_Query( $count_args );
	$total_count = $count_query->found_posts;
	$status_counts = array();
	foreach ( array( 'publish', 'draft', 'pending' ) as $post_status ) {
		if ( isset( $statuses[ $post_status ] ) ) {
			$count_args['post_status'] = $post_status;
			$count_query = new WP_Query( $count_args );
			$status_counts[ $post_status ] = $count_query->found_posts;
		} else {
			$status_counts[ $post_status ] = 0;
		}
	}
	$published  = $status_counts['publish'];
	$drafts     = $status_counts['draft'];
	$pending    = $status_counts['pending'];
	$page_url   = admin_url( 'admin.php?page=university-programs-dashboard' );
	?>
	<div class="wrap program-dashboard">
		<header class="program-dashboard-header">
			<div>
				<span class="program-dashboard-eyebrow"><?php esc_html_e( 'Programme management', 'university-programs' ); ?></span>
				<h1><?php esc_html_e( 'Programs', 'university-programs' ); ?></h1>
				<p><?php esc_html_e( 'Manage programme details, content, and publishing status.', 'university-programs' ); ?></p>
			</div>
			<a class="program-dashboard-add" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=program' ) ); ?>">
				<span aria-hidden="true">+</span>
				<?php esc_html_e( 'Add New Program', 'university-programs' ); ?>
			</a>
		</header>

		<section class="program-dashboard-stats" aria-label="<?php esc_attr_e( 'Programme totals', 'university-programs' ); ?>">
			<div class="program-stat-card">
				<span class="program-stat-icon dashicons dashicons-welcome-learn-more" aria-hidden="true"></span>
				<span class="program-stat-label"><?php esc_html_e( 'Total programmes', 'university-programs' ); ?></span>
				<strong><?php echo esc_html( number_format_i18n( $total_count ) ); ?></strong>
			</div>
			<div class="program-stat-card">
				<span class="program-stat-icon is-published dashicons dashicons-yes-alt" aria-hidden="true"></span>
				<span class="program-stat-label"><?php esc_html_e( 'Published', 'university-programs' ); ?></span>
				<strong><?php echo esc_html( number_format_i18n( $published ) ); ?></strong>
			</div>
			<div class="program-stat-card">
				<span class="program-stat-icon is-draft dashicons dashicons-edit-page" aria-hidden="true"></span>
				<span class="program-stat-label"><?php esc_html_e( 'Drafts', 'university-programs' ); ?></span>
				<strong><?php echo esc_html( number_format_i18n( $drafts ) ); ?></strong>
			</div>
			<div class="program-stat-card">
				<span class="program-stat-icon is-pending dashicons dashicons-clock" aria-hidden="true"></span>
				<span class="program-stat-label"><?php esc_html_e( 'Pending review', 'university-programs' ); ?></span>
				<strong><?php echo esc_html( number_format_i18n( $pending ) ); ?></strong>
			</div>
		</section>

		<section class="program-dashboard-content">
			<form class="program-dashboard-filters" method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
				<input type="hidden" name="page" value="university-programs-dashboard">
				<label class="program-dashboard-search">
					<span class="screen-reader-text"><?php esc_html_e( 'Search programmes', 'university-programs' ); ?></span>
					<span class="dashicons dashicons-search" aria-hidden="true"></span>
					<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search programmes...', 'university-programs' ); ?>">
				</label>
				<label>
					<span class="screen-reader-text"><?php esc_html_e( 'Filter by programme type', 'university-programs' ); ?></span>
					<select name="program_type">
						<option value=""><?php esc_html_e( 'All programme types', 'university-programs' ); ?></option>
						<?php foreach ( $terms as $term ) : ?>
							<option value="<?php echo esc_attr( $term->slug ); ?>"<?php selected( $type, $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<label>
					<span class="screen-reader-text"><?php esc_html_e( 'Filter by status', 'university-programs' ); ?></span>
					<select name="program_status">
						<option value="all"<?php selected( $status, 'all' ); ?>><?php esc_html_e( 'All statuses', 'university-programs' ); ?></option>
						<?php foreach ( $statuses as $status_slug => $status_label ) : ?>
							<option value="<?php echo esc_attr( $status_slug ); ?>"<?php selected( $status, $status_slug ); ?>><?php echo esc_html( $status_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<button class="program-dashboard-filter-button" type="submit"><?php esc_html_e( 'Filter', 'university-programs' ); ?></button>
				<a class="program-dashboard-reset" href="<?php echo esc_url( $page_url ); ?>"><?php esc_html_e( 'Reset', 'university-programs' ); ?></a>
				<span class="program-dashboard-result-count">
					<?php
					printf(
						/* translators: %s is the number of programmes matching the current filters. */
						esc_html__( '%s programmes', 'university-programs' ),
						esc_html( number_format_i18n( $program_query->found_posts ) )
					);
					?>
				</span>
			</form>

			<?php if ( $program_query->have_posts() ) : ?>
				<div class="program-dashboard-table-wrap">
					<table class="program-dashboard-table">
						<thead>
							<tr>
								<th scope="col"><?php esc_html_e( 'Programme', 'university-programs' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Type', 'university-programs' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Duration', 'university-programs' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Status', 'university-programs' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Date', 'university-programs' ); ?></th>
								<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Actions', 'university-programs' ); ?></span></th>
							</tr>
						</thead>
						<tbody>
							<?php
							while ( $program_query->have_posts() ) :
								$program_query->the_post();
								$program_id    = get_the_ID();
								$program_terms = get_the_terms( $program_id, 'program-type' );
								$program_type  = $program_terms && ! is_wp_error( $program_terms ) ? $program_terms[0]->name : __( 'Uncategorised', 'university-programs' );
								$duration      = get_post_meta( $program_id, 'duration', true );
								$thumbnail     = get_the_post_thumbnail_url( $program_id, 'thumbnail' );
								$status_object = get_post_status_object( get_post_status( $program_id ) );
								if ( ! $thumbnail ) {
									$thumbnail = get_template_directory_uri() . '/assets/images/program-placeholder.svg';
								}
								?>
								<tr>
									<td>
										<div class="program-dashboard-title">
											<img src="<?php echo esc_url( $thumbnail ); ?>" alt="" loading="lazy">
											<div>
												<a href="<?php echo esc_url( get_edit_post_link( $program_id, '' ) ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
												<span><?php echo esc_html( get_post_meta( $program_id, 'academic_year', true ) ?: __( 'Academic year not set', 'university-programs' ) ); ?></span>
											</div>
										</div>
									</td>
									<td><span class="program-dashboard-type"><?php echo esc_html( $program_type ); ?></span></td>
									<td><?php echo esc_html( $duration ?: '—' ); ?></td>
									<td><span class="program-dashboard-status is-<?php echo esc_attr( get_post_status( $program_id ) ); ?>"><?php echo esc_html( $status_object ? $status_object->label : get_post_status( $program_id ) ); ?></span></td>
									<td><?php echo esc_html( get_the_date( 'M j, Y', $program_id ) ); ?></td>
									<td>
										<div class="program-dashboard-actions">
											<a href="<?php echo esc_url( get_edit_post_link( $program_id, '' ) ); ?>"><?php esc_html_e( 'Edit', 'university-programs' ); ?></a>
											<?php if ( 'publish' === get_post_status( $program_id ) ) : ?>
												<a href="<?php echo esc_url( get_permalink( $program_id ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View', 'university-programs' ); ?></a>
											<?php endif; ?>
											<?php if ( current_user_can( 'delete_post', $program_id ) ) : ?>
												<a class="is-delete" href="<?php echo esc_url( get_delete_post_link( $program_id, '', false ) ); ?>"><?php esc_html_e( 'Move to trash', 'university-programs' ); ?></a>
											<?php endif; ?>
										</div>
									</td>
								</tr>
							<?php endwhile; ?>
						</tbody>
					</table>
				</div>
				<?php
				$pagination = paginate_links(
					array(
						'base'      => add_query_arg( 'paged', '%#%', $page_url ),
						'format'    => '',
						'current'   => $current_page,
						'total'     => $program_query->max_num_pages,
						'type'      => 'list',
						'prev_text' => __( 'Previous', 'university-programs' ),
						'next_text' => __( 'Next', 'university-programs' ),
						'add_args'  => array_filter(
							array(
								's'             => $search,
								'program_type'  => $type,
								'program_status' => 'all' !== $status ? $status : '',
							)
						),
					)
				);
				if ( $pagination ) :
					?>
					<nav class="program-dashboard-pagination" aria-label="<?php esc_attr_e( 'Programme pages', 'university-programs' ); ?>">
						<?php echo wp_kses_post( $pagination ); ?>
					</nav>
				<?php endif; ?>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<div class="program-dashboard-empty">
					<span class="dashicons dashicons-welcome-learn-more" aria-hidden="true"></span>
					<h2><?php esc_html_e( 'No programmes found', 'university-programs' ); ?></h2>
					<p><?php esc_html_e( 'Try changing your search or filters, or add a new programme.', 'university-programs' ); ?></p>
					<a class="program-dashboard-add" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=program' ) ); ?>"><?php esc_html_e( 'Add New Program', 'university-programs' ); ?></a>
				</div>
			<?php endif; ?>
		</section>
	</div>
	<?php
}
