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

delete_option( 'tourdates_settings' );
