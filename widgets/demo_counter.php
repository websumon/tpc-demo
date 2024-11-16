<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Text_Shadow;

use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.


class Demo_Counter_Up extends Widget_Base {

    public function get_name() {
        return 'demo-counter';
    }
    
    public function get_title() {
        return __( 'Counter', 'demo-addons' );
    }

    public function get_icon() {
        return 'demo-icon eicon-counter';
    }

    public function get_categories() {
        return [ 'demo_elementor_widgets' ];
    }
    public function get_keywords() {
        return [ 'counter', 'demo counter', 'timer', 'count', 'increase', 'counter up', 'count up' ];
    }

    public function get_script_depends() {
        return [
            'jquery-counterup',
            'jquery-waypoints',
            'demo-active',
        ];
    }

    protected function register_controls() {

        $this->start_controls_section(
            'section_counter',
            [
                'label' => esc_html__( 'Counter', 'demo-core' ),
            ]
        );


        $this->add_control(
            'counter_style',
            [
                'label' => __( 'Style', 'demo-core' ),
                'type' => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1'   => __( 'Style 1', 'demo-core' ),
                    '2'   => __( 'Style 2', 'demo-core' ),
                ],
            ]
        );

        $this->add_control(
            'starting_number',
            [
                'label' => esc_html__( 'Starting Number', 'demo-core' ),
                'type' => Controls_Manager::NUMBER,
                'default' => 0,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'ending_number',
            [
                'label' => esc_html__( 'Ending Number', 'demo-core' ),
                'type' => Controls_Manager::NUMBER,
                'default' => 100,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'prefix',
            [
                'label' => esc_html__( 'Number Prefix', 'demo-core' ),
                'type' => Controls_Manager::TEXT,
                'dynamic' => [
                    'active' => true,
                ],
                'default' => '',
                'placeholder' => 1,
            ]
        );

        $this->add_control(
            'suffix',
            [
                'label' => esc_html__( 'Number Suffix', 'demo-core' ),
                'type' => Controls_Manager::TEXT,
                'dynamic' => [
                    'active' => true,
                ],
                'default' => '',
                'placeholder' => esc_html__( 'Plus', 'demo-core' ),
            ]
        );

        $this->add_control(
            'count_unit',
            [
                'label' => __( 'Counter Unit', 'demo-core' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'crore',
                'options' => [
                    ''   => __( 'none', 'demo-core' ),
                    'hundred'   => __( 'hundred', 'demo-core' ),
                    'thousand'   => __( 'thousand', 'demo-core' ),
                    'lakh'   => __( 'lakh', 'demo-core' ),
                    'crore'   => __( 'crore', 'demo-core' ),
                    'million'   => __( 'million', 'demo-core' ),
                    'billion'   => __( 'billion', 'demo-core' ),
                    'trillion'   => __( 'trillion', 'demo-core' ),
                    'K'   => __( 'K', 'demo-core' ),
                    'M'   => __( 'M', 'demo-core' ),
                    'B'   => __( 'B', 'demo-core' ),
                ],
                'condition' => [
                    'counter_style' => '2',
                ],

            ]
        );
        
        $this->add_control(
            'thousands_separator',
            [
                'label' => esc_html__( 'Thousands Separator', 'demo-core' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'demo-core' ),
                'label_off' => esc_html__( 'Hide', 'demo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__( 'Title', 'demo-core' ),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'dynamic' => [
                    'active' => true,
                ],
                'default' => esc_html__( 'Cool Number', 'demo-core' ),
                'placeholder' => esc_html__( 'Cool Number', 'demo-core' ),
            ]
        );

        

        $this->add_control(
            'counter_image',
            [
                'label'   => __('Image', 'demo-core'),
                'type'    => Controls_Manager::MEDIA,
                'separator' => 'before',
                'condition' => [
                    'counter_style' => '2',
                ],
            ]
        );
    

        $this->add_control(
            'view',
            [
                'label' => esc_html__( 'View', 'demo-core' ),
                'type' => Controls_Manager::HIDDEN,
                'default' => 'traditional',
            ]
        );
        $this->add_control(
            'alignment',
            [
                'label' => esc_html__('Alignment', 'demo-core'),
                'type' => Controls_Manager::CHOOSE,
                'toggle' => false,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'demo-core'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'demo-core'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'demo-core'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'left',
                'selectors' => [
                    '{{WRAPPER}} .elementor-counter .elementor-counter-number-wrapper-no' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} .elementor-counter .elementor-counter-title' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
			'inline_counter',
			[
				'label' => esc_html__( 'Inline Counter', 'demo-core' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'demo-core' ),
				'label_off' => esc_html__( 'No', 'demo-core' ),
				'return_value' => 'yes',
				'default' => 'no',
                'condition' => [
                    'counter_style' => '1',
                ],
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'section_number',
            [
                'label' => esc_html__( 'Number', 'demo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'number_color',
            [
                'label' => esc_html__( 'Text Color', 'demo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-counter-number-wrapper-no' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'typography_number',
                'selector' => '{{WRAPPER}} .elementor-counter-number-wrapper-no',
            ]
        );

        $this->add_group_control(
            Group_Control_Text_Shadow::get_type(),
            [
                'name' => 'number_shadow',
                'selector' => '{{WRAPPER}} .elementor-counter-number-wrapper-no',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_title',
            [
                'label' => esc_html__( 'Title', 'demo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__( 'Text Color', 'demo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-counter-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
			'title_spacing',
			[
				'label' => esc_html__( 'Title Spacing', 'demo-core' ),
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
					'{{WRAPPER}} .elementor-counter-title' => 'margin-left: {{SIZE}}{{UNIT}};',
				],
                'condition' => [
                    'inline_counter' => 'yes',
                ],
			]
		);

        $this->add_control(
			'title_suffix_spacing',
			[
				'label' => esc_html__( 'Title Suffix Spacing', 'demo-core' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range' => [
					'px' => [
						'min' => -30,
						'max' => 30,
						'step' => 1,
					],
				],
				'default' => [
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .elementor-counter-number-suffix' => 'margin-left: {{SIZE}}{{UNIT}};',
				],
                'condition' => [
                    'inline_counter' => 'yes',
                ],
			]
		);

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'typography_title',
                'selector' => '{{WRAPPER}} .elementor-counter-title',
            ]
        );

        $this->add_group_control(
            Group_Control_Text_Shadow::get_type(),
            [
                'name' => 'title_shadow',
                'selector' => '{{WRAPPER}} .elementor-counter-title',
            ]
        );

        $this->end_controls_section();

    }

    protected function render( $instance = [] ) {

        $settings   = $this->get_settings_for_display();

        $num_value = esc_html( $settings['ending_number'] );
        $thous_separator = ($settings['thousands_separator'] == 'yes')?(number_format( $num_value)):($num_value) ;
        $make_inline = ($settings['inline_counter'] == 'yes') ? ('inline-counter') : ('');

        $prefix = $suffix = '';
        if( !empty($settings['prefix']) ){
            $prefix = '<span class="elementor-counter-number-prefix">'.$settings['prefix'].'</span>';
        }
        if( !empty($settings['suffix']) ){ 
            $suffix = '<span class="elementor-counter-number-suffix">'.$settings['suffix'].'</span>';
        }
        
        if ($settings['counter_style'] == '1'){
            echo '<div class="elementor-counter counter-style-'.$settings['counter_style'].' '.$make_inline.'">';
                echo '<div class="elementor-counter-number-wrapper-no">';
                    if( !empty( $settings['ending_number'] ) ){
                        echo demo_kses_title( $prefix ).'<span class="eb_counting">'.$thous_separator.'</span>'.demo_kses_title( $suffix );
                    }
                echo '</div>';
                if( !empty( $settings['title'] ) ){
                    echo '<div class="elementor-counter-title">'.esc_html( $settings['title'] ).'</div>';
                }
            echo '</div>';
        }else{
            echo '<div class="elementor-counter counter-style-'.$settings['counter_style'].'">';
                echo '<div class="counter-wrapper">';
                    echo '<div class="counter-icon">';
                        if( isset( $settings['counter_image']['url'] ) ){
                            echo Group_Control_Image_Size::get_attachment_image_html($settings, 'counter_image');
                        }
                    echo '</div>';
                    echo '<div class="counter-content">';
                        echo '<div class="elementor-counter-number-wrapper-no">';
                            if( !empty( $settings['ending_number'] ) ){
                                echo demo_kses_title( $prefix ).'<span class="eb_counting">'.$thous_separator.'</span>'.demo_kses_title( $suffix );
                            };
                            if( $settings['count_unit'] != ''){
                                echo '<span class="count-unit">'.$settings['count_unit'].'</span>';
                            };
                        echo '</div>';
                        if( !empty( $settings['title'] ) ){
                            echo '<div class="elementor-counter-title">'.esc_html( $settings['title'] ).'</div>';
                        }
                    echo '</div>';
                echo '</div>';
            echo '</div>';
        }
        

    }
}
