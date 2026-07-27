<?php
/**
 * Custom admin webform for managing gigs.
 *
 * Provides a top-level "Tour Dates" menu with a single management screen:
 * a simple add/edit form plus Upcoming and Past gig lists with edit/delete
 * actions. Replaces the native post-editor UI.
 *
 * @package TourDates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TourDates_Admin
 */
class TourDates_Admin {

	/**
	 * Admin page slug.
	 */
	const PAGE = 'tourdates';

	/**
	 * Capability required to manage gigs.
	 */
	const CAP = 'edit_posts';

	/**
	 * Constructor. Registers hooks.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_post_tourdates_save', array( $this, 'handle_save' ) );
		add_action( 'admin_post_tourdates_delete', array( $this, 'handle_delete' ) );
	}

	/**
	 * Register the top-level Tour Dates menu and its "All Gigs" submenu.
	 */
	public function add_menu() {
		add_menu_page(
			__( 'Tour Dates', 'tourdates' ),
			__( 'Tour Dates', 'tourdates' ),
			self::CAP,
			self::PAGE,
			array( $this, 'render_page' ),
			'dashicons-calendar-alt',
			25
		);

		add_submenu_page(
			self::PAGE,
			__( 'Manage Gigs', 'tourdates' ),
			__( 'All Gigs', 'tourdates' ),
			self::CAP,
			self::PAGE,
			array( $this, 'render_page' )
		);
	}

	/**
	 * URL of the management page, optionally with extra query args.
	 *
	 * @param array $args Extra query args.
	 * @return string
	 */
	private function page_url( $args = array() ) {
		$url = admin_url( 'admin.php?page=' . self::PAGE );
		if ( ! empty( $args ) ) {
			$url = add_query_arg( $args, $url );
		}
		return $url;
	}

	/**
	 * Handle the add/edit form submission.
	 */
	public function handle_save() {
		check_admin_referer( 'tourdates_save_gig' );

		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html__( 'You are not allowed to manage gigs.', 'tourdates' ) );
		}

		$gig_id = isset( $_POST['gig_id'] ) ? absint( $_POST['gig_id'] ) : 0;

		$title = isset( $_POST['td_title'] ) ? sanitize_text_field( wp_unslash( $_POST['td_title'] ) ) : '';
		$date  = isset( $_POST['td_date'] ) ? $this->sanitize_date( wp_unslash( $_POST['td_date'] ) ) : '';

		// Required fields.
		if ( '' === $title || '' === $date ) {
			wp_safe_redirect( $this->page_url( array( 'td_msg' => 'error' ) + ( $gig_id ? array( 'action' => 'edit', 'gig' => $gig_id ) : array() ) ) );
			exit;
		}

		$time     = isset( $_POST['td_time'] ) ? $this->sanitize_time( wp_unslash( $_POST['td_time'] ) ) : '';
		$location = isset( $_POST['td_location'] ) ? sanitize_text_field( wp_unslash( $_POST['td_location'] ) ) : '';
		$ticket   = isset( $_POST['td_ticket_url'] ) ? esc_url_raw( wp_unslash( $_POST['td_ticket_url'] ) ) : '';
		$desc     = isset( $_POST['td_description'] ) ? wp_kses_post( wp_unslash( $_POST['td_description'] ) ) : '';

		$postarr = array(
			'post_type'    => TOURDATES_POST_TYPE,
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_content' => $desc,
		);

		if ( $gig_id ) {
			if ( ! current_user_can( 'edit_post', $gig_id ) || TOURDATES_POST_TYPE !== get_post_type( $gig_id ) ) {
				wp_die( esc_html__( 'You are not allowed to edit this gig.', 'tourdates' ) );
			}
			$postarr['ID'] = $gig_id;
			$result        = wp_update_post( $postarr, true );
			$msg           = 'updated';
		} else {
			$result = wp_insert_post( $postarr, true );
			$msg    = 'saved';
		}

		if ( is_wp_error( $result ) || ! $result ) {
			wp_safe_redirect( $this->page_url( array( 'td_msg' => 'error' ) ) );
			exit;
		}

		$post_id = $gig_id ? $gig_id : $result;

		$this->save_meta_field( $post_id, TourDates_Query::META_DATE, $date );
		$this->save_meta_field( $post_id, TourDates_Query::META_TIME, $time );
		$this->save_meta_field( $post_id, TourDates_Query::META_LOCATION, $location );
		$this->save_meta_field( $post_id, TourDates_Query::META_TICKET, $ticket );

		wp_safe_redirect( $this->page_url( array( 'td_msg' => $msg ) ) );
		exit;
	}

	/**
	 * Handle a delete request.
	 */
	public function handle_delete() {
		$gig_id = isset( $_POST['gig'] ) ? absint( $_POST['gig'] ) : 0;

		check_admin_referer( 'tourdates_delete_gig_' . $gig_id );

		if ( ! $gig_id || ! current_user_can( 'delete_post', $gig_id ) || TOURDATES_POST_TYPE !== get_post_type( $gig_id ) ) {
			wp_die( esc_html__( 'You are not allowed to delete this gig.', 'tourdates' ) );
		}

		wp_delete_post( $gig_id, true );

		wp_safe_redirect( $this->page_url( array( 'td_msg' => 'deleted' ) ) );
		exit;
	}

	/**
	 * Update or delete a meta value depending on whether it is empty.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $key     Meta key.
	 * @param string $value   Value.
	 */
	private function save_meta_field( $post_id, $key, $value ) {
		if ( '' !== $value && null !== $value ) {
			update_post_meta( $post_id, $key, $value );
		} else {
			delete_post_meta( $post_id, $key );
		}
	}

	/**
	 * Render the management page (form + lists).
	 */
	public function render_page() {
		if ( ! current_user_can( self::CAP ) ) {
			return;
		}

		$action  = isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$gig_id  = isset( $_GET['gig'] ) ? absint( $_GET['gig'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$editing = ( 'edit' === $action && $gig_id && TOURDATES_POST_TYPE === get_post_type( $gig_id ) );

		$gig = $editing ? get_post( $gig_id ) : null;

		$this->render_notice();
		?>
		<div class="wrap tourdates-admin">
			<h1 class="wp-heading-inline"><?php esc_html_e( 'Tour Dates', 'tourdates' ); ?></h1>
			<hr class="wp-header-end" />

			<div class="tourdates-admin__layout">
				<div class="tourdates-admin__form-col">
					<?php $this->render_form( $gig ); ?>
				</div>
				<div class="tourdates-admin__list-col">
					<?php
					$this->render_list(
						__( 'Upcoming Gigs', 'tourdates' ),
						TourDates_Query::get_upcoming(),
						'upcoming'
					);
					$this->render_list(
						__( 'Past Gigs', 'tourdates' ),
						TourDates_Query::get_past(),
						'past'
					);
					?>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render an admin notice based on the td_msg query flag.
	 */
	private function render_notice() {
		$msg = isset( $_GET['td_msg'] ) ? sanitize_key( wp_unslash( $_GET['td_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! $msg ) {
			return;
		}

		$messages = array(
			'saved'   => array( 'success', __( 'Gig added.', 'tourdates' ) ),
			'updated' => array( 'success', __( 'Gig updated.', 'tourdates' ) ),
			'deleted' => array( 'success', __( 'Gig deleted.', 'tourdates' ) ),
			'error'   => array( 'error', __( 'Please provide at least an event name and a date.', 'tourdates' ) ),
		);

		if ( ! isset( $messages[ $msg ] ) ) {
			return;
		}

		printf(
			'<div class="notice notice-%1$s is-dismissible"><p>%2$s</p></div>',
			esc_attr( $messages[ $msg ][0] ),
			esc_html( $messages[ $msg ][1] )
		);
	}

	/**
	 * Render the add/edit form.
	 *
	 * @param WP_Post|null $gig Gig being edited, or null for a new gig.
	 */
	private function render_form( $gig ) {
		$is_edit = ( $gig instanceof WP_Post );

		$title    = $is_edit ? $gig->post_title : '';
		$desc     = $is_edit ? $gig->post_content : '';
		$date     = $is_edit ? get_post_meta( $gig->ID, TourDates_Query::META_DATE, true ) : '';
		$time     = $is_edit ? get_post_meta( $gig->ID, TourDates_Query::META_TIME, true ) : '';
		$location = $is_edit ? get_post_meta( $gig->ID, TourDates_Query::META_LOCATION, true ) : '';
		$ticket   = $is_edit ? get_post_meta( $gig->ID, TourDates_Query::META_TICKET, true ) : '';
		?>
		<div class="tourdates-card">
			<h2><?php echo $is_edit ? esc_html__( 'Edit Gig', 'tourdates' ) : esc_html__( 'Add New Gig', 'tourdates' ); ?></h2>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="tourdates-form">
				<input type="hidden" name="action" value="tourdates_save" />
				<input type="hidden" name="gig_id" value="<?php echo esc_attr( $is_edit ? $gig->ID : 0 ); ?>" />
				<?php wp_nonce_field( 'tourdates_save_gig' ); ?>

				<p class="tourdates-form__field">
					<label for="td_title"><?php esc_html_e( 'Event name', 'tourdates' ); ?> <span class="td-required">*</span></label>
					<input type="text" id="td_title" name="td_title" class="widefat" required value="<?php echo esc_attr( $title ); ?>" placeholder="<?php esc_attr_e( 'e.g. Summer Fest', 'tourdates' ); ?>" />
				</p>

				<div class="tourdates-form__row">
					<p class="tourdates-form__field">
						<label for="td_date"><?php esc_html_e( 'Date', 'tourdates' ); ?> <span class="td-required">*</span></label>
						<input type="date" id="td_date" name="td_date" required value="<?php echo esc_attr( $date ); ?>" />
					</p>
					<p class="tourdates-form__field">
						<label for="td_time"><?php esc_html_e( 'Time', 'tourdates' ); ?> <span class="td-optional">(<?php esc_html_e( 'optional', 'tourdates' ); ?>)</span></label>
						<input type="time" id="td_time" name="td_time" value="<?php echo esc_attr( $time ); ?>" />
					</p>
				</div>

				<p class="tourdates-form__field">
					<label for="td_location"><?php esc_html_e( 'Location / Venue', 'tourdates' ); ?> <span class="td-optional">(<?php esc_html_e( 'optional', 'tourdates' ); ?>)</span></label>
					<input type="text" id="td_location" name="td_location" class="widefat" value="<?php echo esc_attr( $location ); ?>" placeholder="<?php esc_attr_e( 'e.g. The Roxy, Los Angeles', 'tourdates' ); ?>" />
				</p>

				<p class="tourdates-form__field">
					<label for="td_ticket_url"><?php esc_html_e( 'Ticket / Event URL', 'tourdates' ); ?> <span class="td-optional">(<?php esc_html_e( 'optional', 'tourdates' ); ?>)</span></label>
					<input type="url" id="td_ticket_url" name="td_ticket_url" class="widefat" value="<?php echo esc_attr( $ticket ); ?>" placeholder="https://" />
				</p>

				<p class="tourdates-form__field">
					<label for="td_description"><?php esc_html_e( 'Description', 'tourdates' ); ?> <span class="td-optional">(<?php esc_html_e( 'optional', 'tourdates' ); ?>)</span></label>
					<textarea id="td_description" name="td_description" class="widefat" rows="4"><?php echo esc_textarea( $desc ); ?></textarea>
				</p>

				<p class="tourdates-form__actions">
					<button type="submit" class="button button-primary">
						<?php echo $is_edit ? esc_html__( 'Update Gig', 'tourdates' ) : esc_html__( 'Add Gig', 'tourdates' ); ?>
					</button>
					<?php if ( $is_edit ) : ?>
						<a class="button button-secondary" href="<?php echo esc_url( $this->page_url() ); ?>"><?php esc_html_e( 'Cancel', 'tourdates' ); ?></a>
					<?php endif; ?>
				</p>
			</form>
		</div>
		<?php
	}

	/**
	 * Render a list of gigs with edit/delete actions.
	 *
	 * @param string    $heading List heading.
	 * @param WP_Post[] $gigs    Gigs to display.
	 * @param string    $context Either 'upcoming' or 'past'.
	 */
	private function render_list( $heading, $gigs, $context ) {
		?>
		<div class="tourdates-card">
			<h2><?php echo esc_html( $heading ); ?> <span class="tourdates-count">(<?php echo count( $gigs ); ?>)</span></h2>

			<?php if ( empty( $gigs ) ) : ?>
				<p class="tourdates-empty"><?php esc_html_e( 'No gigs yet.', 'tourdates' ); ?></p>
			<?php else : ?>
				<table class="widefat striped tourdates-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Date', 'tourdates' ); ?></th>
							<th><?php esc_html_e( 'Event', 'tourdates' ); ?></th>
							<th><?php esc_html_e( 'Location', 'tourdates' ); ?></th>
							<th class="tourdates-table__actions"><?php esc_html_e( 'Actions', 'tourdates' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $gigs as $gig ) : ?>
							<?php
							$g_date     = get_post_meta( $gig->ID, TourDates_Query::META_DATE, true );
							$g_time     = get_post_meta( $gig->ID, TourDates_Query::META_TIME, true );
							$g_location = get_post_meta( $gig->ID, TourDates_Query::META_LOCATION, true );

							$edit_url   = $this->page_url( array( 'action' => 'edit', 'gig' => $gig->ID ) );
							?>
							<tr>
								<td>
									<?php
									echo $g_date ? esc_html( TourDates_Shortcode::format_date( $g_date ) ) : '<span aria-hidden="true">&mdash;</span>';
									if ( $g_time ) {
										echo '<br /><span class="tourdates-time">' . esc_html( TourDates_Shortcode::format_time( $g_time ) ) . '</span>';
									}
									?>
								</td>
								<td><strong><?php echo esc_html( get_the_title( $gig ) ); ?></strong></td>
								<td><?php echo $g_location ? esc_html( $g_location ) : '<span aria-hidden="true">&mdash;</span>'; ?></td>
								<td class="tourdates-table__actions">
									<a class="button button-small" href="<?php echo esc_url( $edit_url ); ?>"><?php esc_html_e( 'Edit', 'tourdates' ); ?></a>
									<form class="tourdates-delete-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
										<input type="hidden" name="action" value="tourdates_delete" />
										<input type="hidden" name="gig" value="<?php echo esc_attr( $gig->ID ); ?>" />
										<?php wp_nonce_field( 'tourdates_delete_gig_' . $gig->ID ); ?>
										<button type="submit" class="button button-small button-link-delete tourdates-delete"><?php esc_html_e( 'Delete', 'tourdates' ); ?></button>
									</form>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Validate a date string as YYYY-MM-DD.
	 *
	 * @param string $value Raw value.
	 * @return string Sanitized date or empty string.
	 */
	private function sanitize_date( $value ) {
		$value = sanitize_text_field( $value );
		$dt    = DateTime::createFromFormat( 'Y-m-d', $value );
		if ( $dt && $dt->format( 'Y-m-d' ) === $value ) {
			return $value;
		}
		return '';
	}

	/**
	 * Validate a time string as HH:MM.
	 *
	 * @param string $value Raw value.
	 * @return string Sanitized time or empty string.
	 */
	private function sanitize_time( $value ) {
		$value = sanitize_text_field( $value );
		if ( preg_match( '/^([01]\d|2[0-3]):([0-5]\d)$/', $value ) ) {
			return $value;
		}
		return '';
	}
}
