<?php
/**
 * Frontend and admin asset registration.
 *
 * @package TourDates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TourDates_Assets
 *
 * Registers styles/scripts and injects the accent color as a CSS variable.
 */
class TourDates_Assets {

	/**
	 * Constructor. Registers hooks.
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register_frontend' ) );
		add_action( 'enqueue_block_assets', array( $this, 'register_frontend' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_assets' ) );
	}

	/**
	 * Register (but do not force-enqueue) the frontend stylesheet.
	 * It is enqueued on demand when the component renders.
	 */
	public function register_frontend() {
		if ( wp_style_is( 'tourdates', 'registered' ) ) {
			return;
		}

		wp_register_style(
			'tourdates',
			TOURDATES_URL . 'assets/css/tourdates.css',
			array(),
			TOURDATES_VERSION
		);

		$accent = TourDates_Settings::value( 'accent_color' );
		$inline = sprintf( '.tourdates{--td-accent:%s;}', esc_attr( $accent ) );
		wp_add_inline_style( 'tourdates', $inline );

		// Ensure styles load in the block editor preview.
		if ( is_admin() ) {
			wp_enqueue_style( 'tourdates' );
		}
	}

	/**
	 * Enqueue admin styles/scripts on Tour Dates screens.
	 *
	 * @param string $hook Current admin page hook suffix.
	 */
	public function admin_assets( $hook ) {
		// Only load on the plugin's own admin pages.
		if ( false === strpos( (string) $hook, 'tourdates' ) ) {
			return;
		}

		wp_enqueue_style(
			'tourdates-admin',
			TOURDATES_URL . 'assets/css/admin.css',
			array(),
			TOURDATES_VERSION
		);

		wp_enqueue_script(
			'tourdates-admin',
			TOURDATES_URL . 'assets/js/admin.js',
			array(),
			TOURDATES_VERSION,
			true
		);

		wp_localize_script(
			'tourdates-admin',
			'tourDatesAdmin',
			array(
				'confirmDelete' => __( 'Delete this gig? This cannot be undone.', 'tourdates' ),
			)
		);
	}
}
