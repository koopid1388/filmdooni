<?php
/**
 * Admin settings.
 *
 * @package Hanane_Portfolio_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * All editable website content.
 */
class HPM_Settings {

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_init', array( $this, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
	}

	/**
	 * Register the option.
	 */
	public function register() {
		register_setting(
			'hpm_settings_group',
			HPM_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
				'default'           => hpm_default_settings(),
			)
		);
	}

	/**
	 * Admin menu.
	 */
	public function menu() {
		add_menu_page(
			__( 'استودیو حنانه', 'hanane-portfolio' ),
			__( 'استودیو حنانه', 'hanane-portfolio' ),
			'manage_options',
			'hpm-settings',
			array( $this, 'page_brand' ),
			'dashicons-art',
			20
		);
		add_submenu_page( 'hpm-settings', __( 'هویت و برند', 'hanane-portfolio' ), __( 'هویت و برند', 'hanane-portfolio' ), 'manage_options', 'hpm-settings', array( $this, 'page_brand' ) );
		add_submenu_page( 'hpm-settings', __( 'متن‌های سایت', 'hanane-portfolio' ), __( 'متن‌های سایت', 'hanane-portfolio' ), 'manage_options', 'hpm-content', array( $this, 'page_content' ) );
		add_submenu_page( 'hpm-settings', __( 'سفارش و تماس', 'hanane-portfolio' ), __( 'سفارش و تماس', 'hanane-portfolio' ), 'manage_options', 'hpm-order-settings', array( $this, 'page_order' ) );
		add_submenu_page( 'hpm-settings', __( 'شبکه‌های اجتماعی', 'hanane-portfolio' ), __( 'شبکه‌های اجتماعی', 'hanane-portfolio' ), 'manage_options', 'hpm-social', array( $this, 'page_social' ) );
		add_submenu_page( 'hpm-settings', __( 'سئو', 'hanane-portfolio' ), __( 'سئو', 'hanane-portfolio' ), 'manage_options', 'hpm-seo', array( $this, 'page_seo' ) );
	}

	/**
	 * Enqueue assets on the settings screens.
	 *
	 * @param string $hook Page hook.
	 */
	public function assets( $hook ) {
		if ( false === strpos( $hook, 'hpm-' ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'hpm-admin', HPM_URL . 'assets/admin.js', array( 'jquery' ), HPM_VERSION, true );
		wp_enqueue_style( 'hpm-admin', HPM_URL . 'assets/admin.css', array(), HPM_VERSION );
	}

	/**
	 * Field schema: key => type.
	 *
	 * @return array
	 */
	public function types() {
		$image = array( 'logo_id', 'logo_light_id', 'favicon_id', 'og_image_id', 'hero_fallback_id', 'about_image_id' );
		$bool  = array( 'studio_show', 'videos_show_empty', 'order_notify', 'order_upload', 'seo_enabled' );
		$num   = array( 'portfolio_per_page', 'videos_per_page', 'order_upload_max' );
		$url   = array( 'hero_cta_url', 'hero_cta2_url', 'footer_cta_url', 'contact_telegram' );
		$email = array( 'contact_email', 'order_notify_email' );
		$long  = array( 'hero_subtitle', 'about_text', 'order_types', 'order_intro', 'footer_about', 'seo_description', 'order_consent_text', 'videos_empty_text', 'portfolio_intro', 'services_intro', 'brand_tagline', 'studio_intro', 'order_success_text', 'order_error_text' );

		$types = array();
		foreach ( hpm_default_settings() as $key => $value ) {
			if ( is_array( $value ) ) {
				$types[ $key ] = 'rows';
			} elseif ( in_array( $key, $image, true ) ) {
				$types[ $key ] = 'image';
			} elseif ( in_array( $key, $bool, true ) ) {
				$types[ $key ] = 'bool';
			} elseif ( in_array( $key, $num, true ) ) {
				$types[ $key ] = 'int';
			} elseif ( in_array( $key, $url, true ) ) {
				$types[ $key ] = 'url';
			} elseif ( in_array( $key, $email, true ) ) {
				$types[ $key ] = 'email';
			} elseif ( in_array( $key, $long, true ) ) {
				$types[ $key ] = 'textarea';
			} else {
				$types[ $key ] = 'text';
			}
		}
		return $types;
	}

	/**
	 * Sanitize a save. Keys not submitted keep their stored value.
	 *
	 * @param mixed $input Submitted values.
	 * @return array
	 */
	public function sanitize( $input ) {
		$current = get_option( HPM_OPTION, array() );
		if ( ! is_array( $current ) ) {
			$current = array();
		}
		$out   = $current;
		$types = $this->types();
		$input = is_array( $input ) ? $input : array();

		foreach ( $types as $key => $type ) {
			if ( 'rows' === $type || ! array_key_exists( $key, $input ) ) {
				continue;
			}
			$value = $input[ $key ];
			switch ( $type ) {
				case 'int':
					$out[ $key ] = absint( $value );
					break;
				case 'bool':
					$out[ $key ] = $value ? 1 : 0;
					break;
				case 'url':
					$out[ $key ] = esc_url_raw( (string) $value );
					break;
				case 'email':
					$out[ $key ] = sanitize_email( (string) $value );
					break;
				case 'textarea':
					$out[ $key ] = sanitize_textarea_field( (string) $value );
					break;
				default:
					$out[ $key ] = sanitize_text_field( (string) $value );
			}
		}

		if ( isset( $input['services'] ) && is_array( $input['services'] ) ) {
			$rows = array();
			foreach ( $this->zip_rows( $input['services'], array( 'title', 'desc', 'image' ) ) as $row ) {
				$title = sanitize_text_field( $row['title'] );
				if ( '' === $title ) {
					continue;
				}
				$rows[] = array(
					'title' => $title,
					'desc'  => sanitize_text_field( $row['desc'] ),
					'image' => absint( $row['image'] ),
				);
			}
			$out['services'] = $rows;
		}

		if ( isset( $input['socials'] ) && is_array( $input['socials'] ) ) {
			$networks = array_keys( hpm_network_options() );
			$rows     = array();
			foreach ( $this->zip_rows( $input['socials'], array( 'network', 'label', 'url' ) ) as $row ) {
				$url = esc_url_raw( (string) $row['url'] );
				if ( '' === $url ) {
					continue;
				}
				$network = sanitize_key( $row['network'] );
				$rows[]  = array(
					'network' => in_array( $network, $networks, true ) ? $network : 'link',
					'label'   => sanitize_text_field( (string) $row['label'] ),
					'url'     => $url,
				);
			}
			$out['socials'] = $rows;
		}

		return $out;
	}

	/**
	 * Turn parallel field arrays into rows.
	 *
	 * @param array $group  Submitted group.
	 * @param array $fields Field names.
	 * @return array
	 */
	private function zip_rows( $group, $fields ) {
		$count = 0;
		foreach ( $fields as $field ) {
			if ( isset( $group[ $field ] ) && is_array( $group[ $field ] ) ) {
				$count = max( $count, count( $group[ $field ] ) );
			}
		}
		$rows = array();
		for ( $i = 0; $i < $count; $i++ ) {
			$row = array();
			foreach ( $fields as $field ) {
				$row[ $field ] = isset( $group[ $field ][ $i ] ) ? $group[ $field ][ $i ] : '';
			}
			$rows[] = $row;
		}
		return $rows;
	}

	/**
	 * Open a settings form.
	 */
	private function open_form() {
		echo '<form method="post" action="options.php">';
		settings_fields( 'hpm_settings_group' );
	}

	/**
	 * Close a settings form.
	 */
	private function close_form() {
		submit_button( __( 'ذخیرهٔ تغییرات', 'hanane-portfolio' ) );
		echo '</form>';
	}

	/**
	 * Page header.
	 *
	 * @param string $title Title.
	 * @param string $desc  Description.
	 */
	private function head( $title, $desc = '' ) {
		echo '<div class="wrap"><h1>' . esc_html( $title ) . '</h1>';
		if ( $desc ) {
			echo '<p class="description" style="max-width:760px">' . esc_html( $desc ) . '</p>';
		}
		settings_errors();
	}

	/**
	 * Text field.
	 *
	 * @param string $key   Setting key.
	 * @param string $label Label.
	 * @param string $desc  Description.
	 * @param string $type  Input type.
	 */
	private function text_field( $key, $label, $desc = '', $type = 'text' ) {
		$value = hpm_get_setting( $key, '' );
		echo '<div class="hpm-field"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label>';
		echo '<input type="' . esc_attr( $type ) . '" class="regular-text" id="' . esc_attr( $key ) . '" name="' . esc_attr( HPM_OPTION . '[' . $key . ']' ) . '" value="' . esc_attr( $value ) . '">';
		if ( $desc ) {
			echo '<p class="description">' . esc_html( $desc ) . '</p>';
		}
		echo '</div>';
	}

	/**
	 * Textarea field.
	 *
	 * @param string $key   Setting key.
	 * @param string $label Label.
	 * @param string $desc  Description.
	 * @param int    $rows  Rows.
	 */
	private function textarea_field( $key, $label, $desc = '', $rows = 5 ) {
		$value = hpm_get_setting( $key, '' );
		echo '<div class="hpm-field"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label>';
		echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( HPM_OPTION . '[' . $key . ']' ) . '" rows="' . (int) $rows . '" class="large-text">' . esc_textarea( $value ) . '</textarea>';
		if ( $desc ) {
			echo '<p class="description">' . esc_html( $desc ) . '</p>';
		}
		echo '</div>';
	}

	/**
	 * Checkbox field.
	 *
	 * @param string $key   Setting key.
	 * @param string $label Label.
	 */
	private function check_field( $key, $label ) {
		$value = (int) hpm_get_setting( $key, 0 );
		echo '<div class="hpm-field"><input type="hidden" name="' . esc_attr( HPM_OPTION . '[' . $key . ']' ) . '" value="0">';
		echo '<label><input type="checkbox" name="' . esc_attr( HPM_OPTION . '[' . $key . ']' ) . '" value="1" ' . checked( 1, $value, false ) . '> ' . esc_html( $label ) . '</label></div>';
	}

	/**
	 * Select field.
	 *
	 * @param string $key     Setting key.
	 * @param string $label   Label.
	 * @param array  $options Options.
	 */
	private function select_field( $key, $label, $options ) {
		$value = hpm_get_setting( $key, '' );
		echo '<div class="hpm-field"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label>';
		echo '<select id="' . esc_attr( $key ) . '" name="' . esc_attr( HPM_OPTION . '[' . $key . ']' ) . '">';
		foreach ( $options as $option_value => $option_label ) {
			echo '<option value="' . esc_attr( $option_value ) . '" ' . selected( $value, $option_value, false ) . '>' . esc_html( $option_label ) . '</option>';
		}
		echo '</select></div>';
	}

	/**
	 * Image field backed by the Media Library.
	 *
	 * @param string $key   Setting key.
	 * @param string $label Label.
	 * @param string $desc  Description.
	 */
	private function image_field( $key, $label, $desc = '' ) {
		$value = (int) hpm_get_setting( $key, 0 );
		$src   = hpm_image_url( $value, 'thumbnail' );
		echo '<div class="hpm-field"><label>' . esc_html( $label ) . '</label>';
		echo '<div class="hpm-media">';
		echo '<input type="hidden" id="' . esc_attr( $key ) . '" name="' . esc_attr( HPM_OPTION . '[' . $key . ']' ) . '" value="' . esc_attr( $value ? $value : '' ) . '">';
		echo '<span class="hpm-media-preview">' . ( $src ? '<img src="' . esc_url( $src ) . '" alt="">' : '' ) . '</span>';
		echo '<button type="button" class="button hpm-media-pick">' . esc_html__( 'انتخاب تصویر', 'hanane-portfolio' ) . '</button>';
		echo '<button type="button" class="button-link hpm-media-clear">' . esc_html__( 'حذف', 'hanane-portfolio' ) . '</button>';
		echo '</div>';
		if ( $desc ) {
			echo '<p class="description">' . esc_html( $desc ) . '</p>';
		}
		echo '</div>';
	}

	/**
	 * Brand page.
	 */
	public function page_brand() {
		$this->head( __( 'هویت و برند', 'hanane-portfolio' ), __( 'نام، عنوان، تصاویر برند و متن‌های ورود به استودیو.', 'hanane-portfolio' ) );
		$this->open_form();

		echo '<h2>' . esc_html__( 'برند', 'hanane-portfolio' ) . '</h2><div class="hpm-settings-grid">';
		$this->text_field( 'brand_name', __( 'نام طراح', 'hanane-portfolio' ) );
		$this->text_field( 'brand_title', __( 'عنوان حرفه‌ای', 'hanane-portfolio' ) );
		$this->textarea_field( 'brand_tagline', __( 'شعار کوتاه', 'hanane-portfolio' ), '', 2 );
		echo '</div>';

		echo '<h2>' . esc_html__( 'تصاویر برند', 'hanane-portfolio' ) . '</h2><div class="hpm-settings-grid">';
		$this->image_field( 'logo_id', __( 'لوگو', 'hanane-portfolio' ) );
		$this->image_field( 'logo_light_id', __( 'لوگوی روشن (اختیاری)', 'hanane-portfolio' ) );
		$this->image_field( 'favicon_id', __( 'فاوآیکون', 'hanane-portfolio' ), __( 'اگر خالی بماند، فاوآیکون وردپرس استفاده می‌شود.', 'hanane-portfolio' ) );
		$this->image_field( 'og_image_id', __( 'تصویر اشتراک‌گذاری', 'hanane-portfolio' ) );
		$this->image_field( 'hero_fallback_id', __( 'تصویر جایگزین استودیو', 'hanane-portfolio' ), __( 'وقتی WebGL در دسترس نیست این تصویر نمایش داده می‌شود.', 'hanane-portfolio' ) );
		echo '</div>';

		echo '<h2>' . esc_html__( 'متن ورود', 'hanane-portfolio' ) . '</h2><div class="hpm-settings-grid">';
		$this->text_field( 'hero_eyebrow', __( 'متن بالای عنوان', 'hanane-portfolio' ) );
		$this->text_field( 'hero_title', __( 'عنوان اصلی', 'hanane-portfolio' ) );
		$this->textarea_field( 'hero_subtitle', __( 'زیرعنوان', 'hanane-portfolio' ), '', 3 );
		$this->text_field( 'hero_cta_label', __( 'برچسب دکمهٔ اصلی', 'hanane-portfolio' ) );
		$this->text_field( 'hero_cta_url', __( 'لینک دکمهٔ اصلی', 'hanane-portfolio' ) );
		$this->text_field( 'hero_cta2_label', __( 'برچسب دکمهٔ دوم', 'hanane-portfolio' ) );
		$this->text_field( 'hero_cta2_url', __( 'لینک دکمهٔ دوم', 'hanane-portfolio' ) );
		$this->text_field( 'entrance_hint', __( 'راهنمای اسکرول', 'hanane-portfolio' ) );
		echo '</div>';

		echo '<h2>' . esc_html__( 'استودیوی سه‌بعدی', 'hanane-portfolio' ) . '</h2><div class="hpm-settings-grid">';
		$this->select_field(
			'studio_quality',
			__( 'کیفیت رندر', 'hanane-portfolio' ),
			array(
				'auto' => __( 'خودکار (پیشنهادی)', 'hanane-portfolio' ),
				'high' => __( 'بالا', 'hanane-portfolio' ),
				'low'  => __( 'سبک برای موبایل', 'hanane-portfolio' ),
			)
		);
		$this->text_field( 'explore_label', __( 'برچسب کاوش آزاد', 'hanane-portfolio' ) );
		$this->text_field( 'reset_label', __( 'برچسب بازنشانی دید', 'hanane-portfolio' ) );
		$this->text_field( 'back_entrance_label', __( 'برچسب بازگشت به ورود', 'hanane-portfolio' ) );
		$this->textarea_field( 'studio_intro', __( 'راهنمای کنترل‌ها', 'hanane-portfolio' ), '', 2 );
		$this->check_field( 'studio_show', __( 'نمایش استودیوی سه‌بعدی در صفحهٔ اصلی', 'hanane-portfolio' ) );
		echo '</div>';

		$this->close_form();
	}

	/**
	 * Text content page.
	 */
	public function page_content() {
		$this->head( __( 'متن‌های سایت', 'hanane-portfolio' ), __( 'همهٔ متن‌های بخش‌های سایت از اینجا قابل ویرایش است.', 'hanane-portfolio' ) );
		$this->open_form();

		echo '<h2>' . esc_html__( 'درباره', 'hanane-portfolio' ) . '</h2><div class="hpm-settings-grid">';
		$this->text_field( 'about_title', __( 'عنوان بخش', 'hanane-portfolio' ) );
		$this->text_field( 'about_signature', __( 'امضا', 'hanane-portfolio' ) );
		$this->textarea_field( 'about_text', __( 'متن درباره', 'hanane-portfolio' ), '', 6 );
		$this->image_field( 'about_image_id', __( 'تصویر بخش درباره', 'hanane-portfolio' ) );
		echo '</div>';

		echo '<h2>' . esc_html__( 'نمونه‌کارها', 'hanane-portfolio' ) . '</h2><div class="hpm-settings-grid">';
		$this->text_field( 'portfolio_title', __( 'عنوان بخش', 'hanane-portfolio' ) );
		$this->textarea_field( 'portfolio_intro', __( 'توضیح بخش', 'hanane-portfolio' ), '', 2 );
		$this->text_field( 'portfolio_cta_label', __( 'برچسب لینک همهٔ نمونه‌کارها', 'hanane-portfolio' ) );
		$this->text_field( 'portfolio_per_page', __( 'تعداد نمونه‌کار در صفحهٔ اصلی', 'hanane-portfolio' ), '', 'number' );
		echo '</div>';

		echo '<h2>' . esc_html__( 'خدمات', 'hanane-portfolio' ) . '</h2><div class="hpm-settings-grid">';
		$this->text_field( 'services_title', __( 'عنوان بخش', 'hanane-portfolio' ) );
		$this->textarea_field( 'services_intro', __( 'توضیح بخش', 'hanane-portfolio' ), '', 2 );
		echo '</div>';
		echo '<p class="description">' . esc_html__( 'هر ردیف یک خدمت است؛ تصویر هر خدمت اختیاری است.', 'hanane-portfolio' ) . '</p>';
		echo '<div data-hpm-repeat="services">';
		foreach ( (array) hpm_get_setting( 'services', array() ) as $service ) {
			$this->service_row( $service );
		}
		$this->service_row( array( 'title' => '', 'desc' => '', 'image' => 0 ) );
		echo '</div>';
		echo '<p><button type="button" class="button" data-hpm-add="services">' . esc_html__( 'افزودن خدمت', 'hanane-portfolio' ) . '</button></p>';

		echo '<h2>' . esc_html__( 'ویدیوها', 'hanane-portfolio' ) . '</h2><div class="hpm-settings-grid">';
		$this->text_field( 'videos_title', __( 'عنوان بخش', 'hanane-portfolio' ) );
		$this->textarea_field( 'videos_intro', __( 'توضیح بخش', 'hanane-portfolio' ), '', 2 );
		$this->textarea_field( 'videos_empty_text', __( 'متن حالت خالی', 'hanane-portfolio' ), '', 2 );
		$this->text_field( 'videos_per_page', __( 'تعداد ویدیو در هر صفحه', 'hanane-portfolio' ), '', 'number' );
		$this->check_field( 'videos_show_empty', __( 'نمایش بخش ویدیو حتی وقتی ویدیویی منتشر نشده است', 'hanane-portfolio' ) );
		echo '</div>';

		echo '<h2>' . esc_html__( 'فوتر', 'hanane-portfolio' ) . '</h2><div class="hpm-settings-grid">';
		$this->textarea_field( 'footer_about', __( 'معرفی کوتاه در فوتر', 'hanane-portfolio' ), '', 3 );
		$this->text_field( 'footer_cta_label', __( 'برچسب دکمهٔ فوتر', 'hanane-portfolio' ) );
		$this->text_field( 'footer_cta_url', __( 'لینک دکمهٔ فوتر', 'hanane-portfolio' ) );
		$this->text_field( 'footer_copyright', __( 'متن کپی‌رایت', 'hanane-portfolio' ) );
		echo '</div>';

		echo '<h2>' . esc_html__( 'برچسب‌های منو', 'hanane-portfolio' ) . '</h2><div class="hpm-settings-grid">';
		$this->text_field( 'nav_portfolio', __( 'نمونه‌کارها', 'hanane-portfolio' ) );
		$this->text_field( 'nav_services', __( 'خدمات', 'hanane-portfolio' ) );
		$this->text_field( 'nav_videos', __( 'ویدیوها', 'hanane-portfolio' ) );
		$this->text_field( 'nav_about', __( 'درباره', 'hanane-portfolio' ) );
		$this->text_field( 'nav_contact', __( 'تماس', 'hanane-portfolio' ) );
		$this->text_field( 'nav_order', __( 'سفارش پروژه', 'hanane-portfolio' ) );
		echo '</div>';

		$this->close_form();
	}

	/**
	 * One service row.
	 *
	 * @param array $service Service values.
	 */
	private function service_row( $service ) {
		$title = isset( $service['title'] ) ? $service['title'] : '';
		$desc  = isset( $service['desc'] ) ? $service['desc'] : '';
		$image = isset( $service['image'] ) ? (int) $service['image'] : 0;
		$src   = hpm_image_url( $image, 'thumbnail' );
		?>
		<div class="hpm-repeat-row">
			<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px">
				<p class="hpm-field">
					<label><?php esc_html_e( 'عنوان خدمت', 'hanane-portfolio' ); ?></label>
					<input type="text" class="widefat" name="<?php echo esc_attr( HPM_OPTION ); ?>[services][title][]" value="<?php echo esc_attr( $title ); ?>">
				</p>
				<p class="hpm-field">
					<label><?php esc_html_e( 'توضیح کوتاه', 'hanane-portfolio' ); ?></label>
					<input type="text" class="widefat" name="<?php echo esc_attr( HPM_OPTION ); ?>[services][desc][]" value="<?php echo esc_attr( $desc ); ?>">
				</p>
				<p class="hpm-field">
					<label><?php esc_html_e( 'تصویر', 'hanane-portfolio' ); ?></label>
					<span class="hpm-media">
						<input type="hidden" name="<?php echo esc_attr( HPM_OPTION ); ?>[services][image][]" value="<?php echo esc_attr( $image ? $image : '' ); ?>">
						<span class="hpm-media-preview"><?php echo $src ? '<img src="' . esc_url( $src ) . '" alt="">' : ''; ?></span>
						<button type="button" class="button hpm-media-pick"><?php esc_html_e( 'انتخاب', 'hanane-portfolio' ); ?></button>
						<button type="button" class="button-link hpm-media-clear"><?php esc_html_e( 'حذف', 'hanane-portfolio' ); ?></button>
					</span>
				</p>
			</div>
			<p style="margin:0">
				<button type="button" class="button-link hpm-repeat-up"><?php esc_html_e( 'بالا', 'hanane-portfolio' ); ?></button>
				<button type="button" class="button-link hpm-repeat-down"><?php esc_html_e( 'پایین', 'hanane-portfolio' ); ?></button>
				<button type="button" class="button-link hpm-repeat-remove" style="color:#b32d2e"><?php esc_html_e( 'حذف', 'hanane-portfolio' ); ?></button>
			</p>
		</div>
		<?php
	}

	/**
	 * Order and contact page.
	 */
	public function page_order() {
		$this->head( __( 'سفارش و تماس', 'hanane-portfolio' ), __( 'فرم درخواست پروژه، ایمیل اعلان و راه‌های تماس.', 'hanane-portfolio' ) );
		$this->open_form();
		echo '<div class="hpm-settings-grid">';
		$this->text_field( 'order_title', __( 'عنوان بخش سفارش', 'hanane-portfolio' ) );
		$this->textarea_field( 'order_intro', __( 'توضیح بخش سفارش', 'hanane-portfolio' ), '', 2 );
		$this->textarea_field( 'order_types', __( 'نوع پروژه‌ها', 'hanane-portfolio' ), __( 'هر خط یک گزینه در فرم است.', 'hanane-portfolio' ), 9 );
		$this->textarea_field( 'order_success_text', __( 'پیام موفقیت', 'hanane-portfolio' ), '', 2 );
		$this->textarea_field( 'order_error_text', __( 'پیام خطا', 'hanane-portfolio' ), '', 2 );
		$this->textarea_field( 'order_consent_text', __( 'یادداشت حریم خصوصی', 'hanane-portfolio' ), '', 2 );
		$this->text_field( 'order_notify_email', __( 'ایمیل دریافت اعلان سفارش', 'hanane-portfolio' ), __( 'اگر خالی بماند، ایمیل مدیر سایت استفاده می‌شود.', 'hanane-portfolio' ), 'email' );
		$this->check_field( 'order_notify', __( 'ارسال ایمیل اعلان سفارش', 'hanane-portfolio' ) );
		$this->check_field( 'order_upload', __( 'اجازهٔ بارگذاری فایل مرجع', 'hanane-portfolio' ) );
		$this->text_field( 'contact_email', __( 'ایمیل تماس', 'hanane-portfolio' ), '', 'email' );
		$this->text_field( 'contact_phone', __( 'تلفن تماس', 'hanane-portfolio' ) );
		$this->text_field( 'contact_telegram', __( 'لینک تلگرام', 'hanane-portfolio' ), '', 'url' );
		echo '</div>';
		echo '<p><a class="button" href="' . esc_url( hpm_orders_url() ) . '">' . esc_html__( 'مشاهدهٔ درخواست‌های ثبت‌شده', 'hanane-portfolio' ) . '</a></p>';
		$this->close_form();
	}

	/**
	 * Social links page.
	 */
	public function page_social() {
		$this->head( __( 'شبکه‌های اجتماعی', 'hanane-portfolio' ), __( 'هر شبکه‌ای که آدرسش خالی بماند در سایت نمایش داده نمی‌شود. ترتیب ردیف‌ها، ترتیب نمایش است.', 'hanane-portfolio' ) );
		$this->open_form();
		echo '<div data-hpm-repeat="socials">';
		foreach ( (array) hpm_get_setting( 'socials', array() ) as $row ) {
			$this->social_row( $row );
		}
		$this->social_row( array( 'network' => 'instagram', 'label' => '', 'url' => '' ) );
		echo '</div>';
		echo '<p><button type="button" class="button" data-hpm-add="socials">' . esc_html__( 'افزودن شبکهٔ جدید', 'hanane-portfolio' ) . '</button></p>';
		$this->close_form();
	}

	/**
	 * One social row.
	 *
	 * @param array $row Social values.
	 */
	private function social_row( $row ) {
		$network = isset( $row['network'] ) ? $row['network'] : 'instagram';
		$label   = isset( $row['label'] ) ? $row['label'] : '';
		$url     = isset( $row['url'] ) ? $row['url'] : '';
		?>
		<div class="hpm-repeat-row">
			<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px">
				<p class="hpm-field">
					<label><?php esc_html_e( 'شبکه', 'hanane-portfolio' ); ?></label>
					<select name="<?php echo esc_attr( HPM_OPTION ); ?>[socials][network][]">
						<?php foreach ( hpm_network_options() as $key => $name ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $network, $key ); ?>><?php echo esc_html( $name ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<p class="hpm-field">
					<label><?php esc_html_e( 'برچسب (اختیاری)', 'hanane-portfolio' ); ?></label>
					<input type="text" class="widefat" name="<?php echo esc_attr( HPM_OPTION ); ?>[socials][label][]" value="<?php echo esc_attr( $label ); ?>">
				</p>
				<p class="hpm-field">
					<label><?php esc_html_e( 'آدرس', 'hanane-portfolio' ); ?></label>
					<input type="url" class="widefat" name="<?php echo esc_attr( HPM_OPTION ); ?>[socials][url][]" value="<?php echo esc_attr( $url ); ?>" placeholder="https://">
				</p>
			</div>
			<p style="margin:0">
				<button type="button" class="button-link hpm-repeat-up"><?php esc_html_e( 'بالا', 'hanane-portfolio' ); ?></button>
				<button type="button" class="button-link hpm-repeat-down"><?php esc_html_e( 'پایین', 'hanane-portfolio' ); ?></button>
				<button type="button" class="button-link hpm-repeat-remove" style="color:#b32d2e"><?php esc_html_e( 'حذف', 'hanane-portfolio' ); ?></button>
			</p>
		</div>
		<?php
	}

	/**
	 * SEO page.
	 */
	public function page_seo() {
		$this->head( __( 'سئو', 'hanane-portfolio' ) );
		if ( hpm_seo_plugin_active() ) {
			echo '<div class="notice notice-success inline"><p>' . esc_html__( 'یک افزونهٔ سئو فعال است؛ عنوان، توضیح، کنونیکال و داده‌های ساختاریافتهٔ این افزونه غیرفعال می‌شوند تا تکراری تولید نشود.', 'hanane-portfolio' ) . '</p></div>';
		}
		$this->open_form();
		echo '<div class="hpm-settings-grid">';
		$this->check_field( 'seo_enabled', __( 'فعال‌سازی متادیتا و داده‌های ساختاریافتهٔ افزونه', 'hanane-portfolio' ) );
		$this->text_field( 'seo_job_title', __( 'عنوان شغلی', 'hanane-portfolio' ) );
		$this->text_field( 'seo_locality', __( 'شهر (اختیاری)', 'hanane-portfolio' ) );
		$this->text_field( 'seo_region', __( 'منطقه', 'hanane-portfolio' ) );
		$this->textarea_field( 'seo_description', __( 'توضیح پیش‌فرض سایت', 'hanane-portfolio' ), '', 4 );
		echo '</div>';
		$this->close_form();
	}
}
