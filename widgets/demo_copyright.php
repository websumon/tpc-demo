<?php

namespace DemoCore\HF\Widgets;

use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Widget_Base;
if ( ! defined( 'ABSPATH' ) ) exit; 

class Demo_Copyright extends Widget_Base {

	public function get_name() {
		return 'demo-footer-copyright';
	}

	public function get_title() {
		return __( 'Copyright', 'demo-core' );
	}

    public function get_icon() {
        return 'demo-elementor-icon eicon-footer';
    }

	public function get_keywords() {
		return [ 'demo', 'copy', 'right', 'footer' ];
	}

	public function get_categories() {
		return [ 'demo_hf_elementor_widgets' ];
	}

    // =========== Register Controls ===========
	protected function register_controls() {
        $primary_color = demo_set_value( 'primary_color', '#1ab69d' );
        
        $this->start_controls_section(
            'section_copyright',
            [
                'label' => __( 'Copyright', 'demo-core' )
            ]
        );

        $this->add_control(
			'shortcode',
			[
				'label'   => __( 'Copyright Text', 'demo-core' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => __( 'Copyright [demo_core_running_year] [demo_core_site_title] | Developed By Pixelcurve. All Rights Reserved', 'demo-core' )
			]
		);

        $this->end_controls_section();

        $this->start_controls_section(
            'copyright_style',
            [
                'label'     => __( 'Copyright', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE
            ]
        );

        $this->add_responsive_control(
            'alignment',
            [
                'label'          => __( 'Alignment', 'demo-core' ),
                'type'           => Controls_Manager::CHOOSE,
                'options'        => [
                    'left' => [
                        'title'  => __( 'Left', 'demo-core' ),
                        'icon'   => 'eicon-h-align-left'
                    ],
                    'center'     => [
                        'title'  => __( 'Center', 'demo-core' ),
                        'icon'   => 'eicon-h-align-center'
                    ],
                    'right'   => [
                        'title'  => __( 'Right', 'demo-core' ),
                        'icon'   => 'eicon-h-align-right'
                    ]
                ],
                'selectors'      => [
                    '{{WRAPPER}} .demo-copyright-wrapper' => 'text-align: {{VALUE}};'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'typography',
                'selector' => '{{WRAPPER}} .demo-copyright-wrapper span'
            ]
        );

        $this->add_control(
            'color',
            [
                'label'     => __( 'Color', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-copyright-wrapper span, {{WRAPPER}} .demo-copyright-wrapper a' => 'color: {{VALUE}}'
                ]
            ]
        );

        $this->add_control(
            'link_color',
            [
                'label'       => __( 'Link Color', 'demo-core' ),
                'type'        => Controls_Manager::COLOR,
                'description' => __( 'Only applicable if there is any link.', 'demo-core' ),
                'selectors'   => [
                    '{{WRAPPER}} .demo-copyright-wrapper span a' => 'color: {{VALUE}}'
                ]
            ]
        );

        $this->add_control(
            'hover_color',
            [
                'label'       => __( 'Link Hover Color', 'demo-core' ),
                'type'        => Controls_Manager::COLOR,
                'default'     => $primary_color,
                'description' => __( 'Only applicable if there is any link.', 'demo-core' ), 
                'selectors'   => [
                    '{{WRAPPER}} .demo-copyright-wrapper a:hover' => 'color: {{VALUE}}'
                ]
            ]
        );

        $this->end_controls_section();
    }

    // =========== Render ===========
    protected function render() {
        $settings = $this->get_settings_for_display();
        $copyright = do_shortcode( shortcode_unautop( $settings['shortcode'] ) );

        echo '<div class="demo-copyright-wrapper">';
            echo '<span>' . wp_kses_post( $copyright ) . '</span>';
        echo '</div>';
    }
}