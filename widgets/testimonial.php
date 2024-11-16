<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Control_Media;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.

class Testimonial extends Widget_Base {

	public function get_name() {
		return 'demo-testimonial';
	}

	public function get_title() {
		return __( 'Testimonial', 'demo-core' );
	}

	public function get_icon() {
		return 'demo-elementor-icon eicon-testimonial';
	}

	public function get_keywords() {
		return [ 'demo', 'testimonials', 'reviews', 'blockquote', 'feedback', 'slider', 'carousel' ];
	}

	public function get_categories() {
		return [ 'demo_elementor_widgets' ];
	}

    // =========== Register Controls ===========
	protected function register_controls() {

        $rating_number = range( 1, 5 );
        $rating_number = array_combine( $rating_number, $rating_number );

        $this->start_controls_section(
            'section_testimonial',
            [
                'label' => __( 'Testimonial', 'demo-core' )
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'name', 
            [
                'label'       => __( 'Name', 'demo-core' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'default'     => __( 'Lorraine Raines', 'demo-core' )
            ]
        );

        $repeater->add_control(
            'testimonial',
            [
                'label'       => __( 'Testimonial', 'demo-core' ),
                'type'        => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'default'     => __( 'Lorem ipsum dolor amet consec tur elit adicing sed do usmod zx tempor enim minim veniam quis nostrud exer citation.', 'demo-core' )
            ]
        );

        $repeater->add_control(
            'designation', 
            [
                'label'       => __( 'Designation', 'demo-core' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'default'     => __( 'Designer', 'demo-core' )
            ]
        );

        $repeater->add_control(
            'thumb', 
            [
                'label'       => __( 'Reviewer Image', 'demo-core' ),
                'type'        => Controls_Manager::MEDIA,
                'default'     => [
                    'url'     => Utils::get_placeholder_image_src()
                ]
            ]
        );

        $repeater->add_control(
            'rating', 
            [
                'label'       => __( 'Rating', 'demo-core' ),
                'type'        => Controls_Manager::SELECT,
                'default'     => 5,
                'options'     => $rating_number
            ]
        );

        $repeater->add_control(
            'logo', 
            [
                'label'       => __( 'Brand Logo', 'demo-core' ),
                'type'        => Controls_Manager::MEDIA,
                'default'     => [
                    'url'     => Utils::get_placeholder_image_src()
                ],
                'description' => __( 'Only visible at Style 3, 12 & 16.', 'demo-core' )
            ]
        );

        $this->add_control(
            'testimonials',
            [
                'type'      => Controls_Manager::REPEATER,
                'fields'    => $repeater->get_controls(),
                'default'   => [
                    [ 'name'  => __( 'Robert Lane', 'demo-core' ) ],
                    [ 'name'  => __( 'Thomas Lopez', 'demo-core' ) ],
                    [ 'name'  => __( 'Amber Page', 'demo-core' ) ],
                    [ 'name'  => __( 'Ray Sanchez', 'demo-core' ) ]
                ],
                'title_field' => '{{name}}'
            ]
        );

        $this->add_control(
            'settings_separator_before',
            [
                'type' => Controls_Manager::DIVIDER
            ]
        );

        $this->add_control(
            'style',
            [
                'label'   => __( 'Style', 'demo-core' ),
                'type'    => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1'       => __( 'Style 1', 'demo-core' ),
                    '2'       => __( 'Style 2', 'demo-core' ),
                    '3'       => __( 'Style 3', 'demo-core' ),
                    '4'       => __( 'Style 4', 'demo-core' ),
                    '5'       => __( 'Style 5', 'demo-core' ),
                    '6'       => __( 'Style 6', 'demo-core' ),
                    '7'       => __( 'Style 7', 'demo-core' ),
                    '8'       => __( 'Style 8', 'demo-core' ),
                    '9'       => __( 'Style 9', 'demo-core' ),
                    '10'      => __( 'Style 10', 'demo-core' ),
                    '11'      => __( 'Style 11', 'demo-core' ),
                    '12'      => __( 'Style 12', 'demo-core' ),
                    '13'      => __( 'Style 13', 'demo-core' ),
                    '14'      => __( 'Style 14', 'demo-core' ),
                    '15'      => __( 'Style 15', 'demo-core' ),
                    '16'      => __( 'Style 16', 'demo-core' ),
                    '17'      => __( 'Style 17', 'demo-core' ),
                    'card-1'  => __( 'Card 1', 'demo-core' )
                ]
            ]
        );

        $this->add_control(
            'pre_heading',
            [
                'label'       => __( 'Pre Heading', 'demo-core' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'default'     => __( 'TESTIMONIALS' , 'demo-core' ),
                'condition'    => [
                    'style' => ['14', '15', '16']
                ]
            ]
        );

        $this->add_control(
            'heading',
            [
                'label'       => __( 'Heading', 'demo-core' ),
                'type'        => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'default'     => __( 'What Our Students Say' , 'demo-core' ),
                'condition'    => [
                    'style' => ['14', '15', '16']
                ]
            ]
        );

        $this->add_control(
            'sub_heading',
            [
                'label'   => __( 'Sub Heading', 'demo-core' ),
                'type'    => Controls_Manager::WYSIWYG,
                'default' => __( 'Lorem ipsum dolor sit amet consectur adipiscing elit sed eiusmod tempor incididunt labore dolore magna aliquaenim ad minim.' , 'demo-core' ),
                'condition' => [
                    'style' => ['15', '16']
                ]
            ]
        );
        
        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'    => 'thumb_size',
                'default' => 'thumbnail'
            ]
        );

        $this->add_responsive_control(
            'custom_duration',
            [
                'label'        => __( 'Set Animation Duration', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'range'        => [
                    'px'       => [
                        'min'  => 0,
                        'max'  => 150,
                        'step' => 1
                    ]
                ],
                'description'  => __( 'Set custom animation duration in second( unit ).', 'demo-core' ),
                'selectors'    => [
                    '{{WRAPPER}} .tpc-testimonial-style-card-1 .testimonial-card-wrapper' => '-webkit-animation-duration: {{SIZE}}s; -moz-animation-duration: {{SIZE}}s; -ms-animation-duration: {{SIZE}}s; -o-animation-duration: {{SIZE}}s; animation-duration: {{SIZE}}s;'
                ],
                'condition'    => [
                    'style' => 'card-1'
                ]  
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label'        => __( 'Autoplay', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'yes',
                'return_value' => 'yes',
                'condition'    => [
                    'style!' => ['7', '9', '13', 'card-1']
                ]
            ]
        );

        $this->add_control(
            'autoplay_speed',
            [
                'label'        => __( 'Autoplay Speed', 'demo-core' ),
                'type'         => Controls_Manager::NUMBER,
                'placeholder'  => 3000,
                'condition'    => [
                    'style!'   => ['7', '9', '13', 'card-1'],
                    'autoplay' => 'yes'
                ],
                'description'  => __( 'Speed in milliseconds. Example value: 3000', 'demo-core' )
            ]
        );

        $this->add_control(
            'navigation',
            [
                'label'        => __( 'Navigation', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'yes',
                'return_value' => 'yes',
                'condition'    => [
                    'style' => ['6', '9', '10', '11', '12', '14', '15', '16']
                ]
            ]
        );

        $this->add_control(
            'pagination',
            [
                'label'        => __( 'Pagination', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'yes',
                'return_value' => 'yes',
                'condition'    => [
                    'style' => ['2', '3', '4', '5', '8', '17']
                ]
            ]
        );

  		$this->end_controls_section();
	}

    protected function rating( $ratings ) {
        for ( $i = 1; $i <= 5; $i++ ) :
            if ( $ratings >= $i ) :
                $active_class = '<i class="icon-23"></i>';
            else :
                $active_class = '<i class="icon-23 deactive"></i>';
            endif;
            echo $active_class;
        endfor;
    }

	protected function render() {
        $settings = $this->get_settings_for_display();
        $direction = is_rtl() ? 'true' : 'false';

        $this->add_render_attribute( 'wrapper', 'class', 'tpc-testimonial-wrapper tpc-testimonial-wrapper-style-' . esc_attr( $settings['style'] ) );
        $this->add_render_attribute( 'container', 'class', 'tpc-testimonial tpc-testimonial-style-' . esc_attr( $settings['style'] ) );
        $sliderWrapper = 'swiper-wrapper';
        $sliderItem = 'swiper-slide';
        if ( $settings['style'] === 'card-1' ) :
            $sliderWrapper = 'testimonial-card-wrapper';
            $sliderItem = 'testimonial-card-item';
        else :
            $this->add_render_attribute( 'container', 'class', 'swiper swiper-container' );
        endif;

        $this->add_render_attribute( 'swiper', 'class', $sliderWrapper );

        if ( $settings['style'] != 7 || $settings['style'] != 9 || $settings['style'] != 13 || $settings['style'] != 'card-1' ) :
            if ( 'yes' === $settings['autoplay'] ) :
                $this->add_render_attribute( 'swiper', 'data-autoplay', 'true' );
                $this->add_render_attribute( 'swiper', 'data-autoplayspeed', intval( esc_attr( $settings['autoplay_speed'] ) ) );
            endif;
        endif;

        echo '<div ' . $this->get_render_attribute_string( 'wrapper' ) . '>';
            if ( $settings['style'] == 15 || $settings['style'] == 16 ) :
                echo '<div class="demo-row">';
                    echo '<div class="demo-col-lg-5">';
                        echo '<div class="demo-section-heading">';
                            echo $settings['pre_heading'] ? '<span class="pre-heading demo-color-secondary">' . esc_html( $settings['pre_heading'] ) . '</span>' : '';

                            if ( $settings['heading'] ) :
                                echo '<h3 class="heading">' . wp_kses_post( $settings['heading'] ) . '</h3>';
                                echo '<span class="title-shape"><i class="icon-19"></i></span>';
                            endif;
                            
                            if ( ! empty( $settings['sub_heading'] ) ) :
                                echo '<div class="sub-heading">';
                                    echo wp_kses_post( $settings['sub_heading']);
                                echo '</div>';
                            endif;
                        echo '</div>';

                        if ( 'yes' === $settings['navigation'] ) :
                            echo '<div class="swiper-navigation">';
                                echo '<div class="swiper-slide-controls swiper-btn-prv">';
                                    echo '<i class="icon-west"></i>';
                                echo '</div>';
                                echo '<div class="swiper-slide-controls swiper-btn-nxt">';
                                    echo '<i class="icon-east"></i>';
                                echo '</div>';
                            echo '</div>';
                        endif;
                    echo '</div>';

                    echo '<div class="demo-col-lg-7">';
                        echo '<div ' . $this->get_render_attribute_string( 'container' ) . '>';
                            echo '<div ' . $this->get_render_attribute_string( 'swiper' ) . '>';
                                foreach( $settings['testimonials'] as $key => $testimonial ) : 
                                    $image         = $testimonial['thumb'];
                                    $image_src_url = Group_Control_Image_Size::get_attachment_image_src( $image['id'], 'thumb_size', $settings );

                                    if ( empty( $image_src_url ) ) :
                                        $image_url = $image['url']; 
                                    else :
                                        $image_url = $image_src_url;
                                    endif;

                                    $each_item = $this->get_repeater_setting_key('title', 'testimonials', $key);
                                    $item_class = ['tpc-testimonial-item'];
                                    $this->add_render_attribute( $each_item, 'class', $item_class );
                                    $this->add_render_attribute( $each_item, 'class', 'elementor-repeater-item-'. esc_attr( $testimonial['_id'] ) );
                                    echo '<div class="' . esc_attr( $sliderItem ) . '">';
                                        echo '<div ' . $this->get_render_attribute_string( $each_item ) . '>';
                                            include DEMO_PLUGIN_DIR . 'widgets/styles/testimonials/testimonial-' . $settings['style'] . '.php';
                                        echo '</div>';
                                    echo '</div>';
                                endforeach;
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            else :
                echo '<div ' . $this->get_render_attribute_string( 'container' ) . '>';
                    echo '<div ' . $this->get_render_attribute_string( 'swiper' ) . '>';
                        foreach( $settings['testimonials'] as $key => $testimonial ) : 
                            $image         = $testimonial['thumb'];
                            $image_src_url = Group_Control_Image_Size::get_attachment_image_src( $image['id'], 'thumb_size', $settings );

                            if ( empty( $image_src_url ) ) :
                                $image_url = $image['url']; 
                            else :
                                $image_url = $image_src_url;
                            endif;

                            $each_item = $this->get_repeater_setting_key('title', 'testimonials', $key);
                            $item_class = ['tpc-testimonial-item'];
                            $this->add_render_attribute( $each_item, 'class', $item_class );
                            $this->add_render_attribute( $each_item, 'class', 'elementor-repeater-item-'. esc_attr( $testimonial['_id'] ) );
                            echo '<div class="' . esc_attr( $sliderItem ) . '">';
                                echo '<div ' . $this->get_render_attribute_string( $each_item ) . '>';
                                    include DEMO_PLUGIN_DIR . 'widgets/styles/testimonials/testimonial-' . $settings['style'] . '.php';
                                echo '</div>';
                            echo '</div>';
                        endforeach;
                    echo '</div>';

                    if ( $settings['style'] == 2 || $settings['style'] == 3 || $settings['style'] == 4 || $settings['style'] == 5 || $settings['style'] == 8 || $settings['style'] == 17 ) :
                        if ( 'yes' === $settings['pagination'] ) :
                            echo '<div class="swiper-pagination"></div>';
                        endif;
                    endif;

                    if ( $settings['style'] == 14 ) :
                        if ( 'yes' === $settings['navigation'] ) :
                            echo '<div class="swiper-navigation">';
                                echo '<div class="swiper-slide-controls swiper-btn-prv">';
                                    echo '<i class="icon-west"></i>';
                                echo '</div>';
                                echo '<div class="swiper-slide-controls swiper-btn-nxt">';
                                    echo '<i class="icon-east"></i>';
                                echo '</div>';
                            echo '</div>';
                        endif;
                    endif;

                    if ( $settings['style'] == 6 || $settings['style'] == 10 ) :
                        if ( 'yes' === $settings['navigation'] ) :
                            echo '<div class="swiper-navigation">';
                                echo '<div class="swiper-slide-controls swiper-btn-prv">';
                                    echo '<img src="' . DEMO_ASSETS_URL . 'images/slider/icon-left.svg" alt="slider left arrow">';
                                echo '</div>';
                                echo '<div class="swiper-slide-controls swiper-btn-nxt">';
                                    echo '<img src="' . DEMO_ASSETS_URL . 'images/slider/icon-right.svg" alt="slider right arrow">';
                                echo '</div>';
                            echo '</div>';
                        endif;
                    endif;
                echo '</div>';
            endif;

            if ( $settings['style'] == 7 || $settings['style'] == 9 || $settings['style'] == 13 ) :
                echo '<div class="tpc-testimonial-thumb tpc-testimonial-thumb-style-' . esc_attr( $settings['style'] ) . '">';
                    echo '<div class="swiper-wrapper">';
                        foreach( $settings['testimonials'] as $key => $testimonial ) : 
                            $image         = $testimonial['thumb'];
                            $image_src_url = Group_Control_Image_Size::get_attachment_image_src( $image['id'], 'thumb_size', $settings );

                            if ( empty( $image_src_url ) ) :
                                $image_url = $image['url']; 
                            else :
                                $image_url = $image_src_url;
                            endif;
                            echo '<div class="nav-thumb swiper-slide">';
                                echo '<div class="clint-thumb">';
                                    echo '<img src="' . esc_url( $image_url ) . '" class="testimonial-author-avatar" alt="' . Control_Media::get_image_alt( $testimonial['thumb'] ) . '">';
                                echo '</div>';
                            echo '</div>';
                        endforeach;
                    echo '</div>';
                echo '</div>';
            endif;

            if ( $settings['style'] == 9 ) :
                if ( 'yes' === $settings['navigation'] ) :
                    echo '<div class="swiper-slide-controls slide-prev">';
                        echo '<i class="icon-west"></i>';
                    echo '</div>';
                    echo '<div class="swiper-slide-controls slide-next">';
                        echo '<i class="icon-east"></i>';
                    echo '</div>';
                endif;
            endif;

            if ( $settings['style'] == 11 || $settings['style'] == 12 ) :
                if ( 'yes' === $settings['navigation'] ) :
                    echo '<div class="swiper-navigation">';
                        echo '<div class="swiper-slide-controls swiper-btn-prv">';
                            echo '<img src="' . DEMO_ASSETS_URL . 'images/slider/icon-left.svg" alt="slider left arrow">';
                        echo '</div>';
                        echo '<div class="swiper-slide-controls swiper-btn-nxt">';
                            echo '<img src="' . DEMO_ASSETS_URL . 'images/slider/icon-right.svg" alt="slider right arrow">';
                        echo '</div>';
                    echo '</div>';
                endif;
            endif;
        echo '</div>';
    }
}