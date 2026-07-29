<?php
/**
 * Partial: a <details> expander wrapping a gig list.
 *
 * Expects in scope: $gigs (WP_Post[]), $more_label, $less_label.
 * Optional: $details_class (extra class on <details>), $td_hide_tickets (bool).
 *
 * @package TourDates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<details class="tourdates__expander<?php echo isset( $details_class ) ? ' ' . esc_attr( $details_class ) : ''; ?>">
	<summary class="tourdates__expander-summary">
		<span class="tourdates__expander-more"><?php echo esc_html( $more_label ); ?></span>
		<span class="tourdates__expander-less"><?php echo esc_html( $less_label ); ?></span>
	</summary>
	<div class="tourdates tourdates--list tourdates__expander-list">
		<?php include TOURDATES_DIR . 'templates/gig-list-items.php'; ?>
	</div>
</details>
