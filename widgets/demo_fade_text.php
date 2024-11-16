<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Demo_Elementor_Widget_Fade_Text extends Widget_Base {

    public function get_name()
    {
        return 'demo-styled-text-addons';
    }

    public function get_title()
    {
        return __('Styled Text', 'demo-core');
    }

    public function get_icon()
    {
        return 'demo-elementor-icon eicon-t-letter-bold';
    }

    public function get_categories()
    {
        return ['demo-core'];
    }

    public function get_keywords() {
        return ['text', 'heading', 'fade', 'addons'];
    }
    
    public function get_help_url() {
        return 'https://thepixelcurve.com/docs/general-widgets/call-to-action-widget/';
    }
    protected function register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'demo-core'),
            ]
        );

        $this->add_control(
			'text',
			[
				'label' => esc_html__( 'Title', 'demo-core' ),
				'type' => Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Fade Text', 'demo-core' ),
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
					'{{WRAPPER}} .fade-text-wrapper' => 'text-align: {{VALUE}};',
				],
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
				'selector' => '{{WRAPPER}} .fade-text-wrapper .title',
			]
		);
        
        $this->add_control(
			'text_color',
			[
				'label' => esc_html__( 'Text Color', 'demo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .fade-text-wrapper .title' => 'color: {{VALUE}}',
				],
			]
		);

        $this->add_control(
			'gradient_options',
			[
				'label' => esc_html__( 'Text Gradient Color', 'demo-core' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

        $this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'text_bg_color',
				'types' => [ 'gradient' ],
				'selector' => '{{WRAPPER}} .fade-text-wrapper .title',
			]
		);
        
        $this->end_controls_section();

    }

    protected function render( $instance = [] ) {

        $settings = $this->get_settings_for_display();

        echo '<div class="fade-text-wrapper">';
            echo '<'.$settings['title_tag'].' class="title">';
                echo $settings['text'];
            echo'</'.$settings['title_tag'].'>';
        echo '</div>';
   

    }

}

