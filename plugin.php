<?php
namespace DemoCore;

/**
 * Class Plugin
 *
 * Main Plugin class
 * @since 1.0.0
 */
class Plugin {

	/**
	 * Instance
	 *
	 * @since 1.0.0
	 * @access private
	 * @static
	 *
	 * @var Plugin The single instance of the class.
	 */
	private static $_instance = null;

	/**
	 * Instance
	 *
	 * Ensures only one instance of the class is loaded or can be loaded.
	 *
	 * @since 1.0.0
	 * @access public
	 *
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
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function registered_scripts() {

		// FancyBox CSS
		// wp_register_style( 'jquery-fancybox', get_template_directory_uri() . '/assets/css/jquery.fancybox.min.css', array(), '1.0.0' );

		// Odometer CSS
		// wp_register_style( 'jquery-odometer', plugins_url( '/assets/css/odometer.min.css', __FILE__ ), '', '1.0.0' );

		// Odometer JS
		// wp_register_script( 'jquery-odometer', plugins_url( '/assets/js/odometer.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

		// ViewPort JS ****
		// wp_register_script( 'jquery-viewport', plugins_url( '/assets/js/isInViewport.jquery.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

		// Lottie JS
		// wp_register_script( 'lottie-js', plugins_url( '/assets/js/lottie.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

		// Demo animation
		wp_register_script( 'demo-animation', plugins_url( '/assets/js/demo-animation.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

		// Conterup JS
		// wp_register_script( 'jquery-counterup', plugins_url( '/assets/js/jquery.counterup.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

		// ConteTo JS
		// wp_register_script( 'count-to', plugins_url( '/assets/js/jquery.countTo.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

        // Waypoints JS
        wp_register_script( 'jquery-waypoints', plugins_url( '/assets/js/jquery.waypoints.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

        // CountDown JS
        wp_register_script( 'jquery-countdown', get_template_directory_uri() . '/assets/js/jquery.countdown.min.js', array( 'jquery' ), '1.0.0', true );

        // Tilt JS
        wp_register_script( 'jquery-tilt', get_template_directory_uri() . '/assets/js/tilt.jquery.min.js', array( 'jquery' ), '1.0.0', true );

		// Lottie JS
		// wp_register_script( 'lottie-js', plugins_url( '/assets/js/lottie.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

        // imagesLoaded JS
        wp_register_script( 'jquery-imagesloaded', plugins_url( '/assets/js/imagesloaded.pkgd.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

        // FancyBox JS
        // wp_register_script( 'jquery-fancybox', get_template_directory_uri() . '/assets/js/jquery.fancybox.min.js', array( 'jquery' ), '1.0.0', true );

		// Youtube Pop Up
        wp_register_script( 'jquery-youtubepopup', get_template_directory_uri() . '/assets/js/youtube-popup.js', array( 'jquery' ), '1.0.0', true );

        // Animated Text JS
        // wp_register_script( 'typed-js', plugins_url( '/assets/js/typed.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

		// Vivus Animation JS
		// wp_register_script( 'vivus', plugins_url( '/assets/js/vivus.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

		// Circle Progress JS
		//wp_register_script( 'demo-circle-progress', plugins_url( '/assets/js/circle-progress.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

		// Marquee JS
		wp_register_script( 'demo-marquee', plugins_url( '/assets/js/jquery.liMarquee.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

		// active JS
		wp_register_script( 'demo-active', plugins_url( '/assets/js/demo-active.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );
		
	}

	/**
	 * enqueued_scripts
	 *
	 * Load required plugin core files.
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function enqueued_scripts() {

		wp_enqueue_style( 'demo-core-main-css', plugins_url( '/assets/css/demo-core-main.css', __FILE__ ), '', '1.0.0' );

		wp_enqueue_script( 'demo-core-animation-js', plugins_url( '/assets/js/demo-core-animation.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

		wp_enqueue_script( 'demo-animation', plugins_url( '/assets/js/demo-animation.min.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );

		// wp_enqueue_script( 'jquery-tilt', get_template_directory_uri() . '/assets/js/tilt.jquery.min.js', array( 'jquery' ), '1.0.0', true );

		// wp_enqueue_script( 'demo-core-init-js', plugins_url( '/assets/js/demo-core-init.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );
		// active JS
		wp_enqueue_script( 'demo-active', plugins_url( '/assets/js/demo-active.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );
		
		wp_localize_script( 'demo-core-init-js', 'demo_frontend_ajax_object',
            array(
                'ajaxurl' => admin_url( 'admin-ajax.php' )
            ) 
        );
	}

	/**
	 * editor_enqueued_scripts
	 *
	 * Load required plugin core files.
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function editor_enqueued_scripts() {
		wp_enqueue_style( 'demo-elementor-editor', get_template_directory_uri() . '/assets/css/demo-elementor-editor.css', '', '1.0.0' );
	}

	/**
	 * Always Enqueued Scripts
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function demo_core_enqueued_scripts() {
		wp_enqueue_script( 'demo-core-essetial', plugins_url( '/assets/js/demo-essential.js', __FILE__ ), array( 'jquery', 'demo-sal-js', 'demo-tipped' ), '1.0.0', true );
		
		$phpStringPass = array(
			'login_notice_lp_text' => __( 'You need to Login first.', 'demo-core' )
		);

		wp_add_inline_script( 'demo-core-essetial', 'const php_strings = ' . json_encode( $phpStringPass ), 'before' );

		wp_localize_script( 'demo-core-essetial', 'demo_wishlist_data', array(
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
			'ajax_nonce' => wp_create_nonce( 'demo-wishlist-ajax-connect' )
		));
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
	 *
	 * @since 1.0.0
	 * @access private
	 */
	private function include_widgets_files() {
		include_once( __DIR__ . '/widgets/demo_fade_text.php' );
		include_once( __DIR__ . '/widgets/demo_filter_item.php' );
		include_once( __DIR__ . '/widgets/demo_category_box.php' );
		include_once( __DIR__ . '/widgets/demo_animation.php' );
		include_once( __DIR__ . '/widgets/demo_marquee.php' );
		include_once( __DIR__ . '/widgets/demo_title.php' );
		include_once( __DIR__ . '/widgets/demo_button.php' );
		include_once( __DIR__ . '/widgets/demo_accordion.php' );
		include_once( __DIR__ . '/widgets/demo_moving_testimonials.php' );
		include_once( __DIR__ . '/widgets/demo_logo.php' );
		include_once( __DIR__ . '/widgets/nav-menu.php' );
		include_once( __DIR__ . '/widgets/demo_content_filter.php' );
		// include_once( __DIR__ . '/widgets/demo_section_1.php' );
		// include_once( __DIR__ . '/widgets/demo_section_2.php' );
		// include_once( __DIR__ . '/widgets/demo_section_3.php' );
		// include_once( __DIR__ . '/widgets/demo_section_4.php' );
		// include_once( __DIR__ . '/widgets/demo_section_5.php' );
		// include_once( __DIR__ . '/widgets/demo_section_6.php' );
		// include_once( __DIR__ . '/widgets/demo_teachers.php' );
		// include_once( __DIR__ . '/widgets/demo_programs.php' );
		// include_once( __DIR__ . '/widgets/demo_search.php' );
		// include_once( __DIR__ . '/widgets/demo_countdown.php' );
		// include_once( __DIR__ . '/widgets/demo_cta.php' );
		// include_once( __DIR__ . '/widgets/demo_custom_icon.php' );
		// include_once( __DIR__ . '/widgets/demo_delimiter.php' );
		// include_once( __DIR__ . '/widgets/demo_course_categories.php' );
		// include_once( __DIR__ . '/widgets/demo_course_instructor.php' );
		// include_once( __DIR__ . '/widgets/demo_section_title.php' );
		// include_once( __DIR__ . '/widgets/demo_join_login_logout.php' );
		// include_once( __DIR__ . '/widgets/demo_wpforms.php' );
		// include_once( __DIR__ . '/widgets/demo_contact_form_seven.php' );
		// // include_once( __DIR__ . '/widgets/demo_mailchimp.php' );
		// include_once( __DIR__ . '/widgets/demo_custom_event.php' );
		// include_once( __DIR__ . '/widgets/demo_icon_text.php' );
		// include_once( __DIR__ . '/widgets/demo_video_popup.php' );
		// include_once( __DIR__ . '/widgets/demo_testimonial.php' );
		// include_once( __DIR__ . '/widgets/demo_category_carousel.php' );
		// include_once( __DIR__ . '/widgets/demo_advance_slider.php' );
		// include_once( __DIR__ . '/widgets/demo_basic_slider.php' );
		// include_once( __DIR__ . '/widgets/demo_blog_post.php' );
		// include_once( __DIR__ . '/widgets/demo_copyright.php' );
		// include_once( __DIR__ . '/widgets/demo_footer-menu.php' );
		// include_once( __DIR__ . '/widgets/demo_services.php' );
		// include_once( __DIR__ . '/widgets/demo_woo_product.php' );
		// include_once( __DIR__ . '/widgets/demo_woo_cart.php' );

		// include_once( __DIR__ . '/widgets/demo_counter.php' );
		// include_once( __DIR__ . '/widgets/demo_post.php' );
		// include_once( __DIR__ . '/widgets/demo_category_item.php' );
		// include_once( __DIR__ . '/widgets/demo_image_box.php' );
		// include_once( __DIR__ . '/widgets/demo_testimonial.php' );
		include_once( __DIR__ . '/widgets/test.php' );
		// // include_once( __DIR__ . '/widgets/test2.php' );
		// // include_once( __DIR__ . '/widgets/circle-progress.php' );
		// // include_once( __DIR__ . '/widgets/content-switcher.php' );
		// // include_once( __DIR__ . '/widgets/countdown.php' );
		// include_once( __DIR__ . '/widgets/course-categories.php' );
		// include_once( __DIR__ . '/widgets/courses.php' );
		// include_once( __DIR__ . '/widgets/course-wishlist.php' );
		// include_once( __DIR__ . '/widgets/course-search.php' );
		// // include_once( __DIR__ . '/widgets/faq.php' );
		// // include_once( __DIR__ . '/widgets/features.php' );
		// // include_once( __DIR__ . '/widgets/gallery-filter.php' );
		// // include_once( __DIR__ . '/widgets/instagram.php' );
		// // include_once( __DIR__ . '/widgets/image-icon-box.php' );
		// // include_once( __DIR__ . '/widgets/demo_image_box.php' );
		// // include_once( __DIR__ . '/widgets/mailchimp.php' );
		// include_once( __DIR__ . '/widgets/post.php' );
		// include_once( __DIR__ . '/widgets/post-classic.php' );
		// // include_once( __DIR__ . '/widgets/pricing-table.php' );
		// include_once( __DIR__ . '/widgets/progress-bar.php' );
		// include_once( __DIR__ . '/widgets/menu-list.php' );
		// // include_once( __DIR__ . '/widgets/slider.php' );
		// include_once( __DIR__ . '/widgets/social-icons.php' );
		// include_once( __DIR__ . '/widgets/svg-animation.php' );
		// include_once( __DIR__ . '/widgets/tabs.php' );
		// include_once( __DIR__ . '/widgets/lottie.php' );
		// if ( demo_is_learnpress_activated() ) :
		// 	include_once( __DIR__ . '/widgets/lp-courses.php' );
		// 	include_once( __DIR__ . '/widgets/lp-course-filter.php' );
		// 	include_once( __DIR__ . '/widgets/lp-course-wishlist.php' );
		// 	include_once( __DIR__ . '/widgets/lp-course-categories.php' );
		// 	include_once( __DIR__ . '/widgets/lp-course-search.php' );
		// 	include_once( __DIR__ . '/widgets/demo_lp_search.php' );
		// endif;

		// if ( demo_is_learndash_activated() ) :
		// 	include_once( __DIR__ . '/widgets/ld-courses.php' );
		// 	include_once( __DIR__ . '/widgets/ld-course-filter.php' );
		// 	include_once( __DIR__ . '/widgets/ld-course-wishlist.php' );
		// 	include_once( __DIR__ . '/widgets/ld-course-categories.php' );
		// 	include_once( __DIR__ . '/widgets/ld-course-search.php' );
		// endif;

		// if ( demo_is_tutor_lms_activated() ) :
		// 	include_once( __DIR__ . '/widgets/tl-courses.php' );
		// 	include_once( __DIR__ . '/widgets/tl-course-filter.php' );
		// 	include_once( __DIR__ . '/widgets/tl-course-categories.php' );
		// 	include_once( __DIR__ . '/widgets/tl-course-search.php' );
		// endif; 

		// if ( demo_is_lifter_lms_activated() ) :
		// 	include_once( __DIR__ . '/widgets/ll-courses.php' );
		// 	include_once( __DIR__ . '/widgets/ll-course-categories.php' );
		// 	include_once( __DIR__ . '/widgets/ll-course-search.php' );
		// endif; 

		// if ( demo_is_sensei_lms_activated() ) :
		// 	include_once( __DIR__ . '/widgets/ss-courses.php' );
		// 	include_once( __DIR__ . '/widgets/ss-course-categories.php' );
		// 	include_once( __DIR__ . '/widgets/ss-course-search.php' );
		// endif; 

		// if ( demo_is_masterstudy_lms_activated() ) :
		// 	include_once( __DIR__ . '/widgets/ms-courses.php' );
		// 	include_once( __DIR__ . '/widgets/ms-course-categories.php' );
		// 	include_once( __DIR__ . '/widgets/ms-course-search.php' );
		// endif; 

		// if ( demo_is_wp_events_manager_activated() ) :
		// 	include_once( __DIR__ . '/widgets/demo_wpem.php' );
		// endif; 

		// if ( demo_is_the_events_calendar_activated() ) :
		// 	include_once( __DIR__ . '/widgets/the-events-calendar.php' );
		// endif; 
	}

	/**
	 * Register Widgets
	 *
	 * Register new Elementor widgets.
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function register_widgets() {
		// Its is now safe to include Widgets files
		$this->include_widgets_files();

		// Register Widgets
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Test() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Fade_Text() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Filter_Item() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Category_Box() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Animation() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Content_Marquee() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Title() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Button() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Accordion() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Moving_Testimonial() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Logo() );
		\Elementor\Plugin::instance()->widgets_manager->register( new HF\Widgets\Demo_Nav_Menu() );
		\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Content_Filter() );
		//\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Section_1() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Section_2() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Section_3() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Section_4() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Section_5() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Section_6() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Teachers() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Programs() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Search() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Countdown() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_CTA() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Custom_Icon() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Delimiter() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Course_Category_Custom() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Course_Instructor() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Section_Title() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Join_Login_Logout() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Contact_Form_Seven() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_WPforms() );
		// // \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Mail_Chimp() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Custom_Event() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Icon_Text() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Video_PopUp() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Testimonial() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Icon_Category() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Demo_Slider() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Slider_Pro() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Latest_Post() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\demo_Elementor_Widget_Services_Box() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Woo_Product() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_WooCart() );

		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Post() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Counter_Up() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Category_Item() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_Image_Box() );
		// // \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\CircleProgress() );
		// // \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Content_Switcher() );
		// // \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\FAQ() );
		// // \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Features() );
		// // \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Gallery_Filter() );
		// // \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Image_Icon_Box() );
		// // \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Instagram() );
		// // \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\MailChimp() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Post() );	
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Post_Classic() );
		// // \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Pricing_Table() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\ProgressBar() );
		// // \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Slider() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\SVG_Animation() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Tabs() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Lottie() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new HF\Widgets\Demo_Copyright() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new HF\Widgets\Demo_Footer_Menu() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new HF\Widgets\Menu_List() );
		// \Elementor\Plugin::instance()->widgets_manager->register( new HF\Widgets\Social_Icons() );
		// if ( demo_is_learnpress_activated() ) :
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new LP\Widgets\Courses() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new LP\Widgets\Course_Filter() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new LP\Widgets\Wishlist() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new LP\Widgets\Course_Search() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new Widgets\Demo_Elementor_Widget_LP_Search() );
		// endif;

		// if ( demo_is_learndash_activated() ) :
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new LD\Widgets\Courses() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new LD\Widgets\Course_Filter() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new LD\Widgets\Wishlist() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new LD\Widgets\Course_Categories() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new LD\Widgets\Course_Search() );
		// endif;

		// if ( demo_is_tutor_lms_activated() ) :
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new TL\Widgets\Courses() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new TL\Widgets\Course_Filter() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new TL\Widgets\Course_Categories() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new TL\Widgets\Course_Search() );
		// endif;
		// if ( demo_is_lifter_lms_activated() ) :
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new LL\Widgets\Courses() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new LL\Widgets\Course_Categories() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new LL\Widgets\Course_Search() );
		// endif;

		// if ( demo_is_sensei_lms_activated() ) :
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new SS\Widgets\Courses() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new SS\Widgets\Course_Categories() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new SS\Widgets\Course_Search() );
		// endif;

		// if ( demo_is_masterstudy_lms_activated() ) :
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new MS\Widgets\Courses() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new MS\Widgets\Course_Categories() );
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new MS\Widgets\Course_Search() );
		// endif;

		// if ( demo_is_wp_events_manager_activated() ) :
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new Events\Widgets\WP_Events_Manager() );
		// endif;

		// if ( demo_is_the_events_calendar_activated() ) :
		// 	\Elementor\Plugin::instance()->widgets_manager->register( new Events\Widgets\Demo_Elementor_Widget_Events() );
		// endif;
	}

	/**
     * 
     * Includes all Files
     * @since 1.0.0
     * @access public
     */
	public function includes() {

		// require_once( __DIR__ . '/inc/kirki/kirki.php' );

		//require_once( __DIR__ . '/inc/cmb2.php' );
		require_once( __DIR__ . '/inc/cmb2/init.php' );
		require_once( __DIR__ . '/inc/cmb2-tabs/cmb2-tabs.php' );

		require_once( __DIR__ . '/inc/copyright-shortcode.php' );
		require_once( __DIR__ . '/inc/demo-helper-class.php' );
		require_once( __DIR__ . '/inc/helper-function.php' );
		require_once( __DIR__ . '/inc/demo-icons.php' );
		require_once( __DIR__ . '/inc/demo-mailchimp-api.php' );
		require_once( __DIR__ . '/inc/demo-shortcodes.php' );
		require_once( __DIR__ . '/inc/demo-widget-functions.php' );
//		require_once( __DIR__ . '/inc/wp-events-manager/helper-class.php' );
	}

	/**
     * 
     * Includes all Traits
     * @since 1.0.0
     * @access public
     */
	public function traits() {
		require_once( __DIR__ . '/inc/Traits/Button.php' );
		require_once( __DIR__ . '/inc/Traits/Grid.php' );
		require_once( __DIR__ . '/inc/Traits/Posts.php' );
		require_once( __DIR__ . '/inc/Traits/Slider.php' );
		require_once( __DIR__ . '/inc/Traits/Slider_Arrows.php' );
		require_once( __DIR__ . '/inc/Traits/Slider_Dots.php' );
		require_once( __DIR__ . '/inc/Traits/Taxonomy.php' );
		require_once( __DIR__ . '/inc/Traits/Users.php' );
	}

	/**
     * 
     * Includes all Post Types
     * @since 1.0.0
     * @access public
     */
	public function post_types() {
		require_once( __DIR__ . '/inc/post-types/megamenu.php' );
		require_once( __DIR__ . '/inc/post-types/header.php' );
		require_once( __DIR__ . '/inc/post-types/footer.php' );
	}

	/**
     * 
     * Includes all Widgets
     * @since 1.0.0
     * @access public
     */
	public function widgets() {
		require_once( __DIR__ . '/inc/widgets/posts.php' );
	}

	/**
     * 
     * extra entrance animation
     * @since 1.0.0
     * @access public
     */
	public function extra_entrance_animations( $animations = array() ) {
		$entrance_animations = array(
			'Edubin Extra Animations' => [
				'edubin--scale'       => __( 'Scale', 'demo-core' ),
				'edubin--fancy'       => __( 'Fancy', 'demo-core' ),
				'edubin--slide-up'    => __( 'Slide Up', 'demo-core' ),
				'edubin--slide-left'  => __( 'Slide Left', 'demo-core' ),
				'edubin--slide-right' => __( 'Slide Right', 'demo-core' ),
				'edubin--slide-down'  => __( 'Slide Down', 'demo-core' )
			]
		);
		return array_merge( $animations, $entrance_animations );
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
		// Enqueued scripts
		add_action( 'wp_enqueue_scripts', [ $this, 'demo_core_enqueued_scripts' ] );

		// Register widget scripts
		add_action( 'elementor/frontend/after_register_scripts', [ $this, 'registered_scripts' ] );
		
		// Enqueued widget scripts
		add_action( 'elementor/frontend/after_enqueue_scripts', [ $this, 'enqueued_scripts' ] );

		// Elementor Editor Styles
        add_action( 'elementor/editor/after_enqueue_scripts', [ $this, 'editor_enqueued_scripts' ] );
		
		// Register widgets
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );

		// Additional Entrance Animations
		add_filter( 'elementor/controls/animations/additional_animations', [ $this, 'extra_entrance_animations' ], 10 );

		// Load Files
		$this->includes();

		// Load Traits
		$this->traits();

		// Load Post Types
		$this->post_types();

		// Load Widgets
		$this->widgets();
	}
}

// Instantiate Plugin Class
$theme = wp_get_theme();
if ( 'Edubin' === $theme->name || 'Edubin' === $theme->parent_theme ) :
	Plugin::instance();
endif;
