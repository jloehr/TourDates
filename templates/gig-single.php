<?php
/**
 * Template: single (next) gig.
 *
 * Expects $gig (WP_Post) in scope.
 *
 * @package TourDates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var WP_Post $gig */
$td_id       = $gig->ID;
$td_date     = get_post_meta( $td_id, TourDates_Query::META_DATE, true );
$td_time     = get_post_meta( $td_id, TourDates_Query::META_TIME, true );
$td_location = get_post_meta( $td_id, TourDates_Query::META_LOCATION, true );
$td_ticket   = get_post_meta( $td_id, TourDates_Query::META_TICKET, true );
$td_desc     = get_the_content( null, false, $gig );

// Visibility of the "Next Gig" label is controlled by the caller (block/shortcode); default on.
$show_next_gig_label = isset( $show_next_gig_label ) ? (bool) $show_next_gig_label : true;
?>
<div class="tourdates tourdates--next">
	<article class="tourdates__gig tourdates__gig--featured">
		<div class="tourdates__date-badge">
			<?php if ( $td_date ) : ?>
				<span class="tourdates__day"><?php echo esc_html( TourDates_Shortcode::format_date_parts( $td_date, 'd' ) ); ?></span>
				<span class="tourdates__month"><?php echo esc_html( TourDates_Shortcode::format_date_parts( $td_date, 'M' ) ); ?></span>
				<span class="tourdates__year"><?php echo esc_html( TourDates_Shortcode::format_date_parts( $td_date, 'Y' ) ); ?></span>
			<?php endif; ?>
		</div>
		<div class="tourdates__body">
			<?php if ( $show_next_gig_label ) : ?>
				<span class="tourdates__label"><?php echo esc_html( TourDates_Settings::value( 'next_gig_label' ) ); ?></span>
			<?php endif; ?>
			<h3 class="tourdates__title"><?php echo esc_html( get_the_title( $gig ) ); ?></h3>
			<p class="tourdates__meta">
				<?php if ( $td_date ) : ?>
					<span class="tourdates__meta-item tourdates__meta-date"><?php echo esc_html( TourDates_Shortcode::format_date( $td_date ) ); ?></span>
				<?php endif; ?>
				<?php if ( $td_time ) : ?>
					<span class="tourdates__meta-item tourdates__meta-time"><?php echo esc_html( TourDates_Shortcode::format_time( $td_time ) ); ?></span>
				<?php endif; ?>
				<?php if ( $td_location ) : ?>
					<span class="tourdates__meta-item tourdates__meta-location"><?php echo esc_html( $td_location ); ?></span>
				<?php endif; ?>
			</p>
			<?php if ( $td_desc ) : ?>
				<div class="tourdates__desc"><?php echo wp_kses_post( wpautop( $td_desc ) ); ?></div>
			<?php endif; ?>
		</div>
		<?php if ( $td_ticket ) : ?>
			<div class="tourdates__action">
				<a class="tourdates__button" href="<?php echo esc_url( $td_ticket ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo esc_html( TourDates_Settings::value( 'tickets_label' ) ); ?>
				</a>
			</div>
		<?php endif; ?>
	</article>

	<?php
	/** @var WP_Post[] $rest Remaining upcoming gigs for the expander (may be empty). */
	$rest = isset( $rest ) ? $rest : array();
	?>
	<?php if ( ! empty( $rest ) ) : ?>
		<details class="tourdates__expander">
			<summary class="tourdates__expander-summary">
				<span class="tourdates__expander-more"><?php echo esc_html( TourDates_Settings::value( 'expander_show_label' ) ); ?></span>
				<span class="tourdates__expander-less"><?php echo esc_html( TourDates_Settings::value( 'expander_hide_label' ) ); ?></span>
			</summary>
			<div class="tourdates tourdates--list tourdates__expander-list">
				<?php
				$gigs = $rest;
				include TOURDATES_DIR . 'templates/gig-list-items.php';
				?>
			</div>
		</details>
	<?php endif; ?>
</div>
