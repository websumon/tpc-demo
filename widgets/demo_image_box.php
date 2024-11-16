<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Utils;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Css_Filter;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Text_Stroke;
use \Elementor\Group_Control_Text_Shadow;
use \Elementor\Group_Control_Border;
use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Demo_Elementor_Widget_Image_Box extends Widget_Base {

    public function get_name() {
        return 'demo-imagebox-addons';
    }
    
    public function get_title() {
        return __( 'Image Boxssss', 'demo-core' );
    }

    public function get_icon() {
        return 'demo-elementor-icon eicon-image-box';
    }

    public function get_categories() {
        return [ 'demo_elementor_widgets' ];
    }

    public function get_style_depends(){
        return [
            'demo-widgets',
        ];
    }
    public function get_keywords() {
        return ['image', 'image box', 'info box', 'icon box', 'addons'];
    }

    public function get_help_url() {
        return 'https://thepixelcurve.com/docs/general-widgets/hero-widget/';
    }
    protected function register_controls() {

        $this->start_controls_section(
			'section_image',
			[
				'label' => esc_html__( 'Image Box', 'demo-core' ),
			]
		);

		$this->add_control(
            'img_box_style',
            [
                'label' => __( 'Style', 'demo-core' ),
                'type' => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1'   => __( 'Style One', 'demo-core' ),
                    '2'   => __( 'Style Two', 'demo-core' ),
                    '3'   => __( 'Style Three', 'demo-core' ),
                ],
            ]
        );

		$this->add_control(
			'image',
			[
				'label' => esc_html__( 'Choose Image', 'demo-core' ),
				'type' => Controls_Manager::MEDIA,
				'dynamic' => [
					'active' => true,
				],
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name' => 'thumbnail', // Usage: `{name}_size` and `{name}_custom_dimension`, in this case `thumbnail_size` and `thumbnail_custom_dimension`.
				'default' => 'full',
				'separator' => 'none',
				'condition' => [
					'image[url]!' => '',
				],
			]
		);

		$this->add_control(
			'title_text',
			[
				'label' => esc_html__( 'Title', 'demo-core' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => [
					'active' => true,
				],
				'default' => esc_html__( 'This is the heading', 'demo-core' ),
				'placeholder' => esc_html__( 'Enter your title', 'demo-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'description_text',
			[
				'label' => esc_html__( 'Description', 'demo-core' ),
				'type' => Controls_Manager::TEXTAREA,
				'dynamic' => [
					'active' => true,
				],
				'default' => esc_html__( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'demo-core' ),
				'placeholder' => esc_html__( 'Enter your description', 'demo-core' ),
				'separator' => 'none',
				'rows' => 10,
			]
		);

		$this->add_control(
			'link',
			[
				'label' => esc_html__( 'Link', 'demo-core' ),
				'type' => Controls_Manager::URL,
				'dynamic' => [
					'active' => true,
				],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label' => esc_html__( 'Title HTML Tag', 'demo-core' ),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'h5' => 'H5',
					'h6' => 'H6',
					'div' => 'div',
					'span' => 'span',
					'p' => 'p',
				],
				'default' => 'h3',
			]
		);


        $this->end_controls_section();

        // Style 

        $this->start_controls_section(
			'section_style_box',
			[
				'label' => esc_html__( 'Box', 'demo-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'position',
			[
				'label' => esc_html__( 'Image Position', 'demo-core' ),
				'type' => Controls_Manager::CHOOSE,
				'default' => 'top',
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'demo-core' ),
						'icon' => 'eicon-h-align-left',
					],
					'top' => [
						'title' => esc_html__( 'Top', 'demo-core' ),
						'icon' => 'eicon-v-align-top',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'demo-core' ),
						'icon' => 'eicon-h-align-right',
					],
				],
				'toggle' => false,
				'default' => 'top',
				'condition' => [
					'image[url]!' => '',
				],
			]
		);

		$this->add_control(
			'content_vertical_alignment',
			[
				'label' => esc_html__( 'Vertical Alignment', 'demo-core' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'start' => [
						'title' => esc_html__( 'Top', 'demo-core' ),
						'icon' => 'eicon-v-align-top',
					],
					'center' => [
						'title' => esc_html__( 'Middle', 'demo-core' ),
						'icon' => 'eicon-v-align-middle',
					],
					'end' => [
						'title' => esc_html__( 'Bottom', 'demo-core' ),
						'icon' => 'eicon-v-align-bottom',
					],
				],
				'default' => 'start',
				'toggle' => false,
				'selectors' => [
					'{{WRAPPER}} .demo-image-box.image-left, .demo-image-box.image-right' => 'align-items: {{VALUE}};',
				],
				'condition' => [
					'position!' => 'top',
				],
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
					'justify' => [
						'title' => esc_html__( 'Justified', 'demo-core' ),
						'icon' => 'eicon-text-align-justify',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .demo-image-box' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'image_box_margin',
			[
				'label' => esc_html__( 'Margin', 'demo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' , 'em', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .demo-image-box' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'image_box_padding',
			[
				'label' => esc_html__( 'Padding', 'demo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' , 'em', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .demo-image-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
            'image_box_bg_color',
            [
                'label' => __( 'Background Color', 'demo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-image-box.image-top.style-2' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-image-box.image-top.style-3' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'img_box_style' => ['2', '3'],
                ]
            ]
        );

		$this->add_control(
            'image_box_bg_shape_color',
            [
                'label' => __( 'Background Shape Color', 'demo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-image-box.image-top.style-2:before' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-image-box.image-top.style-3:before' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'img_box_style' => ['2', '3'],
                ]
            ]
        );

		$this->start_controls_tabs(
			'image_box_style_tabs'
		);

		$this->start_controls_tab(
			'image_box_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'textdomain' ),
				'condition' => [
                    'img_box_style!' => ['2', '3'],
                ]
			]
		);

		$this->add_control(
			'image_box_box_shadow_idle',
			[
				'label' => esc_html__( 'Box Shadow IDLE', 'textdomain' ),
				'type' => Controls_Manager::HEADING,
				'condition' => [
                    'img_box_style!' => ['2', '3'],
                ]
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'box_shadow_idle',
				'selector' => '{{WRAPPER}} .demo-image-box',
				'condition' => [
                    'img_box_style!' => ['2', '3'],
                ]
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'image_box_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'textdomain' ),
				'condition' => [
                    'img_box_style!' => ['2', '3'],
                ]
			]
		);

		$this->add_control(
			'image_box_box_shadow_hover',
			[
				'label' => esc_html__( 'Box Shadow Hover', 'textdomain' ),
				'type' => Controls_Manager::HEADING,
				'condition' => [
                    'img_box_style!' => ['2', '3'],
                ]
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'box_shadow_hover',
				'selector' => '{{WRAPPER}} .demo-image-box:hover',
				'condition' => [
                    'img_box_style!' => ['2', '3'],
                ]
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();


		$this->start_controls_section(
			'section_style_image',
			[
				'label' => esc_html__( 'Image', 'demo-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition' => [
					'image[url]!' => '',
				],
			]
		);

		$this->add_responsive_control(
			'image_space',
			[
				'label' => esc_html__( 'Spacing', 'demo-core' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'default' => [
					'size' => 15,
				],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .demo-image-box.image-top .image-wrap' => 'margin-bottom: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .demo-image-box.image-left .image-wrap' => 'margin-right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .demo-image-box.image-right .image-wrap' => 'margin-left: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_size',
			[
				'label' => esc_html__( 'Width', 'demo-core' ) . ' (%)',
				'type' => Controls_Manager::SLIDER,
				'default' => [
					'size' => 30,
					'unit' => '%',
				],
				'tablet_default' => [
					'unit' => '%',
				],
				'mobile_default' => [
					'unit' => '%',
				],
				'size_units' => [ '%' ],
				'range' => [
					'%' => [
						'min' => 5,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .demo-image-box.image-right .image-wrap' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .demo-image-box.image-left .image-wrap' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .demo-image-box .image-wrap img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_height',
			[
				'label' => esc_html__( 'Height', 'demo-core' ),
				'type' => Controls_Manager::SLIDER,
				'default' => [
					'unit' => 'px',
				],
				'size_units' => [ '%' ,'px' ],
				'range' => [
					'%' => [
						'min' => 5,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .demo-image-box.image-right .image-wrap' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .demo-image-box.image-left .image-wrap' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .demo-image-box .image-wrap img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'image_border',
				'selector' => '{{WRAPPER}} .demo-image-box.image-right .image-wrap img',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'image_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'demo-core' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'separator' => 'after',
				'selectors' => [
					'{{WRAPPER}} .demo-image-box.image-right .image-wrap img' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'image_hover_animation',
			[
				'label' => esc_html__( 'Image Hover Animation', 'demo-core' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'demo-core' ),
				'label_off' => esc_html__( 'No', 'demo-core' ),
				'return_value' => 'yes',
			]
		);


		$this->start_controls_tabs( 'image_effects' );

		$this->start_controls_tab( 'normal',
			[
				'label' => esc_html__( 'Normal', 'demo-core' ),
				
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name' => 'css_filters',
				'selector' => '{{WRAPPER}} .demo-image-box .image-wrap img',
				
			]
		);

		$this->add_control(
			'image_opacity',
			[
				'label' => esc_html__( 'Opacity', 'demo-core' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'max' => 1,
						'min' => 0.10,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .demo-image-box .image-wrap img' => 'opacity: {{SIZE}};',
				],
				'separator' => 'before',
				
			]
		);

		$this->add_control(
			'background_hover_transition',
			[
				'label' => esc_html__( 'Transition Duration', 'demo-core' ),
				'type' => Controls_Manager::SLIDER,
				'default' => [
					'size' => 0.3,
				],
				'range' => [
					'px' => [
						'max' => 3,
						'step' => 0.1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .demo-image-box .image-wrap img' => 'transition-duration: {{SIZE}}s',
				],
				
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'hover',
			[
				'label' => esc_html__( 'Hover', 'demo-core' ),
				
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name' => 'css_filters_hover',
				'selector' => '{{WRAPPER}}:hover .demo-image-box:hover .image-wrap img',
				
			]
		);

		$this->add_control(
			'image_opacity_hover',
			[
				'label' => esc_html__( 'Opacity', 'demo-core' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'max' => 1,
						'min' => 0.10,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}}:hover .demo-image-box:hover .image-wrap img' => 'opacity: {{SIZE}};',
				],
				
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();

		// Title Style
		$this->start_controls_section(
			'section_style_title',
			[
				'label' => esc_html__( 'Title', 'demo-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'title_bottom_space',
			[
				'label' => esc_html__( 'Spacing', 'demo-core' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .demo-image-box .content-wrap .image-box-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'title_effects' );

		$this->start_controls_tab( 'title_normal',
			[
				'label' => esc_html__( 'Normal', 'demo-core' ),
			]
		);

		$this->add_control(
			'title_color_idle',
			[
				'label' => esc_html__( 'Color', 'demo-core' ),
				'type' => Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .demo-image-box .content-wrap .image-box-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'title_hover',
			[
				'label' => esc_html__( 'Hover', 'demo-core' ),
			]
		);

		$this->add_control(
			'title_color_hover',
			[
				'label' => esc_html__( 'Color', 'demo-core' ),
				'type' => Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .demo-image-box .content-wrap .image-box-title:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();


		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .demo-image-box .content-wrap .image-box-title',
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'title_stroke',
				'selector' => '{{WRAPPER}} .demo-image-box .content-wrap .image-box-title',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'title_shadow',
				'selector' => '{{WRAPPER}} .demo-image-box .content-wrap .image-box-title',
			]
		);

		$this->end_controls_section();

		// Description Style
		$this->start_controls_section(
			'section_style_description',
			[
				'label' => esc_html__( 'Description', 'demo-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'description_color',
			[
				'label' => esc_html__( 'Color', 'demo-core' ),
				'type' => Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .demo-image-box .content-wrap .description' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography',
				'selector' => '{{WRAPPER}} .demo-image-box .content-wrap .description',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'description_shadow',
				'selector' => '{{WRAPPER}} .demo-image-box .content-wrap .description',
			]
		);

		$this->end_controls_section();



    }

    protected function render( $instance = [] ) {

        $settings   = $this->get_settings_for_display();

		$image_pos = $settings['position'];

		$hover_anim_class = ($settings['image_hover_animation'] == 'yes') ? ('image-hover-anim') : ('');

		$style_class = $settings['img_box_style'];


        if (!empty($settings['link']['url'])) {
            $this->add_render_attribute('link', 'class', 'img-box-link');
            $this->add_link_attributes('link', $settings['link']);
        }

        // Image wrapper
        $this->add_render_attribute('image_wrapper', 'class', 'image-wrap');
        // Image tag
        $this->add_render_attribute( 'image', 'src', $settings['image']['url'] );
        // Content wrapper
        $this->add_render_attribute('content_wrapper', 'class', 'content-wrap');

		// Render link
		$link_start_tag = (!empty($settings['link']['url'])) ? ('<a '. $this->get_render_attribute_string('link'). '>') : ('');
		$link_end_tag = (!empty($settings['link']['url'])) ? ('</a>') : ('');
        
    

		if ($settings['img_box_style'] == '1'){ 
			echo '<div class="demo-image-box image-'.$image_pos.' '.$hover_anim_class.' '. 'style-'.$style_class. '">';

				echo $link_start_tag;

					echo '<div ', $this->get_render_attribute_string('image_wrapper'), '>';
						echo Group_Control_Image_Size::get_attachment_image_html( $settings, 'thumbnail', 'image' );
					echo '</div>';

					echo '<div ', $this->get_render_attribute_string('content_wrapper'), '>';

						echo '<'. $settings['title_tag']. ' class="image-box-title">';
							if (!empty($settings['title_text'])) echo $settings['title_text'];
						echo '</'. $settings['title_tag']. '>';

						if (!empty($settings['description_text'])) echo '<p class="description">'.$settings['description_text'].'</p>';

					echo '</div>';


				echo $link_end_tag;

			echo '</div>';
		}
		elseif($settings['img_box_style'] == '2'){
			echo '<div class="demo-image-box image-'.$image_pos.' '.$hover_anim_class.' '. 'style-'.$style_class. '">';

				echo $link_start_tag;

					echo '<div ', $this->get_render_attribute_string('image_wrapper'), '>';
						echo Group_Control_Image_Size::get_attachment_image_html( $settings, 'thumbnail', 'image' );
					echo '</div>';

					echo '<div ', $this->get_render_attribute_string('content_wrapper'), '>';

						echo '<'. $settings['title_tag']. ' class="image-box-title">';
							if (!empty($settings['title_text'])) echo $settings['title_text'];
						echo '</'. $settings['title_tag']. '>';

						if (!empty($settings['description_text'])) echo '<p class="description">'.$settings['description_text'].'</p>';

					echo '</div>';


				echo $link_end_tag;

			echo '</div>';
		}

		elseif($settings['img_box_style'] == '3'){
			echo '<div class="demo-image-box image-'.$image_pos.' '.$hover_anim_class.' '. 'style-'.$style_class. '">';

				echo $link_start_tag;

					echo '<div ', $this->get_render_attribute_string('image_wrapper'), '>';
						echo Group_Control_Image_Size::get_attachment_image_html( $settings, 'thumbnail', 'image' );
					echo '</div>';

					echo '<div ', $this->get_render_attribute_string('content_wrapper'), '>';

						echo '<'. $settings['title_tag']. ' class="image-box-title">';
							if (!empty($settings['title_text'])) echo $settings['title_text'];
						echo '</'. $settings['title_tag']. '>';

						if (!empty($settings['description_text'])) echo '<p class="description">'.$settings['description_text'].'</p>';

					echo '</div>';


				echo $link_end_tag;

			echo '</div>';
		}
    }
}

