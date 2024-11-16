<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Control_Media;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Border;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Widget_Base;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.

class Demo_Elementor_Widget_Testimonial extends Widget_Base {

    public function get_name() {
        return 'demo-testimonial-addons';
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

    protected function register_controls() {

        $this->start_controls_section(
            'demo_testimonial_content_section',
            [
                'label' => __( 'Testimonial', 'demo-core' ),
            ]
        );

        $this->add_control(
            'testi_style',
            [
                'label' => __( 'Style', 'demo-core' ),
                'type' => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1'   => __( 'Style 1', 'demo-core' ),
                    '2'   => __( 'Style 2', 'demo-core' ),
                    '3'   => __( 'Style 3', 'demo-core' ),
                    '4'   => __( 'Style 4', 'demo-core' ),
                    '6'   => __( 'Style 5', 'demo-core' ),
                    '7'   => __( 'Style 6', 'demo-core' ),
                    '8'   => __( 'Style 7', 'demo-core' ),
                    '9'   => __( 'Style 8', 'demo-core' ),
                ],
            ]
        );

        $this->add_control(
            'heading',
            [
                'label'   => __( 'Heading', 'demo-core' ),
                'type'    => Controls_Manager::TEXT,
                'default' => __('Happy Students','demo-core'),
                'condition' => [
                    'testi_style' => ['2'],
                ]
            ]
        );

        $this->add_control(
            'bg_image',
            [
                'label' => __( 'Image', 'demo-core' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'testi_style' => '2',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'bg_imagesize',
                'default' => 'large',
                'separator' => 'none',
                'condition' => [
                    'testi_style' => '2',
                ]
            ]
        );

        $this->add_responsive_control(
            'fixed_image_size',
            [
                'label' => __( 'Size', 'demo-core' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'default' => [
                    'size' => '',
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 5,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-testi-2-area .demo-testi-bg-image img' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'testi_style' => ['2'],
                ]
            ]
        );

        // $this->add_control(
        //     'slider_on',
        //     [
        //         'label' => esc_html__( 'Carousel', 'demo-core' ),
        //         'type' => Controls_Manager::SWITCHER,
        //         'return_value' => 'yes',
        //         'default' => 'yes',
        //         'separator'=>'before',
        //     ]
        // );


        $repeater = new Repeater();

        $repeater->add_control(
            'client_name',
            [
                'label'   => __( 'Name', 'demo-core' ),
                'type'    => Controls_Manager::TEXT,
                'label_block' => true,
                'default' => __('Johan Doe','demo-core'),

            ]    
        );

        $repeater->add_control(
            'client_image',
            [
                'label' => __( 'Image', 'demo-core' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ]
            ]
        );

        $repeater->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'client_imagesize',
                'default' => 'large',
                'separator' => 'none',
            ]
        );

        $repeater->add_control(
            'client_designation',
            [
                'label'   => __( 'Designation', 'demo-core' ),
                'type'    => Controls_Manager::TEXT,
                'label_block' => true,
                'default' => __('Managing Director','demo-core'),
            ]
        );

        $repeater->add_control(
            'client_say_heading',
            [
                'label'   => __( 'Client Say Heading', 'demo-core' ),
                'type'    => Controls_Manager::TEXT,
                'label_block' => true,
                'default' => __('I enjoyed the course thoroughly!','demo-core'),
            ]
        );

        $repeater->add_control(
            'client_say',
            [
                'label'   => __( 'Client Say', 'demo-core' ),
                'type'    => Controls_Manager::TEXTAREA,
                'default' => __('Aliquetn sollicitudirem quibibendum auci elit cons equat ipsutis sem nibh id elit. Duis sed odio sit amet sem nibh id elit sollicitudirem','demo-core'),
            ]
        );

        $this->add_control(
            'demo_testimonial_list',
            [
                'type'    => Controls_Manager::REPEATER,
                 'fields'  => $repeater->get_controls(),

                'default' => [

                    [
                        'client_name'           => __('James Smith','demo-core'),
                        'client_designation'    => __( 'CFO Apple Corp','demo-core' ),
                        'client_say_heading'            => __( 'Fantastic! Great instructor!', 'demo-core' ),
                        'client_say'            => __( 'I am grateful for your wonderful course! Your tutors are the best, and I am completely satisfied with the level of professional teaching. I recommend these courses to everyone, and wish you, guys, luck with the new studies!', 'demo-core' ),
                    ],

                    [
                        'client_name'           => __('Monica Blews','demo-core'),
                        'client_designation'    => __( 'Manager','demo-core' ),
                        'client_say_heading'            => __( 'I enjoyed every lesson', 'demo-core' ),
                        'client_say'            => __( 'Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore Lorem ipsum dolor sit amet. It is a very good course for those who are the beginner. luck with the new studies!', 'demo-core' ),
                    ],

                    [
                        'client_name'           => __('John Dowson','demo-core'),
                        'client_designation'    => __( 'Developer','demo-core' ),
                        'client_say_heading'            => __( 'Fantastic! Great instructor!', 'demo-core' ),
                        'client_say'            => __( 'I am grateful for your wonderful course! Your tutors are the best, and I am completely satisfied with the level of professional teaching. I recommend these courses to everyone, and wish you, guys, luck with the new studies!', 'demo-core' ),
                    ],
                ],
                'title_field' => '{{{ client_name }}}',
            ]
        );

        

        // $this->add_group_control(
        //     Group_Control_Image_Size::get_type(),
        //     [
        //         'name' => 'client_image_divider_size',
        //         'default' => 'large',
        //         'separator' => 'none',
        //     ]
        // );
    
        $this->add_responsive_control(
            'quote_show_hide',
            [
                'label' => esc_html__( 'Quote', 'demo-core' ),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'yes',
                'separator'=>'before',
                'condition' => [
                    'testi_style' => ['4','7','8'],
                ]
            ]
        );

        $this->add_control(
            'quote_style',
            [
                'label' => __( 'Quote Style', 'demo-core' ),
                'type' => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1'   => __( 'Style 1', 'demo-core' ),
                    '2'   => __( 'Style 2', 'demo-core' ),
                ],
                'condition' => [
                    'quote_show_hide' => 'yes',
                    'testi_style' => ['7'],
                ]
            ]
        );

        $this->end_controls_section();

        

        //Slider Options
        $this->start_controls_section(
            'testimonial_slider_option',
            [
                'label' => __( 'Slider Option', 'demo-core' ),
                // 'condition' => [
                //     'slider_on' => 'yes',
                // ]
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
                'placeholder'  => 2,
                'description'  => __( 'Numbers of item showed. Example value: 2', 'demo-core' )
            ]
        );

        $this->add_control(
            'slcentermode',
            [
                'label'        => __( 'Center Mode', 'demo-core' ),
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
                'condition'    => [
                    'slautolay' => 'yes'
                ],
                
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
                'condition'    => [
                    'slautolay' => 'yes'
                ],
                
            ]
        );

        $this->add_control(
            'slarrows',
            [
                'label'        => __( 'Slider Arrow', 'demo-core' ),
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
                'label'        => __( 'Slider dots', 'demo-core' ),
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
            'center_slides_tablet',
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
            'tablet_item_per_view',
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
            'center_slides_mobile',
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
            'mobile_item_per_view',
            [
                'label'        => __( 'Mobile Item Per View', 'demo-core' ),
                'type'         => Controls_Manager::NUMBER,
                'default'  => 1,
                'description'  => __( 'Numbers of item showed. Example value: 2', 'demo-core' )
            ]
        );

        $this->end_controls_section();


        $this->start_controls_section(
            'testi_style_area',
            [
                'label' => __( 'Style', 'demo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'item_box_shadow',
                'selector' => '{{WRAPPER}} .demo-testi-7 .demo-testi-single .testimonial-wrapper',
                'condition' => [
                    'testi_style' => '7',
                ],
            ]
        );
        $this->add_control(
            'bg_color',
            [
                'label' => __( 'Background', 'demo-core' ),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-testi-1' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-testi-2-area' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-testi-3 .testimonial-cont' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-testi-3 .testimonial-cont:after' => 'border-top-color: {{VALUE}};',
                    // '{{WRAPPER}} .demo-testi-style .demo-testi-single' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-testi-8 .demo-testi-single .testimonial-wrapper' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-testi-9' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'testi_style!' => '7',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'testi_thumb_background',
                'label' => __( 'Background Overlay', 'demo-core' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .demo-testi-7 .demo-testi-single .testimonial-wrapper',
                'condition' => [
                    'testi_style' => '7',
                ],
            ]
        );

        $this->add_responsive_control(
            'demo_testimonial_section_padding',
            [
                'label' => __( 'Padding', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .demo-testi-1' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-2-area' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-3 .testimonial-cont' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-style .demo-testi-single' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-7 .demo-testi-single .testimonial-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-8 .demo-testi-single .testimonial-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-9' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'demo_testimonial_section_margin',
            [
                'label' => __( 'Margin', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .demo-testi-1' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-2-area' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-3 .testimonial-cont' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-style .demo-testi-single' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-7 .demo-testi-single .testimonial-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-8 .demo-testi-single .testimonial-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-9 .demo-testi-single .testimonial-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'demo_testimonial_border_radius',
            [
                'label' => __( 'Border Radius', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .demo-testi-3 .testimonial-cont' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-7 .demo-testi-single .testimonial-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-9' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'testi_heading_style_area',
            [
                'label' => __( 'Heading', 'demo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'testi_style' => ['2', '7'],
                ],
            ]
        );

        $this->add_control(
            'heading_color',
            [
                'label' => __( 'Color', 'demo-core' ),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-testi-2-area .testi-heading .heading' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .demo-testi-7 .demo-testi-single .testimonial-cont .testi-heading' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'testi_heading_padding',
            [
                'label' => __( 'Heading Padding', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .demo-testi-2-area .testi-heading .heading' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' =>'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'demo_testi_heading_typography',
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_TEXT,
                ],
                'selector' => '{{WRAPPER}} .demo-testi-7 .demo-testi-single .testimonial-cont .testi-heading',
                'condition' => [
                    'testi_style' => ['7'],
                ],
            ]
        );


        

        $this->end_controls_section();

        // Style Testimonial image style start
        $this->start_controls_section(
            'demo_testimonial_image_style',
            [
                'label'     => __( 'Image', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'testi_style!' => ['2'],
                ],
            ]
        );
        $this->add_control(
            'demo_testimonial_arrow_height',
            [
                'label' => __( 'Height', 'demo-core' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 300,
                        'step' => 1,
                    ]
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-testi-single .testimonial-thum img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .demo-testi-style .testi-img img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'demo_testimonial_image_border',
                'label' => __( 'Border', 'demo-core' ),
                'selector' => '{{WRAPPER}} .testimonal-image img, .demo-testi-style .testi-img img',
            ]
        );

        $this->add_responsive_control(
            'demo_testimonial_image_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .testimonal-image img' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                    '{{WRAPPER}} .demo-testi-style .testi-img img' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
            ]
        );
        $this->add_control(
            'author_img_bottom_space',
            [
                'label' => esc_html__( 'Image Bottom Space', 'demo-core' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-testi-9 .testi-img' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'testi_style' => ['9'],
                ],
            ]
        );
        $this->add_control(
            'thumb_bg_color',
            [
                'label' => __( 'Image Background', 'demo-core' ),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-testi-6 .demo-testi-single .testimonial-thum .testimonial-shape::before' => 'background: {{VALUE}};',
                ],
                'condition' => [
                    'testi_style!' => ['7','8'],
                ],
            ]
        );
        $this->end_controls_section(); // Style Testimonial image style end

        $this->start_controls_section(
            'testi_quote_style',
            [
                'label'     => __( 'Quote', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'testi_style' => ['1','4','6','7','8'],
                ]
            ]
        );

            $this->add_control(
                'quote_icon_color',
                [
                    'label' => __( 'Icon Color', 'demo-core' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .demo-testi-1 .demo-testi-single .testimonial-thum .quote i' => 'color: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-4 .demo-testi-single .testi-icon-wrap #qt-icon' => 'fill: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-6 .demo-testi-single .testimonial-cont i' => 'color: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-7 .demo-testi-single .testimonial-cont svg path' => 'fill: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-7 .demo-testi-single .testimonial-cont .quote-bg ' => 'color: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-8 .demo-testi-single .testimonial-cont svg path' => 'fill: {{VALUE}};',
                    ],
                    
                ]
            );

            $this->add_control(
                'quote_bg_color',
                [
                    'label' => __( 'Background Color', 'demo-core' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .demo-testi-1 .demo-testi-single .testimonial-thum .quote i' => 'background-color: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-4 .demo-testi-single .testi-icon-wrap #qt-bg' => 'fill: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-6 .demo-testi-single .testimonial-cont i' => 'background: {{VALUE}};',
                    ],
                    'condition' => [
                        'testi_style!' => ['7','8'],
                    ],
                ]
            );

        $this->end_controls_section(); // Style Testimonial image style end

        $this->start_controls_section(
            'demo_testimonial_name_style',
            [
                'label'     => __( 'Name', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE,
            ]
        );
            $this->add_responsive_control(
                'demo_testimonial_name_align',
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
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .demo-testi-single .testimonial-cont .name' => 'text-align: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-2 .testi-single .name' => 'text-align: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-3 .name' => 'text-align: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-9 .name' => 'text-align: {{VALUE}};',
                    ],
                    'default' => 'left',
                    'separator' =>'before',
                ]
            );

            $this->add_control(
                'testi_name_color',
                [
                    'label' => __( 'Color', 'demo-core' ),
                    'type' => Controls_Manager::COLOR,
                    'default' => '',
                    'selectors' => [
                        '{{WRAPPER}} .demo-testi-single .testimonial-cont .name' => 'color: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-2 .testi-single .name' => 'color: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-3 .name' => 'color: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-style .name' => 'color: {{VALUE}};',
                    ],
                ]
            );

            $this->add_group_control(
                Group_Control_Typography::get_type(),
                [
                    'name' => 'demo_testimonial_name_typography',
                    'global' => [
                        'default' => Global_Typography::TYPOGRAPHY_TEXT,
                    ],
                    'selector' => '{{WRAPPER}} .demo-testi-single .testimonial-cont .name, .demo-testi-2 .testi-single .name, .demo-testi-style .name',
                ]
            );

            $this->add_responsive_control(
                'demo_testimonial_name_padding',
                [
                    'label' => __( 'Padding', 'demo-core' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%', 'em' ],
                    'selectors' => [
                        '{{WRAPPER}} .demo-testi-single .testimonial-cont .name' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        '{{WRAPPER}} .demo-testi-2 .testi-single .name' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        '{{WRAPPER}} .demo-testi-style .name' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                    'condition' => [
                        'testi_style!' => '8',
                    ],
                    'separator' =>'before',
                ]
            );

            $this->add_responsive_control(
                'name_bottom_space',
                [
                    'label' => __( 'Name Bottom Space', 'demo-core' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px' ],
                    'range' => [
                        'px' => [
                            'min' => -20,
                            'max' => 120,
                            'step' => 1,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .demo-testi-7 .demo-testi-single .testimonial-cont .testi-name-degree .name' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                    ],
                    'condition' => [
                        'testi_style' => '7',
                    ]
                ]
            );
        $this->end_controls_section(); // Style Testimonial name style end

        // Style Testimonial designation style start
        $this->start_controls_section(
            'demo_testimonial_designation_style',
            [
                'label'     => __( 'Degree', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'testi_style!' => ['8'],
                ],
            ]
        );
            
            $this->add_responsive_control(
                'demo_testimonial_designation_align',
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
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .demo-testi-single .testimonial-cont .degree' => 'text-align: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-2 .testi-single .degree' => 'text-align: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-style .degree' => 'text-align: {{VALUE}};',
                    ],
                    'default' => 'left',
                    'separator' =>'before',
                ]
            );

            $this->add_control(
                'demo_testimonial_designation_color',
                [
                    'label' => __( 'Color', 'demo-core' ),
                    'type' => Controls_Manager::COLOR,
                    'default' => '',
                    'selectors' => [
                        '{{WRAPPER}} .demo-testi-single .testimonial-cont .degree' => 'color: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-2 .testi-single .degree' => 'color: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-style .degree' => 'color: {{VALUE}};',
                    ],
                ]
            );

            $this->add_group_control(
                Group_Control_Typography::get_type(),
                [
                    'name' => 'demo_testimonial_designation_typography',
                    'global' => [
                        'default' => Global_Typography::TYPOGRAPHY_TEXT,
                    ],
                    'selector' => '{{WRAPPER}} .demo-testi-single .testimonial-cont .degree, .demo-testi-2 .testi-single .degree, .demo-testi-style .degree',
                ]
            );

            $this->add_responsive_control(
                'demo_testimonial_designation_padding',
                [
                    'label' => __( 'Padding', 'demo-core' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%', 'em' ],
                    'selectors' => [
                        '{{WRAPPER}} .demo-testi-single .testimonial-cont .degree' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        '{{WRAPPER}} .demo-testi-2 .testi-single .degree' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        '{{WRAPPER}} .demo-testi-style .degree' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                    'separator' =>'before',
                ]
            );

        $this->end_controls_section(); // Style Testimonial designation style end


        // Style Testimonial designation style start
        $this->start_controls_section(
            'demo_testimonial_clientsay_style',
            [
                'label'     => __( 'Client say', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE,
            ]
        );
            
            $this->add_responsive_control(
                'demo_testimonial_clientsay_align',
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
                        '{{WRAPPER}} .demo-testi-3 .testi-heading' => 'text-align: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-single .testimonial-cont .client-say' => 'text-align: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-2 .testi-single .content' => 'text-align: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-style .testi-content' => 'text-align: {{VALUE}};',
                    ],
                    'default' => 'left',
                    'separator' =>'before',
                ]
            );

            $this->add_control(
                'demo_testimonial_clientsay_color',
                [
                    'label' => __( 'Color', 'demo-core' ),
                    'type' => Controls_Manager::COLOR,
                    'default' => '',
                    'selectors' => [
                        '{{WRAPPER}} .demo-testi-single .testimonial-cont .client-say' => 'color: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-2 .testi-single .content' => 'color: {{VALUE}};',
                        '{{WRAPPER}} .demo-testi-style .testi-content .client-say' => 'color: {{VALUE}};',
                    ],
                ]
            );

            $this->add_group_control(
                Group_Control_Typography::get_type(),
                [
                    'name' => 'demo_testimonial_clientsay_typography',
                    'global' => [
                        'default' => Global_Typography::TYPOGRAPHY_TEXT,
                    ],
                    'selector' => '{{WRAPPER}} .demo-testi-single .testimonial-cont .client-say, .demo-testi-2 .testi-single .content,  .demo-testi-style .testi-content .client-say',
                ]
            );

            $this->add_responsive_control(
                'demo_testimonial_clientsay_padding',
                [
                    'label' => __( 'Padding', 'demo-core' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%', 'em' ],
                    'selectors' => [
                        '{{WRAPPER}} .demo-testi-single .testimonial-cont .client-say' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        '{{WRAPPER}} .demo-testi-2 .testi-single .content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        '{{WRAPPER}} .demo-testi-style .testi-content .client-say' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                    'separator' =>'before',
                    'condition' => [
                        'testi_style!' => '7',
                    ]
                ]
            );

            $this->add_responsive_control(
                'demo_testimonial_content_padding_left',
                [
                    'label' => __( 'Client Say Padding', 'demo-core' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px' ],
                    'range' => [
                        'px' => [
                            'min' => -20,
                            'max' => 120,
                            'step' => 1,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .demo-testi-7 .demo-testi-single .testimonial-cont' => 'padding-left: {{SIZE}}{{UNIT}};',
                    ],
                    'condition' => [
                        'testi_style' => '7',
                    ]
                ]
            );

            $this->add_responsive_control(
                'client_say_top_space',
                [
                    'label' => __( 'Client Say Top Space', 'demo-core' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px' ],
                    'range' => [
                        'px' => [
                            'min' => -20,
                            'max' => 120,
                            'step' => 1,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .demo-testi-7 .demo-testi-single .testimonial-cont p.client-say' => 'margin-top: {{SIZE}}{{UNIT}};',
                    ],
                    'condition' => [
                        'testi_style' => '7',
                    ]
                ]
            );

            $this->add_responsive_control(
                'client_say_bottom_space',
                [
                    'label' => __( 'Client Say Bottom Space', 'demo-core' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px' ],
                    'range' => [
                        'px' => [
                            'min' => -20,
                            'max' => 120,
                            'step' => 1,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .demo-testi-7 .demo-testi-single .testimonial-cont p' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                    ],
                    'condition' => [
                        'testi_style' => '7',
                    ]
                ]
            );

        $this->end_controls_section(); // Style Testimonial designation style end


        // Style Dots style start
        $this->start_controls_section(
            'demo_carousel_dots_style',
            [
                'label'     => __( 'Pagination', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' =>[
                    'sldots'  => 'yes',
                ],
            ]
        );
            
            $this->start_controls_tabs( 'carousel_dots_style_tabs' );

                // Normal tab Start
                $this->start_controls_tab(
                    'carousel_dots_style_normal_tab',
                    [
                        'label' => __( 'Normal', 'demo-core' ),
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
                                '{{WRAPPER}} .tpc-testimonial_wrapper.demo-pagination .swiper.swiper-container.swiper-horizontal .swiper-pagination' => 'text-align: {{VALUE}};',
                            ],
                        ]
                    );

                    $this->add_group_control(
                        Group_Control_Background::get_type(),
                        [
                            'name' => 'carousel_dots_background',
                            'label' => __( 'Background', 'demo-core' ),
                            'types' => [ 'classic', 'gradient' ],
                            'selector' => '{{WRAPPER}} .tpc-testimonial_wrapper.demo-pagination .swiper.swiper-container.swiper-horizontal .swiper-pagination .swiper-pagination-bullet',
                        ]
                    );

                    $this->add_group_control(
                        Group_Control_Border::get_type(),
                        [
                            'name' => 'demo_carousel_dots_border',
                            'label' => __( 'Border', 'demo-core' ),
                            'selector' => '{{WRAPPER}} .tpc-testimonial_wrapper.demo-pagination .swiper.swiper-container.swiper-horizontal .swiper-pagination .swiper-pagination-bullet',
                        ]
                    );

                    $this->add_responsive_control(
                        'demo_carousel_dots_border_radius',
                        [
                            'label' => __( 'Border Radius', 'demo-core' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'selectors' => [
                                '{{WRAPPER}} .tpc-testimonial_wrapper.demo-pagination .swiper.swiper-container.swiper-horizontal .swiper-pagination .swiper-pagination-bullet' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                            ],
                        ]
                    );

                    $this->add_responsive_control(
                        'demo_carousel_dots_size',
                        [
                            'label' => __( 'Dots Size', 'demo-core' ),
                            'type' => Controls_Manager::SLIDER,
                            'size_units' => [ 'px', '%' ],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 20,
                                    'step' => 1,
                                ],
                                '%' => [
                                    'min' => 0,
                                    'max' => 100,
                                ],
                            ],
                            'default' => [
                                'unit' => 'px',
                                'size' => 12,
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .tpc-testimonial_wrapper.demo-pagination .swiper.swiper-container.swiper-horizontal .swiper-pagination .swiper-pagination-bullet' => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}};',
                            ],
                        ]
                    );

                    $this->add_responsive_control(
                        'demo_carousel_dots_position_x',
                        [
                            'label' => __( 'Horizontal Position', 'demo-core' ),
                            'type' => Controls_Manager::SLIDER,
                            'size_units' => [ 'px', '%' ],
                            'range' => [
                                'px' => [
                                    'min' => -100,
                                    'max' => 100,
                                    'step' => 1,
                                ],
                                '%' => [
                                    'min' => -100,
                                    'max' => 100,
                                ],
                            ],
                            'default' => [
                                'unit' => 'px',
                                'size' => '',
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .tpc-testimonial_wrapper.demo-pagination .swiper-pagination' => 'bottom: {{SIZE}}{{UNIT}};',
                            ],
                        ]
                    );

                    $this->add_responsive_control(
                        'demo_carousel_dots_pagination_margin',
                        [
                            'label' => __( 'Dot Gap', 'demo-core' ),
                            'type' => Controls_Manager::SLIDER,
                            'size_units' => [ 'px', '%' ],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 100,
                                    'step' => 1,
                                ],
                                '%' => [
                                    'min' => 0,
                                    'max' => 100,
                                ],
                            ],
                            'default' => [
                                'unit' => 'px',
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .tpc-testimonial_wrapper.demo-pagination .swiper.swiper-container.swiper-horizontal .swiper-pagination .swiper-pagination-bullet' => 'margin-left: {{SIZE}}{{UNIT}} !important;; margin-right: {{SIZE}}{{UNIT}} !important;',
                            ],
                        ]
                    );

                $this->end_controls_tab(); // Normal tab end

                // Hover tab Start
                $this->start_controls_tab(
                    'carousel_dots_style_hover_tab',
                    [
                        'label' => __( 'Active', 'demo-core' ),
                    ]
                );

                    $this->add_group_control(
                        Group_Control_Background::get_type(),
                        [
                            'name' => 'carousel_dots_hover_background',
                            'label' => __( 'Background', 'demo-core' ),
                            'types' => [ 'classic', 'gradient' ],
                            'selector' => '{{WRAPPER}} .tpc-testimonial_wrapper.demo-pagination .swiper.swiper-container.swiper-horizontal .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active',
                        ]
                    );

                    $this->add_group_control(
                        Group_Control_Border::get_type(),
                        [
                            'name' => 'demo_carousel_dots_hover_border',
                            'label' => __( 'Border', 'demo-core' ),
                            'selector' => '{{WRAPPER}} .tpc-testimonial_wrapper.demo-pagination .swiper.swiper-container.swiper-horizontal .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active',
                        ]
                    );

                    $this->add_responsive_control(
                        'demo_carousel_dots_hover_border_radius',
                        [
                            'label' => __( 'Border Radius', 'demo-core' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'selectors' => [
                                '{{WRAPPER}} .tpc-testimonial_wrapper.demo-pagination .swiper.swiper-container.swiper-horizontal .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                            ],
                        ]
                    );


                $this->end_controls_tab(); // Active tab end

            $this->end_controls_tabs();

        $this->end_controls_section(); // Style Pagination style end



        // Style Navigation style start
        $this->start_controls_section(
            'demo_carousel_nav_style',
            [
                'label'     => __( 'Navigation', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' =>[
                    'slarrows'  => 'yes',
                ],
            ]
        );
            
            $this->start_controls_tabs( 'carousel_nav_style_tabs' );

                // Normal tab Start
                $this->start_controls_tab(
                    'carousel_nav_style_normal_tab',
                    [
                        'label' => __( 'Normal', 'demo-core' ),
                    ]
                );

                $this->add_control(
                    'nav-arrow_color',
                    [
                        'label' => esc_html__( 'Navigation Arrow Color', 'demo-core' ),
                        'type' => Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .tpc-testimonial_wrapper.demo-navigation .swiper.swiper-container.swiper-horizontal .swiper-button-next::after' => 'color: {{VALUE}}',
                            '{{WRAPPER}} .tpc-testimonial_wrapper.demo-navigation .swiper.swiper-container.swiper-horizontal .swiper-button-prev::after' => 'color: {{VALUE}}',
                        ],
                    ]
                );

                    

                $this->end_controls_tab(); // Normal tab end

                // Hover tab Start
                $this->start_controls_tab(
                    'carousel_nav_style_hover_tab',
                    [
                        'label' => __( 'Active', 'demo-core' ),
                    ]
                );

                $this->add_control(
                    'nav-arrow_color_hover',
                    [
                        'label' => esc_html__( 'Navigation Arrow Color Hover', 'demo-core' ),
                        'type' => Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .tpc-testimonial_wrapper.demo-navigation .swiper.swiper-container.swiper-horizontal .swiper-button-next:hover:after' => 'color: {{VALUE}}',
                            '{{WRAPPER}} .tpc-testimonial_wrapper.demo-navigation .swiper.swiper-container.swiper-horizontal .swiper-button-prev:hover:after' => 'color: {{VALUE}}',
                        ],
                    ]
                );
                    

                $this->end_controls_tab(); // Active tab end

            $this->end_controls_tabs();

        $this->end_controls_section(); // Style Navigation style end

    }


    protected function render() {
        $settings = $this->get_settings_for_display();
        $direction = is_rtl() ? 'true' : 'false';

        //Pagination Active Class
        $pg_class = ( $settings['sldots'] ) ? ('demo-pagination'):('');
        //Pagination Active Class
        $navi_class = ( $settings['slarrows'] ) ? ('demo-navigation'):('');

        // Pass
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
            //'tablet_breakpoint' => $settings['tablet_breakpoint'],
            'display_columns_tablet' => $settings['tablet_item_per_view'],
            'tablet_item_gap' => $settings['tablet_item_gap'],
            'center_slides_tablet' => ('yes' === $settings['center_slides_tablet']),
            //Mobile Settings
            //'mobile_breakpoint' => $settings['mobile_breakpoint'],
            'display_columns_mobile' => $settings['mobile_item_per_view'],
            'mobile_item_gap' => $settings['mobile_item_gap'],
            'center_slides_mobile' => ('yes' === $settings['center_slides_mobile']),

        ];
        $slider_settings = array_merge( $slider_settings );

        //$bg_shape_img_url = $settings['testi_shape_image']['url'];

        $this->add_render_attribute( 'wrapper', 'class', 'tpc-testimonial_wrapper demo-testi-style '.$pg_class.' '.$navi_class);
        // Js data pass
        $this->add_render_attribute( 'wrapper', 'data-settings', wp_json_encode( $slider_settings ) );

        $this->add_render_attribute( 'container', 'class', 'tpc_testimonial demo-testi-'. esc_attr( $settings['testi_style'] ));
        $this->add_render_attribute( 'container', 'class', ' demo-testimonial-style-'. esc_attr( $settings['testi_style'] ));
        $sliderWrapper = 'swiper-wrapper';
        $sliderItem = 'swiper-slide';
        //$has_autoplay_enabled = 'yes' === $this->get_settings_for_display( 'slautolay' );
       
        $this->add_render_attribute( 'container', 'class', 'swiper swiper-container' );

        
        $this->add_render_attribute( 'swiper', 'class', $sliderWrapper );

        // $this->add_render_attribute( [
		// 	'swiper' => [
		// 		'aria-live' => $has_autoplay_enabled ? 'off' : 'polite',
		// 	],

		// ] );
        
        if ( 'yes' === $settings['slautolay'] ) :
            $this->add_render_attribute( 'swiper', 'data-autoplay', 'true' );
            $this->add_render_attribute( 'swiper', 'data-autoplayspeed', intval( esc_attr( $settings['slautoplay_speed'] ) ) );
        endif;
            if($settings['testi_style'] == 2){
                
                        
                            echo '<div class="demo-testi-2-area">';
                                echo '<div class="testi-heading">';
                                    echo '<h3 class="heading">'.esc_html__( $settings['heading'], 'demo-core' ).'</h3>';
                                echo '</div>';
                                echo '<div '.$this->get_render_attribute_string( 'testimonial_area_attr' ).'>';

                                echo '<div ' . $this->get_render_attribute_string( 'wrapper' ) . '>';
                
                                echo '<div ' . $this->get_render_attribute_string( 'container' ) . '>';
                                    echo '<div ' . $this->get_render_attribute_string( 'swiper' ) . '>';
                                    foreach($settings['demo_testimonial_list'] as $testimonial){
                                        echo '<div class="' . esc_attr( $sliderItem ) . '">';
                                            echo '<div class="testi-single">';
                                                if( !empty($testimonial['client_image']['url']) ){
                                                    echo Group_Control_Image_Size::get_attachment_image_html( $testimonial, 'client_imagesize', 'client_image' );
                                                }
                                                if( !empty($testimonial['client_say']) ){
                                                    echo '<p class="content">'.esc_html__( $testimonial['client_say'], 'demo-core' ).'</p>';
                                                }
                                                if( !empty($testimonial['client_name']) ){
                                                    echo '<h6 class="name">'.esc_html__( $testimonial['client_name'], 'demo-core' ).'</h6>';
                                                }
                                                if( !empty($testimonial['client_designation']) ){
                                                    echo '<p class="degree">'.esc_html__( $testimonial['client_designation'], 'demo-core' ).'</p>';
                                                }
                                            echo '</div>';
                                        echo '</div>';
                                    };

                                    echo '</div>';
                                    if ( 'yes' === $settings['sldots'] ) :
                                        echo '<div class="testi-pagination swiper-pagination"></div>';
                                    endif;
                                    if ( 'yes' === $settings['slarrows'] ) :
                                        echo '<div class="testi-button-next"><i class="flaticon-next"></i></div>
                                        <div class="testi-button-prev"><i class="flaticon-back-1"></i></div>';
                                    endif;
                                
                                echo '</div>';
            
                            echo '</div>';

                                echo '</div>';
                                if( !empty($settings['bg_image']['url']) ){
                                    echo '<div class="demo-testi-bg-image">'.Group_Control_Image_Size::get_attachment_image_html( $settings, 'bg_imagesize', 'bg_image' ).'</div>';
                                }
                            echo '</div>';

            }else{
            echo '<div ' . $this->get_render_attribute_string( 'wrapper' ) . '>';
    
                echo '<div ' . $this->get_render_attribute_string( 'container' ) . '>';
                    echo '<div ' . $this->get_render_attribute_string( 'swiper' ) . '>';
                        foreach( $settings['demo_testimonial_list'] as $key => $testimonial ) :
                            
                            // $image         = $testimonial['thumb'];
                            // $image_src_url = Group_Control_Image_Size::get_attachment_image_src( $image['id'], 'thumb_size', $settings );
                            // $quote_icon_url = $testimonial['quote_icon']['url'];

                            // if ( empty( $image_src_url ) ) :
                            //     $image_url = $image['url']; 
                            // else :
                            //     $image_url = $image_src_url;
                            // endif;

                            $each_item = $this->get_repeater_setting_key('client_name', 'demo_testimonial_list', $key);
                            $item_class = ['tpc-testimonial-item'];
                            $this->add_render_attribute( $each_item, 'class', $item_class );
                            $this->add_render_attribute( $each_item, 'class', 'elementor-repeater-item-'. esc_attr( $testimonial['_id'] ) );
                            echo '<div class="' . esc_attr( $sliderItem ) . '">';
                                echo '<div ' . $this->get_render_attribute_string( $each_item ) . '>';
                                    include DEMO_PLUGIN_DIR . 'widgets/tpl-part/testimonials/testimonial-'. $settings['testi_style'] .'.php';
                                    //echo '<h5 class="name">' . esc_html( $testimonial['name'] ) . '</h5>';
                                echo '</div>';
                            echo '</div>';
                        endforeach;

                    echo '</div>';
                        
                echo '</div>';

                if ( 'yes' === $settings['sldots'] ) :
                    echo '<div class="testi-pagination swiper-pagination"></div>';
                endif;
                if ( 'yes' === $settings['slarrows'] ) :
                    echo '<div class="testi-button-next"><i class="flaticon-next"></i></div>
                    <div class="testi-button-prev"><i class="flaticon-back-1"></i></div>';
                endif;

            echo '</div>';
            }

                        
                    
    }
}