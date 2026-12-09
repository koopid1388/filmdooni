<?php
/**
 * Hanane Creative Studio theme bootstrap.
 *
 * @package Hanane_Creative_Studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HANANE_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/template-tags.php';

/**
 * Theme supports.
 */
function hanane_setup() {
	load_theme_textdomain( 'hanane-creative', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 420,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'hanane-card', 900, 1200, true );
	add_image_size( 'hanane-wide', 1600, 900, true );

	register_nav_menus(
		array(
			'primary' => __( 'منوی اصلی', 'hanane-creative' ),
			'footer'  => __( 'منوی فوتر', 'hanane-creative' ),
		)
	);
}
add_action( 'after_setup_theme', 'hanane_setup' );

/**
 * Assets.
 */
function hanane_assets() {
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'hanane-fonts', $uri . '/assets/fonts/fonts.css', array(), null );
	wp_enqueue_style( 'hanane-main', $uri . '/assets/css/main.css', array( 'hanane-fonts' ), HANANE_VERSION );
	wp_enqueue_script( 'hanane-theme', $uri . '/assets/js/theme.js', array(), HANANE_VERSION, true );

	wp_localize_script(
		'hanane-theme',
		'hananeData',
		array(
			'homeUrl'  => home_url( '/' ),
			'isFront'  => is_front_page(),
			'videoMsg' => __( 'ویدیو در دسترس نیست.', 'hanane-creative' ),
		)
	);

	if ( hanane_show_studio() ) {
		wp_enqueue_script( 'hanane-studio', $uri . '/assets/js/studio3d.js', array(), HANANE_VERSION, true );
		wp_script_add_data( 'hanane-studio', 'type', 'module' );

		wp_localize_script(
			'hanane-studio',
			'hananeStudio',
			array(
				'api'      => esc_url_raw( rest_url( 'hanane/v1/studio' ) ),
				'project'  => esc_url_raw( rest_url( 'hanane/v1/project/' ) ),
				'quality'  => (string) hanane_setting( 'studio_quality', 'auto' ),
				'fallback' => (string) hanane_image_url( (int) hanane_setting( 'hero_fallback_id', 0 ), 'full' ),
				'labels'   => array(
					'entering' => __( 'ورود به استودیو', 'hanane-creative' ),
					'explore'  => (string) hanane_setting( 'explore_label', 'کاوش آزاد استودیو' ),
					'reset'    => (string) hanane_setting( 'reset_label', 'بازنشانی دید' ),
					'back'     => (string) hanane_setting( 'back_entrance_label', 'بازگشت به ورود' ),
					'empty'    => __( 'برای دیدن نمونه‌کارها، ابتدا در وردپرس پروژه اضافه کنید.', 'hanane-creative' ),
				),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'hanane_assets' );

/**
 * Mark the studio script as an ES module.
 *
 * @param string $tag    Script tag.
 * @param string $handle Handle.
 * @return string
 */
function hanane_script_type( $tag, $handle ) {
	if ( 'hanane-studio' === $handle ) {
		return str_replace( '<script ', '<script type="module" ', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'hanane_script_type', 10, 2 );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function hanane_body_class( $classes ) {
	$classes[] = 'hanane';
	if ( hanane_show_studio() ) {
		$classes[] = 'has-studio';
	}
	return $classes;
}
add_filter( 'body_class', 'hanane_body_class' );

/**
 * Preload the studio fallback image.
 */
function hanane_preload() {
	$image = (int) hanane_setting( 'hero_fallback_id', 0 );
	if ( $image && hanane_show_studio() ) {
		$src = wp_get_attachment_image_url( $image, 'full' );
		if ( $src ) {
			echo '<link rel="preload" as="image" href="' . esc_url( $src ) . '">' . "\n";
		}
	}
}
add_action( 'wp_head', 'hanane_preload', 1 );

/**
 * Excerpt length.
 *
 * @return int
 */
function hanane_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'hanane_excerpt_length' );

/**
 * Excerpt more.
 *
 * @return string
 */
function hanane_excerpt_more() {
	return ' …';
}
add_filter( 'excerpt_more', 'hanane_excerpt_more' );

/**
 * Favicon from the brand settings.
 */
function hanane_favicon() {
	$icon = (int) hanane_setting( 'favicon_id', 0 );
	if ( $icon ) {
		$src = hanane_image_url( $icon, 'thumbnail' );
		if ( $src ) {
			echo '<link rel="icon" href="' . esc_url( $src ) . '">' . "\n";
		}
	}
}
add_action( 'wp_head', 'hanane_favicon', 2 );
