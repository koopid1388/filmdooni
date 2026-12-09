<?php
/**
 * Footer.
 *
 * @package Hanane_Creative_Studio
 */

$hanane_terms = get_terms(
	array(
		'taxonomy'   => 'hpm_category',
		'hide_empty' => false,
		'number'     => 6,
	)
);
$hanane_mail = (string) hanane_setting( 'contact_email', '' );
$hanane_phone = (string) hanane_setting( 'contact_phone', '' );
?>
</div><!-- .site-content -->

<footer class="site-footer">
	<div class="wrap site-footer__grid">
		<div class="site-footer__brand">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo hanane_logo(); ?></a>
			<p class="site-footer__about"><?php echo esc_html( (string) hanane_setting( 'footer_about', '' ) ); ?></p>
			<?php hanane_social_list( 'footer' ); ?>
		</div>

		<div class="site-footer__col">
			<h2 class="site-footer__title"><?php esc_html_e( 'دسترسی سریع', 'hanane-creative' ); ?></h2>
			<ul class="site-footer__list">
				<li><a href="<?php echo esc_url( home_url( '/#portfolio' ) ); ?>"><?php echo esc_html( (string) hanane_setting( 'nav_portfolio', 'نمونه‌کارها' ) ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php echo esc_html( (string) hanane_setting( 'nav_services', 'خدمات' ) ); ?></a></li>
				<li><a href="<?php echo esc_url( (string) get_post_type_archive_link( 'hpm_video' ) ); ?>"><?php echo esc_html( (string) hanane_setting( 'nav_videos', 'ویدیوها' ) ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/#about' ) ); ?>"><?php echo esc_html( (string) hanane_setting( 'nav_about', 'درباره' ) ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/#order' ) ); ?>"><?php echo esc_html( (string) hanane_setting( 'nav_order', 'سفارش پروژه' ) ); ?></a></li>
			</ul>
		</div>

		<?php if ( ! is_wp_error( $hanane_terms ) && $hanane_terms ) : ?>
			<div class="site-footer__col">
				<h2 class="site-footer__title"><?php esc_html_e( 'دسته‌بندی نمونه‌کارها', 'hanane-creative' ); ?></h2>
				<ul class="site-footer__list">
					<?php foreach ( $hanane_terms as $hanane_term ) : ?>
						<li><a href="<?php echo esc_url( (string) get_term_link( $hanane_term ) ); ?>"><?php echo esc_html( $hanane_term->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<div class="site-footer__col site-footer__contact">
			<h2 class="site-footer__title"><?php esc_html_e( 'تماس', 'hanane-creative' ); ?></h2>
			<?php if ( $hanane_mail ) : ?>
				<p class="site-footer__contact-line">
					<?php echo hanane_icon( 'mail', 18 ); ?>
					<a href="<?php echo esc_url( 'mailto:' . $hanane_mail ); ?>"><?php echo esc_html( $hanane_mail ); ?></a>
				</p>
			<?php endif; ?>
			<?php if ( $hanane_phone ) : ?>
				<p class="site-footer__contact-line"><?php echo hanane_icon( 'phone', 18 ); ?><a href="<?php echo esc_url( 'tel:' . preg_replace( '/\s+/', '', $hanane_phone ) ); ?>"><?php echo esc_html( $hanane_phone ); ?></a></p>
			<?php endif; ?>
			<a class="btn btn--gold site-footer__cta" href="<?php echo esc_url( (string) hanane_setting( 'footer_cta_url', '#order' ) ); ?>"><?php echo esc_html( (string) hanane_setting( 'footer_cta_label', 'پروژه‌ات را برایم بفرست' ) ); ?></a>
		</div>
	</div>

	<div class="wrap site-footer__bottom">
		<p class="site-footer__copy"><?php echo esc_html( (string) hanane_setting( 'footer_copyright', '' ) ); ?></p>
		<p class="site-footer__built"><?php echo esc_html( (string) hanane_setting( 'brand_title', '' ) ); ?></p>
	</div>
</footer>

<div class="video-theater" data-theater hidden>
	<div class="video-theater__bar">
		<p class="video-theater__title" data-video-title-out></p>
		<button type="button" class="btn btn--ghost btn--sm" data-video-close aria-label="<?php esc_attr_e( 'بستن', 'hanane-creative' ); ?>">&times;</button>
	</div>
	<div class="video-theater__stage">
		<div class="video-stage" data-video-stage></div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
