<?php
/**
 * Video section.
 *
 * @package Hanane_Creative_Studio
 */

if ( ! hanane_show_videos() ) {
	return;
}

$hanane_limit = max( 1, (int) hanane_setting( 'videos_per_page', 6 ) );
$hanane_query = new WP_Query(
	array(
		'post_type'      => 'hpm_video',
		'post_status'    => 'publish',
		'posts_per_page' => $hanane_limit,
		'meta_key'       => '_hpm_order',
		'orderby'        => 'meta_value_num',
		'order'          => 'ASC',
	)
);
$hanane_videos = new WP_Query(
	array(
		'post_type'      => 'hpm_video',
		'post_status'    => 'publish',
		'posts_per_page' => $hanane_limit,
		'meta_key'       => '_hpm_order',
		'orderby'        => array(
			'meta_value_num' => 'ASC',
			'date'           => 'DESC',
		),
	)
);
?>
<section class="section section--videos" id="videos" aria-labelledby="videos-title">
	<div class="wrap">
		<header class="section__head">
			<div>
				<p class="section__kicker"><?php echo esc_html( (string) hanane_setting( 'brand_title', '' ) ); ?></p>
				<h2 class="section__title" id="videos-title"><?php echo esc_html( (string) hanane_setting( 'videos_title', 'ویدیوها' ) ); ?></h2>
				<p class="section__intro"><?php echo esc_html( (string) hanane_setting( 'videos_intro', '' ) ); ?></p>
			</div>
			<?php $hanane_archive = get_post_type_archive_link( 'hpm_video' ); ?>
			<?php if ( $hanane_archive ) : ?>
				<a class="btn btn--ghost" href="<?php echo esc_url( (string) $hanane_archive ); ?>"><?php esc_html_e( 'همهٔ ویدیوها', 'hanane-creative' ); ?></a>
			<?php endif; ?>
		</header>

		<?php if ( $hanane_query->have_posts() ) : ?>
			<div class="grid grid--videos">
				<?php
				while ( $hanane_query->have_posts() ) :
					$hanane_query->the_post();
					$hanane_video = function_exists( 'hpm_video_data' ) ? hpm_video_data( get_post() ) : array( 'title' => get_the_title(), 'posterUrl' => '', 'url' => '' );
					?>
					<button
						type="button"
						class="video-card"
						data-video-open
						data-video-type="<?php echo esc_attr( $hanane_video['type'] ); ?>"
						data-video-url="<?php echo esc_url( (string) $hanane_video['url'] ); ?>"
						data-video-file="<?php echo esc_url( (string) $hanane_video['file_url'] ); ?>"
						data-video-title="<?php echo esc_attr( $hanane_video['title'] ); ?>"
						aria-label="<?php echo esc_attr( sprintf( __( 'پخش ویدیو: %s', 'hanane-creative' ), $hanane_video['title'] ) ); ?>"
					>
						<span class="video-card__media">
							<?php if ( $hanane_video['posterUrl'] ) : ?>
								<img src="<?php echo esc_url( $hanane_video['posterUrl'] ); ?>" alt="" loading="lazy" decoding="async">
							<?php else : ?>
								<span class="video-card__placeholder" aria-hidden="true"></span>
							<?php endif; ?>
							<span class="video-card__play"><?php echo hanane_icon( 'play', 26 ); ?></span>
						</span>
						<span class="video-card__title"><?php echo esc_html( $hanane_video['title'] ); ?></span>
					</button>
				<?php endwhile; ?>
			</div>
		<?php else : ?>
			<div class="empty video-empty">
				<span class="video-card__play video-card__play--static"><?php echo hanane_icon( 'play', 22 ); ?></span>
				<p><?php echo esc_html( (string) hanane_setting( 'videos_empty_text', '' ) ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<div class="theater" data-theater hidden>
	<div class="theater__bar">
		<p class="video-title" data-video-title-out></p>
		<button type="button" class="btn btn--ghost btn--sm" data-video-close><?php echo hanane_icon( 'close', 18 ); ?><?php esc_html_e( 'بستن', 'hanane-creative' ); ?></button>
	</div>
	<div class="video-stage" data-video-stage></div>
</div>
<?php
wp_reset_postdata();
