<?php

namespace DemoCore\Widgets;

use \DemoCore\Helper;
use \Elementor\Controls_Manager;
use \Elementor\Plugin;
use \Elementor\Repeater;
use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.

class Tabs extends Widget_Base {

    public function get_name() {
        return 'demo-tabs';
    }

    public function get_title() {
        return __( 'Tabs', 'demo-core' );
    }

    public function get_icon() {
        return 'demo-elementor-icon eicon-tabs';
    }

    public function get_keywords() {
        return [ 'demo', 'tabs' ];
    }

    public function get_categories() {
        return [ 'demo_elementor_widgets' ];
    }

    // =========== Render ===========
    protected function register_controls() {

        $this->start_controls_section(
            'section_tabs',
            [
                'label' => __( 'Tabs', 'demo-core' )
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
                    '2'   => __( 'Style 2', 'demo-core' )
                ]
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'title', 
            [
                'label'       => __( 'Title', 'demo-core' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'default'     => __( 'Tab Title', 'demo-core' )
            ]
        );

        $repeater->add_control(
            'content_type',
            [
                'label'   => __( 'Content Type', 'demo-core' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'content',
                'options' => [
                    'content'        => __( 'Content', 'demo-core' ),
                    'saved-template' => __( 'Saved Template', 'demo-core' ),
                    'shortcode'      => __( 'ShortCode', 'demo-core' )
                ]
            ]
        );

        $repeater->add_control(
            'content', 
            [
                'label'       => __( 'Content', 'demo-core' ),
                'type'        => Controls_Manager::WYSIWYG,
                'label_block' => true,
                'default'     => __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'demo-core' ),
                'condition'   => [
                    'content_type' => 'content'
                ]
            ]
        );

        $repeater->add_control(
            'saved_template',
            [
                'label'     => __( 'Select Section', 'demo-core' ),
                'type'      => Controls_Manager::SELECT,
                'options'   => Helper::get_saved_template( 'section' ),
                'default'   => '-1',
                'condition' => [
                    'content_type' => 'saved-template'
                ]
            ]
        );

        $repeater->add_control(
            'shortcode',
            [
                'label'       => __( 'Enter your shortcode', 'demo-core' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'placeholder' => __( '[gallery]', 'demo-core' ),
                'condition'   => [
                    'content_type' => 'shortcode'
                ]
            ]
        );

        $this->add_control(
            'items',
            [
                'type'            => Controls_Manager::REPEATER,
                'fields'          => $repeater->get_controls(),
                'title_field'     => '{{title}}',
                'default'         => [
                    [ 'title'     => __( 'Tab #1', 'demo-core' ) ],
                    [ 
                        'title'   => __( 'Tab #2', 'demo-core' ) ,
                        'content' => __( 'The placeholder text, beginning with the line “Lorem ipsum dolor sit amet, consectetur adipiscing elit”, looks like Latin because in its youth, centuries ago, it was Latin.', 'demo-core' ) 
                    ]
                ]
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'title_style',
            [
                'label'     => __( 'Title', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE
            ]
        );

        $this->add_responsive_control(
            'title_alignment',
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
                    '{{WRAPPER}} .tpc-tabs-title-wrapper' => 'justify-content: {{VALUE}};'
                ]
            ]
        );

        $this->add_responsive_control(
            'title_spacing',
            [
                'label'        => __( 'Spacing', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'range'        => [
                    'px'       => [
                        'min'  => -15,
                        'max'  => 500,
                        'step' => 1
                    ]
                ],
                'selectors'    => [
                    '{{WRAPPER}} .tpc-tabs-title-wrapper' => 'margin-bottom: {{SIZE}}{{UNIT}};'
                ]
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'content_style',
            [
                'label'     => __( 'Content', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE
            ]
        );

        $this->add_responsive_control(
            'content_margin',
            [
                'label'        => __( 'Margin', 'demo-core' ),
                'type'         => Controls_Manager::DIMENSIONS,
                'size_units'   => [ 'px', 'em', '%' ],
                'selectors'    => [
                    '{{WRAPPER}} .tpc-tabs-content-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ]
            ]
        );  

        $this->end_controls_section();
    }

    // =========== Render ===========
    protected function render() {
        $settings  = $this->get_settings_for_display();
        $items     = $settings['items'];
        $this->add_render_attribute( 'container', 'class', 'tpc-tabs-wrapper tpc-tabs-style-' . esc_attr( $settings['style'] ) );

        if ( is_array( $items ) ) :
            echo '<div ' . $this->get_render_attribute_string( 'container' ) . '>';
                echo '<ul class="tpc-tabs-title-wrapper">';
                    foreach ( $items as $key => $item ) :
                        echo '<li class="tpc-tab-title">';
                            echo '<span class="tpc-tab-title-heading">' . wp_kses_post( $item['title'] ) . '</span>';
                        echo '</li>';
                    endforeach;
                echo '</ul>';

                echo '<div class="tpc-tabs-content-wrapper">';
                    foreach ( $items as $key => $item ) :
                        echo '<div class="tpc-tab-content demo-fade">';
                            if ( 'saved-template' === $item['content_type'] ) :
                                echo Plugin::$instance->frontend->get_builder_content_for_display( wp_kses_post( $item['saved_template'] ) );
                            elseif ( 'shortcode' === $item['content_type'] ) :
                                echo do_shortcode( $item['shortcode'] );
                            else :
                                echo wp_kses_post( $item['content'] );
                            endif;
                        echo '</div>';
                    endforeach;
                echo '</div>';
            echo '</div>';
        endif;
    }
}