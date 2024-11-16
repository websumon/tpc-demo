<?php

namespace DemoCore\Widgets;

use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.

class Course_Wishlist extends Widget_Base {
    use \Demo_Core\Traits\Grid;

    public function get_name() {
        return 'demo-course-wishlist';
    }

    public function get_title() {
        return __( 'Course Wishlist', 'demo-core' );
    }

    public function get_icon() {
        return 'eicon-posts-grid demo-elementor-icon';
    }

    public function get_categories() {
        return [ 'demo_elementor_widgets' ];
    }

    protected $desktop_default_grid   = 3;
    protected $tablet_default_grid    = 2;
    protected $mobile_default_grid    = 1;
    protected $post_type              = LP_COURSE_CPT;
    protected $default_display_type = 'grid';

    // =========== Register Controls ===========
    protected function register_controls() {
                
        $this->start_controls_section(
            'section_courses',
            [
                'label' => __( 'Wishlist Courses', 'demo-core' )
            ]
        );

        $this->add_control(
            'style',
            [
                'label'   => __( 'Style', 'demo-core' ),
                'type'    => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1' => __( 'One', 'demo-core' ),
                    '2' => __( 'Two', 'demo-core' ),
                    '3' => __( 'Three', 'demo-core' ),
                    '4' => __( 'Four', 'demo-core' ),
                    '5' => __( 'Five', 'demo-core' ),
                    '6' => __( 'Six', 'demo-core' ),
                    '7' => __( 'Seven', 'demo-core' ),
                    '8' => __( 'Eight', 'demo-core' ),
                    '9' => __( 'Nine', 'demo-core' ),
                    '10' => __( 'Ten', 'demo-core' ),
                    '11' => __( 'Eleven', 'demo-core' ),
                    '12' => __( 'Twelve', 'demo-core' ),
                    '13' => __( 'Thirteen', 'demo-core' ),
                    '14' => __( 'Fourteen', 'demo-core' ),
                    '15' => __( 'Fifteen', 'demo-core' ),
                    '16' => __( 'Sixteen', 'demo-core' ),
                    '17' => __( 'Seventeen', 'demo-core' ),
                    'quran' => __( 'Quran', 'demo-core' )
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'      => 'thumb_size',
                'default'   => 'demo-post-thumb'
            ]
        );

        $this->add_control(
            'default_scroll_animation',
            [
                'type'         => Controls_Manager::SWITCHER,
                'label'        => __( 'Default Scroll Animation', 'demo-core' ),
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'yes',
                'return_value' => 'yes',
                'condition'    => [
                    'display_type' => 'grid'
                ]
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label'       => __( 'Button Text', 'demo-core' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => false
            ]
        );

        $this->add_control(
			'active_white_bg', [
				'label'        => __( 'Active White Background', 'demo-core' ),
				'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
				'default'      => 'no',
				'return_value' => 'yes'
			]
		);

        $this->add_control(
            'enable_excerpt',
            [
                'label'        => __( 'Excerpt.', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'yes',
                'return_value' => 'yes'
            ]
        );  

        $this->add_control(
            'excerpt_length',
            [
                'label'       => __( 'Number of Words', 'demo-core' ),
                'type'        => Controls_Manager::NUMBER,
                'default'     => 20,
                'description' => __( 'Number of excerpt words.', 'demo-core' ),
                'condition'   => [
                    'enable_excerpt' => 'yes'
                ]
            ]
        );

        $this->add_control(
            'excerpt_end',
            [
                'label'       => __( 'Excerpt End Text', 'demo-core' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => '...',
                'condition'   => [
                    'enable_excerpt' => 'yes'
                ]
            ]
        );

        $this->add_control(
            'no_course_found_text',
            [
                'label'       => __( 'No Course Found Text', 'demo-core' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => __( 'Sorry, No Course Found in Your Wishlist.', 'demo-core' ),
                'description' => __( 'This text will be shown if wishlist is empty.', 'demo-core' )
            ]
        );

        $this->end_controls_section();

        $this->settings();
    }

   // =========== Render ===========
    protected function render_image( $image_id, $settings ) {
        $image_size = $settings['thumb_size_size'];
        if ( 'custom' === $image_size ) :
            $image_src = Group_Control_Image_Size::get_attachment_image_src( $image_id, 'thumb_size', $settings );
        else :
            $image_src = wp_get_attachment_image_src( $image_id, $image_size );
            $image_src = $image_src[0];
        endif;
        return $image_src;
    }


    protected function grid( $settings ) {
        if ( '5' === $settings['desktop_grid_columns'] ) :
            $grid_desktop_column = 'el-5';
        else :
            $grid_desktop_column = 12/$settings['desktop_grid_columns'];
        endif;
        $grid_tablet_column  = 12/$settings['tablet_grid_columns'];
        $grid_mobile_column  = 12/$settings['mobile_grid_columns'];
        $grid_column = 'demo-col-lg-' . esc_attr( $grid_desktop_column ) . ' demo-col-md-' . esc_attr( $grid_tablet_column ) . ' demo-col-sm-' . esc_attr( $grid_mobile_column );

        return $grid_column;
    }
}