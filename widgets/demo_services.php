<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Group_Control_Typography;
use \Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use \Elementor\Group_Control_Border;
use \Elementor\Utils;
use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class demo_Elementor_Widget_Services_Box extends Widget_Base {

    public function get_name()
    {
        return 'demo-services-box';
    }

    public function get_title()
    {
        return __('Services', 'demo-core');
    }

    public function get_icon()
    {
        return 'demo-icon eicon-posts-carousel';
    }

    public function get_categories()
    {
        return ['demo-core'];
    }

    public function get_script_depends()
    {
        return [
            'demo-active',
        ];
    }

    protected function register_controls()
    {

        $this->start_controls_section(
            'carosul_content',
            [
                'label' => __('Content', 'demo-core'),
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'icon_image',
            [
                'label'   => __('Choose Your Image', 'demo-core'),
                'type'    => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ]
            ]
        );
        $repeater->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'      => 'icon_imagesize',
                'default'   => 'full',
                'separator' => 'none',
            ]
        );
        $repeater->add_control(
            'b_icon_image',
            [
                'label'   => __('Icon Image', 'demo-core'),
                'type'    => Controls_Manager::MEDIA,
                'default' => [
                    'url' => plugins_url('/demo-core/assets/images/ba.png'),
                ],
            ]
        );
        $repeater->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'      => 'b_icon_imagesize',
                'default'   => 'full',
                'separator' => 'none',
            ]
        );
        $repeater->add_control(
            'services_title',
            [
                'label'       => __('Service Title', 'demo-core'),
                'type'        => Controls_Manager::TEXT,
                'placeholder' => __('Science', 'demo-core'),
            ]
        );
        $repeater->add_control(
            'content',
            [
                'label'       => __('Content', 'demo-core'),
                'type'        => Controls_Manager::TEXT,
                'default' => 'You can start and finish one of these popular courses in under a day - for free! Check out the list below',
            ]
        );
        $repeater->add_control(
            'link',
            [
                'label'       => __('Title Link', 'demo-core'),
                'type'        => Controls_Manager::URL,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('https://your-link.com', 'demo-core'),
                'default'     => [
                    'url' => '#',
                ],
                'separator'   => 'before',
            ]
        );
        $repeater->add_control(
            'bg_colors',
            [
                'label'   => __('Background Color', 'demo-core'),
                'type'    => Controls_Manager::COLOR,
                'default' => '',
            ]
        );

        $repeater->end_controls_tab();

        $this->add_control(
            'icon_image_list',
            [
                'type'        => Controls_Manager::REPEATER,
                'fields'  => $repeater->get_controls(),
                'default'     => [

                    [
                        'services_title' => __('Service Title', 'demo-core'),
                    ],

                ],
                'title_field' => '{{{ services_title }}}',
            ]
        );

        $this->add_control(
            'carousel_on_off',
            [
                'label'        => __('Carousel', 'demo-core'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __('On', 'demo-core'),
                'label_off'    => __('Off', 'demo-core'),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->end_controls_section();

        // Slider setting
        $this->start_controls_section(
            'carosul_slider_option',
            [
                'label'     => __('Carousel Option', 'demo-core'),
                'condition' => [
                    'carousel_on_off' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'infinite_loop',
            [
                'label'        => __( 'Infinite Loop', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'no',
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'item_gap',
            [
                'label'        => __( 'Item Gap', 'demo-core' ),
                'type'         => Controls_Manager::NUMBER,
                'placeholder'  => 20,
                'description'  => __( 'Gap for each item in px. Example value: 20', 'demo-core' )
            ]
        );

        $this->add_control(
            'slitems',
            [
                'label'        => __( 'Item Per View', 'demo-core' ),
                'type'         => Controls_Manager::NUMBER,
                'placeholder'  => 3,
                'description'  => __( 'Numbers of item showed. Example value: 2', 'demo-core' )
            ]
        );

        $this->add_control(
            'slcentermode',
            [
                'label'        => __( 'Center Slides', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'no',
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'slautolay',
            [
                'label'        => __( 'Autoplay', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'yes',
                'return_value' => 'yes',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'slautoplay_speed',
            [
                'label'        => __( 'Autoplay Speed', 'demo-core' ),
                'type'         => Controls_Manager::NUMBER,
                'placeholder'  => 3000,
                'condition'    => [
                    'slautolay' => 'yes'
                ],
                'description'  => __( 'Speed in milliseconds. Example value: 3000', 'demo-core' )
            ]
        );

        $this->add_control(
            'slpause_on_hover',
            [
                'label'        => __( 'Pause On Hover', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'yes',
                'return_value' => 'yes',
                
            ]
        );

        $this->add_control(
            'pause_on_interaction',
            [
                'label'        => __( 'Pause On Interaction', 'demo-core' ),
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
                'default'      => 'no',
                'return_value' => 'yes',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'sldots',
            [
                'label'        => __( 'Pagination', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'yes',
                'return_value' => 'yes',
            ]
        );

        //Tablet Breakpoints Controls 
        $this->add_control(
			'tablet_breakpoint_heading',
			[
				'label' => esc_html__( 'Tablet', 'demo-core' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

        // $this->add_control(
        //     'tablet_breakpoint',
        //     [
        //         'label'        => __( 'Tablet Breakpoint', 'demo-core' ),
        //         'type'         => Controls_Manager::NUMBER,
        //         'description'  => __( 'Tablet Device Breakpoint in px. Example value: 998', 'demo-core' )
        //     ]
        // );

        $this->add_control(
            'slcentermode_tablet',
            [
                'label'        => __( 'Center Slides', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'no',
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'tablet_item_gap',
            [
                'label'        => __( 'Tablet Item Gap', 'demo-core' ),
                'type'         => Controls_Manager::NUMBER,
                'placeholder'  => 20,
                'description'  => __( 'Gap for each item in px. Example value: 20', 'demo-core' )
            ]
        );

        $this->add_control(
            'sltablet_display_columns',
            [
                'label'        => __( 'Tablet Item Per View', 'demo-core' ),
                'type'         => Controls_Manager::NUMBER,
                'default'  => 2,
                'description'  => __( 'Numbers of item showed. Example value: 2', 'demo-core' )
            ]
        );

        //Mobile Breakpoints Controls 
        $this->add_control(
			'mobile_breakpoint_heading',
			[
				'label' => esc_html__( 'Mobile', 'demo-core' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

        // $this->add_control(
        //     'mobile_breakpoint',
        //     [
        //         'label'        => __( 'Mobile Breakpoint', 'demo-core' ),
        //         'type'         => Controls_Manager::NUMBER,
        //         'description'  => __( 'Mobile Device Breakpoint in px. Example value: 576', 'demo-core' )
        //     ]
        // );
        $this->add_control(
            'slcentermode_mobile',
            [
                'label'        => __( 'Center Slides', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'no',
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'mobile_item_gap',
            [
                'label'        => __( 'Mobile Item Gap', 'demo-core' ),
                'type'         => Controls_Manager::NUMBER,
                'placeholder'  => 20,
                'description'  => __( 'Gap for each item in px. Example value: 20', 'demo-core' )
            ]
        );

        $this->add_control(
            'slmobile_display_columns',
            [
                'label'        => __( 'Mobile Item Per View', 'demo-core' ),
                'type'         => Controls_Manager::NUMBER,
                'default'  => 1,
                'description'  => __( 'Numbers of item showed. Example value: 2', 'demo-core' )
            ]
        );

        $this->end_controls_section(); // Carousel Option end

        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Style', 'demo-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'icon_image_max_size',
            [
                'label'       => __('Icon Image Size', 'demo-core'),
                'type'        => Controls_Manager::SLIDER,
                'range'       => [
                    'px' => [
                        'min' => 20,
                        'max' => 120,
                    ],
                ],
                'selectors'   => [
                    '{{WRAPPER}} .demo-services-wrapper .cat-icon-img img ' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'label'    => __('Title Typography', 'demo-core'),
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
                ],
                'selector' => '{{WRAPPER}} .demo-services-wrapper .cat-title',
            ]
        );

        $this->add_responsive_control(
            'demo_cat_box_border_radius',
            [
                'label'     => __('Border Radius', 'demo-core'),
                'type'      => Controls_Manager::DIMENSIONS,
                'separator'  => 'before',
                'selectors' => [
                    '{{WRAPPER}} .demo-services-wrapper .services-single-item' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
            ]
        );
        $this->add_responsive_control(
            'demo_cat_box_padding',
            [
                'label'      => __('Padding', 'demo-core'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .demo-services-wrapper .slick-initialized .slick-slide' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section(); // Slider Option end


        // Style arrow style start
        $this->start_controls_section(
            'demo_cat_box_arrow_style',
            [
                'label'     => __('Navigation Arrow', 'demo-core'),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'carousel_on_off' => 'yes',
                    'slarrows'    => 'yes',
                ],
            ]
        );

        $this->start_controls_tabs('cat_box_arrow_style_tabs');

        // Normal tab Start
        $this->start_controls_tab(
            'cat_box_arrow_style_normal_tab',
            [
                'label' => __('Normal', 'demo-core'),
            ]
        );

        $this->add_control(
            'demo_cat_box_arrow_color',
            [
                'label'     => __('Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-carousel-style button.slick-arrow i' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'demo_cat_box_arrow_fontsize',
            [
                'label'      => __('Font Size', 'demo-core'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 50,
                        'step' => 1,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 28,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .demo-carousel-style button.slick-arrow i' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'arrow_bg_color',
            [
                'label'     => __('Background Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-carousel-style button.demo-carosul-prev.slick-arrow, .demo-carousel-style button.demo-carosul-next.slick-arrow' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'demo_cat_box_arrow_border',
                'label'    => __('Border', 'demo-core'),
                'selector' => '{{WRAPPER}} .demo-carousel-style button.demo-carosul-prev.slick-arrow, .demo-carousel-style button.demo-carosul-next.slick-arrow',
            ]
        );

        $this->add_responsive_control(
            'demo_cat_box_arrow_border_radius',
            [
                'label'     => __('Border Radius', 'demo-core'),
                'type'      => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .demo-carousel-style button.demo-carosul-prev.slick-arrow, .demo-carousel-style button.demo-carosul-next.slick-arrow' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
            ]
        );

        $this->add_responsive_control(
            'demo_cat_box_arrow_height',
            [
                'label'      => __('Arrow Size', 'demo-core'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 10,
                        'max'  => 70,
                        'step' => 1,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 45,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .demo-carousel-style button.demo-carosul-prev.slick-arrow, .demo-carousel-style button.demo-carosul-next.slick-arrow' => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_tab(); // Normal tab end

        // Hover tab Start
        $this->start_controls_tab(
            'cat_box_arrow_style_hover_tab',
            [
                'label' => __('Hover', 'demo-core'),
            ]
        );

        $this->add_control(
            'demo_cat_box_arrow_hover_color',
            [
                'label'     => __('Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-carousel-style button.slick-arrow:hover i' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_bg_hover_color',
            [
                'label'     => __('Background Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-carousel-style button.slick-arrow:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'demo_cat_box_arrow_hover_border',
                'label'    => __('Border', 'demo-core'),
                'selector' => '{{WRAPPER}} .demo-icon-category-style-1 .slick-arrow:hover',
            ]
        );

        $this->add_responsive_control(
            'demo_cat_box_arrow_hover_border_radius',
            [
                'label'     => __('Border Radius', 'demo-core'),
                'type'      => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .demo-icon-category-style-1 .slick-arrow:hover' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
            ]
        );

        $this->end_controls_tab(); // Hover tab end

        $this->end_controls_tabs();

        $this->end_controls_section(); // Style cat box arrow style end

        // Style cat box Dots style start
        $this->start_controls_section(
            'demo_cat_box_dots_style',
            [
                'label'     => __('Dot Pagination', 'demo-core'),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'carousel_on_off' => 'yes',
                    'sldots'    => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'carousel_dots_pagination_align',
            [
                'label' => __( 'Alignment', 'demo-core' ),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __( 'Left', 'demo-core' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __( 'Center', 'demo-core' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __( 'Right', 'demo-core' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                    'justify' => [
                        'title' => __( 'Justified', 'demo-core' ),
                        'icon' => 'eicon-text-align-justify',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .tpc-service-carousel-wrapper.demo-pagination .swiper-pagination' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->start_controls_tabs('cat_box_dots_style_tabs');

        // Normal tab Start
        $this->start_controls_tab(
            'cat_box_dots_style_normal_tab',
            [
                'label' => __('Normal', 'demo-core'),
            ]
        );

        $this->add_control(
            'dot_color',
            [
                'label'     => __('Dot Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tpc-service-carousel-wrapper.demo-pagination .swiper-pagination .swiper-pagination-bullet' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'demo_cat_box_dots_height',
            [
                'label'      => __('Dot Size', 'demo-core'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 30,
                        'step' => 1,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => '',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .tpc-service-carousel-wrapper.demo-pagination .swiper-pagination .swiper-pagination-bullet' => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'demo_cat_box_dots_space',
            [
                'label'      => __('Space Between', 'demo-core'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 30,
                        'step' => 1,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => '',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .tpc-service-carousel-wrapper.demo-pagination .swiper-pagination .swiper-pagination-bullet' => 'margin-left: {{SIZE}}{{UNIT}} !important;; margin-right: {{SIZE}}{{UNIT}} !important;',
                ],
            ]
        );
        $this->add_responsive_control(
            'demo_cat_box_dots_position',
            [
                'label'      => __('Dot Position', 'demo-core'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => -100,
                        'max'  => 10,
                        'step' => 1,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => '',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .tpc-service-carousel-wrapper.demo-pagination .swiper-pagination' => 'bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'demo_carousel_dots_border',
                'label' => __( 'Border', 'demo-core' ),
                'selector' => '{{WRAPPER}} .tpc-service-carousel-wrapper.demo-pagination .swiper-pagination .swiper-pagination-bullet',
            ]
        );

        $this->add_responsive_control(
            'demo_carousel_dots_border_radius',
            [
                'label' => __( 'Border Radius', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .tpc-service-carousel-wrapper.demo-pagination .swiper-pagination .swiper-pagination-bullet' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
            ]
        );

        $this->end_controls_tab(); // Normal tab end

        // Hover tab Start
        $this->start_controls_tab(
            'cat_box_dots_style_hover_tab',
            [
                'label' => __('Active', 'demo-core'),
            ]
        );
        $this->add_control(
            'dot_hover_color',
            [
                'label'     => __('Dot Active Color', 'demo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tpc-service-carousel-wrapper.demo-pagination .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'demo_carousel_dots_border_active',
                'label' => __( 'Border', 'demo-core' ),
                'selector' => '{{WRAPPER}} .tpc-service-carousel-wrapper.demo-pagination .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active',
            ]
        );

        $this->add_responsive_control(
            'demo_carousel_dots_border_radius_active',
            [
                'label' => __( 'Border Radius', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .tpc-service-carousel-wrapper.demo-pagination .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
            ]
        );

        $this->end_controls_tab(); // Active tab end

        $this->end_controls_tabs();

        $this->end_controls_section(); // Style cat box dots style end

    }

    protected function render($instance = [])
    {


        $settings = $this->get_settings_for_display();
        $direction = is_rtl() ? 'true' : 'false';


        if($settings['carousel_on_off'] != 'yes'){
       
            $this->add_render_attribute( 'wrapper', 'class', 'tpc-service-carousel-wrapper demo-services-wrapper demo-custom-carousel');
           
        }else{
            $this->add_render_attribute( 'wrapper', 'class', 'tpc-service-carousel-wrapper demo-services-wrapper');
            if($settings['sldots'] == 'yes'){
                $this->add_render_attribute( 'wrapper', 'class', 'demo-pagination');
            };
            if($settings['slarrows'] == 'yes'){
                $this->add_render_attribute( 'wrapper', 'class', 'demo-navigation');
            };
        };
        // Js data pass
        
        $sliderWrapper = 'swiper-wrapper';
        $sliderItem = 'swiper-slide';

        if($settings['carousel_on_off'] == 'yes'){
            $slider_settings = [
                'infinite_loop' => ('yes' === $settings['infinite_loop']),
                'autoplay' => ('yes' === $settings['slautolay']),
                'autoplay_speed' => absint($settings['slautoplay_speed']),
                'display_columns' => $settings['slitems'],
                'item_gap' => $settings['item_gap'],
                'center_slides' => ('yes' === $settings['slcentermode']),
                'pause_on_hover' => ('yes' === $settings['slpause_on_hover']),
                'pause_on_interaction' => ('yes' === $settings['pause_on_interaction']),
                //Tablet Settings
                // 'tablet_breakpoint' => $settings['tablet_breakpoint'],
                'display_columns_tablet' => $settings['sltablet_display_columns'],
                'tablet_item_gap' => $settings['tablet_item_gap'],
                'center_slides_tablet' => ('yes' === $settings['slcentermode_tablet']),
                //Mobile Settings
                // 'mobile_breakpoint' => $settings['mobile_breakpoint'],
                'display_columns_mobile' => $settings['slmobile_display_columns'],
                'mobile_item_gap' => $settings['mobile_item_gap'],
                'center_slides_mobile' => ('yes' === $settings['slcentermode_mobile']),
    
            ];

            $slider_settings = array_merge( $slider_settings );
            $this->add_render_attribute( 'wrapper', 'data-settings', wp_json_encode( $slider_settings ) );
            $this->add_render_attribute( 'container', 'class', 'demo-service-activation demo-carousel-style ');
            $this->add_render_attribute( 'container', 'class', 'swiper swiper-container' );
            $this->add_render_attribute( 'swiper', 'class', $sliderWrapper );
        };

        $container = ($settings['carousel_on_off'] == 'yes') ? ('<div ' . $this->get_render_attribute_string( 'container' ) . '>') : ('');
        $container_close = ($settings['carousel_on_off'] == 'yes') ? ('</div>') : ('');
        $swiper = ($settings['carousel_on_off'] == 'yes') ? ('<div ' . $this->get_render_attribute_string( 'swiper' ) . '>') : ('');
        $swiper_close = ($settings['carousel_on_off'] == 'yes') ? ('</div>') : ('');
 
         if ( 'yes' === $settings['slautolay'] ) {
            $this->add_render_attribute( 'swiper', 'data-autoplay', 'true' );
            $this->add_render_attribute( 'swiper', 'data-autoplayspeed', intval( esc_attr( $settings['slautoplay_speed'] ) ) );
         };

        echo '<div ' . $this->get_render_attribute_string( 'wrapper' ) . '>';
            echo $container;
                echo $swiper;

                foreach( $settings['icon_image_list'] as $key => $imagecarosul ){
                    $each_item = $this->get_repeater_setting_key('services_title', 'icon_image_list', $key);
                    // for link validation 
                    $service_link_url = $imagecarosul['link']['url'];
                    $is_external = ($imagecarosul['link']['is_external']) ? ('target="_blank"'): ('');
                    $is_nofollow = ($imagecarosul['link']['nofollow']) ? ('rel="nofollow"'): ('');
                    $link_tag = ($imagecarosul['link']['url']) ? ('<a href="'.esc_url($service_link_url).'" '.$is_external.' '.$is_nofollow.'>'): ('');
                    $link_end_tag = ($imagecarosul['link']['url']) ? ('</a>'): ('');


                    $bg_color = esc_attr__($imagecarosul['bg_colors']);
                    if($settings['carousel_on_off'] == 'yes'){
                    echo '<div class="swiper-slide">';
                    };
                        echo '<div class="services-single-wrap">';
                            echo '<div class="services-single-item text-center" style="'.$bg_color.'">';
                                echo $link_tag;
                                    echo '<div class="cat-icon-img">';
                                        echo Group_Control_Image_Size::get_attachment_image_html($imagecarosul, 'icon_imagesize', 'icon_image');
                                    echo '</div>';
                                echo $link_end_tag;

                                echo '<div class="cat-balloon-img">';
                                    echo Group_Control_Image_Size::get_attachment_image_html($imagecarosul, 'b_icon_imagesize', 'b_icon_image');
                                echo '</div>';
                                echo $link_tag;
                                    echo '<h3 class="cat-title">';
                                        echo $imagecarosul['services_title'];
                                    echo '</h3>';
                                echo $link_end_tag;

                                echo '<p class="demo-cat-content">';
                                    echo $imagecarosul['content'];
                                echo '</p>';
                            echo '</div>';
                        echo '</div>';
                    if($settings['carousel_on_off'] == 'yes'){
                        echo '</div>';
                    }

                };


                echo $swiper_close;
            echo $container_close;
            if ( 'yes' === $settings['sldots'] ) :
                echo '<div class="swiper-pagination service-pagination"></div>';
            endif;
            if ( 'yes' === $settings['slarrows'] ) :
                echo '<div class="service-pg-next swiper-button-next"></div>
                <div class="service-pg-prev swiper-button-prev"></div>';
            endif;
        echo '</div>';
        //------------------------------------------------

        
    }

}
