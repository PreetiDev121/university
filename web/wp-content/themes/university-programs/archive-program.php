<?php
get_header();
$selected_type = sanitize_key( get_query_var( 'programmes_type' ) );
$page_title    = $selected_type ? ucfirst( $selected_type ) . ' Programmes' : 'All programmes';
?>
<section class="listing-hero<?php echo $selected_type ? ' listing-hero-category' : ''; ?>">
	<div class="container">
		<?php if ( ! $selected_type ) : ?>
			<nav class="breadcrumbs" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php university_program_track_attr( 'link', 'breadcrumb-home', 'programme-listing', 'componentLink' ); ?>><?php esc_html_e( 'Home', 'university-programs' ); ?></a>
				<span>/</span>
				<a href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"<?php university_program_track_attr( 'link', 'breadcrumb-programmes', 'programme-listing', 'componentLink' ); ?>><?php esc_html_e( 'Programs', 'university-programs' ); ?></a>
			</nav>
			<p class="eyebrow"><?php esc_html_e( 'Find your course', 'university-programs' ); ?></p>
		<?php endif; ?>
		<h1><?php echo esc_html( $page_title ); ?></h1>
	</div>
</section>
<section class="program-listing<?php echo $selected_type ? ' program-listing-category' : ''; ?>" data-wp-interactive="universityPrograms">
	<div class="container">
		<?php if ( $selected_type ) : ?>
			<p class="program-category-intro"><?php esc_html_e( 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!', 'university-programs' ); ?></p>
		<?php else : ?>
			<div class="filter-bar" role="navigation" aria-label="<?php esc_attr_e( 'Filter programmes', 'university-programs' ); ?>">
				<?php
				$filters = array(
					''              => 'All',
					'undergraduate' => 'Undergraduate',
					'postgraduate'  => 'Postgraduate',
				);
				foreach ( $filters as $slug => $label ) :
					$url = $slug ? home_url( '/programmes/' . $slug . '/' ) : home_url( '/programmes/' );
					?>
					<a
						class="filter-link<?php echo ( $selected_type === $slug || ( '' === $slug && '' === $selected_type ) ) ? ' is-active' : ''; ?>"
						href="<?php echo esc_url( $url ); ?>"
						data-filter="<?php echo esc_attr( $slug ?: 'all' ); ?>"
						data-wp-on--click="actions.filter"
						data-wp-bind--aria-pressed="state.filter === '<?php echo esc_js( $slug ?: 'all' ); ?>'"
						<?php university_program_track_attr( 'link', 'filter-' . ( $slug ?: 'all' ), 'programme-listing', 'componentLink' ); ?>
					><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</div>
			<p class="loading-state" data-wp-bind--hidden="!state.loading" hidden><?php esc_html_e( 'Loading programmes...', 'university-programs' ); ?></p>
			<p class="empty-state" data-wp-bind--hidden="!state.empty" hidden><?php esc_html_e( 'No programmes match this filter.', 'university-programs' ); ?></p>
		<?php endif; ?>
		<div class="program-results" data-wp-bind--aria-busy="state.loading">
			<?php
			$types = array();
			if ( '' === $selected_type ) {
				$types = array(
					'undergraduate' => __( 'Undergraduate', 'university-programs' ),
					'postgraduate'  => __( 'Postgraduate', 'university-programs' ),
				);
			} else {
				$types = array( $selected_type => ucfirst( $selected_type ) );
			}

			foreach ( $types as $slug => $heading ) :
				$query = new WP_Query(
					array(
						'post_type'      => 'program',
						'posts_per_page' => 20,
						'post_status'    => 'publish',
						'tax_query'      => array(
							array(
								'taxonomy' => 'program-type',
								'field'    => 'slug',
								'terms'    => $slug,
							),
						),
						'orderby'        => 'title',
						'order'          => 'ASC',
					)
				);
				if ( $query->have_posts() ) :
					?>
					<div class="program-group<?php echo $selected_type ? ' program-group-category' : ''; ?>" data-program-type="<?php echo esc_attr( $slug ); ?>">
						<?php if ( ! $selected_type ) : ?>
							<h2><?php echo esc_html( $heading ); ?></h2>
						<?php endif; ?>
						<div class="<?php echo $selected_type ? 'program-category-grid' : 'program-grid'; ?>">
							<?php
							while ( $query->have_posts() ) {
								$query->the_post();
								university_program_card( get_the_ID(), $selected_type ? 'programme-category' : 'programme-listing' );
							}
							wp_reset_postdata();
							?>
						</div>
					</div>
				<?php endif;
			endforeach;
			?>
		</div>
	</div>
</section>
<?php get_footer(); ?>
