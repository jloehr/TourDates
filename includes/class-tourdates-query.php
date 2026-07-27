<?php
/**
 * Query helpers for retrieving gigs.
 *
 * @package TourDates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TourDates_Query
 *
 * Single source of truth for upcoming/past/next gig queries.
 */
class TourDates_Query {

	/**
	 * Meta key storing the gig date (YYYY-MM-DD).
	 */
	const META_DATE = '_td_date';

	/**
	 * Meta key storing the gig time (HH:MM).
	 */
	const META_TIME = '_td_time';

	/**
	 * Meta key storing the gig location.
	 */
	const META_LOCATION = '_td_location';

	/**
	 * Meta key storing the ticket URL.
	 */
	const META_TICKET = '_td_ticket_url';

	/**
	 * Today's date in the site's timezone, formatted as YYYY-MM-DD.
	 *
	 * @return string
	 */
	public static function today() {
		return current_time( 'Y-m-d' );
	}

	/**
	 * Base query arguments shared by all gig queries.
	 *
	 * @return array
	 */
	private static function base_args() {
		return array(
			'post_type'      => TOURDATES_POST_TYPE,
			'post_status'    => 'publish',
			'meta_key'       => self::META_DATE, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'orderby'        => 'meta_value',
			'meta_type'      => 'DATE',
			'no_found_rows'  => true,
		);
	}

	/**
	 * Retrieve upcoming gigs (date today or later), soonest first.
	 *
	 * @param int $limit Maximum number of gigs. Use -1 for all.
	 * @return WP_Post[]
	 */
	public static function get_upcoming( $limit = -1 ) {
		$args = self::base_args();

		$args['order']           = 'ASC';
		$args['posts_per_page']  = (int) $limit;
		$args['meta_query']      = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			array(
				'key'     => self::META_DATE,
				'value'   => self::today(),
				'compare' => '>=',
				'type'    => 'DATE',
			),
		);

		return get_posts( $args );
	}

	/**
	 * Retrieve past gigs (date before today), most recent first.
	 *
	 * @param int    $limit Maximum number of gigs. Use -1 for all.
	 * @param string $since Optional lower-bound date (YYYY-MM-DD); gigs older
	 *                      than this are excluded. Empty string means no bound.
	 * @return WP_Post[]
	 */
	public static function get_past( $limit = -1, $since = '' ) {
		$args = self::base_args();

		$args['order']          = 'DESC';
		$args['posts_per_page'] = (int) $limit;

		$meta_query = array(
			array(
				'key'     => self::META_DATE,
				'value'   => self::today(),
				'compare' => '<',
				'type'    => 'DATE',
			),
		);

		if ( ! empty( $since ) ) {
			$meta_query['relation'] = 'AND';
			$meta_query[]           = array(
				'key'     => self::META_DATE,
				'value'   => $since,
				'compare' => '>=',
				'type'    => 'DATE',
			);
		}

		$args['meta_query'] = $meta_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query

		return get_posts( $args );
	}

	/**
	 * Retrieve the single next upcoming gig.
	 *
	 * @return WP_Post|null
	 */
	public static function get_next() {
		$gigs = self::get_upcoming( 1 );
		return ! empty( $gigs ) ? $gigs[0] : null;
	}

	/**
	 * Whether a gig is in the past.
	 *
	 * @param int $post_id Gig post ID.
	 * @return bool
	 */
	public static function is_past( $post_id ) {
		$date = get_post_meta( $post_id, self::META_DATE, true );
		if ( empty( $date ) ) {
			return false;
		}
		return $date < self::today();
	}
}
