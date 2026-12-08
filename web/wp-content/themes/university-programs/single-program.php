<?php
get_header();
the_post();
$post_id = get_the_ID();
$terms = get_the_terms( $post_id, 'program-type' );
$term = $terms && ! is_wp_error( $terms ) ? $terms[0] : null;
$academic_year = get_post_meta( $post_id, 'academic_year', true );
$duration = get_post_meta( $post_id, 'duration', true );
$sections = university_sanitize_content_sections( get_post_meta( $post_id, 'content_sections', true ) );
$featured = get_the_post_thumbnail_url( $post_id, 'large' );
$fallback_image = $term && 'postgraduate' === $term->slug ? 'postgraduate-programmes.jpg' : 'undergraduate-programmes.jpg';
if ( ! $featured || 'program-placeholder.svg' === wp_basename( $featured ) ) {
	$featured = get_template_directory_uri() . '/assets/images/' . $fallback_image;
}
$intro = get_the_excerpt();
?>
<article class="program-detail">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php university_program_track_attr( 'link', 'breadcrumb-home', 'programme-overview', 'componentLink' ); ?>><?php esc_html_e( 'Home', 'university-programs' ); ?></a>
			<span>/</span>
			<a href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"<?php university_program_track_attr( 'link', 'breadcrumb-programmes', 'programme-overview', 'componentLink' ); ?>><?php esc_html_e( 'Programs', 'university-programs' ); ?></a>
			<span>/</span>
			<span aria-current="page"><?php the_title(); ?></span>
		</nav>
		<div class="detail-hero">
			<div class="detail-copy">
			<div class="detail-heading">
				<?php if ( $term ) : ?>
					<a class="program-type-link" href="<?php echo esc_url( home_url( '/programmes/' . $term->slug . '/' ) ); ?>"<?php university_program_track_attr( 'link', 'program-type-' . $term->slug, 'programme-overview', 'componentLink' ); ?>><?php echo esc_html( $term->name ); ?></a>
				<?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( $intro ) : ?><p class="detail-intro"><?php echo esc_html( $intro ); ?></p><?php endif; ?>
			</div>
			<?php if ( $academic_year || $duration ) : ?>
				<div class="detail-meta">
					<?php if ( $academic_year ) : ?>
						<span><strong><?php esc_html_e( 'Academic year', 'university-programs' ); ?></strong><?php echo esc_html( $academic_year ); ?></span>
					<?php endif; ?>
					<?php if ( $duration ) : ?>
						<span><strong><?php esc_html_e( 'Duration', 'university-programs' ); ?></strong><?php echo esc_html( $duration ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
				<div class="detail-actions">
				<button class="button button-primary apply-trigger" type="button" data-program-id="<?php echo esc_attr( $post_id ); ?>"<?php university_program_track_attr( 'button', 'apply-now', 'programme-overview', 'componentButton' ); ?>><?php esc_html_e( 'Apply now', 'university-programs' ); ?></button>
				<a class="button button-outline" href="#contact"<?php university_program_track_attr( 'link', 'contact-admissions', 'programme-overview', 'componentLink' ); ?>><?php esc_html_e( 'Enquire now', 'university-programs' ); ?></a>
				</div>
			</div>
		<div class="detail-image">
			<img src="<?php echo esc_url( $featured ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
			<span class="detail-image-caption"><?php esc_html_e( 'Discover your next chapter', 'university-programs' ); ?></span>
		</div>
		</div>
	</div>

	<div class="container detail-content">
		<div class="detail-main">
			<h2><?php esc_html_e( 'Overview', 'university-programs' ); ?></h2>
		<?php if ( trim( wp_strip_all_tags( get_the_content() ) ) ) : ?>
			<div class="program-overview-content"><?php the_content(); ?></div>
		<?php endif; ?>
			<?php foreach ( $sections as $section ) : ?>
			<section class="content-section<?php echo ! empty( $section['image'] ) ? ' has-image' : ''; ?>">
					<?php if ( ! empty( $section['image'] ) ) : ?>
						<?php echo wp_get_attachment_image( absint( $section['image'] ), 'medium_large', false, array( 'alt' => $section['title'] ) ); ?>
					<?php endif; ?>
					<div>
						<?php if ( ! empty( $section['title'] ) ) : ?><h3><?php echo esc_html( $section['title'] ); ?></h3><?php endif; ?>
						<?php if ( ! empty( $section['description'] ) ) : ?><div><?php echo wp_kses_post( $section['description'] ); ?></div><?php endif; ?>
					</div>
				</section>
			<?php endforeach; ?>
		</div>
		<aside class="program-summary">
			<h2><?php esc_html_e( 'Programme details', 'university-programs' ); ?></h2>
			<dl>
				<?php if ( $term ) : ?>
					<div><dt><?php esc_html_e( 'Study level', 'university-programs' ); ?></dt><dd><?php echo esc_html( $term->name ); ?></dd></div>
				<?php endif; ?>
				<?php if ( $academic_year ) : ?>
					<div><dt><?php esc_html_e( 'Academic year', 'university-programs' ); ?></dt><dd><?php echo esc_html( $academic_year ); ?></dd></div>
				<?php endif; ?>
				<?php if ( $duration ) : ?>
					<div><dt><?php esc_html_e( 'Duration', 'university-programs' ); ?></dt><dd><?php echo esc_html( $duration ); ?></dd></div>
				<?php endif; ?>
			</dl>
		</aside>
	</div>
	<div class="container detail-back">
		<a class="text-link" href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"<?php university_program_track_attr( 'link', 'back-to-programmes', 'programme-overview', 'componentLink' ); ?>>&larr; <?php esc_html_e( 'Back to programmes', 'university-programs' ); ?></a>
	</div>
</article>
<?php get_footer(); ?>
