<?php

namespace DemoCore\Widgets;

use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Typography;
use \Elementor\Icons_Manager;
use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.

class Demo_Button extends Widget_Base {

	public function get_name() {
		return 'demo-button';
	}

	public function get_title() {
		return __( 'Button', 'demo-core' );
	}

    public function get_icon() {
        return 'demo-elementor-icon eicon-button';
    }

	public function get_keywords() {
		return [ 'demo', 'button', 'link', 'url', 'btn' ];
	}

    public function get_script_depends() {
		return [ 'demo-marquee','demo-active' ];
	}

	public function get_categories() {
		return [ 'demo-core' ];
	}

    // =========== Register Controls ===========
	protected function register_controls() {

        $icon_position = is_rtl() ? 'before' : 'after';

  		$this->start_controls_section(
            'section_button',
            [
                'label' => __( 'Button', 'demo-core' )
            ]
        );

        $this->add_control(
            'style',
            [
                'label'   => __( 'Style', 'demo-core' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'custom',
                'options' => [
                    '1' => __( 'Default',   'demo-core' ),
                    '2'     => __( 'Style 2',   'demo-core' ),
                    '3'   => __( 'Style 3',   'demo-core' ),
                    'custom'  => __( 'Custom',   'demo-core' )
                ]
            ]
        );

        $this->add_control(
            'size',
            [
                'label'   => __( 'Size', 'demo-core' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'custom',
                'options' => [
                    'custom' => __( 'Custom',   'demo-core' ),
                    'small'  => __( 'Small',   'demo-core' ),
                    'medium' => __( 'Medium',   'demo-core' ),
                    'large'  => __( 'Large',   'demo-core' )
                ]
            ]
        );

        $this->add_control(
            'text',
            [
                'label'       => __( 'Text', 'demo-core' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'default'     => __( 'Get Started', 'demo-core' ),
                'placeholder' => __( 'Enter button text.', 'demo-core' )
            ]
        );

        $this->add_control(
            'url',
            [
                'label'         => __( 'Link', 'demo-core' ),
                'type'          => Controls_Manager::URL,
                'label_block'   => true,
                'show_external' => true,
                'placeholder'   => __( 'https://your-link.com', 'demo-core' ),
                'dynamic'        => [
                    'active'     => true
                ],
                'default'         => [
                    'url'         => '#',
                    'is_external' => ''
                ]
            ]
        );

        $this->add_control(
			'enable_btn_icon',
			[
				'label' => esc_html__( 'Button Icon', 'demo-core' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'demo-core' ),
				'label_off' => esc_html__( 'Hide', 'demo-core' ),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);

        $this->add_control(
            'icon',
            [
                'label'   => __( 'Icon', 'demo-core' ),
                'type'    => Controls_Manager::ICONS,
                'default'     => [
                    'value'   => 'icon-4',
                    'library' => 'demo-custom-icons'
                ],
                'condition' => [
                    'enable_btn_icon' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'icon_position',
            [
                'label'   => __( 'Icon Position', 'demo-core' ),
                'type'    => Controls_Manager::SELECT,
                'default' => is_rtl() ? 'before' : 'after',
                'options' => [
                    'before' => __( 'Before',   'demo-core' ),
                    'after'  => __( 'After',    'demo-core' )
                ],
                'condition' => [
                    'enable_btn_icon' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_indent',
            [
                'label'       => __( 'Icon Spacing', 'demo-core' ),
                'type'        => Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'range'       => [
                    'px'      => [
                        'max' => 50
                    ]
                ],
                'selectors'   => [
                    '{{WRAPPER}} .edubin-button-icon-position-before i, {{WRAPPER}} .edubin-button-icon-position-before svg' => 'padding-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .edubin-button-icon-position-after i, {{WRAPPER}} .edubin-button-icon-position-after svg'  => 'padding-left: {{SIZE}}{{UNIT}};'
                ],
                'condition' => [
                    'enable_btn_icon' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_top_spacing',
            [
                'label'       => __( 'Icon Top Spacing', 'demo-core' ),
                'type'        => Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'range'       => [
                    'px'      => [
                        'max' => 50
                    ]
                ],
                'selectors'   => [
                    '{{WRAPPER}} .edubin-button-icon-position-before i, {{WRAPPER}} .edubin-button-icon-position-before svg, {{WRAPPER}} .edubin-button-icon-position-after i, {{WRAPPER}} .edubin-button-icon-position-after svg'  => 'top: {{SIZE}}{{UNIT}};'
                ],
                'condition' => [
                    'enable_btn_icon' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label'        => __( 'Icon Size', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'size_units'   => [ 'px' ],
                'range'        => [
                    'px'       => [
                        'min'  => 0,
                        'max'  => 200,
                        'step' => 1
                    ]
                ],
                'selectors'    => [
                    '{{WRAPPER}} .edubin-btn svg' => 'height: {{SIZE}}{{UNIT}};'
                ],
                'condition' => [
                    'enable_btn_icon' => 'yes',
                ],
            ]
        );


        $this->add_responsive_control(
            'alignment',
            [
                'label'          => __( 'Alignment', 'demo-core' ),
                'type'           => Controls_Manager::CHOOSE,
                'options'        => [
                    'flex-start' => [
                        'title'  => __( 'Left', 'demo-core' ),
                        'icon'   => 'eicon-text-align-left'
                    ],
                    'center'     => [
                        'title'  => __( 'Center', 'demo-core' ),
                        'icon'   => 'eicon-text-align-center'
                    ],
                    'flex-end'   => [
                        'title'  => __( 'Right', 'demo-core' ),
                        'icon'   => 'eicon-text-align-right'
                    ]
                ],
                'selectors'      => [
                    '{{WRAPPER}} .edubin-button-widget-wrapper' => 'justify-content: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
			'enable_btn_video_popup',
			[
				'label' => esc_html__( 'Enable Button Video PopUp?', 'demo-core' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'demo-core' ),
				'label_off' => esc_html__( 'No', 'demo-core' ),
                'description' => esc_html__('Add Youtube Video Link to link for video pop up'),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);

        $this->end_controls_section();

        $this->start_controls_section(
            'container_style',
            [
                'label' => __( 'Container', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'size' => ['custom']
                ]
            ]
        );

        $this->add_responsive_control(
            'padding',
            [
                'label'      => __( 'Padding', 'demo-core' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .edubin-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ]
            ]
        );

        $this->add_responsive_control(
            'height',
            [
                'label'        => __( 'Height', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'size_units'   => [ 'px' ],
                'range'        => [
                    'px'       => [
                        'min'  => 0,
                        'max'  => 200,
                        'step' => 1
                    ]
                ],
                'selectors'    => [
                    '{{WRAPPER}} .edubin-btn' => 'height: {{SIZE}}{{UNIT}};'
                ]
            ]
        );

        $this->add_responsive_control(
            'line_height',
            [
                'label'        => __( 'Line Height', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'size_units'   => [ 'px' ],
                'range'        => [
                    'px'       => [
                        'min'  => 0,
                        'max'  => 200,
                        'step' => 1
                    ]
                ],
                'selectors'    => [
                    '{{WRAPPER}} .edubin-btn' => 'line-height: {{SIZE}}{{UNIT}};'
                ]
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'button_style',
            [
                'label' => __( 'Style', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'typography',
                'selector' => '{{WRAPPER}} .edubin-btn'
            ]
        );
      
        $this->start_controls_tabs( 
            'style_tabs',
            [
                'condition' => [
                    'style' => ['custom','2', '3']
                ]
            ]
        );

            $this->start_controls_tab( 'normal', [ 'label' => __( 'Normal', 'demo-core' ) ] );

            $this->add_control(
                'color',
                [
                    'label'     => __( 'Color', 'demo-core' ),
                    'type'      => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .edubin-btn' => 'color: {{VALUE}};',
                        '{{WRAPPER}} .edubin-btn svg' => 'fill: {{VALUE}};'
                    ]
                ]
            );

            $this->add_control(
                'bg_color',
                [
                    'label'     => __( 'Background Color', 'demo-core' ),
                    'type'      => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .edubin-btn' => 'background: {{VALUE}};'
                    ]
                ]
            );

            $this->add_group_control(
                Group_Control_Border::get_type(),
                [
                    'name'     => 'border',
                    'selector' => '{{WRAPPER}} .edubin-btn'
                ]
            );

            $this->add_responsive_control(
                'border_radius',
                [
                    'label'      => __( 'Border Radius', 'demo-core' ),
                    'type'       => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%' ],
                    'selectors'  => [
                        '{{WRAPPER}} .edubin-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                    ]
                ]
            );

            $this->add_group_control(
                Group_Control_Box_Shadow::get_type(),
                [
                    'name'     => 'box_shadow',
                    'selector' => '{{WRAPPER}} .edubin-btn'
                ]
            );

            $this->end_controls_tab();

            $this->start_controls_tab( 'hover', [ 'label' => __( 'Hover', 'demo-core' ) ] );

            $this->add_control(
                'hover_color',
                [
                    'label'     => __( 'Color', 'demo-core' ),
                    'type'      => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .edubin-btn:hover' => 'color: {{VALUE}};',
                        '{{WRAPPER}} .edubin-btn:hover svg' => 'fill: {{VALUE}};'
                    ]
                ]
            );

            $this->add_control(
                'hover_bg_color',
                [
                    'label'     => __( 'Background Color', 'demo-core' ),
                    'type'      => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .edubin-btn:hover' => 'background: {{VALUE}};',
                        '{{WRAPPER}} .edubin-btn-3:after' => 'background: {{VALUE}};'
                    ]
                ]
            );

            $this->add_group_control(
                Group_Control_Border::get_type(),
                [
                    'name'     => 'hover_border',
                    'selector' => '{{WRAPPER}} .edubin-btn:hover'
                ]
            );

            $this->add_responsive_control(
                'hover_border_radius',
                [
                    'label'      => __( 'Border Radius', 'demo-core' ),
                    'type'       => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%' ],
                    'selectors'  => [
                        '{{WRAPPER}} .edubin-btn:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                    ]
                ]
            );

            $this->add_group_control(
                Group_Control_Box_Shadow::get_type(),
                [
                    'name'     => 'hover_box_shadow',
                    'selector' => '{{WRAPPER}} .edubin-btn:hover'
                ]
            );

            $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();
	}
// =========== Render ===========
	protected function render() {
        $settings     = $this->get_settings_for_display();

        $this->add_render_attribute(
            'container',
            [
                'class' => [
                    'edubin-btn',
                    'edubin-btn-' . esc_attr( $settings['style'] ),
                    'edubin-btn-size-' . esc_attr( $settings['size'] ),
                ]
            ]
        );

        if ($settings['enable_btn_icon'] == 'yes'){
            $this->add_render_attribute( 'container', 'class', ' edubin-btn-icon edubin-button-icon-position-' . esc_attr( $settings['icon_position'] ) );
        };

        if ($settings['enable_btn_video_popup'] == 'yes'){
            $this->add_render_attribute( 'container', 'class', 'bla-1' . esc_attr( $settings['icon_position'] ) );
        };

        if ( 'custom' !== $settings['style'] ) :
            $this->add_render_attribute( 'container', 'class', 'default-style' );
        endif;

        if ( $settings['url']['url'] ) :
            $this->add_render_attribute( 'container', 'href', esc_url( $settings['url']['url'] ) );
            if ( $settings['url']['is_external'] ) :
                $this->add_render_attribute( 'container', 'target', '_blank' );
            endif;
            if ( $settings['url']['nofollow'] ) :
                $this->add_render_attribute( 'container', 'rel', 'nofollow' );
            endif;
        endif;

        echo '<div class="edubin-button-widget-wrapper">';
            if ( $settings['text'] ) :
                echo '<a ' . $this->get_render_attribute_string( 'container' ) . '>';
                    if ( 'before' === $settings['icon_position'] && ! empty( $settings['icon']['value'] ) ) :
                        Icons_Manager::render_icon( $settings['icon'] );
                    endif;
                    echo esc_html( $settings['text'] );
                    if ( 'after' === $settings['icon_position'] && ! empty( $settings['icon']['value'] ) ) :
                        Icons_Manager::render_icon( $settings['icon'] );
                    endif;
                echo '</a>';
            endif;
        echo '</div>';
    }
}