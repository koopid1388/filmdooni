<?php
/**
 * Clean up plugin options. Content (projects, videos, orders) is kept.
 *
 * @package Hanane_Portfolio_Manager
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'hpm_settings' );
delete_option( 'hpm_setup_done' );
delete_option( 'hpm_flush_rewrite' );
