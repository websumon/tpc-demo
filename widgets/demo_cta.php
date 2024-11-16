<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Icons_Manager;
use \Elementor\Widget_Base;

use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Demo_Elementor_Widget_CTA extends Widget_Base {

    public function get_name()
    {
        return 'demo-cta';
    }

    public function get_title()
    {
        return __('Call To Action', 'demo-core');
    }

    public function get_icon()
    {
        return 'demo-elementor-icon eicon-bullet-list';
    }

    public function get_categories()
    {
        return ['demo-core'];
    }

    public function get_keywords() {
        return [ 'CTA', 'cta', 'call to action' , 'call' ];
    }
    
    public function get_help_url() {
        return 'https://thepixelcurve.com/docs/general-widgets/call-to-action-widget/';
    }
    protected function register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'demo-core' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
    
        $this->add_control(
            'icon',
            [
                'label' => esc_html__( 'Icon', 'demo-core' ),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-star',
                    'library' => 'solid',
                ],
            ]
        );
        $this->add_control(
            'show_content',
            [
                'label' => __( 'Content', 'demo-core' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'demo-core' ),
                'label_off' => __( 'Hide', 'demo-core' ),
                'default' => 'yes',
                'return_value' => 'yes',
            ]
        );
        $this->add_control(
            'title',
            [
                'label' => __( 'Text 1', 'demo-core' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( '321 325 5678', 'demo-core' ),
                'placeholder' => __( 'Type your text here', 'demo-core' ),
                'label_block' => true
            ]
        );
    
        $this->add_control(
            'text',
            [
                'label' => __( 'Text 2', 'demo-core' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( 'Call For Any Query', 'demo-core' ),
                'placeholder' => __( 'Type your text here', 'demo-core' ),
                'label_block' => true
            ]
        );
    
        $this->end_controls_section();
    
        $this->start_controls_section(
            'style_section',
            [
                'label' => __( 'Style', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'background',
                'label' => esc_html__( 'Background', 'demo-core' ),
                'types' => [ 'classic', 'gradient','video' ],
                'selector' => '{{WRAPPER}} .demo-cta-1',
            ]
        );  
    
        $this->add_control(
            'image_overlay_heading',
            [
                'label' => esc_html__( 'Overview', 'elementor' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );
    
        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'background_overlay',
                'label' => esc_html__( 'Background', 'demo-core' ),
                'types' => [ 'classic', 'gradient','video' ],
                'selector' => '{{WRAPPER}} .demo-cta-1:before',
            ]
        );  
        $this->end_controls_section();
    
        $this->start_controls_section(
            'section_style_content',
            [
                'label' => esc_html__( 'Content', 'elementor' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
    
        $this->add_control(
            'heading_title',
            [
                'label' => esc_html__( 'Title', 'elementor' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );
    
        $this->add_control(
            'title_color',
            [
                'label' => esc_html__( 'Color', 'elementor' ),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-cta-1 .cta-content .number' => 'color: {{VALUE}};',
                ],
            ]
        );
    
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .demo-cta-1 .cta-content .number',
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
                ],
            ]
        );
    
        $this->add_control(
            'heading_description',
            [
                'label' => esc_html__( 'Text', 'elementor' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );
    
        $this->add_control(
            'text_color',
            [
                'label' => esc_html__( 'Color', 'elementor' ),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-cta-1 .cta-content p' => 'color: {{VALUE}};',
                ],
    
            ]
        );
    
        $this->add_control(
            'icon_1',
            [
                'label' => esc_html__( 'Icon', 'elementor' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );
    
        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__( 'Color', 'elementor' ),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-cta-1 .cta-content .cta-icon i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .demo-cta-1 .cta-content .cta-icon svg' => 'fill: {{VALUE}};',
                ],
            ]
        );
    
        $this->add_control(
            'icon_background',
            [
                'label' => esc_html__( 'Background', 'elementor' ),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-cta-1 .cta-content .cta-icon' => 'background: {{VALUE}};',
                ],
            ]
        );
        
    
        $this->add_responsive_control(
            'text_padding',
            [
                'label' => esc_html__( 'Padding', 'elementor' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .demo-cta-1 .cta-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );
    }

    protected function render( $instance = [] ) {

        $settings = $this->get_settings_for_display();

        echo '<div class="demo-cta-1">';
            echo '<div class="cta-content">';
                if ($settings['show_content']){
                    echo '<div class="cta-icon">';
                        Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true' ] );
                    echo '</div>';

                    echo '<div class="cta-text">';
                        echo '<p>'.$settings['text'].'</p>';
                        echo '<span class="number">'.$settings['title'].'</span>';
                    echo '</div>';
                };

            echo '</div>';
        echo '</div>';

    
    }

}

