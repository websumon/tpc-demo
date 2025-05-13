<?php
namespace DemoCore\Widgets;
use \Elementor\Plugin;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Widget_Base;
use \Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Demo_Elementor_Widget_Content_Filter extends Widget_Base {

    public function get_name()
    {
        return 'demo-content-filter-addons';
    }

    public function get_title()
    {
        return esc_html__('Filter Content', 'demo-core');
    }

    public function get_icon()
    {
        return 'demo-elementor-icon eicon-filter';
    }

    public function get_categories()
    {
        return ['demo-core'];
    }

    public function get_keywords() {
        return ['filter', 'category', 'isotope', 'addons'];
    }
    
    public function get_help_url() {
        return 'https://thepixelcurve.com/docs/general-widgets/call-to-action-widget/';
    }
    protected function register_controls() {

		// Button Group Start
		$this->start_controls_section(
            'button_section',
            [
                'label' => esc_html__('Buttons', 'demo-core'),
            ]
        );

		$btn_repeater = new Repeater();

		$btn_repeater->add_control(
			'button_text',
			[
				'label' => esc_html__( 'Title', 'demo-core' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'List Title' , 'demo-core' ),
				'label_block' => true,
			]
		);

		$btn_repeater->add_control(
			'button_filter_category',
			[
				'label' => esc_html__( 'Button Filter Class Name', 'demo-core' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( '.learndash' , 'demo-core' ),
				'description' => esc_html__( 'N:B Add (.) before any class name And giving (*) value means that get all item.' , 'demo-core' ),                
			]
		);

		$btn_repeater->add_control(
			'show_title',
			[
				'label' => esc_html__( 'Active This Item', 'demo-core' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'demo-core' ),
				'label_off' => esc_html__( 'No', 'demo-core' ),
				'description' => esc_html__( 'N:B Do not active two or more item at same time' , 'demo-core' ),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);


		$this->add_control(
			'all_button_list',
			[
				'label' => esc_html__( 'Repeater List', 'demo-core' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $btn_repeater->get_controls(),
				'default' => [
					[
						'button_text' => esc_html__( 'All Demos', 'demo-core' ),
						'button_filter_category' => esc_html__( '*', 'demo-core' ),
					],
					[
						'button_text' => esc_html__( 'LearnPress', 'demo-core' ),
                        'button_filter_category' => esc_html__( 'LearnPress', 'demo-core' ),
					],
                    [
						'button_text' => esc_html__( 'LearnDash', 'demo-core' ),
                        'button_filter_category' => esc_html__( 'LearnDash', 'demo-core' ),
					],
					[
						'button_text' => esc_html__( 'Tutor', 'demo-core' ),
                        'button_filter_category' => esc_html__( 'Tutor', 'demo-core' ),
					],
				],
				'title_field' => '{{{ button_text }}}',
			]
		);


		$this->end_controls_section(); // Button Group End

		// Content Group Start
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Content', 'demo-core'),
            ]
        );

        $repeater = new Repeater();

		$repeater->add_control(
			'list_filter_category',
			[
				'label' => esc_html__( 'Filter Category', 'demo-core' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Learnpress, Learndash' , 'demo-core' ),
				'description' => esc_html__( 'Separate categories using comma (,)' , 'demo-core' ),                
			]
		);

		$repeater->add_control(
            'content_type',
            [
                'label'   => __( 'Content Type', 'meeta-core' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'content',
                'options' => [
                    'content'        => __( 'Content', 'meeta-core' ),
                    'saved-template' => __( 'Saved Template', 'meeta-core' ),
                    'shortcode'      => __( 'ShortCode', 'meeta-core' )
                ]
            ]
        );

        $repeater->add_control(
            'content', 
            [
                'label'       => __( 'Content', 'meeta-core' ),
                'type'        => Controls_Manager::WYSIWYG,
                'label_block' => true,
                'default'     => __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'meeta-core' ),
                'condition'   => [
                    'content_type' => 'content'
                ]
            ]
        );

        $repeater->add_control(
            'saved_template',
            [
                'label'     => __( 'Select Section', 'meeta-core' ),
                'type'      => Controls_Manager::SELECT,
                'options'   => demo_elementor_template(),
                'default'   => '0',
                'condition' => [
                    'content_type' => 'saved-template'
                ]
            ]
        );

        $repeater->add_control(
            'shortcode',
            [
                'label'       => __( 'Enter your shortcode', 'meeta-core' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'placeholder' => __( '[gallery]', 'meeta-core' ),
                'condition'   => [
                    'content_type' => 'shortcode'
                ]
            ]
        );

		
		$this->add_control(
			'all_list',
			[
				'label' => esc_html__( 'Repeater List', 'demo-core' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'content' => esc_html__( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'demo-core' ),
						'list_filter_category' => esc_html__( 'LearnPress', 'demo-core' ),
					],
					[
						'content' => esc_html__( 'The placeholder text, beginning with the line “Lorem ipsum dolor sit amet, consectetur adipiscing elit”, looks like Latin because in its youth, centuries ago, it was Latin.', 'demo-core' ),
						'list_filter_category' => esc_html__( 'LearnDash', 'demo-core' ),						
					],
                    [
						'content' => esc_html__( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'demo-core' ),
						'list_filter_category' => esc_html__( 'Tutor', 'demo-core' ),
					],
				],
				'title_field' => '{{{ content }}}',
			]
		);

        $this->add_responsive_control(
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
					'{{WRAPPER}} .content-wrap' => 'text-align: {{VALUE}};',
				],
			]
		);
    
        $this->end_controls_section();
		

		// Style
		$this->start_controls_section(
            'item_style',
            [
                'label' => esc_html__( 'Styles', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

		$this->add_responsive_control(
			'item_padding',
			[
				'label' => esc_html__( 'Padding', 'demo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'default' => [
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .demo-isotope .single-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'item_gap',
			[
				'label' => esc_html__( 'Item Gap', 'demo-core' ),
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
					'{{WRAPPER}} .demo-isotope .single-item' => 'margin: 0 {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'item_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'demo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'default' => [
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .demo-isotope .single-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs(
			'item_style_tabs'
		);

		$this->start_controls_tab(
			'item_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'demo-core' ),
			]
		);

		$this->add_control(
			'item_box_shadow_option',
			[
				'label' => esc_html__( 'Additional Options', 'demo-core' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'item_box_shadow_',
				'selector' => '{{WRAPPER}} .demo-isotope .single-item',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'item_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'demo-core' ),
			]
		);

		$this->add_control(
			'item_box_shadow_hover_option',
			[
				'label' => esc_html__( 'Additional Options', 'demo-core' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'item_box_shadow_hover',
				'selector' => '{{WRAPPER}} .demo-isotope .single-item',
			]
		);


		$this->end_controls_tab();

		$this->end_controls_tabs();     
        


		$this->end_controls_section();
    
    	// Styles section
        $this->start_controls_section(
            'button_group_style',
            [
                'label' => esc_html__( 'Button Group Styles', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'content_typography',
				'selector' => '{{WRAPPER}} .all-btn-wrap .btn-group-inner a.filter-btn',
			]
		);

		$this->add_responsive_control(
			'btn_group_wrapper_padding',
			[
				'label' => esc_html__( 'Button Group Wrapper Padding', 'demo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'default' => [
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .all-btn-wrap .btn-group-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'btn_group_wrapper_color',
			[
				'label' => esc_html__( 'Button Group Wrapper Bg Color', 'demo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .all-btn-wrap .btn-group-inner' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'btn_group_wrapper_bottom_space',
			[
				'label' => esc_html__( 'Button Group Margin Bottom', 'demo-core' ),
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
					'{{WRAPPER}} .all-btn-wrap' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		

		$this->start_controls_tabs(
			'button_group_style_tabs'
		);

		$this->start_controls_tab(
			'button_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'demo-core' ),
			]
		);

		$this->add_control(
			'button_text_color',
			[
				'label' => esc_html__( 'Text Color', 'demo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .all-btn-wrap .btn-group-inner .filter-btn' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'button_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'demo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .all-btn-wrap .btn-group-inner .filter-btn' => 'color: {{VALUE}}',
				],
			]
		);


		$this->end_controls_tab();

		$this->start_controls_tab(
			'button_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'demo-core' ),
			]
		);

		$this->add_control(
			'button_text_color_hover',
			[
				'label' => esc_html__( 'Text Color', 'demo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .all-btn-wrap .btn-group-inner .filter-btn' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'button_bg_color_hover',
			[
				'label' => esc_html__( 'Background Color', 'demo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .all-btn-wrap .btn-group-inner .filter-btn' => 'color: {{VALUE}}',
				],
			]
		);


		$this->end_controls_tab();

		$this->end_controls_tabs();     
        

        $this->end_controls_section();


		// Content Style
		$this->start_controls_section(
            'content_group_style',
            [
                'label' => esc_html__( 'Content Group Styles', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

		$this->add_control(
			'title_typo_option',
			[
				'label' => esc_html__( 'Title Typography', 'demo-core' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'content_text_typography',
				'selector' => '{{WRAPPER}} .demo-isotope .single-item .title',
			]
		);

		$this->add_control(
			'content_text_color',
			[
				'label' => esc_html__( 'Text Color', 'demo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .demo-isotope .single-item .title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'content_image_wrapper_padding',
			[
				'label' => esc_html__( 'Image Wrapper Padding', 'demo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'default' => [
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .demo-isotope .single-item .img-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);


		$this->add_responsive_control(
			'content_title_top_space',
			[
				'label' => esc_html__( 'Content Title Top Space', 'demo-core' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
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
					'{{WRAPPER}} .demo-isotope .single-item .title' => 'margin-top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

    }

    protected function render( $instance = [] ) {

        $settings = $this->get_settings_for_display();


		// Button Section End
        echo'<div class="isotope-filter-addon">';
			echo '<div class="all-btn-wrap">';
				echo '<div class="btn-group-inner">';

					foreach( $settings['all_button_list'] as $key => $btn_item ){
						$button_val = $btn_item['button_filter_category'];
						$btn_wo_comma = str_replace(array(',', ' '), '-', $button_val);
						$button_name = strtolower($btn_wo_comma);
		
						$btn_class_name = ($button_name == '*') ? ('*') : ('.'.$button_name);

						$btn_active_item = ($btn_item['show_title'] == 'yes') ? ('active') : ('');

						echo '<a id="'.$btn_active_item.'" data-filter="'.$btn_class_name.'" class="filter-btn '.$btn_active_item.'" href="javascript:void(0)">'.$btn_item['button_text'].'</a>';					
					}

				echo '</div>';
			echo '</div>';
			// Button Section End


			// Content Section
			$this->add_render_attribute( 'wrapper', 'class', 'demo-isotope demo-content-filter item-section' );
			$this->add_render_attribute( 'row', 'class', 'item-grid-wrapper content-fade-effect' );

			echo '<div '.$this->get_render_attribute_string( 'wrapper' ).'>';
				echo '<div '.$this->get_render_attribute_string( 'row' ).'>';

					foreach( $settings['all_list'] as $key => $item ){
						$category_val = $item['list_filter_category'];
						$cat_wo_comma = str_replace(array(',', ' '), '-', $category_val);
						$category_name = strtolower($cat_wo_comma);

						// if item has link
						// $link_url = $item['demo_item_link']['url'];
						// $is_external = ($item['demo_item_link']['is_external']) ? ('target="_blank"'): (''); 
						// $link_tag = ($item['demo_item_link']['url']) ? ('<a href="'.esc_url($link_url).'" '.$is_external.'>') : ('');
						// $link_end_tag = ($item['demo_item_link']['url']) ? ('</a>') : ('');
						echo '<div class="content-filter-wrap demo-filter-content '.$category_name.'">';
							if ( 'saved-template' === $item['content_type'] ) :
								echo Plugin::$instance->frontend->get_builder_content_for_display( wp_kses_post( $item['saved_template'] ) );
							elseif ( 'shortcode' === $item['content_type'] ) :
								echo do_shortcode( $item['shortcode'] );
							else :
								echo wp_kses_post( $item['content'] );
							endif;
						echo '</div>';
					}				

				echo '</div>';
			echo '</div>';
		echo '</div>';

    


    }




}

