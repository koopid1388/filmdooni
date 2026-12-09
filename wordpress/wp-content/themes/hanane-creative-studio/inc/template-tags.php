<?php
/**
 * Template helpers.
 *
 * @package Hanane_Creative_Studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Studio enabled on this view?
 *
 * @return bool
 */
function hanane_show_studio() {
	return is_front_page() && (bool) hanane_setting( 'studio_show', 1 );
}

/**
 * Site logo or the designer name.
 *
 * @return string
 */
function hanane_logo() {
	$light = (int) hanane_setting( 'logo_light_id', 0 );
	$id    = $light ? $light : (int) hanane_setting( 'logo_id', 0 );
	$name  = (string) hanane_setting( 'brand_name', get_bloginfo( 'name' ) );

	if ( ! $id && has_custom_logo() ) {
		return get_custom_logo();
	}

	$src = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
	if ( $src ) {
		return '<img class="brand__image" src="' . esc_url( $src ) . '" alt="' . esc_attr( $name ) . '" width="180" height="48" loading="eager" decoding="async">';
	}

	return '<span class="brand__name">' . esc_html( $name ) . '</span>';
}

/**
 * Social links.
 *
 * @return array
 */
function hanane_social_links() {
	if ( function_exists( 'hpm_social_links' ) ) {
		return hpm_social_links();
	}
	$defaults = hanane_defaults();
	$out      = array();
	foreach ( (array) $defaults['socials'] as $row ) {
		if ( ! empty( $row['url'] ) ) {
			$out[] = $row;
		}
	}
	return $out;
}

/**
 * Social list markup.
 *
 * @param string $class Extra class.
 */
function hanane_social_list( $class = '' ) {
	$links = hanane_social_links();
	if ( ! $links ) {
		return;
	}
	echo '<ul class="socials ' . esc_attr( $class ) . '">';
	foreach ( $links as $link ) {
		$network = isset( $link['network'] ) ? $link['network'] : 'link';
		$icon    = function_exists( 'hpm_social_icon' ) ? hpm_social_icon( $network, 18 ) : '';
		echo '<li class="socials__item"><a class="socials__link" href="' . esc_url( $link['url'] ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $link['label'] ) . '">' . $icon . '<span class="socials__label">' . esc_html( $link['label'] ) . '</span></a></li>';
	}
	echo '</ul>';
}

/**
 * Inline icon.
 *
 * @param string $name Icon.
 * @param int    $size Size.
 * @return string
 */
function hanane_icon( $name, $size = 20 ) {
	if ( function_exists( 'hpm_icon' ) ) {
		return hpm_icon( $name, $size );
	}
	return '';
}

/**
 * Project types.
 *
 * @return array
 */
function hanane_order_types() {
	if ( function_exists( 'hpm_order_types' ) ) {
		return hpm_order_types();
	}
	$lines = preg_split( '/\r\n|\r|\n/', (string) hanane_setting( 'order_types', '' ) );
	return array_values( array_filter( array_map( 'trim', (array) $lines ) ) );
}

/**
 * Order form notice.
 *
 * @return string
 */
function hanane_order_notice() {
	if ( ! isset( $_GET['hpm_order'] ) ) {
		return '';
	}
	if ( 'success' === $_GET['hpm_order'] ) {
		return '<div class="notice notice--ok" role="status">' . esc_html( (string) hanane_setting( 'order_success_text', '' ) ) . '</div>';
	}
	return '<div class="notice notice--bad" role="alert">' . esc_html( (string) hanane_setting( 'order_error_text', '' ) ) . '</div>';
}

/**
 * Video embed markup.
 *
 * @param array $video Video data.
 * @return string
 */
function hanane_video_embed( $video ) {
	$type = isset( $video['type'] ) ? $video['type'] : '';
	$url  = isset( $video['url'] ) ? $video['url'] : '';
	$file = isset( $video['file_url'] ) ? $video['file_url'] : '';
	$poster = isset( $video['posterUrl'] ) ? $video['posterUrl'] : '';
	$title  = isset( $video['title'] ) ? $video['title'] : '';

	if ( 'file' === $type && $file ) {
		return '<video class="video-player" controls preload="none" playsinline poster="' . esc_url( $poster ) . '"><source src="' . esc_url( $file ) . '"></video>';
	}

	if ( 'vimeo' === $type && $url ) {
		$matches = array();
		if ( preg_match( '/vimeo\.com\/(\d+)/', (string) $video['url'], $matches ) ) {
			return '<iframe class="video-frame" src="https://player.vimeo.com/video/' . esc_attr( $matches[1] ) . '" loading="lazy" allowfullscreen title="' . esc_attr( $video['title'] ) . '"></iframe>';
		}
	}

	$matches = array();
	if ( preg_match( '#(?:youtu\.be/|[?&]v=)([A-Za-z0-9_-]{6,})#', (string) $video['url'], $matches ) ) {
		return '<iframe class="video-frame" src="https://www.youtube-nocookie.com/embed/' . esc_attr( $matches[1] ) . '" loading="lazy" allowfullscreen title="' . esc_attr( $video['title'] ) . '"></iframe>';
	}

	return '<p class="muted">' . esc_html__( 'ویدیو در دسترس نیست.', 'hanane-creative' ) . '</p>';
}

/**
 * Fallback navigation.
 */
function hanane_nav_fallback() {
	$items = array(
		array( 'label' => hanane_setting( 'nav_portfolio', 'نمونه‌کارها' ), 'url' => '#portfolio' ),
		array( 'label' => hanane_setting( 'nav_services', 'خدمات' ), 'url' => '#services' ),
		array( 'label' => hanane_setting( 'nav_videos', 'ویدیوها' ), 'url' => '#videos' ),
		array( 'label' => hanane_setting( 'nav_about', 'درباره' ), 'url' => '#about' ),
		array( 'label' => hanane_setting( 'nav_contact', 'تماس' ), 'url' => '#contact' ),
	);
	echo '<ul class="nav__list">';
	foreach ( $items as $item ) {
		echo '<li class="nav__item"><a class="nav__link" href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Project card.
 *
 * @param WP_Post $post Project.
 */
function hanane_project_card( $post ) {
	$thumb = get_post_thumbnail_id( $post->ID );
	$terms = get_the_terms( $post->ID, 'hpm_category' );
	$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
	$summary = (string) get_post_meta( $post->ID, '_hpm_summary', true );
	?>
	<article class="card">
		<a class="card__link" href="<?php echo esc_url( (string) get_permalink( $post ) ); ?>">
			<span class="card__media">
				<?php
				if ( $thumb ) {
					echo wp_get_attachment_image(
						$thumb,
						'hanane-card',
						false,
						array(
							'class'   => 'card__image',
							'loading' => 'lazy',
							'alt'     => get_the_title( $post ),
						)
					);
				} else {
					echo '<span class="card__placeholder" aria-hidden="true"></span>';
				}
				?>
			</span>
			<span class="card__body">
				<?php if ( $cat ) : ?>
					<span class="card__cat"><?php echo esc_html( $cat ); ?></span>
				<?php endif; ?>
				<span class="card__title"><?php echo esc_html( get_the_title( $post ) ); ?></span>
				<?php if ( $summary ) : ?>
					<span class="card__summary"><?php echo esc_html( $summary ); ?></span>
				<?php endif; ?>
			</span>
		</a>
	</article>
	<?php
}
