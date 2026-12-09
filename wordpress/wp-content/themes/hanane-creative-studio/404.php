<?php
/**
 * 404.
 *
 * @package Hanane_Creative_Studio
 */

get_header();
?>
<main id="main" class="main">
	<div class="wrap narrow not-found">
		<p class="section__kicker">404</p>
		<h1 class="page__title"><?php esc_html_e( 'این صفحه در استودیو پیدا نشد.', 'hanane-creative' ); ?></h1>
		<p class="section__intro"><?php esc_html_e( 'شاید نشانی تغییر کرده باشد. از استودیو یا نمونه‌کارها ادامه دهید.', 'hanane-creative' ); ?></p>
		<div class="hero__cta">
			<a class="btn btn--gold" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'بازگشت به استودیو', 'hanane-creative' ); ?></a>
			<a class="btn btn--ghost" href="<?php echo esc_url( (string) get_post_type_archive_link( 'hpm_project' ) ); ?>"><?php echo esc_html( (string) hanane_setting( 'portfolio_title', 'نمونه‌کارها' ) ); ?></a>
		</div>
		<?php get_search_form(); ?>
	</div>
</main>
<?php
get_footer();
