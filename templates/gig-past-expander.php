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
	<details class="tourdates__expander tourdates__expander--past">
		<summary class="tourdates__expander-summary">
			<span class="tourdates__expander-more"><?php echo esc_html( TourDates_Settings::value( 'past_show_label' ) ); ?></span>
			<span class="tourdates__expander-less"><?php echo esc_html( TourDates_Settings::value( 'past_hide_label' ) ); ?></span>
		</summary>
		<div class="tourdates tourdates--list tourdates__expander-list">
			<?php
			// Past gigs never show a ticket button.
			$td_hide_tickets = true;
			include TOURDATES_DIR . 'templates/gig-list-items.php';
			?>
		</div>
	</details>
</div>
