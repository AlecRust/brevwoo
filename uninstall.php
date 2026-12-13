<?php
/**
 * Runs when the plugin is uninstalled.
 *
 * @package BrevWoo
 * @link    https://github.com/AlecRust/brevwoo
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit();
}

// Delete main plugin options from the wp_options table.
delete_option( 'brevwoo_brevo_api_key' );
delete_option( 'brevwoo_default_lists' );
delete_option( 'brevwoo_order_status' );
delete_option( 'brevwoo_debug_logging' );

// Remove BrevWoo list assignments even if WooCommerce was uninstalled first.
delete_post_meta_by_key( '_brevwoo_product_lists' );
