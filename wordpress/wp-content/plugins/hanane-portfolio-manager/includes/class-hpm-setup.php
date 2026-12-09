<?php
/**
 * One-click initial setup.
 *
 * @package Hanane_Portfolio_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Creates pages, menu, categories and permalinks once.
 */
class HPM_Setup {

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'menu' ), 20 );
		add_action( 'admin_post_hpm_setup', array( $this, 'run' ) );
		add_action( 'admin_notices', array( $this, 'notice' ) );
	}

	/**
	 * Submenu page.
	 */
	public function menu() {
		add_submenu_page( 'hpm-settings', __( 'راه‌اندازی اولیه', 'hanane-portfolio' ), __( 'راه‌اندازی اولیه', 'hanane-portfolio' ), 'manage_options', 'hpm-setup', array( $this, 'page' ) );
	}

	/**
	 * Setup screen.
	 */
	public function page() {
		$done = get_option( 'hpm_setup_done' );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'راه‌اندازی اولیه', 'hanane-portfolio' ); ?></h1>
			<p><?php esc_html_e( 'این مرحله ساختار لازم سایت را می‌سازد. اجرای دوبارهٔ آن چیزی را پاک نمی‌کند و فقط موارد ناقص را می‌سازد.', 'hanane-portfolio' ); ?></p>
			<ul class="hpm-setup-list">
				<li><?php esc_html_e( 'ساخت برگهٔ خانه و تنظیم آن به‌عنوان صفحهٔ نخست', 'hanane-portfolio' ); ?></li>
				<li><?php esc_html_e( 'ساخت منوی اصلی و اتصال آن به جایگاه منوی قالب', 'hanane-portfolio' ); ?></li>
				<li><?php esc_html_e( 'ساخت دسته‌بندی‌های پیشنهادی نمونه‌کار', 'hanane-portfolio' ); ?></li>
				<li><?php esc_html_e( 'تنظیم ساختار پیوندهای یکتا', 'hanane-portfolio' ); ?></li>
			</ul>
			<?php if ( $done ) : ?>
				<p class="hpm-badge"><?php esc_html_e( 'راه‌اندازی قبلاً انجام شده است.', 'hanane-portfolio' ); ?></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="hpm_setup">
				<?php wp_nonce_field( 'hpm_setup' ); ?>
				<?php submit_button( __( 'اجرای راه‌اندازی', 'hanane-portfolio' ), 'primary', 'submit', false ); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * Execute.
	 */
	public function run() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'دسترسی مجاز نیست.', 'hanane-portfolio' ) );
		}
		check_admin_referer( 'hpm_setup' );

		$home_id = $this->make_page( 'خانه', 'home' );
		if ( $home_id ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home_id );
		}

		$this->menu_links();
		$this->categories();

		if ( ! get_option( 'permalink_structure' ) ) {
			update_option( 'permalink_structure', '/%postname%/' );
		}
		flush_rewrite_rules();
		update_option( 'hpm_setup_done', 1 );
		wp_safe_redirect( admin_url( 'admin.php?page=hpm-setup&created=1' ) );
		exit;
	}

	/**
	 * Create a page if it does not exist.
	 *
	 * @param string $title Title.
	 * @param string $slug  Slug.
	 * @return int
	 */
	private function make_page( $title, $slug ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			return (int) $existing->ID;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => '',
			)
		);
		return is_wp_error( $id ) ? 0 : (int) $id;
	}

	/**
	 * Build the primary menu.
	 */
	private function menu_links() {
		$name     = 'منوی اصلی';
		$location = 'primary';
		$menu     = wp_get_nav_menu_object( $name );

		if ( ! $menu ) {
			$menu_id = wp_create_nav_menu( $name );
			if ( is_wp_error( $menu_id ) ) {
				return;
			}
		} else {
			$menu_id = (int) $menu->term_id;
		}

		$items = array(
			array( 'title' => hpm_get_setting( 'nav_portfolio', 'نمونه‌کارها' ), 'url' => get_post_type_archive_link( 'hpm_project' ) ),
			array( 'title' => hpm_get_setting( 'nav_services', 'خدمات' ), 'url' => home_url( '/#services' ) ),
			array( 'title' => hpm_get_setting( 'nav_videos', 'ویدیوها' ), 'url' => get_post_type_archive_link( 'hpm_video' ) ),
			array( 'title' => hpm_get_setting( 'nav_about', 'درباره' ), 'url' => home_url( '/#about' ) ),
			array( 'title' => hpm_get_setting( 'nav_contact', 'تماس' ), 'url' => home_url( '/#contact' ) ),
		);

		$existing = wp_get_nav_menu_items( $menu_id );
		$urls     = array();
		foreach ( (array) $existing as $item ) {
			$urls[] = $item->url;
		}

		foreach ( $items as $item ) {
			if ( ! $item['url'] || in_array( $item['url'], $urls, true ) ) {
				continue;
			}
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => $item['title'],
					'menu-item-url'    => $item['url'],
					'menu-item-status' => 'publish',
				)
			);
		}

		$locations            = (array) get_theme_mod( 'nav_menu_locations' );
		$locations[ $location ] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	/**
	 * Suggested project categories.
	 */
	private function categories() {
		$names = array(
			'طراحی پست و استوری',
			'کاور ریلز اینستاگرام',
			'بنر و بیلبورد تبلیغاتی',
			'کاتالوگ و سربرگ اداری',
			'کارت ویزیت NFC',
			'تدوین ویدیوی تبلیغاتی',
			'هویت بصری و گرافیک',
		);
		foreach ( $names as $name ) {
			if ( ! term_exists( $name, 'hpm_category' ) ) {
				wp_insert_term( $name, 'hpm_category' );
			}
		}
	}

	/**
	 * Success notice.
	 */
	public function notice() {
		if ( ! isset( $_GET['hpm_setup'] ) ) {
			return;
		}
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'راه‌اندازی اولیه انجام شد. حالا نمونه‌کارها و تصاویر را اضافه کنید.', 'hanane-portfolio' ) . '</p></div>';
	}
}
