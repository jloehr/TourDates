<?php
/**
 * Uninstall handler for TourDates.
 *
 * Removes plugin options. Gig posts and their meta are intentionally preserved
 * so no tour history is lost on uninstall.
 *
 * @package TourDates
 */

// Exit if not called by WordPress during uninstall.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove the plugin option. Gig posts and their meta are intentionally kept.
 */
if ( is_multisite() ) {
	$site_ids = get_sites( array( 'fields' => 'ids' ) );
	foreach ( $site_ids as $site_id ) {
		switch_to_blog( $site_id );
		delete_option( 'tourdates_settings' );
		restore_current_blog();
	}
} else {
	delete_option( 'tourdates_settings' );
}
