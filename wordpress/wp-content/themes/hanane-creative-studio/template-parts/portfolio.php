<?php
/**
 * Portfolio section.
 *
 * @package Hanane_Creative_Studio
 */

$hanane_limit = max( 1, (int) hanane_setting( 'portfolio_per_page', 6 ) );
$hanane_query = function_exists( 'hpm_portfolio_query' ) ? hpm_portfolio_query( $hanane_limit ) : new WP_Query( array( 'post_type' => 'hpm_project', 'posts_per_page' => $hanane_limit ) );
$hanane_archive = get_post_type_archive_link( 'hpm_project' );
?>
<section class="section section--portfolio" id="portfolio" aria-labelledby="portfolio-title">
	<div class="wrap">
		<header class="section__head">
			<div>
				<p class="section__kicker"><?php echo esc_html( (string) hanane_setting( 'brand_title', '' ) ); ?></p>
				<h2 class="section__title" id="portfolio-title"><?php echo esc_html( (string) hanane_setting( 'portfolio_title', 'نمونه‌کارها' ) ); ?></h2>
				<p class="section__intro"><?php echo esc_html( (string) hanane_setting( 'portfolio_intro', '' ) ); ?></p>
			</div>
			<?php if ( $hanane_archive ) : ?>
				<a class="btn btn--ghost" href="<?php echo esc_url( (string) $hanane_archive ); ?>"><?php echo esc_html( (string) hanane_setting( 'portfolio_cta_label', 'همهٔ نمونه‌کارها' ) ); ?></a>
			<?php endif; ?>
		</header>

		<?php if ( $hanane_query->have_posts() ) : ?>
			<div class="grid grid--cards">
				<?php
				while ( $hanane_query->have_posts() ) :
					$hanane_query->the_post();
					hanane_project_card( get_post() );
				endwhile;
				?>
			</div>
		<?php else : ?>
			<p class="empty"><?php esc_html_e( 'هنوز نمونه‌کاری منتشر نشده است. از پیشخوان وردپرس، نمونه‌کارها را اضافه کنید.', 'hanane-creative' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
wp_reset_postdata();
