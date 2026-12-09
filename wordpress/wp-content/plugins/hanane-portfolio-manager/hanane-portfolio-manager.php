<?php
/**
 * Plugin Name:       Hanane Portfolio Manager
 * Plugin URI:        https://example.com/hanane-creative-studio
 * Description:       مدیریت نمونه‌کارها، ویدیوها، خدمات، شبکه‌های اجتماعی، سفارش‌ها و تنظیمات سایت حنانه پوربه‌زاد.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Hanane Creative Studio
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       hanane-portfolio
 * Domain Path:       /languages
 *
 * @package Hanane_Portfolio_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HPM_VERSION', '1.0.0' );
define( 'HPM_FILE', __FILE__ );
define( 'HPM_PATH', plugin_dir_path( __FILE__ ) );
define( 'HPM_URL', plugin_dir_url( __FILE__ ) );
define( 'HPM_OPTION', 'hpm_settings' );

require_once HPM_PATH . 'includes/helpers.php';
require_once HPM_PATH . 'includes/class-hpm-post-types.php';
require_once HPM_PATH . 'includes/class-hpm-meta.php';
require_once HPM_PATH . 'includes/class-hpm-settings.php';
require_once HPM_PATH . 'includes/class-hpm-orders.php';
require_once HPM_PATH . 'includes/class-hpm-rest.php';
require_once HPM_PATH . 'includes/class-hpm-seo.php';
require_once HPM_PATH . 'includes/class-hpm-setup.php';

/**
 * Main plugin bootstrap.
 */
final class HPM_Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var HPM_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get the singleton.
	 *
	 * @return HPM_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hook everything up.
	 */
	private function __construct() {
		add_action( 'init', array( $this, 'load_textdomain' ) );
		add_action( 'plugins_loaded', array( $this, 'boot' ) );
	}

	/**
	 * Load translations.
	 */
	public function load_textdomain() {
		load_plugin_textdomain( 'hanane-portfolio', false, dirname( plugin_basename( HPM_FILE ) ) . '/languages' );
	}

	/**
	 * Instantiate the modules.
	 */
	public function boot() {
		new HPM_Post_Types();
		new HPM_Meta();
		new HPM_Settings();
		new HPM_Orders();
		new HPM_REST();
		new HPM_SEO();
		new HPM_Setup();
	}
}

HPM_Plugin::instance();

/**
 * Activation: register post types once, then flush rewrite rules.
 */
function hpm_activate() {
	$types = new HPM_Post_Types();
	$types->register();
	flush_rewrite_rules();
	add_option( 'hpm_flush_rewrite', 1 );
}
register_activation_hook( __FILE__, 'hpm_activate' );

/**
 * Deactivation: only flush, never destroy content.
 */
function hpm_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'hpm_deactivate' );
