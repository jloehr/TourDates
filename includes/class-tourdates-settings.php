<?php
/**
 * Plugin settings page.
 *
 * @package TourDates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TourDates_Settings
 *
 * Registers a settings submenu under the Tour Dates post type and
 * exposes typed accessors for the stored options.
 */
class TourDates_Settings {

	/**
	 * Option name storing all settings.
	 */
	const OPTION = 'tourdates_settings';

	/**
	 * Settings group / page slug.
	 */
	const GROUP = 'tourdates_settings_group';

	/**
	 * Constructor. Registers hooks.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Default settings values.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'default_mode'        => 'next',
			'list_count'          => 5,
			'past_months'         => 12,
			'empty_message'       => __( 'No upcoming gigs right now. Check back soon!', 'tourdates' ),
			'accent_color'        => '#e63946',
			'button_style'        => 'round_filled',
			'next_gig_label'      => __( 'Next Gig', 'tourdates' ),
			'tickets_label'       => __( 'Get Tickets', 'tourdates' ),
			'tickets_label_list'  => __( 'Tickets', 'tourdates' ),
			'expander_show_label' => __( 'Show all upcoming dates', 'tourdates' ),
			'expander_hide_label' => __( 'Hide upcoming dates', 'tourdates' ),
			'past_show_label'     => __( 'Show past gigs', 'tourdates' ),
			'past_hide_label'     => __( 'Hide past gigs', 'tourdates' ),
		);
	}

	/**
	 * Retrieve merged settings.
	 *
	 * @return array
	 */
	public static function get() {
		$saved = get_option( self::OPTION, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return wp_parse_args( $saved, self::defaults() );
	}

	/**
	 * Retrieve a single setting value.
	 *
	 * @param string $key Setting key.
	 * @return mixed
	 */
	public static function value( $key ) {
		$settings = self::get();
		return isset( $settings[ $key ] ) ? $settings[ $key ] : null;
	}

	/**
	 * Register the settings submenu page.
	 */
	public function add_menu() {
		add_submenu_page(
			'tourdates',
			__( 'Tour Dates Settings', 'tourdates' ),
			__( 'Settings', 'tourdates' ),
			'manage_options',
			'tourdates-settings',
			array( $this, 'render_page' )
		);
	}

	/**
	 * Register settings, section and fields.
	 */
	public function register_settings() {
		register_setting(
			self::GROUP,
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);

		add_settings_section(
			'tourdates_main',
			__( 'Display Settings', 'tourdates' ),
			'__return_false',
			'tourdates-settings'
		);

		add_settings_field(
			'default_mode',
			__( 'Default display mode', 'tourdates' ),
			array( $this, 'field_default_mode' ),
			'tourdates-settings',
			'tourdates_main'
		);

		add_settings_field(
			'list_count',
			__( 'Number of gigs in list mode', 'tourdates' ),
			array( $this, 'field_list_count' ),
			'tourdates-settings',
			'tourdates_main'
		);

		add_settings_field(
			'past_months',
			__( 'Past gigs range (months)', 'tourdates' ),
			array( $this, 'field_past_months' ),
			'tourdates-settings',
			'tourdates_main'
		);

		add_settings_field(
			'accent_color',
			__( 'Accent color', 'tourdates' ),
			array( $this, 'field_accent_color' ),
			'tourdates-settings',
			'tourdates_main'
		);

		add_settings_field(
			'button_style',
			__( 'Ticket button style', 'tourdates' ),
			array( $this, 'field_button_style' ),
			'tourdates-settings',
			'tourdates_main'
		);

		// Labels & Text section — customizable/translatable frontend strings.
		add_settings_section(
			'tourdates_labels',
			__( 'Labels & Text', 'tourdates' ),
			array( $this, 'labels_section_intro' ),
			'tourdates-settings'
		);

		add_settings_field(
			'next_gig_label',
			__( '“Next Gig” label', 'tourdates' ),
			array( $this, 'field_next_gig_label' ),
			'tourdates-settings',
			'tourdates_labels'
		);

		add_settings_field(
			'tickets_label',
			__( 'Ticket button (next gig)', 'tourdates' ),
			array( $this, 'field_tickets_label' ),
			'tourdates-settings',
			'tourdates_labels'
		);

		add_settings_field(
			'tickets_label_list',
			__( 'Ticket button (list)', 'tourdates' ),
			array( $this, 'field_tickets_label_list' ),
			'tourdates-settings',
			'tourdates_labels'
		);

		add_settings_field(
			'empty_message',
			__( 'No-gigs message', 'tourdates' ),
			array( $this, 'field_empty_message' ),
			'tourdates-settings',
			'tourdates_labels'
		);

		add_settings_field(
			'expander_show_label',
			__( 'Expander “show” label', 'tourdates' ),
			array( $this, 'field_expander_show_label' ),
			'tourdates-settings',
			'tourdates_labels'
		);

		add_settings_field(
			'expander_hide_label',
			__( 'Expander “hide” label', 'tourdates' ),
			array( $this, 'field_expander_hide_label' ),
			'tourdates-settings',
			'tourdates_labels'
		);

		add_settings_field(
			'past_show_label',
			__( 'Past “show” label', 'tourdates' ),
			array( $this, 'field_past_show_label' ),
			'tourdates-settings',
			'tourdates_labels'
		);

		add_settings_field(
			'past_hide_label',
			__( 'Past “hide” label', 'tourdates' ),
			array( $this, 'field_past_hide_label' ),
			'tourdates-settings',
			'tourdates_labels'
		);
	}

	/**
	 * Intro text for the Labels & Text section.
	 */
	public function labels_section_intro() {
		echo '<p>' . esc_html__( 'Customize or translate the text shown on the frontend component.', 'tourdates' ) . '</p>';
	}

	/**
	 * Sanitize submitted settings.
	 *
	 * @param array $input Raw input.
	 * @return array
	 */
	public function sanitize( $input ) {
		$defaults = self::defaults();
		$output   = array();

		$mode                   = isset( $input['default_mode'] ) ? sanitize_key( $input['default_mode'] ) : 'next';
		$output['default_mode'] = in_array( $mode, array( 'next', 'list' ), true ) ? $mode : 'next';

		$count                = isset( $input['list_count'] ) ? absint( $input['list_count'] ) : $defaults['list_count'];
		$output['list_count'] = max( 1, min( 50, $count ) );

		$months                = isset( $input['past_months'] ) ? absint( $input['past_months'] ) : $defaults['past_months'];
		$output['past_months'] = min( 600, $months );

		$output['empty_message'] = isset( $input['empty_message'] )
			? sanitize_text_field( $input['empty_message'] )
			: $defaults['empty_message'];

		$color = isset( $input['accent_color'] ) ? sanitize_hex_color( $input['accent_color'] ) : '';
		$output['accent_color'] = $color ? $color : $defaults['accent_color'];

		$style                  = isset( $input['button_style'] ) ? sanitize_key( $input['button_style'] ) : 'round_filled';
		$output['button_style'] = in_array( $style, array( 'round_filled', 'round_transparent', 'square_filled', 'square_transparent' ), true ) ? $style : 'round_filled';

		$output['next_gig_label'] = isset( $input['next_gig_label'] ) && '' !== trim( $input['next_gig_label'] )
			? sanitize_text_field( $input['next_gig_label'] )
			: $defaults['next_gig_label'];

		$output['tickets_label'] = isset( $input['tickets_label'] ) && '' !== trim( $input['tickets_label'] )
			? sanitize_text_field( $input['tickets_label'] )
			: $defaults['tickets_label'];

		$output['tickets_label_list'] = isset( $input['tickets_label_list'] ) && '' !== trim( $input['tickets_label_list'] )
			? sanitize_text_field( $input['tickets_label_list'] )
			: $defaults['tickets_label_list'];

		$output['expander_show_label'] = isset( $input['expander_show_label'] ) && '' !== trim( $input['expander_show_label'] )
			? sanitize_text_field( $input['expander_show_label'] )
			: $defaults['expander_show_label'];

		$output['expander_hide_label'] = isset( $input['expander_hide_label'] ) && '' !== trim( $input['expander_hide_label'] )
			? sanitize_text_field( $input['expander_hide_label'] )
			: $defaults['expander_hide_label'];

		$output['past_show_label'] = isset( $input['past_show_label'] ) && '' !== trim( $input['past_show_label'] )
			? sanitize_text_field( $input['past_show_label'] )
			: $defaults['past_show_label'];

		$output['past_hide_label'] = isset( $input['past_hide_label'] ) && '' !== trim( $input['past_hide_label'] )
			? sanitize_text_field( $input['past_hide_label'] )
			: $defaults['past_hide_label'];

		return $output;
	}

	/**
	 * Render the settings page wrapper.
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Tour Dates Settings', 'tourdates' ); ?></h1>

			<div class="td-settings-help card" style="max-width:100%;padding:1em 1.5em;margin-top:1em;">
				<h2><?php esc_html_e( 'How to display your gigs', 'tourdates' ); ?></h2>
				<p><?php esc_html_e( 'Use the shortcode below in any post, page, or widget:', 'tourdates' ); ?></p>
				<p>
					<code>[tourdates]</code> &mdash; <?php esc_html_e( 'shows the next gig.', 'tourdates' ); ?><br />
					<code>[tourdates mode="list" count="5"]</code> &mdash; <?php esc_html_e( 'shows a list of upcoming gigs.', 'tourdates' ); ?><br />
					<code>[tourdates mode="list" count="all"]</code> &mdash; <?php esc_html_e( 'shows all upcoming gigs.', 'tourdates' ); ?><br />
					<code>[tourdates past="yes"]</code> &mdash; <?php esc_html_e( 'adds an expander with past gigs.', 'tourdates' ); ?>
				</p>
				<p><?php esc_html_e( 'Or add the "Tour Dates" block in the block editor.', 'tourdates' ); ?></p>
			</div>

			<form action="options.php" method="post">
				<?php
				settings_fields( self::GROUP );
				do_settings_sections( 'tourdates-settings' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * Field: default mode.
	 */
	public function field_default_mode() {
		$value = self::value( 'default_mode' );
		?>
		<select name="<?php echo esc_attr( self::OPTION ); ?>[default_mode]">
			<option value="next" <?php selected( $value, 'next' ); ?>><?php esc_html_e( 'Next gig only', 'tourdates' ); ?></option>
			<option value="list" <?php selected( $value, 'list' ); ?>><?php esc_html_e( 'List of upcoming gigs', 'tourdates' ); ?></option>
		</select>
		<p class="description"><?php esc_html_e( 'Used when the shortcode or block does not specify a mode.', 'tourdates' ); ?></p>
		<?php
	}

	/**
	 * Field: list count.
	 */
	public function field_list_count() {
		$value = self::value( 'list_count' );
		?>
		<input type="number" min="1" max="50" name="<?php echo esc_attr( self::OPTION ); ?>[list_count]" value="<?php echo esc_attr( $value ); ?>" />
		<?php
	}

	/**
	 * Field: past gigs range in months.
	 */
	public function field_past_months() {
		$value = self::value( 'past_months' );
		?>
		<input type="number" min="0" max="600" name="<?php echo esc_attr( self::OPTION ); ?>[past_months]" value="<?php echo esc_attr( $value ); ?>" />
		<p class="description"><?php esc_html_e( 'How far back to show gigs in the past-gigs expander, in months. Use 0 for no limit. Example: 12 = last year.', 'tourdates' ); ?></p>
		<?php
	}

	/**
	 * Field: empty message.
	 */
	public function field_empty_message() {
		$value = self::value( 'empty_message' );
		?>
		<input type="text" class="large-text" name="<?php echo esc_attr( self::OPTION ); ?>[empty_message]" value="<?php echo esc_attr( $value ); ?>" />
		<?php
	}

	/**
	 * Field: accent color.
	 */
	public function field_accent_color() {
		$value = self::value( 'accent_color' );
		?>
		<input type="color" name="<?php echo esc_attr( self::OPTION ); ?>[accent_color]" value="<?php echo esc_attr( $value ); ?>" />
		<p class="description"><?php esc_html_e( 'Used for the accent (buttons, highlights) on the frontend component.', 'tourdates' ); ?></p>
		<?php
	}

	/**
	 * Field: ticket button style.
	 */
	public function field_button_style() {
		$value = self::value( 'button_style' );
		?>
		<select name="<?php echo esc_attr( self::OPTION ); ?>[button_style]">
			<option value="round_filled" <?php selected( $value, 'round_filled' ); ?>><?php esc_html_e( 'Round (filled)', 'tourdates' ); ?></option>
			<option value="round_transparent" <?php selected( $value, 'round_transparent' ); ?>><?php esc_html_e( 'Round (transparent)', 'tourdates' ); ?></option>
			<option value="square_filled" <?php selected( $value, 'square_filled' ); ?>><?php esc_html_e( 'Square (filled)', 'tourdates' ); ?></option>
			<option value="square_transparent" <?php selected( $value, 'square_transparent' ); ?>><?php esc_html_e( 'Square (transparent)', 'tourdates' ); ?></option>
		</select>
		<p class="description"><?php esc_html_e( 'Filled uses the accent color background; transparent uses an accent-colored border and text. Round is a pill, square has straight corners.', 'tourdates' ); ?></p>
		<?php
	}

	/**
	 * Field: "Next Gig" label text.
	 */
	public function field_next_gig_label() {
		$text = self::value( 'next_gig_label' );
		?>
		<input type="text" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[next_gig_label]" value="<?php echo esc_attr( $text ); ?>" />
		<p class="description"><?php esc_html_e( 'Small label displayed above the featured next gig (e.g. "Next Gig"). Toggle its visibility in the block settings.', 'tourdates' ); ?></p>
		<?php
	}

	/**
	 * Field: ticket button label (next gig).
	 */
	public function field_tickets_label() {
		$value = self::value( 'tickets_label' );
		?>
		<input type="text" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[tickets_label]" value="<?php echo esc_attr( $value ); ?>" />
		<p class="description"><?php esc_html_e( 'Text on the ticket button in the next-gig view (e.g. "Get Tickets").', 'tourdates' ); ?></p>
		<?php
	}

	/**
	 * Field: ticket button label (list).
	 */
	public function field_tickets_label_list() {
		$value = self::value( 'tickets_label_list' );
		?>
		<input type="text" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[tickets_label_list]" value="<?php echo esc_attr( $value ); ?>" />
		<p class="description"><?php esc_html_e( 'Text on the ticket button in list rows (e.g. "Tickets").', 'tourdates' ); ?></p>
		<?php
	}

	/**
	 * Field: expander "show" label.
	 */
	public function field_expander_show_label() {
		$value = self::value( 'expander_show_label' );
		?>
		<input type="text" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[expander_show_label]" value="<?php echo esc_attr( $value ); ?>" />
		<p class="description"><?php esc_html_e( 'Text on the toggle that expands the next gig into the upcoming list (e.g. "Show coming concerts").', 'tourdates' ); ?></p>
		<?php
	}

	/**
	 * Field: expander "hide" label.
	 */
	public function field_expander_hide_label() {
		$value = self::value( 'expander_hide_label' );
		?>
		<input type="text" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[expander_hide_label]" value="<?php echo esc_attr( $value ); ?>" />
		<p class="description"><?php esc_html_e( 'Text shown on the toggle when the upcoming list is expanded.', 'tourdates' ); ?></p>
		<?php
	}

	/**
	 * Field: past expander "show" label.
	 */
	public function field_past_show_label() {
		$value = self::value( 'past_show_label' );
		?>
		<input type="text" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[past_show_label]" value="<?php echo esc_attr( $value ); ?>" />
		<p class="description"><?php esc_html_e( 'Text on the toggle that reveals past gigs (e.g. "Show past gigs").', 'tourdates' ); ?></p>
		<?php
	}

	/**
	 * Field: past expander "hide" label.
	 */
	public function field_past_hide_label() {
		$value = self::value( 'past_hide_label' );
		?>
		<input type="text" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[past_hide_label]" value="<?php echo esc_attr( $value ); ?>" />
		<p class="description"><?php esc_html_e( 'Text shown on the toggle when the past gigs list is expanded.', 'tourdates' ); ?></p>
		<?php
	}
}
