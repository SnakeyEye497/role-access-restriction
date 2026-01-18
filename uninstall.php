<?php
/**
 * Uninstall script for rtCamp Role-Based Access Restriction plugin.
 *
 * @package rtCamp_Role_Access_Restriction
 */

// Exit if uninstall not called from WordPress.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Clean up plugin data on uninstall.
 */
function rtcamp_rar_uninstall_cleanup() {
	global $wpdb;

	// Delete plugin options.
	delete_option( 'rtcamp_rar_settings' );

	// Delete post meta data.
	$wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE '_rtcamp_rar_%'" );

	// Clear any cached data.
	wp_cache_flush();
}

rtcamp_rar_uninstall_cleanup();
