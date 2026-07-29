<?php
/**
 * Plugin Name:       TourDates
 * Plugin URI:        https://example.com/tourdates
 * Description:        Add, display, and manage your band's tour dates. Show the next gig or a list of upcoming gigs via a shortcode or Gutenberg block. Past gigs move to an admin history automatically.
 * Version:           1.0.1
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Julian Löhr
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       tourdates
 * Domain Path:       /languages
 *
 * @package TourDates
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TOURDATES_VERSION', '1.0.1' );
define( 'TOURDATES_FILE', __FILE__ );
define( 'TOURDATES_DIR', plugin_dir_path( __FILE__ ) );
define( 'TOURDATES_URL', plugin_dir_url( __FILE__ ) );
define( 'TOURDATES_POST_TYPE', 'td_gig' );

// Autoload plugin classes.
require_once TOURDATES_DIR . 'includes/class-tourdates.php';

/**
 * Returns the main plugin instance.
 *
 * @return TourDates
 */
function tourdates() {
	return TourDates::instance();
}

// Boot the plugin.
tourdates();

/**
 * Activation: register the CPT then flush rewrite rules.
 */
function tourdates_activate() {
	tourdates()->cpt()->register_post_type();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'tourdates_activate' );

/**
 * Deactivation: flush rewrite rules.
 */
function tourdates_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'tourdates_deactivate' );
