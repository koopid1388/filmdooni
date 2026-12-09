<?php
/**
 * Single video.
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
			$video = function_exists( 'hpm_video_data' ) ? hpm_video_data( get_post() ) : array( 'posterUrl' => '', 'title' => get_the_title() );
			?>
			<nav class="crumbs" aria-label="<?php esc_attr_e( 'مسیر', 'hanane-creative' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'خانه', 'hanane-creative' ); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( (string) get_post_type_archive_link( 'hpm_video' ) ); ?>"><?php echo esc_html( (string) hanane_setting( 'videos_title', 'ویدیوها' ) ); ?></a>
			</nav>

			<header class="single__head">
				<h1 class="single__title"><?php the_title(); ?></h1>
				<?php if ( ! empty( $video['summary'] ) ) : ?>
					<p class="single__summary"><?php echo esc_html( $video['summary'] ); ?></p>
				<?php endif; ?>
			</header>

			<div class="video-stage video-stage--inline">
				<?php echo hanane_video_embed( $video ); ?>
			</div>

			<div class="page__content"><?php the_content(); ?></div>
			<?php
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
