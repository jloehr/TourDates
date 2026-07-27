<?php
/**
 * Template: list of upcoming gigs.
 *
 * Expects $gigs (WP_Post[]) in scope.
 *
 * @package TourDates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var WP_Post[] $gigs */
?>
<div class="tourdates tourdates--list">
	<?php include TOURDATES_DIR . 'templates/gig-list-items.php'; ?>
</div>
