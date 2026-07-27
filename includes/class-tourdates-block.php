<?php
/**
 * Gutenberg block registration.
 *
 * @package TourDates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TourDates_Block
 *
 * Registers the server-rendered "Tour Dates" block.
 */
class TourDates_Block {

	/**
	 * Constructor. Registers hooks.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_block' ) );
	}

	/**
	 * Register the block from its metadata.
	 */
	public function register_block() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}

		register_block_type(
			TOURDATES_DIR . 'blocks/tourdates',
			array(
				'render_callback' => array( $this, 'render_block' ),
			)
		);
	}

	/**
	 * Server-side render callback. Delegates to the shortcode renderer.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public function render_block( $attributes ) {
		$mode  = isset( $attributes['mode'] ) && 'list' === $attributes['mode'] ? 'list' : 'next';
		$count = isset( $attributes['count'] ) ? absint( $attributes['count'] ) : (int) TourDates_Settings::value( 'list_count' );

		$expand    = ! isset( $attributes['expand'] ) || (bool) $attributes['expand'];
		$show_all  = ! empty( $attributes['showAll'] );
		$show_past = ! empty( $attributes['showPast'] );
		$show_label = ! isset( $attributes['showNextGigLabel'] ) || (bool) $attributes['showNextGigLabel'];

		$html = tourdates()->shortcode()->render(
			array(
				'mode'   => $mode,
				'count'  => $show_all ? 'all' : $count,
				'expand' => $expand ? 'yes' : 'no',
				'past'   => $show_past ? 'yes' : 'no',
				'label'  => $show_label ? 'yes' : 'no',
			)
		);

		$wrapper_attributes = function_exists( 'get_block_wrapper_attributes' )
			? get_block_wrapper_attributes()
			: '';

		if ( $wrapper_attributes ) {
			return sprintf( '<div %1$s>%2$s</div>', $wrapper_attributes, $html );
		}

		return $html;
	}
}
