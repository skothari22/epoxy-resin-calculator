<?php
/**
 * Removes the plugin's settings when it is deleted from the Plugins screen.
 *
 * @package SrushtiEpoxyResinCalculator
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'srerc_settings' );
