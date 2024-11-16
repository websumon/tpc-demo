<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Widget_Base;
use \Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Demo_Elementor_Widget_Moving_Testimonial extends Widget_Base {

    public function get_name()
    {
        return 'demo-moving-testimonial-addons';
    }

    public function get_title()
    {
        return esc_html__('Testimonial', 'demo-core');
    }

    public function get_icon()
    {
        return 'demo-elementor-icon eicon-testimonial';
    }

    public function get_categories()
    {
        return ['demo-core'];
    }

    public function get_keywords() {
        return ['testimonial', 'feedback', 'review', 'addons'];
    }
    
    public function get_help_url() {
        return 'https://thepixelcurve.com/docs/general-widgets/call-to-action-widget/';
    }
    protected function register_controls() {


		// Content Group Start
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Content', 'demo-core'),
            ]
        );

        $repeater = new Repeater();

		$repeater->add_control(
			'list_author',
			[
				'label' => esc_html__( 'Author Name', 'demo-core' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Mark Alen' , 'demo-core' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'list_feedback_content',
			[
				'label' => esc_html__( 'Feedback', 'demo-core' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'Add Your Review Here' , 'demo-core' ),     
				'default' => 'I am grateful for your wonderful course! Your tutors are the best, and I am completely satisfied with the level of professional teaching. I recommend these courses to everyone, and wish you, guys, luck with the new studies!', 
			]
		);

        $repeater->add_control(
			'author_image',
			[
				'label' => esc_html__( 'Choose Image', 'demo-core' ),
				'type' => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);

        $repeater->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'item_imagesize',
                'default' => 'large',
                'separator' => 'none',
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
						'list_author' => esc_html__( 'Mark Alen', 'demo-core' ),
					],
					[
						'list_author' => esc_html__( 'John Doe', 'demo-core' ),
					],
                    [
						'list_author' => esc_html__( 'David Card', 'demo-core' ),
					],
				],
				'title_field' => '{{{ list_author }}}',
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

		$this->add_responsive_control(
			'animation_duration',
			[
				'label' => __( 'Animation Duration', 'demo-core' ),
				'type'  => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 120,
					],
				],
				'selectors' => [
					'{{WRAPPER}} :root' => '--duration: {{SIZE}}s;',
				],
			]
		);
    
        $this->end_controls_section();

		// Content box Styles
		$this->start_controls_section(
            'box_style',
            [
                'label' => esc_html__( 'Styles', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

		$this->add_responsive_control(
			'section_height',
			[
				'label' => esc_html__( 'Section Height', 'demo-core' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'vh' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1200,
						'step' => 1,
					],
				],
				'default' => [
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .feedback-wrapper--vertical' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);		

		$this->add_control(
			'item_padding',
			[
				'label' => esc_html__( 'Padding', 'demo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default' => [
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .feedback-wrapper .single-feedback' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'item_border_radius',
			[
				'label' => esc_html__( 'Image Border Radius', 'demo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default' => [
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .feedback-wrapper .single-feedback' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'item_gap',
			[
				'label' => esc_html__( 'Item Gap', 'demo-core' ),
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
					'{{WRAPPER}} .feedback-wrapper .feedback-item' => 'padding-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'item_shadow_options',
			[
				'label' => esc_html__( 'Box Shadow ', 'demo-core' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

        $this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'box_shadow',
				'selector' => '{{WRAPPER}} .feedback-wrapper .single-feedback',
			]
		);


		$this->end_controls_section();
		
		// Author Name Styles
		$this->start_controls_section(
            'author_style',
            [
                'label' => esc_html__( 'Author Name Styles', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'author_name_typography',
				'selector' => '{{WRAPPER}} .feedback-item .single-feedback .author-wrap .author-name',
			]
		);

		$this->add_control(
			'author_name_color',
			[
				'label' => esc_html__( 'Text Color', 'demo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .feedback-item .single-feedback .author-wrap .author-name' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();

		// Content Style
		$this->start_controls_section(
            'feedback_style',
            [
                'label' => esc_html__( 'Feedback Styles', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'feedback_text_typography',
				'selector' => '{{WRAPPER}} .feedback-item .single-feedback .feedback-content p',
			]
		);

		$this->add_control(
			'feedback_text_color',
			[
				'label' => esc_html__( 'Text Color', 'demo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .feedback-item .single-feedback .feedback-content p' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'feedback_bottom_space',
			[
				'label' => esc_html__( 'Feedback Bottom Space', 'demo-core' ),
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
					'{{WRAPPER}} .feedback-item .single-feedback .feedback-content p' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

    }

    protected function render( $instance = [] ) {

        $settings = $this->get_settings_for_display();


			// Content Section
			$this->add_render_attribute( 'wrapper', 'class', 'feedback-wrapper feedback-wrapper--vertical' );
			$this->add_render_attribute( 'marquee', 'class', 'marquee marquee--vertical' );
			$this->add_render_attribute( 'marquee-group', 'class', 'marquee__group' );
			$this->add_render_attribute( 
				'marquee-group-2',
				[
					'class' => 'marquee__group',
					'aria-hidden' => 'true',
				]
			);

			echo '<div '.$this->get_render_attribute_string( 'wrapper' ).'>';
				echo '<div '.$this->get_render_attribute_string( 'marquee' ).'>';
					echo '<div '.$this->get_render_attribute_string( 'marquee-group' ).'>';

						foreach( $settings['all_list'] as $key => $item ){
						

							echo '<div class="feedback-item">';
								echo '<div class="single-feedback">';
									echo '<div class="feedback-icons">';
										echo '<i class="flaticon-star"></i>';
										echo '<i class="flaticon-star"></i>';
										echo '<i class="flaticon-star"></i>';
										echo '<i class="flaticon-star"></i>';
										echo '<i class="flaticon-star"></i>';
									echo '</div>';

									echo '<div class="feedback-content">';
										echo '<p>'.$item['list_feedback_content'].'</p>';
									echo '</div>';

									echo '<div class="author-wrap">';
										echo '<div class="author-image">';
											echo Group_Control_Image_Size::get_attachment_image_html( $item, 'item_imagesize', 'author_image' );
										echo '</div>';
										echo '<h4 class="author-name">'.$item['list_author'].'</h4>';
									echo '</div>';
								echo '</div>';
							echo '</div>';
						}


					echo '</div>';

					echo '<div '.$this->get_render_attribute_string( 'marquee-group-2' ).'>';

						foreach( $settings['all_list'] as $key => $item2 ){

							echo '<div class="feedback-item">';
								echo '<div class="single-feedback">';
									echo '<div class="feedback-icons">';
										echo '<i class="flaticon-star"></i>';
										echo '<i class="flaticon-star"></i>';
										echo '<i class="flaticon-star"></i>';
										echo '<i class="flaticon-star"></i>';
										echo '<i class="flaticon-star"></i>';
									echo '</div>';

									echo '<div class="feedback-content">';
										echo '<p>'.$item2['list_feedback_content'].'</p>';
									echo '</div>';

									echo '<div class="author-wrap">';
										echo '<div class="author-image">';
											echo Group_Control_Image_Size::get_attachment_image_html( $item2, 'item_imagesize', 'author_image' );
										echo '</div>';
										echo '<h4 class="author-name">'.$item2['list_author'].'</h4>';
									echo '</div>';
								echo '</div>';
							echo '</div>';
						}


					echo '</div>';


				echo '</div>';
			echo '</div>';

			
		}
		
	}
