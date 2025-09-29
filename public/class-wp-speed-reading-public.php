<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://wordpandit.com
 * @since      1.0.0
 *
 * @package    Wp_Speed_Reading
 * @subpackage Wp_Speed_Reading/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Wp_Speed_Reading
 * @subpackage Wp_Speed_Reading/public
 * @author     Ren <developer@wordpandit.com>
 */
class Wp_Speed_Reading_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Wp_Speed_Reading_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Wp_Speed_Reading_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/wp-speed-reading-public.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Wp_Speed_Reading_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Wp_Speed_Reading_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		
        // Production: load from built manifest.json
        $manifest_path = plugin_dir_path(__DIR__) . 'public/js/manifest.json';

        if (file_exists($manifest_path)) {
            $manifest = json_decode(file_get_contents($manifest_path), true);
            $entry = $manifest['src/main.js'];

            wp_enqueue_script(
                'wp-speed-reading-vue',
                plugin_dir_url(__FILE__) . 'js/' . $entry['file'],
                array(),
                null,
                true
            );

            if (!empty($entry['css'])) {
                foreach ($entry['css'] as $css_file) {
                    wp_enqueue_style(
                        'wp-speed-reading-vue',
                        plugin_dir_url(__FILE__) . 'js/' . $css_file,
                        array(),
                        null
                    );
                }
            }
        }

	    // Mark script as type="module"
		add_filter('script_loader_tag', function($tag, $handle, $src) {
		    if ('wp-speed-reading-vue' === $handle) {
		        return '<script type="module" src="' . esc_url($src) . '"></script>';
		    }
		    return $tag;
		}, 10, 3);

	}

	/**
	 * Register shortode.
	 *
	 * @since    1.0.0
	 */
	public function register_speed_reading_shortcode() {
		add_shortcode( 'wp-speed-reading', [ $this, 'render_speed_reading_shortcode' ] );
	}

	public function render_speed_reading_shortcode( $atts ) {
		$atts = shortcode_atts( [ 'id' => 0 ], $atts );

		ob_start();
		?>
		<div class="wp-speed-reading-wrapper">
			<div id = "wp-speed-reading-vue">
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

}
