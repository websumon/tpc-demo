<?php
namespace DemoCore;

/**
 * Class Plugin
 *
 * Main Plugin class
 * @since 1.0.0
 */
class Plugin {


	private static $_instance = null;

	/**
	 * Instance
	 *
	 * Ensures only one instance of the class is loaded or can be loaded.
	 * @return Plugin An instance of the class.
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) :
			self::$_instance = new self();
		endif;
		return self::$_instance;
	}

	/**
	 * registered_scripts
	 *
	 * Load required plugin core files.
	 */
	public function registered_scripts() {

		// Marquee JS
		wp_register_script( 'demo-marquee', plugins_url( '/assets/js/jquery.liMarquee.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );
		wp_enqueue_script( 'demo-core-animation-js', plugins_url( '/assets/js/demo-core-animation.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );
		wp_enqueue_script( 'demo-animation', plugins_url( '/assets/js/demo-animation.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );
		
	}

	/**
	 * enqueued_scripts
	 *
	 * Load required plugin core files.
	 */
	public function enqueued_scripts() {

		wp_enqueue_style( 'demo-core-main-css', plugins_url( '/assets/css/demo-core-main.css', __FILE__ ), '', '1.0.0' );

		// active JS
		wp_enqueue_script( 'demo-active', plugins_url( '/assets/js/demo-active.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );
		
	}

	private function plugin_active( $plugin ) {
		include_once( ABSPATH . 'wp-admin/includes/plugin.php' );
		if ( is_plugin_active( $plugin ) ) :
			return true;
		endif;

		return false;
	}

	/**
	 * Include Widgets files
	 *
	 * Load widgets files
	 */
	private function include_widgets_files() {
		include_once( __DIR__ . '/widgets/demo_fade_text.php' );
		include_once( __DIR__ . '/widgets/demo_filter_item.php' );
		include_once( __DIR__ . '/widgets/demo_marquee.php' );
		include_once( __DIR__ . '/widgets/demo_category_box.php' );
		include_once( __DIR__ . '/widgets/demo_moving_testimonials.php' );
		include_once( __DIR__ . '/widgets/demo_accordion.php' );
		include_once( __DIR__ . '/widgets/demo_animation.php' );

	}

	/**
	 * Register Widgets
	 *
	 * Register new Elementor widgets.
	 */
	public function register_widgets() {
		// Its is now safe to include Widgets files
		$this->include_widgets_files();

		// Register Widgets
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Animation() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Accordion() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Fade_Text() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Filter_Item() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Content_Marquee() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Moving_Testimonial() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Category_Box() );

	}
	
	/**
	 *  Plugin class constructor
	 *
	 * Register plugin action hooks and filters
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function __construct() {

		// Register widget scripts
		add_action( 'elementor/frontend/after_register_scripts', [ $this, 'registered_scripts' ] );
		
		// Enqueued widget scripts
		add_action( 'elementor/frontend/after_enqueue_scripts', [ $this, 'enqueued_scripts' ] );

		// Register widgets√
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );

		$this->includes();

	}

	/**
     * 
     * Includes all Files
     * @since 1.0.0
     * @access public
     */
	public function includes() {

		require_once( __DIR__ . '/inc/demo-widget-functions.php' );
	}

}

// Instantiate Plugin Class
$theme = wp_get_theme();
if ( 'Edubin' === $theme->name || 'Edubin' === $theme->parent_theme ) :
	Plugin::instance();
endif;