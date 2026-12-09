<?php
/**
 * About section.
 *
 * @package Hanane_Creative_Studio
 */

$hanane_image = (int) hanane_setting( 'about_image_id', 0 );
$hanane_src   = $hanane_image ? (string) hanane_image_url( $hanane_image, 'large' ) : '';
?>
<section class="section section--about" id="about" aria-labelledby="about-title">
	<div class="wrap about">
		<div class="about__media">
			<?php if ( $hanane_src ) : ?>
				<img src="<?php echo esc_url( $hanane_src ); ?>" alt="<?php echo esc_attr( (string) hanane_setting( 'about_title', '' ) ); ?>" loading="lazy" decoding="async">
			<?php else : ?>
				<div class="about__frame" aria-hidden="true"></div>
			<?php endif; ?>
		</div>
		<div class="about__body">
			<p class="section__kicker"><?php esc_html_e( 'استودیو', 'hanane-creative' ); ?></p>
			<h2 class="section__title" id="about-title"><?php echo esc_html( (string) hanane_setting( 'about_title', 'دربارهٔ من' ) ); ?></h2>
			<div class="about__text">
				<?php echo wp_kses_post( wpautop( (string) hanane_setting( 'about_text', '' ) ) ); ?>
			</div>
			<p class="about__signature"><?php echo esc_html( (string) hanane_setting( 'about_signature', '' ) ); ?></p>
			<?php hanane_social_list( 'about' ); ?>
		</div>
	</div>
</section>
