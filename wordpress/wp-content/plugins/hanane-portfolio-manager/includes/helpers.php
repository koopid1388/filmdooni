<?php
/**
 * Shared helpers used by both the plugin and the theme.
 *
 * @package Hanane_Portfolio_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default settings for the whole site.
 *
 * @return array
 */
function hpm_default_settings() {
	return array(
		'brand_name'          => 'حنانه پوربه‌زاد',
		'brand_title'         => 'طراح گرافیک و تدوینگر',
		'brand_tagline'       => 'هویت برند شما، به بهترین شکل در برابر مخاطب',
		'logo_id'             => 0,
		'logo_light_id'       => 0,
		'favicon_id'          => 0,
		'og_image_id'         => 0,
		'hero_fallback_id'    => 0,

		'hero_eyebrow'        => 'درِ استودیو باز می‌شود',
		'hero_title'          => 'هویت برند شما، به بهترین شکل در برابر مخاطب',
		'hero_subtitle'       => 'طراحی گرافیک، تدوین ویدیو و تولید محتوا، با شناخت نیاز مخاطب و سبک کارفرما.',
		'hero_cta_label'      => 'مشاهده نمونه‌کارها',
		'hero_cta_url'        => '#portfolio',
		'hero_cta2_label'     => 'سفارش پروژه',
		'hero_cta2_url'       => '#order',
		'entrance_hint'       => 'برای ورود به استودیو اسکرول کنید',
		'explore_label'       => 'کاوش آزاد استودیو',
		'reset_label'         => 'بازنشانی دید',
		'back_entrance_label' => 'بازگشت به ورود',
		'studio_show'         => 1,
		'studio_quality'      => 'auto',
		'studio_intro'        => 'برای چرخش بکشید و برای بزرگ‌نمایی اسکرول کنید.',

		'about_title'     => 'دربارهٔ من',
		'about_text'      => "من حنانه پوربه‌زاد هستم؛ طراح گرافیک و تدوینگر.\nکارم ساختن هویتی است که در نگاه اول دیده شود و در ذهن بماند. از استوری و کاور ریلز تا کاتالوگ، بنر محیطی و کارت ویزیت NFC، هر پروژه را با شناخت مخاطب و سبک کارفرما طراحی می‌کنم.",
		'about_image_id'  => 0,
		'about_signature' => 'حنانه پوربه‌زاد',

		'portfolio_title'     => 'نمونه‌کارها',
		'portfolio_intro'     => 'استوری، ریلز، بنر، کاتالوگ، کارت ویزیت NFC و تدوین.',
		'portfolio_cta_label' => 'همهٔ نمونه‌کارها',
		'portfolio_per_page'  => 6,

		'services_title' => 'خدمات',
		'services_intro' => 'از ایده تا اجرا، در یک مسیر روشن.',
		'services'       => array(
			array( 'title' => 'استوری و پست', 'desc' => 'معرفی محصول و پیج', 'image' => 0 ),
			array( 'title' => 'کاور ریلز', 'desc' => 'تصویر اول ویدیو', 'image' => 0 ),
			array( 'title' => 'بنر و بیلبورد', 'desc' => 'چاپ و محیطی', 'image' => 0 ),
			array( 'title' => 'کاتالوگ و سربرگ', 'desc' => 'هویت اداری', 'image' => 0 ),
			array( 'title' => 'کارت ویزیت NFC', 'desc' => 'ارتباط یک‌لمسی', 'image' => 0 ),
			array( 'title' => 'تدوین ویدیو تبلیغاتی', 'desc' => 'کپ‌کات و ابزار حرفه‌ای', 'image' => 0 ),
		),

		'videos_title'      => 'ویدیوها',
		'videos_intro'      => 'تدوین، تیزر و ویدیوی تبلیغاتی.',
		'videos_empty_text' => 'به‌زودی نمونه‌ویدیوها اینجا منتشر می‌شوند.',
		'videos_show_empty' => 1,
		'videos_per_page'   => 6,

		'order_title'        => 'پروژه‌ات را برایم بفرست',
		'order_intro'        => 'فرم زیر را پر کنید؛ در اولین فرصت پاسخ می‌دهم.',
		'order_types'        => "طراحی پست و استوری\nطراحی کاور ریلز\nطراحی بنر و بیلبورد\nطراحی کاتالوگ و سربرگ\nطراحی کارت ویزیت NFC\nتدوین ویدیوی تبلیغاتی\nطراحی هویت بصری و برندینگ\nسایر موارد",
		'order_success_text' => 'پیام شما ثبت شد. به‌زودی پاسخ می‌دهم.',
		'order_error_text'   => 'ارسال پیام انجام نشد. لطفاً فیلدهای لازم را بررسی کنید و دوباره تلاش کنید.',
		'order_notify'       => 1,
		'order_notify_email' => '',
		'order_upload'       => 1,
		'order_upload_max'   => 8,
		'order_consent_text' => 'اطلاعات شما فقط برای پاسخ به همین درخواست استفاده می‌شود.',

		'contact_email'    => 'hana.pourbehzad@gmail.com',
		'contact_phone'    => '',
		'contact_telegram' => 'https://t.me/Its_hanap',

		'socials' => array(
			array(
				'network' => 'telegram',
				'label'   => 'تلگرام',
				'url'     => 'https://t.me/Its_hanap',
			),
		),

		'nav_portfolio' => 'نمونه‌کارها',
		'nav_services'  => 'خدمات',
		'nav_videos'    => 'ویدیوها',
		'nav_about'     => 'درباره',
		'nav_contact'   => 'تماس',
		'nav_order'     => 'سفارش پروژه',

		'footer_about'     => 'استودیوی طراحی گرافیک و تدوین ویدیو؛ هویت بصری برندها با نگاهی دقیق به مخاطب.',
		'footer_cta_label' => 'پروژه‌ات را برایم بفرست',
		'footer_cta_url'   => '#order',
		'footer_copyright' => '© ' . (int) current_time( 'Y' ) . ' حنانه پوربه‌زاد — تمام حقوق محفوظ است.',

		'seo_enabled'     => 1,
		'seo_job_title'   => 'طراح گرافیک و تدوینگر ویدیو',
		'seo_locality'    => '',
		'seo_region'      => 'ایران',
		'seo_description' => 'حنانه پوربه‌زاد، طراح گرافیک و تدوینگر ویدیو: طراحی استوری و پست، کاور ریلز، بنر و بیلبورد، کاتالوگ و سربرگ، کارت ویزیت NFC، هویت بصری و تدوین ویدیوی تبلیغاتی.',
	);
}

/**
 * All settings merged with defaults.
 *
 * @return array
 */
function hpm_get_settings() {
	static $settings = null;
	if ( null !== $settings ) {
		return $settings;
	}
	$saved = get_option( HPM_OPTION, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$settings = wp_parse_args( $saved, hpm_default_settings() );
	return $settings;
}

/**
 * One setting value.
 *
 * @param string $key      Setting key.
 * @param mixed  $fallback Fallback when empty.
 * @return mixed
 */
function hpm_get_setting( $key, $fallback = '' ) {
	$settings = hpm_get_settings();
	if ( isset( $settings[ $key ] ) && '' !== $settings[ $key ] && null !== $settings[ $key ] ) {
		return $settings[ $key ];
	}
	return $fallback;
}

/**
 * Order form project types as an array.
 *
 * @return array
 */
function hpm_order_types() {
	$lines = preg_split( '/\r\n|\r|\n/', (string) hpm_get_setting( 'order_types', '' ) );
	$out   = array();
	foreach ( (array) $lines as $line ) {
		$line = trim( wp_strip_all_tags( $line ) );
		if ( '' !== $line ) {
			$out[] = $line;
		}
	}
	return $out;
}

/**
 * Persian labels for the supported social networks.
 *
 * @return array
 */
function hpm_network_options() {
	return array(
		'instagram' => 'اینستاگرام',
		'telegram'  => 'تلگرام',
		'whatsapp'  => 'واتس‌اپ',
		'linkedin'  => 'لینکدین',
		'behance'   => 'بیهنس',
		'pinterest' => 'پینترست',
		'youtube'   => 'یوتیوب',
		'link'      => 'لینک دیگر',
	);
}

/**
 * Label of a social network.
 *
 * @param string $network Network key.
 * @return string
 */
function hpm_network_label( $network ) {
	$options = hpm_network_options();
	return isset( $options[ $network ] ) ? $options[ $network ] : $options['link'];
}

/**
 * Configured social links, empty URLs skipped.
 *
 * @return array
 */
function hpm_social_links() {
	$rows = hpm_get_setting( 'socials', array() );
	if ( ! is_array( $rows ) ) {
		return array();
	}
	$out = array();
	foreach ( $rows as $row ) {
		$url = isset( $row['url'] ) ? trim( $row['url'] ) : '';
		if ( '' === $url ) {
			continue;
		}
		$network = isset( $row['network'] ) ? sanitize_key( $row['network'] ) : 'instagram';
		$out[]   = array(
			'network' => $network,
			'label'   => ! empty( $row['label'] ) ? $row['label'] : hpm_network_label( $network ),
			'url'     => $url,
		);
	}
	return $out;
}

/**
 * Inline SVG icons (decorative, aria-hidden).
 *
 * @param string $name  Icon name.
 * @param int    $size  Pixel size.
 * @param string $class Extra class.
 * @return string
 */
function hpm_icon( $name, $size = 20, $class = '' ) {
	$icons = array(
		'arrow'      => '<path d="M19 12H5m6-6-6 6 6 6"/>',
		'arrow-back' => '<path d="M5 12h14m-6-6 6 6-6 6"/>',
		'menu'       => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'      => '<path d="M6 6l12 12M18 6 6 18"/>',
		'play'       => '<path d="M8 5.5v13l11-6.5z" fill="currentColor" stroke="none"/>',
		'mail'       => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5 12 13l8.5-6.5"/>',
		'phone'      => '<path d="M6.5 3h3l1.5 4-2 1.5a12 12 0 0 0 5.5 5.5l1.5-2 4 1.5v3a2 2 0 0 1-2 2A17 17 0 0 1 4 5a2 2 0 0 1 2-2z"/>',
		'check'      => '<path d="M4 12.5 9 17.5 20 6.5"/>',
		'sparkle'    => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/>',
		'expand'     => '<path d="M4 9V4h5M20 15v5h-5M20 9V4h-5M4 15v5h5"/>',
		'reset'      => '<path d="M12 4v11m0 0 4-4m-4 4-4-4M5 19h14"/>',
		'lock'       => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
		'grid'       => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
		'instagram'  => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17" cy="7" r="1" fill="currentColor" stroke="none"/>',
		'telegram'   => '<path d="M21 4 3.5 10.7c-.7.3-.7 1.3.1 1.5l4.4 1.3 1.7 5c.2.7 1.1.8 1.5.2l2.3-2.9 4.4 3.2c.7.5 1.6.1 1.8-.7L22 4.8c.1-.5-.4-.9-1-.8z"/><path d="m8 13.5 9-6.5-7 7.6"/>',
		'whatsapp'   => '<path d="M20.5 3.5A11.9 11.9 0 0 0 3.3 18L2 22l4.1-1.3A11.9 11.9 0 1 0 20.5 3.5z"/><path d="M8.5 8.5c.5 3 2.6 5.2 5.5 6.3l1.3-1.5 2.6 1.1"/>',
		'linkedin'   => '<rect x="3.5" y="9.5" width="3.6" height="11"/><circle cx="5.3" cy="5.3" r="2"/><path d="M10.5 20.5v-11h3.5v1.6c.7-1.2 2-1.9 3.5-1.9 2.7 0 4 1.8 4 5v6.3h-3.7v-5.6c0-1.4-.5-2.4-1.8-2.4-1.1 0-1.7.8-2 1.5-.1.3-.1.7-.1 1.1v5.4z"/>',
		'behance'    => '<path d="M2.5 5.5h5c2 0 3.4 1 3.4 3 0 1.2-.6 2-1.6 2.5 1.4.3 2.2 1.5 2.2 3 0 2.4-1.9 3.5-4.2 3.5H2.5zm2.6 4.7h2c.8 0 1.3-.4 1.3-1.1S9 7.7 8.1 7.7h-2zm0 5.5h2.2c1 0 1.6-.5 1.6-1.4s-.6-1.4-1.6-1.4H5.1zM14 12.5h7.5c0-2.3-1.4-3.8-3.7-3.8a3.9 3.9 0 0 0-4 4c0 2.6 1.6 4.2 4.2 4.2 1.7 0 2.9-.7 3.5-2l-1.9-.8c-.3.6-.9.9-1.6.9-1 0-1.7-.6-1.9-1.6H14zM14.6 12c.2-1 .9-1.5 1.7-1.5 1 0 1.7.6 1.8 1.5zM16 4.5h5.5"/>',
		'pinterest'  => '<path d="M12 3a9 9 0 0 0-3.3 17.4c-.1-.7-.2-1.8 0-2.6l1.2-4.9s-.3-.6-.3-1.5c0-1.4.8-2.4 1.8-2.4.9 0 1.3.6 1.3 1.4 0 .9-.6 2.2-.9 3.4a1.5 1.5 0 0 0 1.5 1.9c1.8 0 3-2.3 3-5 0-2-1.4-3.5-3.9-3.5a4.4 4.4 0 0 0-4.7 4.4 3.9 3.9 0 0 0 .8 2.3c.1.1.1.2.1.3l-.3 1.1c0 .2-.2.2-.4.1-1.2-.5-1.8-2-1.8-3.9 0-2.9 2.4-6.3 7.1-6.3 3.8 0 6.2 2.7 6.2 5.6 0 3.8-2.1 6.6-5 6.6-.9 0-1.9-.5-2.2-1.1l-.6 2.3c-.2.8-.7 1.7-1.1 2.3A10 10 0 1 0 12 2z"/>',
		'youtube'    => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="M10.5 9.2v5.6l4.8-2.8z" fill="currentColor" stroke="none"/>',
		'link'       => '<path d="M10.5 13.5a1 1 0 0 1 0-1.4l1.4-1.4a1 1 0 0 1 1.4 1.4l-1.4 1.4a1 1 0 0 1-1.4 0z"/>',
		'grid'       => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
		'download'   => '<path d="M12 4v11m0 0 4-4m-4 4-4-4M5 19h14"/>',
	);

	$path = isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['sparkle'];

	return '<svg class="hpm-icon' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $path . '</svg>';
}

/**
 * Output an attachment image, or nothing when no image is set.
 *
 * @param int    $attachment_id Attachment id.
 * @param string $size          Image size.
 * @param array  $attr          Extra attributes.
 * @return string
 */
function hpm_image( $attachment_id, $size = 'large', $attr = array() ) {
	$attachment_id = (int) $attachment_id;
	if ( ! $attachment_id ) {
		return '';
	}
	$attr = wp_parse_args(
		$attr,
		array(
			'loading'  => 'lazy',
			'decoding' => 'async',
		)
	);
	return wp_get_attachment_image( $attachment_id, $size, false, $attr );
}

/**
 * Image URL for an attachment.
 *
 * @param int    $attachment_id Attachment id.
 * @param string $size          Size.
 * @return string
 */
function hpm_image_url( $attachment_id, $size = 'large' ) {
	$attachment_id = (int) $attachment_id;
	if ( ! $attachment_id ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $attachment_id, $size );
	return $url ? $url : '';
}

/**
 * Board data for one project, shared by the 3D scene and the modal.
 *
 * @param WP_Post|int $post Project.
 * @return array
 */
function hpm_project_board( $post ) {
	$post    = get_post( $post );
	$thumb   = get_post_thumbnail_id( $post->ID );
	$cats    = wp_get_post_terms( $post->ID, 'hpm_category', array( 'fields' => 'names' ) );
	$gal     = get_post_meta( $post->ID, '_hpm_gallery', true );
	$gal     = array_filter( array_map( 'absint', explode( ',', (string) $gal ) ) );
	$gallery = array();
	foreach ( $gal as $attachment_id ) {
		$url = hpm_image_url( $attachment_id, 'large' );
		if ( $url ) {
			$gallery[] = $url;
		}
	}

	return array(
		'id'        => (int) $post->ID,
		'title'     => get_the_title( $post ),
		'summary'   => (string) get_post_meta( $post->ID, '_hpm_summary', true ),
		'category'  => is_wp_error( $cats ) ? '' : implode( '، ', $cats ),
		'url'       => get_permalink( $post ),
		'thumb'     => $thumb ? hpm_image_url( $thumb, 'large' ) : '',
		'thumbFull' => $thumb ? hpm_image_url( $thumb, 'full' ) : '',
		'gallery'   => array_values( $gallery ),
		'wall'      => 'left' === get_post_meta( $post->ID, '_hpm_wall', true ) ? 'left' : 'right',
		'style'     => get_post_meta( $post->ID, '_hpm_board_style', true ) ? get_post_meta( $post->ID, '_hpm_board_style', true ) : 'backlit',
		'order'     => (int) get_post_meta( $post->ID, '_hpm_order', true ),
		'client'    => (string) get_post_meta( $post->ID, '_hpm_client', true ),
		'year'      => (string) get_post_meta( $post->ID, '_hpm_year', true ),
	);
}

/**
 * Published projects that are visible in the 3D studio, split by wall.
 *
 * @return array
 */
function hpm_studio_payload() {
	$query = new WP_Query(
		array(
			'post_type'      => 'hpm_project',
			'post_status'    => 'publish',
			'posts_per_page' => 40,
			'meta_key'       => '_hpm_order',
			'orderby'        => array(
				'meta_value_num' => 'ASC',
				'date'           => 'DESC',
			),
			'no_found_rows'  => true,
		)
	);

	$left  = array();
	$right = array();
	foreach ( $query->posts as $post ) {
		if ( '1' !== (string) get_post_meta( $post->ID, '_hpm_show_3d', true ) ) {
			continue;
		}
		$board = hpm_project_board( $post );
		if ( 'left' === $board['wall'] && count( $left ) < 9 ) {
			$left[] = $board;
		} elseif ( 'right' === $board['wall'] && count( $right ) < 9 ) {
			$right[] = $board;
		}
	}

	return array(
		'left'  => $left,
		'right' => $right,
	);
}

/**
 * Portfolio grid query.
 *
 * @param int $limit   How many projects.
 * @param int $term_id Category id (0 = all).
 * @return WP_Query
 */
function hpm_portfolio_query( $limit = 6, $term_id = 0 ) {
	$args = array(
		'post_type'      => 'hpm_project',
		'post_status'    => 'publish',
		'posts_per_page' => (int) $limit,
		'meta_key'       => '_hpm_order',
		'orderby'        => array(
			'meta_value_num' => 'ASC',
			'date'           => 'DESC',
		),
		'no_found_rows'  => true,
	);

	if ( $term_id ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'hpm_category',
				'field'    => 'term_id',
				'terms'    => (int) $term_id,
			),
		);
	}

	return new WP_Query( $args );
}

/**
 * Video data for one video project.
 *
 * @param WP_Post|int $post Video post.
 * @return array
 */
function hpm_video_data( $post ) {
	$post   = get_post( $post );
	$poster = absint( get_post_meta( $post->ID, '_hpm_poster', true ) );
	if ( ! $poster ) {
		$poster = get_post_thumbnail_id( $post->ID );
	}
	$file_id = absint( get_post_meta( $post->ID, '_hpm_video_file', true ) );
	$source  = get_post_meta( $post->ID, '_hpm_video_source', true );

	return array(
		'id'        => (int) $post->ID,
		'title'     => get_the_title( $post ),
		'summary'   => (string) get_post_meta( $post->ID, '_hpm_summary', true ),
		'type'      => $source ? $source : 'youtube',
		'url'       => (string) get_post_meta( $post->ID, '_hpm_video_url', true ),
		'file_url'  => $file_id ? wp_get_attachment_url( $file_id ) : '',
		'poster_id' => (int) $poster,
		'posterUrl' => $poster ? hpm_image_url( $poster, 'large' ) : '',
	);
}

/**
 * Is another SEO plugin already handling meta output?
 *
 * @return bool
 */
function hpm_seo_plugin_active() {
	return (
		defined( 'WPSEO_VERSION' ) ||
		defined( 'RANK_MATH_VERSION' ) ||
		defined( 'SEOPRESS_VERSION' ) ||
		defined( 'AIOSEO_VERSION' ) ||
		class_exists( 'All_in_One_SEO_Pack' )
	);
}

/**
 * Admin URL of the orders screen.
 *
 * @return string
 */
function hpm_orders_url() {
	return admin_url( 'edit.php?post_type=hpm_order' );
}

/**
 * Render a social icon by network key.
 *
 * @param string $network Network key.
 * @param int    $size    Size.
 * @return string
 */
function hpm_social_icon( $network, $size = 20 ) {
	$map = array(
		'instagram' => 'instagram',
		'telegram'  => 'telegram',
		'whatsapp'  => 'whatsapp',
		'linkedin'  => 'linkedin',
		'behance'   => 'behance',
		'pinterest' => 'pinterest',
		'youtube'   => 'youtube',
		'link'      => 'link',
	);
	$name = isset( $map[ $network ] ) ? $map[ $network ] : 'link';
	return hpm_icon( $name, $size );
}
