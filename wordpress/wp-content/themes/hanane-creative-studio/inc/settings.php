<?php
/**
 * Theme side access to the site settings, with safe fallbacks when the
 * Hanane Portfolio Manager plugin is not active.
 *
 * @package Hanane_Creative_Studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme defaults (mirrors the plugin defaults for the keys the theme renders).
 *
 * @return array
 */
function hanane_defaults() {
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
		'about_title'         => 'دربارهٔ من',
		'about_text'          => "من حنانه پوربه‌زاد هستم؛ طراح گرافیک و تدوینگر.\nکارم ساختن هویتی است که در نگاه اول دیده شود و در ذهن بماند.",
		'about_image_id'      => 0,
		'about_signature'     => 'حنانه پوربه‌زاد',
		'portfolio_title'     => 'نمونه‌کارها',
		'portfolio_intro'     => 'استوری، ریلز، بنر، کاتالوگ، کارت ویزیت NFC و تدوین.',
		'portfolio_cta_label' => 'همهٔ نمونه‌کارها',
		'portfolio_per_page'  => 6,
		'services_title'      => 'خدمات',
		'services_intro'      => 'از ایده تا اجرا، در یک مسیر روشن.',
		'services'            => array(),
		'videos_title'        => 'ویدیوها',
		'videos_intro'        => 'تدوین، تیزر و ویدیوی تبلیغاتی.',
		'videos_empty_text'   => 'به‌زودی نمونه‌ویدیوها اینجا منتشر می‌شوند.',
		'videos_show_empty'   => 1,
		'videos_per_page'     => 6,
		'order_title'         => 'پروژه‌ات را برایم بفرست',
		'order_intro'         => 'فرم زیر را پر کنید؛ در اولین فرصت پاسخ می‌دهم.',
		'order_types'         => "طراحی پست و استوری\nطراحی کاور ریلز\nطراحی بنر و بیلبورد\nطراحی کاتالوگ و سربرگ\nطراحی کارت ویزیت NFC\nتدوین ویدیوی تبلیغاتی\nطراحی هویت بصری و برندینگ\nسایر موارد",
		'order_success_text'  => 'پیام شما ثبت شد. به‌زودی پاسخ می‌دهم.',
		'order_error_text'    => 'ارسال پیام انجام نشد. لطفاً فیلدهای لازم را بررسی کنید و دوباره تلاش کنید.',
		'order_upload'        => 1,
		'order_consent_text'  => 'اطلاعات شما فقط برای پاسخ به همین درخواست استفاده می‌شود.',
		'contact_email'       => 'hana.pourbehzad@gmail.com',
		'contact_phone'       => '',
		'contact_telegram'    => 'https://t.me/Its_hanap',
		'socials'             => array(
			array(
				'network' => 'telegram',
				'label'   => 'تلگرام',
				'url'     => 'https://t.me/Its_hanap',
			),
		),
		'nav_portfolio'       => 'نمونه‌کارها',
		'nav_services'        => 'خدمات',
		'nav_videos'          => 'ویدیوها',
		'nav_about'           => 'درباره',
		'nav_contact'         => 'تماس',
		'nav_order'           => 'سفارش پروژه',
		'footer_about'        => 'استودیوی طراحی گرافیک و تدوین ویدیو؛ هویت بصری برندها با نگاهی دقیق به مخاطب.',
		'footer_cta_label'    => 'پروژه‌ات را برایم بفرست',
		'footer_cta_url'      => '#order',
		'footer_copyright'    => '© حنانه پوربه‌زاد — تمام حقوق محفوظ است.',
		'seo_description'     => 'حنانه پوربه‌زاد، طراح گرافیک و تدوینگر ویدیو.',
	);
}

/**
 * One setting, plugin first, theme defaults second.
 *
 * @param string $key      Key.
 * @param mixed  $fallback Fallback.
 * @return mixed
 */
function hanane_setting( $key, $fallback = '' ) {
	if ( function_exists( 'hpm_get_setting' ) ) {
		$value = hpm_get_setting( $key, null );
		if ( null !== $value && '' !== $value ) {
			return $value;
		}
	}
	$defaults = hanane_defaults();
	if ( isset( $defaults[ $key ] ) && '' !== $defaults[ $key ] ) {
		return $defaults[ $key ];
	}
	return $fallback;
}

/**
 * Image markup.
 *
 * @param int    $id   Attachment id.
 * @param string $size Size.
 * @param array  $attr Attributes.
 * @return string
 */
function hanane_image( $id, $size = 'large', $attr = array() ) {
	$id = (int) $id;
	if ( ! $id ) {
		return '';
	}
	$attr = wp_parse_args( $attr, array( 'loading' => 'lazy', 'decoding' => 'async' ) );
	return wp_get_attachment_image( $id, $size, false, $attr );
}

/**
 * Attachment URL.
 *
 * @param int    $id   Attachment id.
 * @param string $size Size.
 * @return string
 */
function hanane_image_url( $id, $size = 'large' ) {
	$id = (int) $id;
	if ( ! $id ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $id, $size );
	return $url ? $url : '';
}

/**
 * Whether the 3D studio is enabled.
 *
 * @return bool
 */
function hanane_show_studio() {
	if ( ! is_front_page() ) {
		return false;
	}
	return (bool) hanane_setting( 'studio_show', 1 );
}

/**
 * Should the video section render at all?
 *
 * @return bool
 */
function hanane_show_videos() {
	$count     = wp_count_posts( 'hpm_video' );
	$published = isset( $count->publish ) ? (int) $count->publish : 0;
	return $published > 0 || (bool) hanane_setting( 'videos_show_empty', 1 );
}
