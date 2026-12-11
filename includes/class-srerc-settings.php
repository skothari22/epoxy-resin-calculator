<?php
/**
 * Admin settings page: Settings > Resin Calculator.
 *
 * @package SrushtiEpoxyResinCalculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SRERC_Settings {

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
	}

	public static function menu() {
		add_options_page(
			__( 'Epoxy Resin Calculator', 'srushti-epoxy-resin-calculator' ),
			__( 'Resin Calculator', 'srushti-epoxy-resin-calculator' ),
			'manage_options',
			'srerc',
			array( __CLASS__, 'render' )
		);
	}

	public static function register() {
		register_setting(
			'srerc',
			SRERC_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => srerc_defaults(),
			)
		);
	}

	/**
	 * @param mixed $input Raw form input.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$d   = srerc_defaults();
		$in  = is_array( $input ) ? $input : array();
		$out = array();

		$density        = isset( $in['density'] ) ? (float) $in['density'] : $d['density'];
		$out['density'] = ( $density > 0 && $density < 5 ) ? $density : $d['density'];

		foreach ( array( 'margin_50', 'margin_100', 'margin_500', 'margin_max' ) as $key ) {
			$val         = isset( $in[ $key ] ) ? (float) $in[ $key ] : $d[ $key ];
			$out[ $key ] = max( 0, min( 100, $val ) );
		}

		$out['default_ratio'] = ( isset( $in['default_ratio'] ) && '3' === (string) $in['default_ratio'] ) ? '3' : '2';
		$out['show_credit']   = empty( $in['show_credit'] ) ? 0 : 1;

		return $out;
	}

	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$s    = srerc_get_settings();
		$name = SRERC_OPTION;
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Epoxy Resin Calculator', 'srushti-epoxy-resin-calculator' ); ?></h1>
			<p>
				<?php esc_html_e( 'Add the calculator to any page or post with this shortcode:', 'srushti-epoxy-resin-calculator' ); ?>
				<code>[epoxy_resin_calculator]</code>
			</p>

			<form method="post" action="options.php">
				<?php settings_fields( 'srerc' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="srerc-density"><?php esc_html_e( 'Mixed resin density (g/cm³)', 'srushti-epoxy-resin-calculator' ); ?></label></th>
						<td>
							<input id="srerc-density" type="number" step="0.01" min="0.5" max="3" name="<?php echo esc_attr( $name ); ?>[density]" value="<?php echo esc_attr( $s['density'] ); ?>" class="small-text">
							<p class="description"><?php esc_html_e( 'Most art epoxy resins are about 1.1 g/cm³. Check your resin\'s data sheet.', 'srushti-epoxy-resin-calculator' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Extra margin on total mix (%)', 'srushti-epoxy-resin-calculator' ); ?></th>
						<td>
							<?php
							$tiers = array(
								'margin_50'  => __( 'Under 50 g', 'srushti-epoxy-resin-calculator' ),
								'margin_100' => __( '50 g to under 100 g', 'srushti-epoxy-resin-calculator' ),
								'margin_500' => __( '100 g to under 500 g', 'srushti-epoxy-resin-calculator' ),
								'margin_max' => __( '500 g and above', 'srushti-epoxy-resin-calculator' ),
							);
							foreach ( $tiers as $key => $label ) :
								?>
								<p>
									<label>
										<input type="number" step="0.5" min="0" max="100" name="<?php echo esc_attr( $name . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $s[ $key ] ); ?>" class="small-text">
										% &nbsp;<?php echo esc_html( $label ); ?>
									</label>
								</p>
							<?php endforeach; ?>
							<p class="description"><?php esc_html_e( 'Covers resin left in cups, on sticks and on the mould edges. The tier is picked from the mix weight before the margin is added.', 'srushti-epoxy-resin-calculator' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Default mix ratio', 'srushti-epoxy-resin-calculator' ); ?></th>
						<td>
							<label><input type="radio" name="<?php echo esc_attr( $name ); ?>[default_ratio]" value="2" <?php checked( $s['default_ratio'], '2' ); ?>> 2:1</label>
							&nbsp;&nbsp;
							<label><input type="radio" name="<?php echo esc_attr( $name ); ?>[default_ratio]" value="3" <?php checked( $s['default_ratio'], '3' ); ?>> 3:1</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Credit link', 'srushti-epoxy-resin-calculator' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[show_credit]" value="1" <?php checked( $s['show_credit'], 1 ); ?>>
								<?php esc_html_e( 'Show a small "Powered by Srushti Resin Art" link under the results', 'srushti-epoxy-resin-calculator' ); ?>
							</label>
							<p class="description"><?php esc_html_e( 'This plugin is free. Keeping the credit link on is a simple way to say thanks and helps other resin artists find the calculator.', 'srushti-epoxy-resin-calculator' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>

			<hr>
			<p>
				<?php
				printf(
					/* translators: %s: link to Srushti Resin Art */
					esc_html__( 'Made by %s, a resin art supplies store and studio in Hyderabad, India.', 'srushti-epoxy-resin-calculator' ),
					'<a href="' . esc_url( SRERC_HOME ) . '" target="_blank" rel="noopener">Srushti Resin Art</a>'
				);
				?>
				<a href="<?php echo esc_url( SRERC_HOME . 'product-category/resin-hardner/' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Shop resin and hardener', 'srushti-epoxy-resin-calculator' ); ?></a>
				&middot;
				<a href="<?php echo esc_url( SRERC_HOME . 'product-category/silicone-moulds/' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Silicone moulds', 'srushti-epoxy-resin-calculator' ); ?></a>
				&middot;
				<a href="<?php echo esc_url( SRERC_HOME . 'blog/' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Resin art blog', 'srushti-epoxy-resin-calculator' ); ?></a>
			</p>
		</div>
		<?php
	}
}
