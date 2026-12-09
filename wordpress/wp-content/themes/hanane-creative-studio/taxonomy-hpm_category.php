<?php
/**
 * Category archive.
 *
 * @package Hanane_Creative_Studio
 */

get_header();
?>
<main id="main" class="main">
	<div class="wrap page">
		<header class="page__head">
			<p class="section__kicker"><?php echo esc_html( (string) hanane_setting( 'portfolio_title', 'نمونه‌کارها' ) ); ?></p>
			<h1 class="page__title"><?php echo esc_html( single_term_title( '', false ) ); ?></h1>
			<?php $description = term_description(); ?>
			<?php if ( $description ) : ?>
				<div class="section__intro"><?php echo wp_kses_post( $description ); ?></div>
			<?php endif; ?>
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
			<p class="empty"><?php esc_html_e( 'در این دسته نمونه‌کاری منتشر نشده است.', 'hanane-creative' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
