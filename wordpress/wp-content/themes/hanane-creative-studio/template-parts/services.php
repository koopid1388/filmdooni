<?php
/**
 * Services section.
 *
 * @package Hanane_Creative_Studio
 */

$hanane_services = hanane_setting( 'services', array() );
if ( ! is_array( $hanane_services ) || ! $hanane_services ) {
	return;
}
?>
<section class="section section--services" id="services" aria-labelledby="services-title">
	<div class="wrap">
		<header class="section__head">
			<div>
				<p class="section__kicker"><?php echo esc_html( (string) hanane_setting( 'brand_title', '' ) ); ?></p>
				<h2 class="section__title" id="services-title"><?php echo esc_html( (string) hanane_setting( 'services_title', 'خدمات' ) ); ?></h2>
				<p class="section__intro"><?php echo esc_html( (string) hanane_setting( 'services_intro', '' ) ); ?></p>
			</div>
		</header>

		<ul class="grid grid--services">
			<?php foreach ( $hanane_services as $hanane_index => $hanane_service ) : ?>
				<?php
				$hanane_image = isset( $hanane_service['image'] ) ? (int) $hanane_service['image'] : 0;
				$hanane_src   = $hanane_image ? (string) hanane_image_url( $hanane_image, 'medium' ) : '';
				?>
				<li class="service">
					<span class="service__index" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $hanane_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<?php if ( $hanane_src ) : ?>
						<span class="service__media"><img src="<?php echo esc_url( $hanane_src ); ?>" alt="" loading="lazy" decoding="async"></span>
					<?php endif; ?>
					<h3 class="service__title"><?php echo esc_html( isset( $hanane_service['title'] ) ? $hanane_service['title'] : '' ); ?></h3>
					<p class="service__desc"><?php echo esc_html( isset( $hanane_service['desc'] ) ? $hanane_service['desc'] : '' ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
