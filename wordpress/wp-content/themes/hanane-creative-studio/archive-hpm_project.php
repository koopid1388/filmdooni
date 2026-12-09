<?php
/**
 * Portfolio archive.
 *
 * @package Hanane_Creative_Studio
 */

get_header();
$terms = get_terms( array( 'taxonomy' => 'hpm_category', 'hide_empty' => true ) );
?>
<main id="main" class="main">
	<div class="wrap page">
		<header class="page__head">
			<p class="section__kicker"><?php echo esc_html( (string) hanane_setting( 'brand_title', '' ) ); ?></p>
			<h1 class="page__title"><?php echo esc_html( (string) hanane_setting( 'portfolio_title', 'نمونه‌کارها' ) ); ?></h1>
			<p class="section__intro"><?php echo esc_html( (string) hanane_setting( 'portfolio_intro', '' ) ); ?></p>
		</header>

		<?php if ( ! is_wp_error( $terms ) && $terms ) : ?>
			<nav class="chips" aria-label="<?php esc_attr_e( 'دسته‌بندی نمونه‌کارها', 'hanane-creative' ); ?>">
				<?php foreach ( $terms as $term ) : ?>
					<a class="chip" href="<?php echo esc_url( (string) get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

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
			<p class="empty"><?php esc_html_e( 'هنوز نمونه‌کاری منتشر نشده است.', 'hanane-creative' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
