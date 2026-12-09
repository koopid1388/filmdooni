<?php
/**
 * Generic archive and blog index.
 *
 * @package Hanane_Creative_Studio
 */

get_header();
?>
<main id="main" class="main">
	<div class="wrap page">
		<header class="page__head">
			<p class="section__kicker"><?php echo esc_html( (string) hanane_setting( 'brand_title', '' ) ); ?></p>
			<h1 class="page__title"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		</header>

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
			<p class="empty"><?php esc_html_e( 'موردی پیدا نشد.', 'hanane-creative' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
