<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Background;
use \Elementor\Utils;
use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Demo_Elementor_Widget_Category_Box extends Widget_Base {

    public function get_name()
    {
        return 'demo-category_box';
    }

    public function get_title()
    {
        return __('Category Box', 'demo-core');
    }

    public function get_icon()
    {
        return 'demo-elementor-icon eicon-image-box';
    }

    public function get_categories()
    {
        return ['demo-core'];
    }

    public function get_keywords() {
        return ['category', 'image box', 'animation', 'addons'];
    }
    
    public function get_script_depends() {
        return [
            // 'demo-active',
            'edubin-animation',
        ];
    }

    protected function register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'demo-core'),
            ]
        );


        $this->add_control(
			'item_image',
			[
				'label' => esc_html__( 'Choose Image', 'demo-core' ),
				'type' => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'item_imagesize',
                'default' => 'large',
                'separator' => 'none',
            ]
        );

        $this->add_control(
			'text',
			[
				'label' => esc_html__( 'Title', 'demo-core' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Category Title', 'demo-core' ),
				'placeholder' => esc_html__( 'Type your text here', 'demo-core' ),
			]
		);
    
        $this->add_control(
            'title_tag',
            [
                'label' => esc_html__('HTML Tag', 'demo-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'h1' => '‹h1›',
                    'h2' => '‹h2›',
                    'h3' => '‹h3›',
                    'h4' => '‹h4›',
                    'h5' => '‹h5›',
                    'h6' => '‹h6›',
                    'span' => '‹span›',
                    'div' => '‹div›',
                ],
                'default' => 'h3',
            ]
        );

        $this->add_control(
			'text_align',
			[
				'label' => esc_html__( 'Alignment', 'demo-core' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'demo-core' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'demo-core' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'demo-core' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'default' => 'center',
				'toggle' => true,
				'selectors' => [
					'{{WRAPPER}} .category-box-wrapper' => 'text-align: {{VALUE}};',
				],
			]
		);

        
		$this->add_control(
			'parallax_effect',
			[
				'label' => esc_html__( 'Add Parallax Effect?', 'demo-core' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'demo-core' ),
				'label_off' => esc_html__( 'No', 'demo-core' ),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);
    
        $this->end_controls_section();

        $this->start_controls_section(
            'section_parallax',
            [
                'label'     => __( 'Parallax', 'demo-core' ),
                'condition' => [
                    'parallax_effect' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'x_axis_translation',
            [
                'label'        => __( 'X', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'description'  => __( 'Value of scrolling at horizontal(X) axis. unit: pixels', 'demo-core' ),
                'size_units'   => [ 'px' ],
                'range'        => [
                    'px'       => [
                        'min'  => -1000,
                        'step' => 5,
                        'max'  => 1000
                    ]
                ],
                'default'      => [
                    'size'     => 0
                ]
            ]
        );

        $this->add_control(
            'y_axis_translation',
            [
                'label'        => __( 'Y', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'description'  => __( 'Value of scrolling at vertical(Y) axis.', 'demo-core' ),
                'size_units'   => [ 'px' ],
                'range'        => [
                    'px'       => [
                        'min'  => -1000,
                        'step' => 5,
                        'max'  => 1000
                    ]
                ],
                'default'      => [
                    'size'     => 110
                ]
            ]
        );

        $this->add_control(
            'x_axis_rotation',
            [
                'label'        => __( 'rotateX', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'description'  => __( 'Value of rotation at horizontal(X) axis. unit: degrees', 'demo-core' ),
                'size_units'   => [ 'px' ],
                'range'        => [
                    'px'       => [
                        'min'  => -1000,
                        'step' => 5,
                        'max'  => 1000
                    ]
                ]
            ]
        );

        $this->add_control(
            'y_axis_rotation',
            [
                'label'        => __( 'rotateY', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'description'  => __( 'Value of rotation at vertical(Y) axis. unit: degrees', 'demo-core' ),
                'size_units'   => [ 'px' ],
                'range'        => [
                    'px'       => [
                        'min'  => -1000,
                        'step' => 5,
                        'max'  => 1000
                    ]
                ]
            ]
        );

        $this->add_control(
            'z_axis_rotation',
            [
                'label'        => __( 'rotateZ', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'description'  => __( 'Value of rotation at Z axis. unit: degrees', 'demo-core' ),
                'size_units'   => [ 'px' ],
                'range'        => [
                    'px'       => [
                        'min'  => -1000,
                        'step' => 5,
                        'max'  => 1000
                    ]
                ]
            ]
        );

        $this->add_control(
            'global_scale',
            [
                'label'        => __( 'scale( global )', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'description'  => __( 'Value of global scale. unit: ratio', 'demo-core' ),
                'size_units'   => [ 'px' ],
                'range'        => [
                    'px'       => [
                        'min'  => 0,
                        'step' => 0.1,
                        'max'  => 3
                    ]
                ],
                'default'      => [
                    'size'     => 1
                ]
            ]
        );

        $this->add_responsive_control(
            'disable_parallax_at_responsive_big_tablet',
            [
                'label'        => __( 'Disable Parallax at Big Tablet.', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'no',
                'return_value' => 'yes',
                'label'        => __( 'Disable Parallax at Responsive Devices ( screen size < 1200px ).', 'demo-core' ),
            ]
        );

        $this->add_responsive_control(
            'disable_parallax_at_responsive_small_tablet',
            [
                'label'        => __( 'Disable Parallax at Small Device.', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'no',
                'return_value' => 'yes',
                'label'        => __( 'Disable Parallax at Responsive Devices ( screen size < 767px ).', 'demo-core' ),
            ]
        );

        $this->end_controls_section();

    
    // Styles section
        $this->start_controls_section(
            'section_1_style',
            [
                'label' => __( 'Styles', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );


        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'content_typography',
				'selector' => '{{WRAPPER}} .category-box-wrapper .title',
			]
		);
        
        $this->add_control(
			'text_color',
			[
				'label' => esc_html__( 'Text Color', 'demo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .category-box-wrapper .title' => 'color: {{VALUE}}',
				],
			]
		);

        $this->add_responsive_control(
			'title_bottom_space',
			[
				'label' => esc_html__( 'Title Top Space', 'demo-core' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 300,
						'step' => 1,
					],
				],
				'default' => [
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .category-box-wrapper .title' => 'margin-top: {{SIZE}}{{UNIT}};',
				],
			]
		);


        $this->add_responsive_control(
			'box_rotate',
			[
				'label' => esc_html__( 'Rotate', 'demo-core' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 360,
						'step' => 1,
					],
				],
				'default' => [
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .category-box-wrapper .single-category-box' => 'transform: rotate({{SIZE}}deg);',
				],
			]
		);

        
        $this->end_controls_section();

        // Image Style
        $this->start_controls_section(
            'image_section_style',
            [
                'label' => __( 'Image Style', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'image_wrapper_size',
            [
                'label'      => __('Image Wrapper Size', 'demo-core'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 700,
                        'step' => 1,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .category-box-wrapper .category-img-wrapper' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
			'image_wrapper_padding',
			[
				'label' => esc_html__( 'Image Wrapper Padding', 'demo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'default' => [
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .category-box-wrapper .category-img-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);   
        

        $this->add_responsive_control(
			'image_border_radius',
			[
				'label' => esc_html__( 'Image Border Radius', 'demo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default' => [
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .category-box-wrapper .category-img-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					// '{{WRAPPER}} .category-box-wrapper .category-img-wrapper img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);


        $this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'image_wrapper_background',
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .category-box-wrapper .category-img-wrapper',
			]
		);

        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'image_wrapper_border',
				'selector' => '{{WRAPPER}} .category-box-wrapper .category-img-wrapper',
			]
		);

        $this->add_control(
			'image_box_shadow_options',
			[
				'label' => esc_html__( 'Image Box Shadow', 'demo-core' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

        $this->start_controls_tabs(
			'image_style_tabs'
		);

		$this->start_controls_tab(
			'image_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'demo-core' ),
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'img_box_shadow',
				'selector' => '{{WRAPPER}} .category-box-wrapper .category-img-wrapper',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'image_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'demo-core' ),
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'img_box_shadow_hover',
				'selector' => '{{WRAPPER}} .category-box-wrapper .category-img-wrapper:hover',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();


        
        $this->end_controls_section();

    }

    protected function render( $instance = [] ) {

        $settings = $this->get_settings_for_display();





        $this->add_render_attribute( 'container', 'class', 'category-box-wrapper' );
        if($settings['parallax_effect'] == 'yes'){

            $x_axis_translation = $settings['x_axis_translation']['size'] ? $settings['x_axis_translation']['size'] : 0;
            $y_axis_translation = $settings['y_axis_translation']['size'] ? $settings['y_axis_translation']['size'] : 0;
            $x_axis_rotation    = $settings['x_axis_rotation']['size'] ? $settings['x_axis_rotation']['size'] : 0;
            $y_axis_rotation    = $settings['y_axis_rotation']['size'] ? $settings['y_axis_rotation']['size'] : 0;
            $z_axis_rotation    = $settings['z_axis_rotation']['size'] ? $settings['z_axis_rotation']['size'] : 0;
            $global_scale       = $settings['global_scale']['size'] ? $settings['global_scale']['size'] : 1;
            
            $this->add_render_attribute(
                'container',
                [
                    'class'         => 'category-box-wrapper demo-parallax-item',
                    'data-parallax' => '{"x": ' . esc_attr( $x_axis_translation ) . ', "y": ' . esc_attr( $y_axis_translation ) . ', "rotateX": ' . esc_attr( $x_axis_rotation ) . ', "rotateY": ' . esc_attr( $y_axis_rotation ) . ', "rotateZ": ' . esc_attr( $z_axis_rotation ) . ', "scale": ' . esc_attr( $global_scale ) . '}'
                ]
            );
            if ( 'yes' === $settings['disable_parallax_at_responsive_big_tablet'] ){
                $this->add_render_attribute( 'container', 'class', 'category-box-wrapper demo-parallax-disable-at-big-tablet' );
            };
    
            if ( 'yes' === $settings['disable_parallax_at_responsive_small_tablet'] ) {
                $this->add_render_attribute( 'container', 'class', 'category-box-wrapper demo-cat-box-parallax-disable-at-small-tablet' );
            };

        }

        echo '<div ' . $this->get_render_attribute_string( 'container' ) . '>';
            echo '<div class="single-category-box">';
                echo '<div class="category-img-wrapper">';
                    echo Group_Control_Image_Size::get_attachment_image_html( $settings, 'item_imagesize', 'item_image' );
                echo '</div>';

                if($settings['text']){
                    echo '<'.$settings['title_tag'].' class="title">';
                        echo $settings['text'];
                    echo'</'.$settings['title_tag'].'>';
                }
            echo '</div>';
        echo '</div>';
   

    }

}

