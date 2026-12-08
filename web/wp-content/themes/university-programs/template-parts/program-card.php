<?php
$post_id = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
$context = isset( $args['context'] ) ? sanitize_key( $args['context'] ) : 'programme-listing';
$academic_year = get_post_meta( $post_id, 'academic_year', true );
$duration = get_post_meta( $post_id, 'duration', true );
$thumbnail = get_the_post_thumbnail_url( $post_id, 'large' );
$terms = get_the_terms( $post_id, 'program-type' );
$term_name = $terms && ! is_wp_error( $terms ) ? $terms[0]->name : __( 'Program', 'university-programs' );
$category_layout = 'programme-category' === $context;
$excerpt = $category_layout ? wp_trim_words( get_the_excerpt( $post_id ), 22 ) : '';
if ( ! $thumbnail || ( $category_layout && false !== strpos( $thumbnail, 'program-placeholder.svg' ) ) ) {
	$category_images = array(
		'undergraduate' => 'undergraduate-programmes.jpg',
		'postgraduate'  => 'postgraduate-programmes.jpg',
	);
	if ( $category_layout && $terms && ! is_wp_error( $terms ) && isset( $category_images[ $terms[0]->slug ] ) ) {
		$thumbnail = get_template_directory_uri() . '/assets/images/' . $category_images[ $terms[0]->slug ];
	} else {
		$thumbnail = get_template_directory_uri() . '/assets/images/program-placeholder.svg';
	}
}
?>
<article class="program-card">
	<a class="program-card-link<?php echo $category_layout ? ' program-card-link-category' : ''; ?>" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"<?php university_program_track_attr( 'link', sanitize_title( get_the_title( $post_id ) ), $context, 'componentCard' ); ?>>
		<div class="program-card-image">
			<img src="<?php echo esc_url( $thumbnail ); ?>" alt="<?php echo esc_attr( get_the_title( $post_id ) ); ?>" loading="lazy">
			<span class="program-card-type"><?php echo esc_html( $term_name ); ?></span>
		</div>
		<div class="program-card-body">
			<h3><?php echo esc_html( get_the_title( $post_id ) ); ?></h3>
			<?php if ( $category_layout ) : ?>
				<p class="program-card-description"><?php echo esc_html( $excerpt ); ?></p>
			<?php else : ?>
				<div class="program-card-meta">
					<span><?php echo esc_html( $academic_year ?: '2025-26' ); ?></span>
					<span><?php echo esc_html( $duration ?: '3 Years' ); ?></span>
				</div>
			<?php endif; ?>
		</div>
	</a>
</article>
