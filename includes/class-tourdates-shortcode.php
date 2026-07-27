<?php
/**
 * Shortcode rendering.
 *
 * @package TourDates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TourDates_Shortcode
 *
 * Registers and renders the [tourdates] shortcode. Also acts as the shared
 * renderer for the Gutenberg block.
 */
class TourDates_Shortcode {

	/**
	 * Constructor. Registers the shortcode.
	 */
	public function __construct() {
		add_shortcode( 'tourdates', array( $this, 'render_shortcode' ) );
	}

	/**
	 * Shortcode callback.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function render_shortcode( $atts ) {
		$defaults = array(
			'mode'   => TourDates_Settings::value( 'default_mode' ),
			'count'  => TourDates_Settings::value( 'list_count' ),
			'expand' => 'yes',
		);

		$atts = shortcode_atts( $defaults, $atts, 'tourdates' );

		return $this->render(
			array(
				'mode'   => $atts['mode'],
				'count'  => $atts['count'],
				'expand' => $atts['expand'],
			)
		);
	}

	/**
	 * Render the component. Shared by shortcode and block.
	 *
	 * @param array $args {
	 *     Render arguments.
	 *
	 *     @type string $mode  Either 'next' or 'list'.
	 *     @type int    $count Number of gigs in list mode.
	 * }
	 * @return string HTML markup.
	 */
	public function render( $args = array() ) {
		$mode  = isset( $args['mode'] ) && 'list' === $args['mode'] ? 'list' : 'next';
		$count = isset( $args['count'] ) ? absint( $args['count'] ) : (int) TourDates_Settings::value( 'list_count' );
		$count = max( 1, min( 50, $count ) );

		$expand = isset( $args['expand'] ) ? filter_var( $args['expand'], FILTER_VALIDATE_BOOLEAN ) : true;

		// Ensure frontend styles are present when the component renders.
		if ( ! is_admin() ) {
			wp_enqueue_style( 'tourdates' );
		}

		$empty_message = TourDates_Settings::value( 'empty_message' );

		ob_start();

		if ( 'list' === $mode ) {
			$gigs = TourDates_Query::get_upcoming( $count );
			if ( empty( $gigs ) ) {
				$this->render_empty( $empty_message );
			} else {
				include TOURDATES_DIR . 'templates/gig-list.php';
			}
		} else {
			$upcoming = TourDates_Query::get_upcoming();
			if ( empty( $upcoming ) ) {
				$this->render_empty( $empty_message );
			} else {
				$gig  = $upcoming[0];
				$rest = ( $expand && count( $upcoming ) > 1 ) ? array_slice( $upcoming, 1, $count ) : array();
				include TOURDATES_DIR . 'templates/gig-single.php';
			}
		}

		return trim( ob_get_clean() );
	}

	/**
	 * Render the empty-state message.
	 *
	 * @param string $message Message text.
	 */
	private function render_empty( $message ) {
		printf(
			'<div class="tourdates tourdates--empty"><p class="tourdates__empty">%s</p></div>',
			esc_html( $message )
		);
	}

	/**
	 * Format a gig date using the configured date format.
	 *
	 * @param string $date Stored date (YYYY-MM-DD).
	 * @return string
	 */
	public static function format_date( $date ) {
		if ( empty( $date ) ) {
			return '';
		}
		$format = TourDates_Settings::value( 'date_format' );
		return date_i18n( $format, strtotime( $date ) );
	}

	/**
	 * Format a gig time for display.
	 *
	 * @param string $time Stored time (HH:MM).
	 * @return string
	 */
	public static function format_time( $time ) {
		if ( empty( $time ) ) {
			return '';
		}
		$format = get_option( 'time_format', 'g:i a' );
		return date_i18n( $format, strtotime( $time ) );
	}
}
