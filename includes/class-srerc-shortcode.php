<?php
/**
 * The [epoxy_resin_calculator] shortcode.
 *
 * @package SrushtiEpoxyResinCalculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SRERC_Shortcode {

	public static function init() {
		add_shortcode( 'epoxy_resin_calculator', array( __CLASS__, 'render' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
	}

	public static function register_assets() {
		wp_register_style( 'srerc', SRERC_URL . 'assets/css/calculator.css', array(), SRERC_VERSION );
		wp_register_script( 'srerc', SRERC_URL . 'assets/js/calculator.js', array(), SRERC_VERSION, true );
	}

	/**
	 * @param array|string $atts Shortcode attributes. Supports title="..." and ratio="2|3".
	 * @return string
	 */
	public static function render( $atts ) {
		$s    = srerc_get_settings();
		$atts = shortcode_atts(
			array(
				'title' => __( 'Epoxy Resin Calculator', 'srushti-epoxy-resin-calculator' ),
				'ratio' => $s['default_ratio'],
			),
			$atts,
			'epoxy_resin_calculator'
		);

		wp_enqueue_style( 'srerc' );
		wp_enqueue_script( 'srerc' );

		$config = array(
			'density' => (float) $s['density'],
			'tiers'   => array(
				array( 'below' => 50, 'pct' => (float) $s['margin_50'] ),
				array( 'below' => 100, 'pct' => (float) $s['margin_100'] ),
				array( 'below' => 500, 'pct' => (float) $s['margin_500'] ),
				array( 'below' => null, 'pct' => (float) $s['margin_max'] ),
			),
			'i18n'    => array(
				'invalid' => __( 'Please enter a size and thickness greater than zero.', 'srushti-epoxy-resin-calculator' ),
				'g'       => __( 'g', 'srushti-epoxy-resin-calculator' ),
				/* translators: Keep {pct} (margin percent) and {ratio} (2 or 3) as they are. */
				'note'    => __( 'Includes {pct}% extra for spillage and mixing loss. Mix {ratio}:1 by weight.', 'srushti-epoxy-resin-calculator' ),
			),
		);

		$ratio = ( '3' === (string) $atts['ratio'] ) ? '3' : '2';
		$uid   = wp_unique_id( 'srerc-' );

		ob_start();
		?>
		<div class="srerc" id="<?php echo esc_attr( $uid ); ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
			<?php if ( '' !== trim( $atts['title'] ) ) : ?>
				<h3 class="srerc__title"><?php echo esc_html( $atts['title'] ); ?></h3>
			<?php endif; ?>

			<form class="srerc__form" novalidate>
				<fieldset class="srerc__group">
					<legend class="srerc__label"><?php esc_html_e( 'Shape', 'srushti-epoxy-resin-calculator' ); ?></legend>
					<div class="srerc__pills">
						<label class="srerc__pill"><input type="radio" name="shape" value="round" checked> <span><?php esc_html_e( 'Round', 'srushti-epoxy-resin-calculator' ); ?></span></label>
						<label class="srerc__pill"><input type="radio" name="shape" value="rectangle"> <span><?php esc_html_e( 'Rectangle', 'srushti-epoxy-resin-calculator' ); ?></span></label>
						<label class="srerc__pill"><input type="radio" name="shape" value="oval"> <span><?php esc_html_e( 'Oval', 'srushti-epoxy-resin-calculator' ); ?></span></label>
					</div>
				</fieldset>

				<div class="srerc__row" data-shape="round">
					<label class="srerc__field">
						<span class="srerc__label"><?php esc_html_e( 'Diameter (inches)', 'srushti-epoxy-resin-calculator' ); ?></span>
						<input type="number" name="diameter" min="0" step="0.1" inputmode="decimal" placeholder="e.g. 4">
					</label>
				</div>

				<div class="srerc__row" data-shape="rectangle" hidden>
					<label class="srerc__field">
						<span class="srerc__label"><?php esc_html_e( 'Length (inches)', 'srushti-epoxy-resin-calculator' ); ?></span>
						<input type="number" name="length" min="0" step="0.1" inputmode="decimal" placeholder="e.g. 11">
					</label>
					<label class="srerc__field">
						<span class="srerc__label"><?php esc_html_e( 'Width (inches)', 'srushti-epoxy-resin-calculator' ); ?></span>
						<input type="number" name="width" min="0" step="0.1" inputmode="decimal" placeholder="e.g. 8.5">
					</label>
				</div>

				<div class="srerc__row" data-shape="oval" hidden>
					<label class="srerc__field">
						<span class="srerc__label"><?php esc_html_e( 'Long side (inches)', 'srushti-epoxy-resin-calculator' ); ?></span>
						<input type="number" name="major" min="0" step="0.1" inputmode="decimal" placeholder="e.g. 10">
					</label>
					<label class="srerc__field">
						<span class="srerc__label"><?php esc_html_e( 'Short side (inches)', 'srushti-epoxy-resin-calculator' ); ?></span>
						<input type="number" name="minor" min="0" step="0.1" inputmode="decimal" placeholder="e.g. 6">
					</label>
				</div>

				<div class="srerc__row">
					<label class="srerc__field">
						<span class="srerc__label"><?php esc_html_e( 'Pour thickness (mm)', 'srushti-epoxy-resin-calculator' ); ?></span>
						<input type="number" name="thickness" min="0" step="0.5" inputmode="decimal" placeholder="e.g. 5">
					</label>
				</div>

				<fieldset class="srerc__group">
					<legend class="srerc__label"><?php esc_html_e( 'Resin : hardener ratio (by weight)', 'srushti-epoxy-resin-calculator' ); ?></legend>
					<div class="srerc__pills">
						<label class="srerc__pill"><input type="radio" name="ratio" value="2" <?php checked( $ratio, '2' ); ?>> <span>2:1</span></label>
						<label class="srerc__pill"><input type="radio" name="ratio" value="3" <?php checked( $ratio, '3' ); ?>> <span>3:1</span></label>
					</div>
				</fieldset>

				<button type="submit" class="srerc__button"><?php esc_html_e( 'Calculate', 'srushti-epoxy-resin-calculator' ); ?></button>
				<p class="srerc__error" role="alert" hidden></p>
			</form>

			<div class="srerc__result" aria-live="polite" hidden>
				<div class="srerc__total">
					<span class="srerc__total-label"><?php esc_html_e( 'Total mix', 'srushti-epoxy-resin-calculator' ); ?></span>
					<span class="srerc__total-value" data-out="total">0 g</span>
				</div>
				<div class="srerc__split">
					<div class="srerc__card">
						<span class="srerc__card-label"><?php esc_html_e( 'Resin', 'srushti-epoxy-resin-calculator' ); ?></span>
						<span class="srerc__card-value" data-out="resin">0 g</span>
					</div>
					<div class="srerc__card">
						<span class="srerc__card-label"><?php esc_html_e( 'Hardener', 'srushti-epoxy-resin-calculator' ); ?></span>
						<span class="srerc__card-value" data-out="hardener">0 g</span>
					</div>
				</div>
				<p class="srerc__note" data-out="note"></p>
			</div>

			<?php if ( ! empty( $s['show_credit'] ) ) : ?>
				<p class="srerc__credit">
					<?php esc_html_e( 'Powered by', 'srushti-epoxy-resin-calculator' ); ?>
					<a href="<?php echo esc_url( SRERC_HOME ); ?>" target="_blank" rel="noopener" title="<?php esc_attr_e( 'Resin art supplies, moulds and epoxy resin', 'srushti-epoxy-resin-calculator' ); ?>">Srushti Resin Art</a>
				</p>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}
}
