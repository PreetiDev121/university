<?php get_header(); ?>
<section class="home-carousel" aria-label="<?php esc_attr_e( 'University highlights', 'university-programs' ); ?>" data-home-carousel>
	<div class="home-carousel-slides" aria-live="polite">
		<?php
		$slides = array(
			array(
				'title' => __( 'Join the University of Aberdeen in India', 'university-programs' ),
				'copy'  => __( 'Global challenges are waiting for new ways of thinking. Discover your true north and start creating a more inclusive and sustainable world.', 'university-programs' ),
			),
			array(
				'title' => __( 'A world-class education, closer to home', 'university-programs' ),
				'copy'  => __( 'Learn from a globally connected university and build the confidence to take your ideas further.', 'university-programs' ),
			),
			array(
				'title' => __( 'Find your true north', 'university-programs' ),
				'copy'  => __( 'Choose a future-focused programme and become part of a community shaping what comes next.', 'university-programs' ),
			),
		);
		$skyline = get_template_directory_uri() . '/assets/images/hero-cityscape.jpg';
		foreach ( $slides as $index => $slide ) :
			?>
			<article class="home-slide<?php echo 0 === $index ? ' is-active' : ''; ?>" data-home-slide aria-hidden="<?php echo 0 === $index ? 'false' : 'true'; ?>">
				<img class="home-slide-image" src="<?php echo esc_url( $skyline ); ?>" alt="" <?php echo 0 === $index ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
				<div class="home-slide-shade"></div>
				<div class="home-slide-content">
					<h1><?php echo esc_html( $slide['title'] ); ?></h1>
					<p><?php echo esc_html( $slide['copy'] ); ?></p>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
	<button class="carousel-arrow carousel-previous" type="button" aria-label="<?php esc_attr_e( 'Previous slide', 'university-programs' ); ?>" data-carousel-previous<?php university_program_track_attr( 'button', 'carousel-previous', 'home-carousel', 'componentButton' ); ?>>&lsaquo;</button>
	<button class="carousel-arrow carousel-next" type="button" aria-label="<?php esc_attr_e( 'Next slide', 'university-programs' ); ?>" data-carousel-next<?php university_program_track_attr( 'button', 'carousel-next', 'home-carousel', 'componentButton' ); ?>>&rsaquo;</button>
	<div class="carousel-dots" role="group" aria-label="<?php esc_attr_e( 'Choose a slide', 'university-programs' ); ?>">
		<?php foreach ( $slides as $index => $slide ) : ?>
			<button class="carousel-dot<?php echo 0 === $index ? ' is-active' : ''; ?>" type="button" aria-label="<?php echo esc_attr( sprintf( __( 'Show slide %d', 'university-programs' ), $index + 1 ) ); ?>" aria-current="<?php echo 0 === $index ? 'true' : 'false'; ?>" data-carousel-dot="<?php echo esc_attr( $index ); ?>"<?php university_program_track_attr( 'button', 'carousel-slide-' . ( $index + 1 ), 'home-carousel', 'componentButton' ); ?>></button>
		<?php endforeach; ?>
	</div>
</section>

<section class="careers-section" id="careers">
	<div class="container careers-layout">
		<h2><?php esc_html_e( 'Careers and Employability', 'university-programs' ); ?></h2>
		<img class="careers-image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/careers-friends.jpg' ); ?>" alt="<?php esc_attr_e( 'Students sharing a moment outdoors', 'university-programs' ); ?>" loading="lazy">
		<div class="careers-copy">
			<p><?php esc_html_e( 'Lorem ipsum is simply dummy text of the printing and typesetting industry. Discover how your degree can help you build a successful career and make an impact in your chosen field.', 'university-programs' ); ?></p>
			<p><?php esc_html_e( 'Develop the skills, confidence, and experience employers value through practical learning and real-world opportunities.', 'university-programs' ); ?></p>
			<a class="button button-yellow" href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"<?php university_program_track_attr( 'link', 'careers-see-more', 'careers-employability', 'componentLink' ); ?>><?php esc_html_e( 'See More', 'university-programs' ); ?></a>
		</div>
	</div>
</section>

<section class="programmes-section" id="programmes">
	<div class="container">
		<h2><?php esc_html_e( 'Our Programmes', 'university-programs' ); ?></h2>
		<div class="programme-feature-grid">
			<a class="programme-feature-card" href="<?php echo esc_url( home_url( '/programmes/undergraduate/' ) ); ?>"<?php university_program_track_attr( 'link', 'undergraduate-programmes', 'home-programmes', 'componentCard' ); ?>>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/undergraduate-programmes.jpg' ); ?>" alt="<?php esc_attr_e( 'Students working together with a laptop', 'university-programs' ); ?>" loading="lazy">
				<span class="programme-feature-body">
					<strong><?php esc_html_e( 'Undergraduate Programmes', 'university-programs' ); ?></strong>
					<span><?php esc_html_e( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ante ipsum primis.', 'university-programs' ); ?></span>
					<span class="programme-feature-more"><?php esc_html_e( 'See More', 'university-programs' ); ?><span aria-hidden="true">&rarr;</span></span>
				</span>
			</a>
			<a class="programme-feature-card" href="<?php echo esc_url( home_url( '/programmes/postgraduate/' ) ); ?>"<?php university_program_track_attr( 'link', 'postgraduate-programmes', 'home-programmes', 'componentCard' ); ?>>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/postgraduate-programmes.jpg' ); ?>" alt="<?php esc_attr_e( 'Postgraduate students collaborating around a table', 'university-programs' ); ?>" loading="lazy">
				<span class="programme-feature-body">
					<strong><?php esc_html_e( 'Postgraduate Programmes', 'university-programs' ); ?></strong>
					<span><?php esc_html_e( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ante ipsum primis.', 'university-programs' ); ?></span>
					<span class="programme-feature-more"><?php esc_html_e( 'See More', 'university-programs' ); ?><span aria-hidden="true">&rarr;</span></span>
				</span>
			</a>
		</div>
	</div>
</section>
<?php get_footer(); ?>
