<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Background;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Widget_Base;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Demo_Elementor_Widget_Demo_Slider extends Widget_Base {

    public function get_name()
    {
        return 'demo-slider-addons';
    }

    public function get_title() {
        return __( 'Demo Advanced Slider', 'demo-core' );
    }
    public function get_keywords() {
        return [ 'slider', 'demo slider', 'custom slider'];
    }
    public function get_icon() {
        return 'demo-icon eicon-post-slider';
    }
    public function get_categories() {
        return [ 'demo_elementor_widgets' ];
    } 
    public function get_help_url() {
        return 'https://thepixelcurve.com/docs/general-widgets/call-to-action-widget/';
    }
    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('Slides', 'demo-core'),
            ]
        );

        $this->add_control(
			'content_column',
			[
				'label' => esc_html__( 'Extra Large Device Column', 'demo-core' ),
				'type' => Controls_Manager::SELECT,
				'default' => '12',
				'options' => [
					'3' => esc_html__( 'Col-3', 'demo-core' ),
					'4' => esc_html__( 'Col-4', 'demo-core' ),
					'5'  => esc_html__( 'Col-5', 'demo-core' ),
					'6' => esc_html__( 'Col-6', 'demo-core' ),
					'12' => esc_html__( 'Col-12', 'demo-core' ),
				],
			]
		);
        $this->add_control(
			'content_column_lg',
			[
				'label' => esc_html__( 'Large Device Column', 'demo-core' ),
				'type' => Controls_Manager::SELECT,
				'default' => '12',
				'options' => [
					'3' => esc_html__( 'Col-3', 'demo-core' ),
					'4' => esc_html__( 'Col-4', 'demo-core' ),
					'5'  => esc_html__( 'Col-5', 'demo-core' ),
					'6' => esc_html__( 'Col-6', 'demo-core' ),
					'12' => esc_html__( 'Col-12', 'demo-core' ),
				],
			]
		);
        $this->add_control(
			'content_column_md',
			[
				'label' => esc_html__( 'Medium Device Column', 'demo-core' ),
				'type' => Controls_Manager::SELECT,
				'default' => '12',
				'options' => [
					'3' => esc_html__( 'Col-3', 'demo-core' ),
					'4' => esc_html__( 'Col-4', 'demo-core' ),
					'5'  => esc_html__( 'Col-5', 'demo-core' ),
					'6' => esc_html__( 'Col-6', 'demo-core' ),
					'12' => esc_html__( 'Col-12', 'demo-core' ),
				],
			]
		);

        $repeater = new Repeater();

        //======================================================================
        // Slider Background
        //======================================================================
        $repeater->start_controls_tabs('reperter_tabs_bg_title_content');

        //======================================================================
        // Slider background repeater
        //======================================================================

        $repeater->start_controls_tab('slider_backgroud_tab', ['label' => __('Background', 'demo-core')]);

        $repeater->add_control(
            'background_image',
            [
                'label'   => __('Choose Image', 'demo-core'),
                'type'    => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );
        $repeater->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'      => 'slider_image_size',
                'default'   => 'full',
                'separator' => 'none',
            ]
        );
        $repeater->add_control(
            'background_size',
            [
                'label' => _x( 'Background Size', 'Background Control', 'demo-core' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'cover',
                'options' => [
                    'cover' => _x( 'Cover', 'Background Control', 'demo-core' ),
                    'contain' => _x( 'Contain', 'Background Control', 'demo-core' ),
                    'auto' => _x( 'Auto', 'Background Control', 'demo-core' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .slick-slide-bg' => 'background-size: {{VALUE}}',
                ],
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'background_image[url]',
                            'operator' => '!=',
                            'value' => '',
                        ],
                    ],
                ],
            ]
        );

        $repeater->add_control(
            'background_position',
            [
                'label' => _x( 'Position', 'Background Position', 'demo-core' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'center center',
                'options' => [
                    'left top' => _x( 'left top', 'Background Position', 'demo-core' ),
                    'left center' => _x( 'left center', 'Background Position', 'demo-core' ),
                    'left bottom' => _x( 'left bottom', 'Background Position', 'demo-core' ),
                    'right top' => _x( 'right top', 'Background Position', 'demo-core' ),
                    'right center' => _x( 'right center', 'Background Position', 'demo-core' ),
                    'right bottom' => _x( 'right bottom', 'Background Position', 'demo-core' ),
                    'center top' => _x( 'center top', 'Background Position', 'demo-core' ),
                    'center center' => _x( 'center center', 'Background Position', 'demo-core' ),
                    'center bottom' => _x( 'center bottom', 'Background Position', 'demo-core' ),
                    'initial' => _x( 'initial', 'Background Position', 'demo-core' ),
                    'inherit' => _x( 'inherit', 'Background Position', 'demo-core' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .demo-slider-background-image' => 'background-size: {{VALUE}}',
                ],
            ]
        );

        $repeater->add_control(
            'background_overlay',
            [
                'label' => __( 'Background Overlay', 'demo-core' ),
                'type' => Controls_Manager::SWITCHER,
                'default' => '',
                'separator' => 'before',
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'background_image[url]',
                            'operator' => '!=',
                            'value' => '',
                        ],
                    ],
                ],
            ]
        );

        $repeater->add_control(
            'background_overlay_color',
            [
                'label' => __( 'Color', 'demo-core' ),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'background_overlay',
                            'value' => 'yes',
                        ],
                    ],
                ],
            ]
        );


        $repeater->end_controls_tab();

//======================================================================
        // Slider tab content
        //======================================================================

        $repeater->start_controls_tab('slider_content_tab', ['label' => __('Content', 'demo-core')]);

        $repeater->add_responsive_control(
            'content_align',
            [
                'label'   => __('Content Alignment', 'demo-core'),
                'type'    => Controls_Manager::CHOOSE,
                'default' => 'left',
                'options' => [
                    'left'   => [
                        'title' => __('Left', 'demo-core'),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'demo-core'),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right'  => [
                        'title' => __('Right', 'demo-core'),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
            ]
        );

        $repeater->add_control(
            'sub_title',
            [
                'label'       => __('Sub Title', 'demo-core'),
                'type'        => Controls_Manager::TEXT,
                'default'     => __('', 'demo-core'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'sub_title_color',
            [
                'label'     => __('Subtitle Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label'       => __('Slider Title', 'demo-core'),
                'type'        => Controls_Manager::TEXTAREA,
                'default'     => __('Choose the right <br> Theme for education', 'demo-core'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'header_tag',
            [
                'label' => __( 'Slider Title HTML Tag', 'demo-core' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                    'div' => 'div',
                    'span' => 'span',
                    'p' => 'p',
                ],
                'default' => 'h1',
            ]
        );
        $repeater->add_control(
            'title_color',
            [
                'label'     => __('Title Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
            ]
        );

        $repeater->add_control(
            'slider_content',
            [
                'label'     => __('Description', 'demo-core'),
                'type'      => Controls_Manager::TEXTAREA,
                'default'   => __("Lorem dummy text of the printing and typesetting industry orem Ipsum has been the industry's standard dummy text.", 'demo-core'),
            ]
        );

        $repeater->add_control(
            'slider_content_color',
            [
                'label'     => __('Description Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',

            ]
        );

        $repeater->end_controls_tab();

        //======================================================================
        // Slider tab button
        //======================================================================
        $repeater->start_controls_tab('slider_button_tab', ['label' => __('Button', 'demo-core')]);

        //======================================================================
        // Slider btn tab one
        //======================================================================

        $repeater->add_control(
            'btn_one_enable',
            [
                'label'        => __('Button Left', 'demo-core'),
                'type'         => Controls_Manager::SWITCHER,
                'default'      => 'yes',
                'label_on'     => __('Show', 'demo-core'),
                'label_off'    => __('Hide', 'demo-core'),
                'return_value' => 'yes',
            ]
        );

        $repeater->add_control(
            'btn_text',
            [
                'label'       => __('Button Left Text', 'demo-core'),
                'type'        => Controls_Manager::TEXT,
                'default'     => __('Contact Us', 'demo-core'),
                'placeholder' => __('Contact Us', 'demo-core'),
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label'       => __('Button Left Link', 'demo-core'),
                'type'        => Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'demo-core'),
                'default'     => [
                    'url' => '#',
                ],
            ]
        );

        //======================================================================
        // Slider btn two tab
        //======================================================================
        $repeater->add_control(
            'btn_two_enable',
            [
                'label'        => __('Button Right', 'demo-core'),
                'type'         => Controls_Manager::SWITCHER,
                'default'      => '',
                'label_on'     => __('Show', 'demo-core'),
                'label_off'    => __('Hide', 'demo-core'),
                'return_value' => 'yes',
            ]
        );

        $repeater->add_control(
            'btn_text_two',
            [
                'label'       => __('Button Right Text', 'demo-core'),
                'type'        => Controls_Manager::TEXT,
                'default'     => __('Get Started', 'demo-core'),
                'placeholder' => __('Get Started', 'demo-core'),
            ]
        );

        $repeater->add_control(
            'link_two',
            [
                'label'       => __('Button Right Link', 'demo-core'),
                'type'        => Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'demo-core'),
                'default'     => [
                    'url' => '#',
                ],
            ]
        );

        $repeater->end_controls_tabs();

        $this->add_control(
            'slider_option',
            [
                'label'       => __('Slider Options', 'demo-core'),
                'type'        => Controls_Manager::REPEATER,
                'show_label'  => true,
                'default'     => [
                    [
                        'title'             => __('Choose the right <br> Theme for education', 'demo-core'),
                        'slider_content'    => "Lorem dummy text of the printing and typesetting industry orem Ipsum has been the industry's standard dummy text.",
                        'slider_image'      => '',
                        'btn-text'          => 'Read More',
                        'btn-link'          => '#',
                        'title_animation'   => 'fadeInLeft',
                        'content_animation' => 'fadeInLeft',
                        'btn_animation'     => 'fadeInLeft',

                    ],
                ],
                'fields'  => $repeater->get_controls(),
                'title_field' => '{{{title}}}',
            ]
        );

        $this->end_controls_section();

        //======================================================================
        // Height & Spacing
        //======================================================================

        $this->start_controls_section(
            'height_space_section',
            [
                'label' => __('Spacing', 'demo-core'),
            ]
        );
        $this->add_control(
            'slider_height_section',
            [
                'label' => __( 'Height & Position', 'demo-core' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'after',
            ]
        );
        $this->add_responsive_control(
            'slider_height',
            [
                'label' => __( 'Height', 'demo-core' ),
                'description' => __('Keep blank value for the default full screen 100vh', 'demo-core'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'vh' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 100,
                        'max' => 1000,
                    ],
                ],
                'size_units' => [ 'vh','px', ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider, .demo-slider .slide' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );
        $this->add_responsive_control(
            'caption_position',
            [
                'label'       => __('Content Position', 'demo-core'),
                'type'        => Controls_Manager::SLIDER,
                'description' => __('Blank value for center position', 'demo-core'),
                'range'       => [
                    'px' => [
                        'min' => -500,
                        'max' => 500,
                    ],
                ],
                'selectors'   => [
                    '{{WRAPPER}} .demo-slider .content-box' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'left_right_space',
            [
                'label'       => __('Left/Right Space', 'demo-core'),
                'type'        => Controls_Manager::SLIDER,
                'description' => __('It will be work for title, contest and button all sections', 'demo-core'),
                'range'       => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                    ],
                ],
                'selectors'   => [
                    '{{WRAPPER}} .demo-slider .content-box' => 'padding-left: {{SIZE}}{{UNIT}}; padding-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'title_position_section',
            [
                'label' => __( 'Title Spacing', 'demo-core' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'after',
            ]
        );
        $this->add_responsive_control(
            'title_spacing',
            [
                'label'     => __('Spacing Left/Right', 'demo-core'),
                'type'      => Controls_Manager::SLIDER,
                'default'   => [
                    'size' => 0,
                ],
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 800,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box.text-left .slider-title' => 'padding-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .demo-slider .content-box.text-right .slider-title' => 'padding-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'content_spacing_center',
            [
                'label'     => __('Content Spacing for Center Align', 'demo-core'),
                'type'      => Controls_Manager::SLIDER,
                'default'   => [
                    'size' => 20,
                ],
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 800,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box.text-center .slider-title' => 'padding-right: {{SIZE}}{{UNIT}}; padding-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_content_spacing',
            [
                'label'     => __('Content Spacing', 'demo-core'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .slider-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'content_spacing_section',
            [
                'label' => __( 'Content Spacing', 'demo-core' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'after',
            ]
        );
        $this->add_responsive_control(
            'content_spacing',
            [
                'label'     => __('Content Spacing Left/Right Align', 'demo-core'),
                'type'      => Controls_Manager::SLIDER,
                'default'   => [
                    'size' => 570,
                ],
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 800,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box.text-left .demo-slider-content' => 'padding-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .demo-slider .content-box.text-right .demo-slider-content' => 'padding-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_spacing_ccenter',
            [
                'label'     => __('Content Spacing for Center Align', 'demo-core'),
                'type'      => Controls_Manager::SLIDER,
                'default'   => [
                    'size' => 200,
                ],
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 800,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box.text-center .demo-slider-content' => 'padding-right: {{SIZE}}{{UNIT}}; padding-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'content_button_spacing',
            [
                'label'     => __('Content Button Spacing', 'demo-core'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-content ' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
         $this->end_controls_section();

         //======================================================================
        // Shape Options
        //======================================================================

         $this->start_controls_section(
            'slider_shape_section',
            [
                'label' => __('Shape', 'demo-core'),
            ]
        );
        
        $this->add_control(
            'shape_control',
            [
                'label' => esc_html__( 'Add Shape?', 'demo-core' ),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );
        
         $this->end_controls_section();

         //======================================================================
        // Global Options
        //======================================================================

        $this->start_controls_section(
            'section_global_option',
            [
                'label' => __('Global Options', 'demo-core'),
               // 'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'infinite_loop',
            [
                'label'        => __( 'Infinite Loop', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'yes',
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'slarrows',
            [
                'label'        => __( 'Navigation', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'yes',
                'return_value' => 'yes',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'sl_pagination',
            [
                'label'        => __( 'Pagination', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'no',
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'speed_animation_section',
            [
                'label' => __( 'Speed & Animation', 'demo-core' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'after',
            ]
        );

        $this->add_control(
            'slautolay',
            [
                'label' => esc_html__( 'Auto Play', 'demo-core' ),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'slautoplay_speed',
            [
                'label' => __('Autoplay speed', 'demo-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 12000,
                'separator' => 'before',
            ]
        );


        $this->add_control(
            'slanimation_speed',
            [
                'label' => __('Autoplay animation speed', 'demo-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 12000,
            ]
        );
        $this->add_control(
            'slpause_on_hover',
            [
                'type' => Controls_Manager::SWITCHER,
                'label_off' => __('No', 'demo-core'),
                'label_on' => __('Yes', 'demo-core'),
                'return_value' => 'yes',
                'default' => 'no',
                'label' => __('Pause on Hover', 'demo-core'),
            ]
        );
        $this->add_control(
            'pause_on_interaction',
            [
                'label'        => __( 'Pause On Interaction', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'no',
                'return_value' => 'yes',
                
            ]
        );
        $this->add_control(
            'slmouse_drag',
            [
                'type' => Controls_Manager::SWITCHER,
                'label_off' => __('No', 'demo-core'),
                'label_on' => __('Yes', 'demo-core'),
                'return_value' => 'yes',
                'default' => 'no',
                'label' => __('Mouse Drag', 'demo-core'),
            ]
        );
        $this->add_control(
            'sltouch_drag',
            [
                'type' => Controls_Manager::SWITCHER,
                'label_off' => __('No', 'demo-core'),
                'label_on' => __('Yes', 'demo-core'),
                'return_value' => 'yes',
                'default' => 'no',
                'label' => __('Touch Drag', 'demo-core'),
            ]
        );

        $this->add_control(
            'global_bg_section',
            [
                'label' => __( 'Slider Gradient Overlay', 'demo-core' ),
                'description' => __('Using this option individual overlay will be override', 'demo-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'after',
            ]
        );
        //Gradient          
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'background_a',
                'label' => __( 'Gradient Overlay', 'demo-core' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .demo-slider-background-overlay',
            ]
        );
        
         $this->end_controls_section();

         //======================================================================
        // Slider Title Style
        //======================================================================

        $this->start_controls_section(
            'title_style',
            [
                'label' => __('Title', 'demo-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'label'    => __('Typography', 'demo-core'),
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
                ],
                'selector' => '{{WRAPPER}} .demo-slider .content-box .slider-title',
            ]
        );

        $this->add_responsive_control(
            'title_top_space',
            [
                'label' => __( 'Title Top Space', 'demo-core' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .slider-title' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_bottom_space',
            [
                'label' => __( 'Title Bottom Space', 'demo-core' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .slider-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'title_span_color',
            [
                'label'     => __('Span Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .slider-title span' => 'color: {{VALUE}}',
                ],
                'separator' => 'before',
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_span_typography',
                'label'    => __('Span Typography', 'demo-core'),
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
                ],
                'selector' => '{{WRAPPER}} .demo-slider .content-box .slider-title span',
            ]
        );

        $this->end_controls_section();


         //======================================================================
        // Slider Title Style
        //======================================================================

        $this->start_controls_section(
            'subtitle_style',
            [
                'label' => __('Subtitle', 'demo-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'subtitle_typography',
                'label'    => __('Subtitle Typography', 'demo-core'),
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
                ],
                'selector' => '{{WRAPPER}} .demo-slider .content-box .demo-slider-subtitle',
            ]
        );

        $this->end_controls_section();

        //======================================================================
        // Slider Content Style
        //======================================================================

        $this->start_controls_section(
            'content_style',
            [
                'label' => __('Description Text', 'demo-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'description_bottom_space',
            [
                'label' => __( 'Description Bottom Space', 'demo-core' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-content' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'content_typography',
                'label'    => __('Description Text Typography', 'demo-core'),
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_TEXT,
                ],
                'selector' => '{{WRAPPER}} .demo-slider .content-box .demo-slider-content',
            ]
        );
        $this->end_controls_section();

        //======================================================================
        // Slider Content box 
        //======================================================================

        $this->start_controls_section(
            'content_box_style',
            [
                'label' => __('Content Box', 'demo-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
			'content_background_options',
			[
				'label' => esc_html__( 'Background', 'demo-core' ),
				'type' => Controls_Manager::HEADING,
				// 'separator' => 'before',
			]
		);

        $this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'content_box_background',
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .demo-slider .content-box',
			]
		);

        $this->add_control(
			'content_box_margin',
			[
				'label' => esc_html__( 'Margin', 'demo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .demo-slider .content-box' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

        $this->add_control(
			'content_box_padding',
			[
				'label' => esc_html__( 'Padding', 'demo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .demo-slider .content-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'content_box_border',
				'selector' => '{{WRAPPER}} .demo-slider .content-box',
			]
		);
        $this->add_control(
			'content_box_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'demo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .demo-slider .content-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();


        //======================================================================
        // Button style one
        //======================================================================
        $this->start_controls_section(
            'section_style',
            [
                'label' => __('Button Left', 'demo-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'typography',
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
                ],
                'selector' => '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.left-btn',
            ]
        );

        $this->start_controls_tabs('tabs_button_style');

        $this->start_controls_tab(
            'tab_button_normal',
            [
                'label' => __('Normal', 'demo-core'),
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label'     => __('Text Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.left-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'background_color',
            [
                'label'     => __('Background Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.left-btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_border_color_one',
            [
                'label'     => __('Border Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'condition' => [
                    'border_border!' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.left-btn' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_button_hover',
            [
                'label' => __('Hover', 'demo-core'),
            ]
        );

        $this->add_control(
            'hover_color',
            [
                'label'     => __('Text Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.left-btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_background_hover_color',
            [
                'label'     => __('Background Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.left-btn:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_border_color',
            [
                'label'     => __('Border Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'condition' => [
                    'border_border!' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.left-btn:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'border',
                'placeholder' => '1px',
                'default'     => '1px',
                'selector'    => '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.left-btn',
                'separator'   => 'before',
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label'      => __('Border Radius', 'demo-core'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.left-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'button_box_shadow',
                'selector' => '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.left-btn',
            ]
        );

        $this->add_responsive_control(
            'text_padding',
            [
                'label'      => __('Padding', 'demo-core'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.left-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );

        $this->add_control(
            'space_btween_button',
            [
                'label'     => __('Button Space Between', 'demo-core'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 60,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.left-btn' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        //======================================================================
        // Button Style two
        //======================================================================
        $this->start_controls_section(
            'section_style_two',
            [
                'label' => __('Button Right', 'demo-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'typography_two',
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
                ],
                'selector' => '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.right-btn',
            ]
        );

        $this->start_controls_tabs('tabs_button_style_two');

        $this->start_controls_tab(
            'tab_button_normal_two',
            [
                'label' => __('Normal', 'demo-core'),
            ]
        );

        $this->add_control(
            'button_text_color_two',
            [
                'label'     => __('Text Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.right-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'background_color_two',
            [
                'label'     => __('Background Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.right-btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_button_hover_two',
            [
                'label' => __('Hover', 'demo-core'),
            ]
        );

        $this->add_control(
            'hover_color_two',
            [
                'label'     => __('Text Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.right-btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_background_hover_color_two',
            [
                'label'     => __('Background Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.right-btn:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_border_color_two',
            [
                'label'     => __('Border Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'condition' => [
                    'border_border!' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.right-btn:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'border_two',
                'placeholder' => '1px',
                'default'     => '1px',
                'selector'    => '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.right-btn',
                'separator'   => 'before',
            ]
        );

        $this->add_control(
            'border_radius_two',
            [
                'label'      => __('Border Radius', 'demo-core'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.right-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'button_box_shadow_two',
                'selector' => '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.right-btn',
            ]
        );

        $this->add_responsive_control(
            'text_padding_two',
            [
                'label'      => __('Padding', 'demo-core'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .demo-slider .content-box .demo-slider-btn .rep-btn.right-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );

        $this->end_controls_section();

        //======================================================================
        // Shape Style
        //======================================================================
        $this->start_controls_section(
            'shape_style',
            [
                'label' => __('Shape', 'demo-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        // Shape 1
        $this->add_control(
            'shape_a',
            [
                'label' => __( 'Shape A', 'demo-core' ),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'shape_a_background',
                'label' => __( 'Shape A Background', 'demo-core' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .demo-slider .shape-1',
            ]
        );

        $this->add_responsive_control(
            'shape_a_pos_x',
            [
                'label' => __( 'Position X', 'demo-core' ),
                'description' => __('', 'demo-core'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    '%' => [
                        'min' => -100,
                        'max' => 300,
                    ],
                    'px' => [
                        'min' => -1000,
                        'max' => 1000,
                    ],
                ],
                'size_units' => [ '%','px', ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .shape-1' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'shape_a_pos_y',
            [
                'label' => __( 'Position Y', 'demo-core' ),
                'description' => __('', 'demo-core'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    '%' => [
                        'min' => -100,
                        'max' => 300,
                    ],
                    'px' => [
                        'min' => -1000,
                        'max' => 1000,
                    ],
                ],
                'size_units' => [ '%','px', ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .shape-1' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Shape 2
        $this->add_control(
            'shape_b',
            [
                'label' => __( 'Shape B', 'demo-core' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'shape_b_background',
                'label' => __( 'Shape B Background', 'demo-core' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .demo-slider .shape-2',
            ]
        );

        $this->add_responsive_control(
            'shape_b_pos_x',
            [
                'label' => __( 'Position X', 'demo-core' ),
                'description' => __('', 'demo-core'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    '%' => [
                        'min' => -100,
                        'max' => 300,
                    ],
                    'px' => [
                        'min' => -1000,
                        'max' => 1000,
                    ],
                ],
                'size_units' => [ '%','px', ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .shape-2' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'shape_b_pos_y',
            [
                'label' => __( 'Position Y', 'demo-core' ),
                'description' => __('', 'demo-core'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    '%' => [
                        'min' => -100,
                        'max' => 300,
                    ],
                    'px' => [
                        'min' => -1000,
                        'max' => 1000,
                    ],
                ],
                'size_units' => [ '%','px', ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .shape-2' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Shape 3
        $this->add_control(
            'shape_c',
            [
                'label' => __( 'Shape C', 'demo-core' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'shape_c_background',
                'label' => __( 'Shape C Background', 'demo-core' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .demo-slider .shape-3',
            ]
        );

        $this->add_responsive_control(
            'shape_c_pos_x',
            [
                'label' => __( 'Position X', 'demo-core' ),
                'description' => __('Keep blank value for the default full screen 100vh', 'demo-core'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    '%' => [
                        'min' => -100,
                        'max' => 300,
                    ],
                    'px' => [
                        'min' => -1000,
                        'max' => 1000,
                    ],
                ],
                'size_units' => [ '%','px', ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .shape-3' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'shape_c_pos_y',
            [
                'label' => __( 'Position Y', 'demo-core' ),
                'description' => __('Keep blank value for the default full screen 100vh', 'demo-core'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    '%' => [
                        'min' => -100,
                        'max' => 300,
                    ],
                    'px' => [
                        'min' => -1000,
                        'max' => 1000,
                    ],
                ],
                'size_units' => [ '%','px', ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .shape-3' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Shape 4
        $this->add_control(
            'shape_d',
            [
                'label' => __( 'Shape D', 'demo-core' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'shape_d_background',
                'label' => __( 'Shape D Background', 'demo-core' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .demo-slider .shape-4',
            ]
        );

        $this->add_responsive_control(
            'shape_d_pos_x',
            [
                'label' => __( 'Position X', 'demo-core' ),
                'description' => __('Keep blank value for the default full screen 100vh', 'demo-core'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    '%' => [
                        'min' => -100,
                        'max' => 300,
                    ],
                    'px' => [
                        'min' => -1000,
                        'max' => 1000,
                    ],
                ],
                'size_units' => [ '%','px', ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .shape-4' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'shape_d_pos_y',
            [
                'label' => __( 'Position Y', 'demo-core' ),
                'description' => __('Keep blank value for the default full screen 100vh', 'demo-core'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    '%' => [
                        'min' => -100,
                        'max' => 300,
                    ],
                    'px' => [
                        'min' => -1000,
                        'max' => 1000,
                    ],
                ],
                'size_units' => [ '%','px', ],
                'selectors' => [
                    '{{WRAPPER}} .demo-slider .shape-4' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();




        // ==== Nav button ===

        $this->start_controls_section(
            'section_nav_style',
            [
                'label' => __('Nav Arrow', 'demo-core'),
               'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

            $this->start_controls_tabs('nav_style_tabs');

                $this->start_controls_tab(
                    'nav_style_normal_tab',
                    [
                        'label' => __( 'Normal', 'demo-core' ),
                    ]
                );

                    $this->add_control(
                        'nav_icon_color',
                        [
                            'label' => __( 'Icon', 'demo-core' ),
                            'type' => Controls_Manager::COLOR,
                            'default'=>'',
                            'selectors' => [
                                '{{WRAPPER}} .demo-slider .swiper-button-next:after, .demo-slider .swiper-button-prev:after' => 'color: {{VALUE}};',
                            ],
                        ]
                    );                    $this->add_control(
                        'nav_border_color',
                        [
                            'label' => __( 'Border', 'demo-core' ),
                            'type' => Controls_Manager::COLOR,
                            'default'=>'',
                            'selectors' => [
                                '{{WRAPPER}} .demo-slider .swiper-button-next:after, .demo-slider .swiper-button-prev:after' => 'border: 2px solid {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_control(
                        'nav_bg_color',
                        [
                            'label'     => __('Background', 'demo-core'),
                            'type'      => Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .demo-slider .swiper-button-next:after' => 'background-color: {{VALUE}};',
                                '{{WRAPPER}} .demo-slider .swiper-button-prev:after' => 'background-color: {{VALUE}};',
                            ],
                        ]
                    );
                $this->end_controls_tab();

                $this->start_controls_tab(
                    'nav_style_hover_tab',
                    [
                        'label' => __( 'Hover', 'demo-core' ),
                    ]
                );
                $this->add_control(
                    'nav_icon_hover_color',
                    [
                        'label' => __( 'Icon', 'demo-core' ),
                        'type' => Controls_Manager::COLOR,
                        'default'=>'',
                        'selectors' => [
                            '{{WRAPPER}} .demo-slider .swiper-button-next:hover:after, .demo-slider .swiper-button-prev:hover:after' => 'color: {{VALUE}};',
                        ],
                    ]
                );
                $this->add_control(
                    'nav_border_hover_color',
                    [
                        'label' => __( 'Border', 'demo-core' ),
                        'type' => Controls_Manager::COLOR,
                        'default'=>'',
                        'selectors' => [
                            '{{WRAPPER}} .demo-slider .swiper-button-next:hover:after, .demo-slider .swiper-button-prev:hover:after' => 'border: 2px solid {{VALUE}};',
                        ],
                    ]
                );
                $this->add_control(
                    'nav_bg_hover_color',
                    [
                        'label'     => __('Background', 'demo-core'),
                        'type'      => Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .demo-slider .swiper-button-next:hover:after' => 'background-color: {{VALUE}};',
                            '{{WRAPPER}} .demo-slider .swiper-button-prev:hover:after' => 'background-color: {{VALUE}};',
                        ],
                    ]
                );
                $this->end_controls_tab(); // Hover Tab end

            $this->end_controls_tabs();
    
        $this->end_controls_section();

    }

    protected function render( $instance = [] ) {
        $settings   = $this->get_settings_for_display();

        // Column Setting
        $col_xl = $settings['content_column'];
        $col_lg = $settings['content_column_lg'];
        $col_md = $settings['content_column_md'];


        //Pagination Active Class
        $pg_class = ( $settings['sl_pagination'] == 'yes' ) ? ('demo-pagination'):('');
        //Pagination Active Class
        $navi_class = ( $settings['slarrows'] == 'yes' ) ? ('demo-navigation'):('');

        $slider_settings = [
            'arrows' => ('yes' === $settings['slarrows']),
            'autoplay' => ('yes' === $settings['slautolay']),
            'infinite_loop' => ('yes' === $settings['infinite_loop']),
            'autoplay_speed' => absint($settings['slautoplay_speed']),
            'animation_speed' => absint($settings['slanimation_speed']),
            'pause_on_hover' => ('yes' === $settings['slpause_on_hover']),
            'pause_on_interaction' => ('yes' === $settings['pause_on_interaction']),
            'mouse_drag' => ('yes' === $settings['slmouse_drag']),
            'touch_drag' => ('yes' === $settings['sltouch_drag']),
        ];

        $slider_settings = array_merge( $slider_settings );

        $this->add_render_attribute( 'wrapper', 'class', 'demo-advance-slider-active '.$pg_class.' '.$navi_class);
        // Js data pass
        $this->add_render_attribute( 'wrapper', 'data-settings', wp_json_encode( $slider_settings ) );

        $sliderWrapper = 'swiper-wrapper';
        $sliderItem = 'swiper-slide';
       
        $this->add_render_attribute( 'container', 'class', 'tpc-slider-carousel');
        $this->add_render_attribute( 'container', 'class', 'swiper swiper-container' );

        $this->add_render_attribute( 'swiper', 'class', $sliderWrapper );

        if ( 'yes' === $settings['slautolay'] ) :
            $this->add_render_attribute( 'swiper', 'data-autoplay', 'true' );
            $this->add_render_attribute( 'swiper', 'data-autoplayspeed', intval( esc_attr( $settings['slautoplay_speed'] ) ) );
        endif;


        echo '<div class="demo-slider">';

            echo '<div ' . $this->get_render_attribute_string( 'wrapper' ) . '>';
                echo '<div ' . $this->get_render_attribute_string( 'container' ) . '>';
                    echo '<div ' . $this->get_render_attribute_string( 'swiper' ) . '>';
                    $i = 0;
                        foreach($settings['slider_option'] as $key => $slider){
                            $active = $i == 0 ? 'active' : '';
                            $each_item = $this->get_repeater_setting_key('title', 'slider_option', $key);
                            $item_class = ['item-wrap'];
                            $this->add_render_attribute( $each_item, 'class', $item_class );
                            $this->add_render_attribute( $each_item, 'class', 'elementor-repeater-item-'. esc_attr( $slider['_id'] ) );
                            echo '<div class="' . esc_attr( $sliderItem ) . '">';
                                echo '<div ' . $this->get_render_attribute_string( $each_item ) . '>';
                                    //main hero
                                    $overlay_color = ($slider['background_overlay_color']) ? ('style="background-color:'.$slider['background_overlay_color'].'"') : ('');
                                    $subtitle_color = ($slider['sub_title_color']) ? ('style="color:'.$slider['sub_title_color'].'"') : ('');
                                    $title_color = ($slider['title_color']) ? ('style="color:'.$slider['title_color'].'"') : ('');
                                    $content_color = ($slider['slider_content_color']) ? ('style="color:'.$slider['slider_content_color'].'"') : ('');
                                    $title_tag = esc_attr($slider['header_tag']) ;
                                    // image url with image size
                                    $image_src = wp_get_attachment_image_src( $slider['background_image']['id'], $slider['slider_image_size_size'] );
                                    //$bg_url = esc_url($image_src[0]);
                                    $bg_img_url = ($slider['background_image']['id']) ? ('background-image: url('.esc_url($image_src[0]).');') : ('background-image: unset;');
                                    $bg_size = ($slider['background_size']) ? ('background-size: '.$slider['background_size']) : ('');
                                                                 
                                    // var_dump($slider['background_image']);
                                    $bg_pos = ($slider['background_position']) ? ('background-position: '.$slider['background_position']) : ('');
                                    
                                    echo '<div class="slide" style="'.$bg_img_url.' '.$bg_size.'; '.$bg_pos.';">';
                                        echo '<div class="demo-slider-background-overlay" '.$overlay_color.'></div>';
                                        if($settings['shape_control'] == 'yes'){
                                            echo '<div class="shape-1"></div>';
                                            echo '<div class="shape-2"></div>';
                                            echo '<div class="shape-3"></div>';
                                            echo '<div class="shape-4"></div>';
                                        };
                                        echo '<div class="container">';
                                            echo '<div class="row demo-row">';
                                                echo '<div class="demo-col-xl-'.$col_xl.' demo-col-lg-'.$col_lg.' demo-col-md-'.$col_md.' demo-col-sm-12 content-column">';
                                                    echo '<div class="content-box text-'.$slider['content_align'].'">';
                                                        echo '<h3 class="demo-slider-subtitle" '.$subtitle_color.'>'.$slider['sub_title'].'</h3>';
                                                        echo '<'.$title_tag.' class="slider-title" '.$title_color.'>';
                                                            echo $slider['title'];
                                                        echo '</'.$title_tag.'>';

                                                        echo '<div class="demo-slider-content" '.$content_color.'>'.$slider['slider_content'].'</div>';

                                                        echo '<div class="button-box demo-slider-btn">';
                                                            if($slider['btn_one_enable']){
                                                                echo '<div class="slider-btn-left">';
                                                                    $link_1 = $slider['link']['url'];
                                                                    $is_external_1 = ($slider['link']["is_external"] == 'on') ? ('target="_blank" ') : ('');
                                                                    echo '<a href="'.$link_1.'" '.$is_external_1.'class="rep-btn left-btn"'.'>'.$slider['btn_text'].'</a>';
                                                                echo '</div>';
                                                            }
                                                            if($slider['btn_two_enable']){
                                                                echo '<div class="slider-btn-right">';
                                                                    $link_2 = $slider['link_two']['url'];
                                                                    $is_external_2 = ($slider['link_two']["is_external"] == 'on') ? ('target="_blank" ') : ('');
                                                                    echo '<a href="'.$link_2.'" '.$is_external_2.'class="rep-btn right-btn"'.'>'.$slider['btn_text_two'].'</a>';
                                                                echo '</div>';
                                                            }

                                                        echo '</div>';
                                                    echo '</div>';
                                                echo '</div>';
                                            echo '</div>';
                                        echo '</div>';
                                    echo '</div>';

                                    //main hero end
                                echo '</div>';
                            echo '</div>';
                            $i++;
                        };
                    echo '</div>';
                echo '</div>';

                if ( 'yes' === $settings['sl_pagination'] ) :
                    echo '<div class="slider-pagination swiper-pagination"></div>';
                endif;
                if ( 'yes' === $settings['slarrows'] ) :
                    echo '<div class="slider-next"><i class="flaticon-next"></i></div>
                    <div class="slider-prev"><i class="flaticon-back-1"></i></div>';
                endif;
            echo '</div>';

        echo '</div>';


    }

}

