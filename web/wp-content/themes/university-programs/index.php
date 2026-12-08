<?php
get_header();
if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();
		echo '<article class="container" style="padding:60px 0"><h1>';
		the_title();
		echo '</h1>';
		the_content();
		echo '</article>';
	}
} else {
	echo '<div class="container" style="padding:60px 0"><h1>' . esc_html__( 'Northbridge University', 'university-programs' ) . '</h1></div>';
}
get_footer();
