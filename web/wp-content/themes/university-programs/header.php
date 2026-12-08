<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'University of Aberdeen home', 'university-programs' ); ?>"<?php university_program_track_attr( 'link', 'home-logo', 'global-header', 'componentLink' ); ?>>
			<span class="brand-lockup"><strong><?php esc_html_e( 'The University of', 'university-programs' ); ?></strong><strong><?php esc_html_e( 'Aberdeen', 'university-programs' ); ?></strong><small><?php esc_html_e( 'INDIA', 'university-programs' ); ?></small></span>
		</a>
		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
			<span></span><span></span><span></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'university-programs' ); ?></span>
		</button>
		<nav id="primary-navigation" class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary', 'university-programs' ); ?>">
			<a href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"<?php university_program_track_attr( 'link', 'nav-study', 'global-header', 'componentLink' ); ?>><?php esc_html_e( 'Study', 'university-programs' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"<?php university_program_track_attr( 'link', 'nav-admission', 'global-header', 'componentLink' ); ?>><?php esc_html_e( 'Admission', 'university-programs' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#careers' ) ); ?>"<?php university_program_track_attr( 'link', 'nav-about-us', 'global-header', 'componentLink' ); ?>><?php esc_html_e( 'About Us', 'university-programs' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#programmes' ) ); ?>"<?php university_program_track_attr( 'link', 'nav-alumni', 'global-header', 'componentLink' ); ?>><?php esc_html_e( 'Alumni', 'university-programs' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"<?php university_program_track_attr( 'link', 'nav-contact-us', 'global-header', 'componentLink' ); ?>><?php esc_html_e( 'Contact Us', 'university-programs' ); ?></a>
		</nav>
		<button class="header-cta header-apply apply-trigger" type="button"<?php university_program_track_attr( 'button', 'apply-now', 'global-header', 'componentButton' ); ?>><?php esc_html_e( 'Apply Now', 'university-programs' ); ?></button>
	</div>
	<div class="header-affiliation">
		<div class="container">
			<span class="header-affiliation-rule" aria-hidden="true"></span>
			<span class="header-affiliation-label"><?php esc_html_e( 'University of Aberdeen India', 'university-programs' ); ?></span>
			<span class="header-affiliation-rule" aria-hidden="true"></span>
		</div>
	</div>
</header>
<main class="site-main">
