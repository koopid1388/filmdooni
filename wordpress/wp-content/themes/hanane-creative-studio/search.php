<?php
/**
 * Search results.
 *
 * @package Hanane_Creative_Studio
 */

get_header();
?>
<main id="main" class="main">
	<div class="wrap page">
		<header class="page__head">
			<p class="section__kicker"><?php esc_html_e( 'جست‌وجو', 'hanane-creative' ); ?></p>
			<h1 class="page__title"><?php echo esc_html( sprintf( __( 'نتایج برای: %s', 'hanane-creative' ), get_search_query() ) ); ?></h1>
		</header>
		<?php get_search_form(); ?>
		<?php if ( have_posts() ) : ?>
			<div class="grid grid--cards">
				<?php
				while ( have_posts() ) :
					the_post();
					hanane_project_card( get_post() );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<p class="empty"><?php esc_html_e( 'نتیجه‌ای پیدا نشد.', 'hanane-creative' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
