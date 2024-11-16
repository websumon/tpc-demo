<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Control_Media;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; 
class Slider extends Widget_Base {
   
	public function get_name() {
		return 'demo-slider';
	}

	public function get_title() {
		return __( 'Slider', 'demo-core' );
	}

	public function get_icon() {
		return 'demo-elementor-icon eicon-slider-full-screen';
	}

	public function get_keywords() {
		return [ 'demo', 'slider', 'carousel', 'image', 'slider full screen' ];
	}

	public function get_categories() {
		return [ 'demo_elementor_widgets' ];
	}

    // =========== Register Controls ===========
	protected function register_controls() {

        $this->start_controls_section(
            'section_slider',
            [
                'label' => __( 'Slider', 'demo-core' )
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'title', 
            [
                'label'       => __( 'Title', 'demo-core' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'default'     => __( 'Lorraine Raines', 'demo-core' )
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label'       => __( 'Description', 'demo-core' ),
                'type'        => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'default'     => __( 'Lorem ipsum dolor amet consec tur elit adicing sed do usmod zx tempor enim minim veniam quis nostrud exer citation.', 'demo-core' )
            ]
        );

        $repeater->add_control(
            'thumb', 
            [
                'label'       => __( 'Image', 'demo-core' ),
                'type'        => Controls_Manager::MEDIA,
                'default'     => [
                    'url'     => Utils::get_placeholder_image_src()
                ]
            ]
        );

        $this->add_control(
            'sliders',
            [
                'type'      => Controls_Manager::REPEATER,
                'fields'    => $repeater->get_controls(),
                'default'   => [
                    [ 'title'  => __( 'Robert Lane', 'demo-core' ) ],
                    [ 'title'  => __( 'Thomas Lopez', 'demo-core' ) ],
                    [ 'title'  => __( 'Amber Page', 'demo-core' ) ],
                    [ 'title'  => __( 'Ray Sanchez', 'demo-core' ) ]
                ],
                'title_field' => '{{title}}'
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
                    '1'   => __( 'Style 1', 'demo-core' ),
                    '2'   => __( 'Style 2', 'demo-core' ),
                    '3'   => __( 'Style 3', 'demo-core' )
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

  		$this->end_controls_section();
	}

    // =========== Render ===========
	protected function render() {
        $settings = $this->get_settings_for_display();
        $direction = is_rtl() ? 'true' : 'false';

        $this->add_render_attribute( 'container', 'class', 'tpc-slider-wrapper tpc-slider-style-' . esc_attr( $settings['style'] ) );
        $this->add_render_attribute( 'container', 'class', 'swiper swiper-container' );

        $sliderWrapper = 'swiper-wrapper';
        $sliderItem = 'swiper-slide';

        $this->add_render_attribute( 'swiper', 'class', $sliderWrapper );

        include DEMO_PLUGIN_DIR . 'widgets/styles/sliders/slider-' . $settings['style'] . '.php';

        // echo '<div ' . $this->get_render_attribute_string( 'container' ) . '>';
        //     echo '<div ' . $this->get_render_attribute_string( 'swiper' ) . '>';
        //         foreach( $settings['sliders'] as $key => $slider ) : 
        //             $image         = $slider['thumb'];
        //             $image_src_url = Group_Control_Image_Size::get_attachment_image_src( $image['id'], 'thumb_size', $settings );

        //             if ( empty( $image_src_url ) ) :
        //                 $image_url = $image['url']; 
        //             else :
        //                 $image_url = $image_src_url;
        //             endif;

        //             $each_item = $this->get_repeater_setting_key('title', 'sliders', $key);
        //             $item_class = ['tpc-slider-item'];
        //             $this->add_render_attribute( $each_item, 'class', $item_class );
        //             $this->add_render_attribute( $each_item, 'class', 'elementor-repeater-item-'. esc_attr( $slider['_id'] ) );
        //             echo '<div class="' . esc_attr( $sliderItem ) . '">';
        //                 echo '<div ' . $this->get_render_attribute_string( $each_item ) . '>';
        //                     echo $slider['title'];
        //                     // include DEMO_PLUGIN_DIR . 'widgets/styles/sliders/slider-' . $settings['style'] . '.php';
        //                 echo '</div>';
        //             echo '</div>';
        //         endforeach;
        //     echo '</div>';
        // echo '</div>';
        ?>


        <?php
    }
}