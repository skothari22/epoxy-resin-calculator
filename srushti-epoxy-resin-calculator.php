<?php
/**
 * Plugin Name:       Epoxy Resin Calculator by Srushti Resin Art
 * Plugin URI:        https://srushtiresinart.com/
 * Description:       Free epoxy resin calculator. Pick a shape (round, rectangle, oval), enter the size in inches and the pour thickness in mm, choose a 2:1 or 3:1 resin, and get the grams of resin and hardener you need. Add it to any page with [epoxy_resin_calculator].
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Srushti Resin Art
 * Author URI:        https://srushtiresinart.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       srushti-epoxy-resin-calculator
 * Domain Path:       /languages
 *
 * @package SrushtiEpoxyResinCalculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SRERC_VERSION', '1.0.0' );
define( 'SRERC_FILE', __FILE__ );
define( 'SRERC_DIR', plugin_dir_path( __FILE__ ) );
define( 'SRERC_URL', plugin_dir_url( __FILE__ ) );
define( 'SRERC_OPTION', 'srerc_settings' );
define( 'SRERC_HOME', 'https://srushtiresinart.com/' );

require_once SRERC_DIR . 'includes/class-srerc-settings.php';
require_once SRERC_DIR . 'includes/class-srerc-shortcode.php';

/**
 * Default settings.
 *
 * Margin tiers apply to the total mix (resin + hardener) and are looked up
 * by the base weight before the margin is added.
 *
 * @return array
 */
function srerc_defaults() {
	return array(
		'density'       => 1.1,  // g/cm³.
		'margin_50'     => 10,   // % when base mix is under 50 g.
		'margin_100'    => 8,    // % when under 100 g.
		'margin_500'    => 6,    // % when under 500 g (covers <250 g and 250–500 g).
		'margin_max'    => 5,    // % at 500 g and above.
		'default_ratio' => '2',  // '2' for 2:1, '3' for 3:1.
		'show_credit'   => 1,    // "Powered by Srushti Resin Art" link under results.
	);
}

/**
 * Current settings merged with defaults.
 *
 * @return array
 */
function srerc_get_settings() {
	$saved = get_option( SRERC_OPTION, array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), srerc_defaults() );
}

register_activation_hook(
	__FILE__,
	function () {
		if ( false === get_option( SRERC_OPTION ) ) {
			add_option( SRERC_OPTION, srerc_defaults() );
		}
	}
);

add_action(
	'init',
	function () {
		load_plugin_textdomain( 'srushti-epoxy-resin-calculator', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}
);

SRERC_Settings::init();
SRERC_Shortcode::init();

// "Settings" and "Get resin supplies" links on the Plugins screen.
add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		array_unshift(
			$links,
			'<a href="' . esc_url( admin_url( 'options-general.php?page=srerc' ) ) . '">' . esc_html__( 'Settings', 'srushti-epoxy-resin-calculator' ) . '</a>'
		);
		$links[] = '<a href="' . esc_url( SRERC_HOME . 'product-category/resin-hardner/' ) . '" target="_blank" rel="noopener">' . esc_html__( 'Buy resin', 'srushti-epoxy-resin-calculator' ) . '</a>';
		return $links;
	}
);
