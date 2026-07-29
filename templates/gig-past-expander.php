<?php
/**
 * Template: past gigs expander.
 *
 * Expects $gigs (WP_Post[]) of past gigs in scope.
 *
 * @package TourDates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var WP_Post[] $gigs */
?>
<div class="tourdates tourdates--past">
	<?php
	$td_hide_tickets = true; // Past gigs never show a ticket button.
	$details_class   = 'tourdates__expander--past';
	$more_label      = TourDates_Settings::value( 'past_show_label' );
	$less_label      = TourDates_Settings::value( 'past_hide_label' );
	include TOURDATES_DIR . 'templates/expander.php';
	?>
</div>
