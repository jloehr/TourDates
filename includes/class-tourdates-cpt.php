<?php
/**
 * Custom post type registration (storage only).
 *
 * The native WordPress editor UI for gigs is intentionally disabled — gigs are
 * managed through the custom "Tour Dates" admin webform (see TourDates_Admin).
 *
 * @package TourDates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TourDates_CPT
 *
 * Registers the gig custom post type used purely as a storage layer.
 */
class TourDates_CPT {

	/**
	 * Constructor. Registers hooks.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_post_type' ) );
	}

	/**
	 * Register the gig custom post type without the native admin UI.
	 */
	public function register_post_type() {
		$labels = array(
			'name'          => _x( 'Tour Dates', 'Post type general name', 'tourdates' ),
			'singular_name' => _x( 'Gig', 'Post type singular name', 'tourdates' ),
		);

		$args = array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'show_ui'             => false,
			'show_in_menu'        => false,
			'show_in_rest'        => false,
			'has_archive'         => false,
			'exclude_from_search' => true,
			'supports'            => array( 'title', 'editor' ),
			'capability_type'     => 'post',
		);

		register_post_type( TOURDATES_POST_TYPE, $args );
	}
}
