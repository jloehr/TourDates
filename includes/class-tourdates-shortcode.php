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
			'past'   => 'no',
			'label'  => 'yes',
		);

		$atts = shortcode_atts( $defaults, $atts, 'tourdates' );

		return $this->render(
			array(
				'mode'   => $atts['mode'],
				'count'  => $atts['count'],
				'expand' => $atts['expand'],
				'past'   => $atts['past'],
				'label'  => $atts['label'],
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
		$mode = isset( $args['mode'] ) && 'list' === $args['mode'] ? 'list' : 'next';

		// Resolve the gig count. "all" or 0 means show every upcoming gig.
		$count_raw = isset( $args['count'] ) ? $args['count'] : TourDates_Settings::value( 'list_count' );
		$show_all  = ( is_string( $count_raw ) && 'all' === strtolower( trim( $count_raw ) ) ) || 0 === (int) $count_raw;
		$count     = $show_all ? -1 : max( 1, min( 50, absint( $count_raw ) ) );

		$expand    = isset( $args['expand'] ) ? filter_var( $args['expand'], FILTER_VALIDATE_BOOLEAN ) : true;
		$show_past = isset( $args['past'] ) ? filter_var( $args['past'], FILTER_VALIDATE_BOOLEAN ) : false;

		$show_next_gig_label = isset( $args['label'] ) ? filter_var( $args['label'], FILTER_VALIDATE_BOOLEAN ) : true;

		// Ensure frontend styles are present when the component renders.
		if ( ! is_admin() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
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
			// Only fetch what the featured gig and (optional) expander need.
			$limit    = $expand ? ( -1 === $count ? -1 : $count + 1 ) : 1;
			$upcoming = TourDates_Query::get_upcoming( $limit );
			if ( empty( $upcoming ) ) {
				$this->render_empty( $empty_message );
			} else {
				$gig = $upcoming[0];
				if ( $expand && count( $upcoming ) > 1 ) {
					$rest = ( -1 === $count ) ? array_slice( $upcoming, 1 ) : array_slice( $upcoming, 1, $count );
				} else {
					$rest = array();
				}
				include TOURDATES_DIR . 'templates/gig-single.php';
			}
		}

		// Optional past-gigs expander (applies to both modes).
		if ( $show_past ) {
			$months = (int) TourDates_Settings::value( 'past_months' );
			$since  = $months > 0
				? gmdate( 'Y-m-d', strtotime( '-' . $months . ' months', strtotime( TourDates_Query::today() ) ) )
				: '';

			// When there is no date lower bound, cap the query to avoid loading
			// an unbounded number of past gigs.
			$past_limit = ( '' === $since ) ? 100 : -1;

			$gigs = TourDates_Query::get_past( $past_limit, $since );
			if ( ! empty( $gigs ) ) {
				include TOURDATES_DIR . 'templates/gig-past-expander.php';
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
	 * Build the CSS class list for a ticket button, honoring the button-style setting.
	 *
	 * @param string $modifier Optional extra modifier class (e.g. the small variant).
	 * @return string
	 */
	public static function button_class( $modifier = '' ) {
		$classes = array( 'tourdates__button' );
		if ( '' !== $modifier ) {
			$classes[] = $modifier;
		}

		$style = TourDates_Settings::value( 'button_style' );
		$shape = ( is_string( $style ) && 0 === strpos( $style, 'square' ) ) ? 'square' : 'round';
		$fill  = ( is_string( $style ) && false !== strpos( $style, 'transparent' ) ) ? 'transparent' : 'filled';

		$classes[] = 'tourdates__button--' . $shape;
		$classes[] = 'tourdates__button--' . $fill;

		return implode( ' ', $classes );
	}

	/**
	 * Format a gig date using the site's date format.
	 *
	 * @param string $date Stored date (YYYY-MM-DD).
	 * @return string
	 */
	public static function format_date( $date ) {
		if ( empty( $date ) ) {
			return '';
		}
		return self::format_date_parts( $date, get_option( 'date_format', 'F j, Y' ) );
	}

	/**
	 * Format a stored gig date (YYYY-MM-DD) with an arbitrary format, in the
	 * site timezone. Shared by the formatted date line and the date badges.
	 *
	 * @param string $date   Stored date (YYYY-MM-DD).
	 * @param string $format PHP date format.
	 * @return string
	 */
	public static function format_date_parts( $date, $format ) {
		if ( empty( $date ) ) {
			return '';
		}
		$dt = DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $date . ' 00:00:00', wp_timezone() );
		if ( ! $dt ) {
			return '';
		}
		return wp_date( $format, $dt->getTimestamp() );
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
		$dt     = DateTimeImmutable::createFromFormat( '!H:i', $time, wp_timezone() );
		if ( ! $dt ) {
			return '';
		}
		return wp_date( $format, $dt->getTimestamp() );
	}
}
