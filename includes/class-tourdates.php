<?php
/**
 * Main plugin loader.
 *
 * @package TourDates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TourDates
 *
 * Bootstraps and wires together all plugin components.
 */
final class TourDates {

	/**
	 * Singleton instance.
	 *
	 * @var TourDates|null
	 */
	private static $instance = null;

	/**
	 * Custom post type component.
	 *
	 * @var TourDates_CPT
	 */
	private $cpt;

	/**
	 * Admin webform component.
	 *
	 * @var TourDates_Admin
	 */
	private $admin;

	/**
	 * Settings component.
	 *
	 * @var TourDates_Settings
	 */
	private $settings;

	/**
	 * Shortcode component.
	 *
	 * @var TourDates_Shortcode
	 */
	private $shortcode;

	/**
	 * Block component.
	 *
	 * @var TourDates_Block
	 */
	private $block;

	/**
	 * Assets component.
	 *
	 * @var TourDates_Assets
	 */
	private $assets;

	/**
	 * Retrieve the singleton instance.
	 *
	 * @return TourDates
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor. Loads dependencies and initializes components.
	 */
	private function __construct() {
		$this->includes();
		$this->init_components();
		$this->hooks();
	}

	/**
	 * Load class files.
	 */
	private function includes() {
		require_once TOURDATES_DIR . 'includes/class-tourdates-query.php';
		require_once TOURDATES_DIR . 'includes/class-tourdates-cpt.php';
		require_once TOURDATES_DIR . 'includes/class-tourdates-admin.php';
		require_once TOURDATES_DIR . 'includes/class-tourdates-settings.php';
		require_once TOURDATES_DIR . 'includes/class-tourdates-shortcode.php';
		require_once TOURDATES_DIR . 'includes/class-tourdates-block.php';
		require_once TOURDATES_DIR . 'includes/class-tourdates-assets.php';
	}

	/**
	 * Instantiate components.
	 */
	private function init_components() {
		$this->cpt       = new TourDates_CPT();
		$this->admin     = new TourDates_Admin();
		$this->settings  = new TourDates_Settings();
		$this->shortcode = new TourDates_Shortcode();
		$this->block     = new TourDates_Block();
		$this->assets    = new TourDates_Assets();
	}

	/**
	 * Register global hooks.
	 */
	private function hooks() {
		add_action( 'init', array( $this, 'load_textdomain' ) );
	}

	/**
	 * Load the plugin translations.
	 */
	public function load_textdomain() {
		load_plugin_textdomain( 'tourdates', false, dirname( plugin_basename( TOURDATES_FILE ) ) . '/languages' );
	}

	/**
	 * CPT component accessor.
	 *
	 * @return TourDates_CPT
	 */
	public function cpt() {
		return $this->cpt;
	}

	/**
	 * Settings component accessor.
	 *
	 * @return TourDates_Settings
	 */
	public function settings() {
		return $this->settings;
	}

	/**
	 * Shortcode component accessor.
	 *
	 * @return TourDates_Shortcode
	 */
	public function shortcode() {
		return $this->shortcode;
	}
}
