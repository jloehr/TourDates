<?php
/**
 * Partial: upcoming gig list items.
 *
 * Expects $gigs (WP_Post[]) in scope. Outputs the <ul> of gig rows only,
 * so it can be reused by the list template and the "next gig" expander.
 *
 * @package TourDates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var WP_Post[] $gigs */
$td_current_year = null;
?>
<ul class="tourdates__items">
	<?php foreach ( $gigs as $gig ) : ?>
		<?php
		$td_id       = $gig->ID;
		$td_date     = get_post_meta( $td_id, TourDates_Query::META_DATE, true );
		$td_time     = get_post_meta( $td_id, TourDates_Query::META_TIME, true );
		$td_location = get_post_meta( $td_id, TourDates_Query::META_LOCATION, true );
		$td_ticket   = get_post_meta( $td_id, TourDates_Query::META_TICKET, true );
		$td_desc     = get_the_content( null, false, $gig );

		$td_year = $td_date ? TourDates_Shortcode::format_date_parts( $td_date, 'Y' ) : '';
		if ( $td_year && $td_year !== $td_current_year ) {
			$td_current_year = $td_year;
			echo '<li class="tourdates__year-header">' . esc_html( $td_year ) . '</li>';
		}
		?>
		<li class="tourdates__item">
			<article class="tourdates__gig">
				<div class="tourdates__main">
					<div class="tourdates__date-badge">
						<?php if ( $td_date ) : ?>
							<span class="tourdates__day"><?php echo esc_html( TourDates_Shortcode::format_date_parts( $td_date, 'd' ) ); ?></span>
							<span class="tourdates__month"><?php echo esc_html( TourDates_Shortcode::format_date_parts( $td_date, 'M' ) ); ?></span>
						<?php endif; ?>
					</div>
					<div class="tourdates__body">
						<h3 class="tourdates__title"><?php echo esc_html( get_the_title( $gig ) ); ?></h3>
						<p class="tourdates__meta">
							<?php if ( $td_location ) : ?>
								<span class="tourdates__meta-item tourdates__meta-location"><?php echo esc_html( $td_location ); ?></span>
							<?php endif; ?>
							<?php if ( $td_time ) : ?>
								<span class="tourdates__meta-item tourdates__meta-time"><?php echo esc_html( TourDates_Shortcode::format_time( $td_time ) ); ?></span>
							<?php endif; ?>
						</p>
					</div>
					<?php if ( empty( $td_hide_tickets ) && $td_ticket ) : ?>
						<?php $td_tickets_label = TourDates_Settings::value( 'tickets_label_list' ); ?>
						<div class="tourdates__action">
						<a class="<?php echo esc_attr( TourDates_Shortcode::button_class( 'tourdates__button--small' ) ); ?>" href="<?php echo esc_url( $td_ticket ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo esc_html( $td_tickets_label ); ?>
							</a>
						</div>
					<?php endif; ?>
				</div>
				<?php if ( $td_desc ) : ?>
					<div class="tourdates__desc"><?php echo wp_kses_post( wpautop( $td_desc ) ); ?></div>
				<?php endif; ?>
			</article>
		</li>
	<?php endforeach; ?>
</ul>
