</main>
<?php
$enquiry_programmes = get_posts(
	array(
		'post_type'      => 'program',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	)
);
?>
<footer class="site-footer">
	<div class="container footer-main" id="contact">
		<div class="footer-university">
			<a class="footer-wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php university_program_track_attr( 'link', 'footer-home-logo', 'global-footer', 'componentLink' ); ?>>
				<strong><?php esc_html_e( 'The University of', 'university-programs' ); ?></strong>
				<strong><?php esc_html_e( 'Aberdeen', 'university-programs' ); ?></strong>
				<small><?php esc_html_e( 'INDIA', 'university-programs' ); ?></small>
			</a>
			<p><?php esc_html_e( 'The University of Aberdeen
			 India location, 
			 Mumbai', 'university-programs' ); ?><br>

			<p> Tel: <a href="tel:+91 22 6230 8000" aria-label="<?php esc_attr_e( 'Call University of Aberdeen India', 'university-programs' ); ?>"<?php university_program_track_attr( 'link', 'footer-call-india', 'global-footer', 'componentLink' ); ?>>+91 22 6230 8000</a></p>	
	
			
			 
			 <button class="footer-contact enquiry-trigger" type="button"<?php university_program_track_attr( 'button', 'footer-contact-admissions', 'global-footer', 'componentButton' ); ?>><?php esc_html_e( 'Contact Admissions', 'university-programs' ); ?></button> <br>
	      <button class="footer-contact enquiry-trigger" type="button"<?php university_program_track_attr( 'button', 'footer-contact-admissions', 'global-footer', 'componentButton' ); ?>><?php esc_html_e( 'Student Policies', 'university-programs' ); ?></button></p>
			</div>   
		<div class="footer-connect">
			<h2><?php esc_html_e( 'Connect With Us', 'university-programs' ); ?></h2>
			<div class="footer-socials">
				<a href="https://www.facebook.com/aberdeenuni" aria-label="<?php esc_attr_e( 'Facebook', 'university-programs' ); ?>"<?php university_program_track_attr( 'link', 'social-facebook', 'global-footer', 'componentLink' ); ?>>f</a>
				<a href="https://www.instagram.com/aberdeenuni/" aria-label="<?php esc_attr_e( 'Instagram', 'university-programs' ); ?>"<?php university_program_track_attr( 'link', 'social-instagram', 'global-footer', 'componentLink' ); ?>>◎</a>
				<a href="https://www.linkedin.com/school/university-of-aberdeen/" aria-label="<?php esc_attr_e( 'LinkedIn', 'university-programs' ); ?>"<?php university_program_track_attr( 'link', 'social-linkedin', 'global-footer', 'componentLink' ); ?>>in</a>
			</div>
		</div>
	</div>
	<div class="footer-bottom">
		<div class="container footer-bottom-inner">
			<nav aria-label="<?php esc_attr_e( 'Footer', 'university-programs' ); ?>">
				<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"<?php university_program_track_attr( 'link', 'footer-privacy', 'global-footer', 'componentLink' ); ?>><?php esc_html_e( 'Privacy', 'university-programs' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"<?php university_program_track_attr( 'link', 'footer-accessibility', 'global-footer', 'componentLink' ); ?>><?php esc_html_e( 'Accessibility', 'university-programs' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"<?php university_program_track_attr( 'link', 'footer-cookies', 'global-footer', 'componentLink' ); ?>><?php esc_html_e( 'Cookies', 'university-programs' ); ?></a>
			</nav>
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'University of Aberdeen', 'university-programs' ); ?></p>
		</div>
	</div>
</footer>
<dialog class="enquiry-dialog" id="enquiry-dialog" aria-labelledby="enquiry-title">
	<div class="dialog-panel">
		<div class="dialog-header">
			<h2 id="enquiry-title"><?php esc_html_e( 'Register your interest', 'university-programs' ); ?></h2>
			<button class="dialog-close" type="button" aria-label="<?php esc_attr_e( 'Close enquiry form', 'university-programs' ); ?>"<?php university_program_track_attr( 'button', 'close-enquiry-form', 'programme-overview', 'componentButton' ); ?>>&times;</button>
		</div>
		<form class="lead-form" id="lead-form">
			<label class="form-field form-field-full">
				<?php esc_html_e( 'I am enquiring as', 'university-programs' ); ?> <span aria-hidden="true">*</span>
				<select name="enquiry_type" required>
					<option value=""><?php esc_html_e( 'Select an option', 'university-programs' ); ?></option>
					<option value="student"><?php esc_html_e( 'Student', 'university-programs' ); ?></option>
					<option value="parent-guardian"><?php esc_html_e( 'Parent/Guardian', 'university-programs' ); ?></option>
					<option value="other"><?php esc_html_e( 'Other', 'university-programs' ); ?></option>
				</select>
			</label>
			<div class="lead-form-grid">
				<label class="form-field">
					<?php esc_html_e( 'Level of interest', 'university-programs' ); ?> <span aria-hidden="true">*</span>
					<select name="level_of_interest" required>
						<option value=""><?php esc_html_e( 'Select an option', 'university-programs' ); ?></option>
						<option value="undergraduate"><?php esc_html_e( 'Undergraduate', 'university-programs' ); ?></option>
						<option value="postgraduate"><?php esc_html_e( 'Postgraduate', 'university-programs' ); ?></option>
					</select>
				</label>
				<label class="form-field">
					<?php esc_html_e( 'Programme of interest', 'university-programs' ); ?> <span aria-hidden="true">*</span>
					<select name="programme" required>
						<option value=""><?php esc_html_e( 'Select an option', 'university-programs' ); ?></option>
						<?php foreach ( $enquiry_programmes as $enquiry_programme ) : ?>
							<option value="<?php echo esc_attr( $enquiry_programme->ID ); ?>"><?php echo esc_html( get_the_title( $enquiry_programme ) ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<label class="form-field">
					<?php esc_html_e( 'First name', 'university-programs' ); ?> <span aria-hidden="true">*</span>
					<input type="text" name="first_name" autocomplete="given-name" required>
				</label>
				<label class="form-field">
					<?php esc_html_e( 'Last name', 'university-programs' ); ?> <span aria-hidden="true">*</span>
					<input type="text" name="last_name" autocomplete="family-name" required>
				</label>
				<label class="form-field">
					<?php esc_html_e( 'Country', 'university-programs' ); ?> <span aria-hidden="true">*</span>
					<select name="country" required>
						<option value=""><?php esc_html_e( 'Select an option', 'university-programs' ); ?></option>
						<option value="india"><?php esc_html_e( 'India', 'university-programs' ); ?></option>
						<option value="united-kingdom"><?php esc_html_e( 'United Kingdom', 'university-programs' ); ?></option>
						<option value="united-arab-emirates"><?php esc_html_e( 'United Arab Emirates', 'university-programs' ); ?></option>
						<option value="united-states"><?php esc_html_e( 'United States', 'university-programs' ); ?></option>
						<option value="other"><?php esc_html_e( 'Other', 'university-programs' ); ?></option>
					</select>
				</label>
				<label class="form-field">
					<?php esc_html_e( 'City', 'university-programs' ); ?> <span aria-hidden="true">*</span>
					<select name="city" required>
						<option value=""><?php esc_html_e( 'Select an option', 'university-programs' ); ?></option>
						<option value="mumbai"><?php esc_html_e( 'Mumbai', 'university-programs' ); ?></option>
						<option value="delhi"><?php esc_html_e( 'Delhi', 'university-programs' ); ?></option>
						<option value="bengaluru"><?php esc_html_e( 'Bengaluru', 'university-programs' ); ?></option>
						<option value="chennai"><?php esc_html_e( 'Chennai', 'university-programs' ); ?></option>
						<option value="hyderabad"><?php esc_html_e( 'Hyderabad', 'university-programs' ); ?></option>
						<option value="other"><?php esc_html_e( 'Other', 'university-programs' ); ?></option>
					</select>
				</label>
				<label class="form-field">
					<?php esc_html_e( 'Phone number', 'university-programs' ); ?> <span aria-hidden="true">*</span>
					<input type="tel" name="phone" autocomplete="tel" placeholder="+91" required>
				</label>
				<label class="form-field">
					<?php esc_html_e( 'Email', 'university-programs' ); ?> <span aria-hidden="true">*</span>
					<input type="email" name="email" autocomplete="email" required>
				</label>
			</div>
			<p class="lead-consent">
				<?php esc_html_e( 'By clicking the button below, you agree to receive communications via Email/Call/WhatsApp/SMS about this academic program and other academic programs from University of Aberdeen or its trusted third-party partners and service providers.', 'university-programs' ); ?>
				<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'university-programs' ); ?></a>
			</p>
			<button class="button button-primary" type="submit"<?php university_program_track_attr( 'button', 'submit-enquiry-form', 'programme-overview', 'componentButton' ); ?>><?php esc_html_e( 'Submit', 'university-programs' ); ?></button>
		</form>
		<div class="thank-you" role="status" aria-live="polite" hidden>
			<div class="thank-you-message">
				<span class="thank-you-icon" aria-hidden="true">&check;</span>
				<div>
					<strong><?php esc_html_e( 'Thank you for registering your interest', 'university-programs' ); ?></strong>
					<p><?php esc_html_e( 'We’ll send you helpful information and updates about this programme, the application process, and more.', 'university-programs' ); ?></p>
				</div>
			</div>
		</div>
	</div>
</dialog>
<?php wp_footer(); ?>
</body>
</html>
