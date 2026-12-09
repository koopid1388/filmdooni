<?php
/**
 * Video archive.
 *
 * @package Hanane_Creative_Studio
 */

get_header();
?>
<main id="main" class="main">
	<div class="wrap page">
		<header class="page__head">
			<p class="section__kicker"><?php echo esc_html( (string) hanane_setting( 'brand_title', '' ) ); ?></p>
			<h1 class="page__title"><?php echo esc_html( (string) hanane_setting( 'videos_title', 'ویدیوها' ) ); ?></h1>
			<p class="section__intro"><?php echo esc_html( (string) hanane_setting( 'videos_intro', '' ) ); ?></p>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="grid grid--videos">
				<?php
				while ( have_posts() ) :
					the_post();
					$video = function_exists( 'hpm_video_data' ) ? hpm_video_data( get_post() ) : array( 'posterUrl' => '', 'title' => get_the_title() );
					?>
					<a class="video-card" href="<?php the_permalink(); ?>">
						<span class="video-card__media">
							<?php if ( $video['posterUrl'] ) : ?>
								<img src="<?php echo esc_url( $video['posterUrl'] ); ?>" alt="" loading="lazy" decoding="async">
							<?php else : ?>
								<span class="video-card__placeholder" aria-hidden="true"></span>
							<?php endif; ?>
							<span class="video-card__play"><?php echo hanane_icon( 'play', 26 ); ?></span>
						</span>
						<span class="video-card__title"><?php the_title(); ?></span>
					</a>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<p class="empty"><?php echo esc_html( (string) hanane_setting( 'videos_empty_text', '' ) ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
