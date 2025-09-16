<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://wordpandit.com
 * @since      1.0.0
 *
 * @package    Wp_Speed_Reading
 * @subpackage Wp_Speed_Reading/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Wp_Speed_Reading
 * @subpackage Wp_Speed_Reading/includes
 * @author     Ren <developer@wordpandit.com>
 */
class Wp_Speed_Reading_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'wp-speed-reading',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
