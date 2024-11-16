<?php

namespace DemoCore\Widgets;

use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Css_Filter;
use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.

class Lottie extends Widget_Base {

	public function get_name() {
		return 'demo-lottie';
	}

	public function get_title() {
		return __( 'Lottie', 'demo-core' );
	}

    public function get_icon() {
        return 'demo-elementor-icon eicon-lottie';
    }

	public function get_script_depends() {
        return [ 'lottie-js' ];
	}

	public function get_keywords() {
		return [ 'demo', 'effect', 'animation', 'lottie' ];
	}

	public function get_categories() {
		return [ 'demo_elementor_widgets' ];
	}

    // =========== Register Controls ===========
	protected function _register_controls() {
    
        $this->start_controls_section(
            'section_lottie_animation',
            [
                'label' => __( 'Lottie Animation', 'demo-core' )
            ]
        );

        $this->add_control(
            'source',
            [
                'label'   => __( 'Source', 'demo-core' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'media-file',
                'options' => [
                    'media-file'   => __( 'Media File', 'demo-core' ),
                    'external-url' => __( 'External URL', 'demo-core' )
                ]
            ]
        );

        $this->add_control(
            'source_external_url',
            [
                'label'       => __( 'External URL', 'demo-core' ),
                'type'        => Controls_Manager::URL,
                'placeholder' => __( 'Enter your URL', 'demo-core' ),
                'default'     => [
                    'url'     => DEMO_ASSETS_URL . 'lotties/lottie_default.json'
                ],
                'condition'   => [
                    'source'  => 'external-url'
                ]
            ]
        );

        $this->add_control(
            'source_json',
            [
                'label'      => __( 'Upload JSON File( JSON Link )', 'demo-core' ),
                'type'       => Controls_Manager::MEDIA,
                'media_type' => 'application/json',
                'default'    => [
                    'url'    => DEMO_ASSETS_URL . 'lotties/lottie_default.json'
                ],
                'condition'  => [
                    'source' => 'media-file'
                ]
            ]
        );
        
        $this->add_responsive_control(
            'align',
            [
                'label'   => __( 'Alignment', 'demo-core' ),
                'type'    => Controls_Manager::CHOOSE,
                'options' => [
                    'left'      => [
                        'title' => __( 'Left', 'demo-core' ),
                        'icon'  => 'eicon-text-align-left'
                    ],
                    'center'    => [
                        'title' => __( 'Center', 'demo-core' ),
                        'icon'  => 'eicon-text-align-center'
                    ],
                    'right'     => [
                        'title' => __( 'Right', 'demo-core' ),
                        'icon'  => 'eicon-text-align-right'
                    ]
                ],
                'prefix_class'  => 'elementor%s-align-',
                'default'       => 'center'
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_lottie_settings',
            [
                'label' => __( 'Settings', 'demo-core' )
            ]
        );

        $this->add_control(
            'trigger',
            [
                'label'   => __( 'Trigger', 'demo-core' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'autoplay',
                'options' => [
                    'arriving_to_viewport' => __( 'Viewport', 'demo-core' ),
                    'on_click'             => __( 'On Click', 'demo-core' ),
                    'on_hover'             => __( 'On Hover', 'demo-core' ),
                    'autoplay'             => __( 'Autoplay', 'demo-core' ),
                    'bind_to_scroll'       => __( 'Scroll', 'demo-core' )
                ]
                
            ]
        );

        $this->add_control(
            'loop',
            [
                'label'        => __( 'Loop', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'yes',
                'return_value' => 'yes'
            ]
        );

        $this->add_control(
            'speed',
            [
                'label'        => __( 'Play Speed', 'demo-core' ) . ' (x)',
                'type'         => Controls_Manager::SLIDER,
                'size_units'   => [ 'px' ],
                'default'      => [
                    'unit'     => 'px',
                    'size'     => 1
                ],
                'range'        => [
                    'px'       => [
                        'min'  => 0.1,
                        'max'  => 10,
                        'step' => 0.1
                    ]
                ]                
            ]
        );

        $this->add_control(
            'reverse_animation',
            [
                'label'        => __( 'Reverse', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes'
            ]
        );

        $this->add_control(
            'renderer',
            [
                'label'      => __( 'Renderer', 'demo-core' ),
                'type'       => Controls_Manager::SELECT,
                'default'    => 'svg',
                'options'    => [
                    'svg'    => __( 'SVG', 'demo-core' ),
                    'canvas' => __( 'Canvas', 'demo-core' )
                ]
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'style',
            [
                'label' => __( 'Lottie', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE
            ]
        );

        $this->add_responsive_control(
            'width',
            [
                'label'          => __( 'Width', 'demo-core' ),
                'type'           => Controls_Manager::SLIDER,
                'default'        => [
                    'unit'       => '%'
                ],
                'tablet_default' => [
                    'unit'       => '%'
                ],
                'mobile_default' => [
                    'unit'       => '%'
                ],
                'size_units'     => [ '%', 'px', 'vw' ],
                'range'          => [
                    '%'          => [
                        'min'    => 1,
                        'max'    => 100,
                    ],
                    'px'         => [
                        'min'    => 1,
                        'max'    => 1000
                    ],
                    'vw'         => [
                        'min'    => 1,
                        'max'    => 100
                    ]
                ],
                'selectors'       => [
                    '{{WRAPPER}} .demo-lottie-animation-wrapper svg' => 'max-width: {{SIZE}}{{UNIT}};'
                ]
            ]
        );

        $this->add_responsive_control(
            'space',
            [
                'label'          => __( 'Max Width', 'demo-core' ),
                'type'           => Controls_Manager::SLIDER,
                'default'        => [
                    'unit'       => '%'
                ],
                'tablet_default' => [
                    'unit'       => '%'
                ],
                'mobile_default' => [
                    'unit'       => '%',
                ],
                'size_units'     => [ '%', 'px', 'vw' ],
                'range'          => [
                    '%'          => [
                        'min'    => 1,
                        'max'    => 100
                    ],
                    'px'         => [
                        'min'    => 1,
                        'max'    => 1000
                    ],
                    'vw'         => [
                        'min'    => 1,
                        'max'    => 100
                    ]
                ],
                'selectors'      => [
                    '{{WRAPPER}} .demo-lottie-animation-wrapper svg' => 'max-width: {{SIZE}}{{UNIT}};'
                ]
            ]
        );

        $this->add_control(
            'separator_panel_style',
            [
                'type'  => Controls_Manager::DIVIDER,
                'style' => 'thick'
            ]
        );

        $this->start_controls_tabs( 'image_effects' );

            $this->start_controls_tab( 'normal', [ 'label' => __( 'Normal', 'demo-core' ) ] );

            $this->add_control(
                'opacity',
                [
                    'label'           => __( 'Opacity', 'demo-core' ),
                    'type'            => Controls_Manager::SLIDER,
                    'range'           => [
                        'px'          => [
                            'max'     => 1,
                            'min'     => 0.10,
                            'step'    => 0.01
                        ]
                    ],
                    'selectors'       => [
                        '{{WRAPPER}} .demo-lottie-animation-wrapper svg' => 'opacity: {{SIZE}};'
                    ]
                ]
            );

            $this->add_group_control(
                Group_Control_Css_Filter::get_type(),
                [
                    'name'     => 'css_filters',
                    'selector' => '{{WRAPPER}} .demo-lottie-animation-wrapper svg'
                ]
            );

            $this->end_controls_tab();

            $this->start_controls_tab( 'hover', [ 'label' => __( 'Hover', 'demo-core' ) ] );

            $this->add_control(
                'opacity_hover',
                [
                    'label'           => __( 'Opacity', 'demo-core' ),
                    'type'            => Controls_Manager::SLIDER,
                    'range'           => [
                        'px'          => [
                            'max'     => 1,
                            'min'     => 0.10,
                            'step'    => 0.01
                        ]
                    ],
                    'selectors'       => [
                        '{{WRAPPER}} .demo-lottie-animation-wrapper:hover svg' => 'opacity: {{SIZE}};'
                    ]
                ]
            );

            $this->add_group_control(
                Group_Control_Css_Filter::get_type(),
                [
                    'name'     => 'css_filters_hover',
                    'selector' => '{{WRAPPER}} .demo-lottie-animation-wrapper:hover svg'
                ]
            );

            $this->add_control(
                'background_hover_transition',
                [
                    'label'           => __( 'Transition Duration', 'demo-core' ),
                    'type'            => Controls_Manager::SLIDER,
                    'range'           => [
                        'px'          => [
                            'max'     => 3,
                            'step'    => 0.1
                        ]
                    ],
                    'selectors'       => [
                        '{{WRAPPER}} .demo-lottie-animation-wrapper svg' => 'transition-duration: {{SIZE}}s'
                    ]
                ]
            );

            $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();
	}

    // =========== Render ===========
	protected function render() {
        $settings = $this->get_settings_for_display();

        $this->add_render_attribute( 
            'container', 
            [ 
                'class'         => 'demo-lottie-animation-wrapper',
                'data-source'   => esc_attr( $settings['source'] ),
                'data-renderer' => esc_attr( $settings['renderer'] ),
                'data-trigger'  => esc_attr( $settings['trigger'] )
            ]
        );

        if ( isset( $settings['speed'] ) ) :
            $this->add_render_attribute( 'container', 'data-speed', esc_attr( $settings['speed']['size'] ) );
        endif;

        if ( 'yes' === $settings['loop'] ) :
            $this->add_render_attribute( 'container', 'data-loop', 'true' );
        else :
            $this->add_render_attribute( 'container', 'data-loop', 'false' );
        endif;

        if ( 'yes' === $settings['reverse_animation'] ) :
            $this->add_render_attribute( 'container', 'data-reverse', 'true' );
        else :
            $this->add_render_attribute( 'container', 'data-reverse', 'false' );
        endif;
        
        if ( 'media-file' === $settings['source'] ) :
            $this->add_render_attribute( 'container', 'data-json', esc_url( $settings['source_json']['url'] ) );
        elseif( 'external-url' === $settings['source'] ) :
            $this->add_render_attribute( 'container', 'data-external', esc_url( $settings['source_external_url']['url'] ) );
        endif;
        
        echo '<div ' . $this->get_render_attribute_string( 'container' ) . '></div>';
    }
}