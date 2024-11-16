<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Widget_Base;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Demo_Mail_Chimp extends Widget_Base {

    public function get_name()
    {
        return 'demo-mail-chimp';
    }

    public function get_title()
    {
        return esc_html__('Mailchimp', 'demo-core');
    }
    public function get_keywords()
    {
        return ['mailchimp','subscribe','subscriber', 'mail', 'marketing', 'contact', 'mail chimp', 'form', 'email'];
    }
    public function get_icon()
    {
        return 'demo-elementor-icon eicon-mailchimp';
    }    
    public function get_help_url() {
        return 'https://thepixelcurve.com/docs/general-widgets/call-to-action-widget/';
    }
    public function demo_mail_chimp_form()
    {
        $countactform      = array();
        $demo_forms_args = array('posts_per_page' => -1, 'post_type' => 'mc4wp-form');
        $htmega_forms      = get_posts($demo_forms_args);
        if ($htmega_forms) {
            foreach ($htmega_forms as $htmega_form) {
                $countactform[$htmega_form->ID] = $htmega_form->post_title;
            }
        } else {
            $countactform[esc_html__('Mailchimp form not selected', 'demo-core')] = 0;
        }
        return $countactform;
    }
    protected function register_controls() {

        $this->start_controls_section(
            'section_content',
            [
                'label' => __( 'Content', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'demo_mail_chimp_form_list',
            [
                'label'   => __('Search Form', 'demo-core'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => $this->demo_mail_chimp_form(),
            ]
        );
        $this->end_controls_section();

        // Input Style
        $this->start_controls_section(
            'section_style_input',
            [
                'label' => __( 'Input', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'form_width',
            [
                'label'  => __( 'Width', 'demo-core' ),
                'type'   => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 150,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap input[type=email]' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );        
        $this->add_responsive_control(
            'form_height',
            [
                'label'  => __( 'Height', 'demo-core' ),
                'type'   => Controls_Manager::SLIDER,
                'range'  => [
                    'px' => [
                        'min' => 42,
                        'max' => 120,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap input[type=email], .demo-mailchimp-form-wrap .btn' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'form_input_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap input' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'input_typography',
                'label'    => __( 'Input Typography', 'demo-core' ),
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_ACCENT,
                ],
                'selector' => '{{WRAPPER}} .demo-mailchimp-form-wrap input',
            ]
        );

        $this->add_control(
            'input_placholder_color',
            [
                'label'     => __( 'Placeholder', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap input::placeholder' => 'color: {{VALUE}};',
                ],
            ]
        );

        //Input Normal Focus tabs
        $this->start_controls_tabs('input_tabs_style');

        $this->start_controls_tab(
            'input_style_normal',
            [
                'label' => __('Normal', 'demo-core'),
            ]
        );

        $this->add_control(
            'input_color',
            [
                'label'     => __( 'Input Text', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap input' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'input_border_color',
            [
                'label'     => __( 'Input Border', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap input' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'input_bg_color',
            [
                'label'     => __( 'Input Background', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap input' => 'background-color: {{VALUE}};',
                ],
            ]
        );
                
        $this->end_controls_tab();

        $this->start_controls_tab(
            'input_style_focus',
            [
                'label' => __('Focus', 'demo-core'),
            ]
        );

        $this->add_control(
            'input_color_focus',
            [
                'label'     => __( 'Input Text', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap input:focus' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'input_border_color_focus',
            [
                'label'     => __( 'Input Border', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap input:focus' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'input_bg_color_focus',
            [
                'label'     => __( 'Input Background', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap input:focus' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        // Submit Button Style
        $this->start_controls_section(
            'section_style_submit',
            [
                'label' => __( 'Submit', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'form_submit_width',
            [
                'label'  => __( 'Submit Button Width', 'demo-core' ),
                'type'   => Controls_Manager::SLIDER,
                'range'  => [
                    'px' => [
                        'min' => 10,
                        'max' => 300,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap .btn' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'froms_button_border_radious',
            [
                'label'     => esc_html__('Border Radius', 'demo-core'),
                'type'      => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap .btn' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'submit_typography',
                'label'    => __( 'Submit Typography', 'demo-core' ),
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_ACCENT,
                ],
                'selector' => '{{WRAPPER}} .demo-mailchimp-form-wrap .btn',
            ]
        );

        //Normal Hover Active tabs
        $this->start_controls_tabs('submit_tabs_style');

        $this->start_controls_tab(
            'style_normal',
            [
                'label' => __('Normal', 'demo-core'),
            ]
        );

        $this->add_control(
            'btn_bg_color',
            [
                'label'     => __( 'Submit Background', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap .btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'btn_border_color',
            [
                'label'     => __( 'Submit Border Normal', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap .btn' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'btn_text_color',
            [
                'label'     => __( 'Submit Text', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap .btn' => 'color: {{VALUE}};',

                ],
            ]
        );
        
        $this->end_controls_tab();

        $this->start_controls_tab(
            'style_hover',
            [
                'label' => __('Hover', 'demo-core'),
            ]
        );

        $this->add_control(
            'btn_bg_hover_color',
            [
                'label'     => __( 'Submit Background Hover', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap .btn:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_control(
            'btn_border_color_hover',
            [
                'label'     => __( 'Submit Border Hover', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap .btn:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'btn_text_hover_color',
            [
                'label'     => __( 'Submit Text Hover', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap .btn:hover' => 'color: {{VALUE}};',

                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'style_active',
            [
                'label' => __('Active', 'demo-core'),
            ]
        );

        $this->add_control(
            'btn_bg_active_color',
            [
                'label'     => __( 'Submit Background Active', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap .btn:active' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'btn_border_color_active',
            [
                'label'     => __( 'Submit Border Active', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap .btn:active' => 'border-color: {{VALUE}};',
                ],
            ]
        );   

        $this->add_control(
            'btn_text_active_color',
            [
                'label'     => __( 'Submit Text Active', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-mailchimp-form-wrap .btn:active' => 'color: {{VALUE}};',

                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();



    } // End options

    protected function render( $instance = [] ) {
        
        $settings = $this->get_settings();
        ?>

            <?php
                if (!empty($settings['demo_mail_chimp_form_list'])) {
                    echo do_shortcode('[mc4wp_form  id="' . $settings['demo_mail_chimp_form_list'] . '"]');
                } else {
                    echo '<div class="form_no_select">' . __('Mailchimp form not selected', 'demo-core') . '</div>';
                }
            ?>

        <?php

    }

}

