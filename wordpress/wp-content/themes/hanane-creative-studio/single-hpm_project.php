<?php
/**
 * Single project.
 *
 * @package Hanane_Creative_Studio
 */

get_header();
?>
<main id="main" class="main">
	<div class="wrap single">
		<?php
		while ( have_posts() ) :
			the_post();
			$terms   = get_the_terms( get_the_ID(), 'hpm_category' );
			$cat     = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
			$summary = (string) get_post_meta( get_the_ID(), '_hpm_summary', true );
			$client  = (string) get_post_meta( get_the_ID(), '_hpm_client', true );
			$year    = (string) get_post_meta( get_the_ID(), '_hpm_year', true );
			$details = (string) get_post_meta( get_the_ID(), '_hpm_details', true );
			$gallery = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( get_the_ID(), '_hpm_gallery', true ) ) ) );
			?>
			<nav class="crumbs" aria-label="<?php esc_attr_e( 'مسیر صفحه', 'hanane-creative' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'خانه', 'hanane-creative' ); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( (string) get_post_type_archive_link( 'hpm_project' ) ); ?>"><?php echo esc_html( (string) hanane_setting( 'portfolio_title', 'نمونه‌کارها' ) ); ?></a>
			</nav>

			<header class="single__head">
				<?php if ( $cat ) : ?>
					<p class="section__kicker"><?php echo esc_html( $cat ); ?></p>
				<?php endif; ?>
				<h1 class="single__title"><?php the_title(); ?></h1>
				<?php if ( $summary ) : ?>
					<p class="single__summary"><?php echo esc_html( $summary ); ?></p>
				<?php endif; ?>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="single__media"><?php the_post_thumbnail( 'hanane-wide' ); ?></figure>
			<?php endif; ?>

			<div class="single__body">
				<div class="single__content">
					<?php the_content(); ?>
					<?php if ( $details ) : ?>
						<div class="single__details"><?php echo wp_kses_post( wpautop( $details ) ); ?></div>
					<?php endif; ?>
				</div>

				<aside class="single__meta">
					<?php if ( $client ) : ?>
						<p class="single__meta-row"><span><?php esc_html_e( 'کارفرما', 'hanane-creative' ); ?></span><strong><?php echo esc_html( $client ); ?></strong></p>
					<?php endif; ?>
					<?php if ( $year ) : ?>
						<p class="single__meta-row"><span><?php esc_html_e( 'سال', 'hanane-creative' ); ?></span><strong><?php echo esc_html( $year ); ?></strong></p>
					<?php endif; ?>
					<a class="btn btn--gold btn--block" href="<?php echo esc_url( home_url( '/#order' ) ); ?>"><?php echo esc_html( (string) hanane_setting( 'footer_cta_label', 'پروژه‌ات را برایم بفرست' ) ); ?></a>
				</aside>
			</div>

			<?php if ( $gallery ) : ?>
				<div class="single__gallery">
					<?php foreach ( $gallery as $attachment_id ) : ?>
						<figure class="single__gallery-item">
							<?php echo wp_get_attachment_image( $attachment_id, 'large', false, array( 'loading' => 'lazy' ) ); ?>
						</figure>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
