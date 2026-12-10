<?php
namespace DemoCore\Widgets;
use \Elementor\Control_Media;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Icons_Manager;
use \Elementor\Utils;
use \Elementor\Repeater;
use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.
class Demo_Elementor_Widget_Content_Marquee  extends Widget_Base {
	public function get_name(){
		return 'demo-content-marquee-addons';
	}

	public function get_title() {
		return __( 'Content Marquee', 'demo-core' );
	}

	public function get_icon() {
		return 'demo-elementor-icon eicon-scroll';
	}

	public function get_keywords() {
		return [ 'edubin', 'animation', 'marquee animation' ];
	}

	public function get_script_depends() {
		return [ 'demo-marquee','demo-active' ];
	}


    public function get_style_depends() {
        return [ 'demo-marquee' ];
    }

	public function get_categories() {
		return [ 'demo-core' ];
	}

	protected function register_controls() {

		$this->start_controls_section( 
			'section_marquee_animation', 
			[
				'label' => __( 'Content Scroller', 'demo-core' )
			] 
		);

        $repeater = new Repeater();

		$repeater->add_control(
            'content_type',
            [
                'label'     => __( 'Content Type', 'demo-core' ),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'text',
                'options'   => [
                    'text'  => 'Text',
                    'icon'  => 'Icon',
                    'image' => 'Image'
                ]
            ]
        );

        $repeater->add_control(
            'title', 
            [
                'label'       => __( 'title', 'demo-core' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'default'     => __( 'DIGITAL MARKETING', 'demo-core' ),
                'condition'   => [
                    'content_type' => 'text'
                ]
            ]
        );

        $repeater->add_control(
            'image', 
            [
                'label'       => __( 'Image', 'demo-core' ),
                'type'        => Controls_Manager::MEDIA,
                'default'     => [
                    'url'     => Utils::get_placeholder_image_src()
                ],
                'condition'   => [
                    'content_type' => 'image'
                ]
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label'      => __( 'Link', 'demo-core' ),
                'type'       => Controls_Manager::URL
            ]
        );

        $this->add_control(
            'icon',
            [
                'label'       => __( 'Icon', 'demo-core' ),
                'type'        => Controls_Manager::ICONS,
                'default'     => [
                    'value'   => 'fas fa-ambulance',
                    'library' => 'fa-solid'
                ],
                'condition'   => [
                    'content_type' => 'icon'
                ]
            ]
        );

        $this->add_control(
            'items',
            [
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'title_field' => '{{title}}',
                'default'     => [
                    [ 'title' => __( 'Marquee Title 1', 'demo-core' ) ],
                    [ 'title' => __( 'Marquee Title 2', 'demo-core' ) ],
                    [ 'title' => __( 'Marquee Title 3', 'demo-core' ) ],
                    [ 'title' => __( 'Marquee Title 4', 'demo-core' ) ]
                ]
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'scroll_content_settings',
            [
                'label' => __( 'Settings', 'demo-core' )
            ]
        );

        $this->add_control(
            'direction',
            [
                'label'     => __( 'Direction', 'demo-core' ),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'left',
                'options'   => [
                    'left'  => __( 'Right to Left', 'demo-core' ),
                    'right' => __( 'Left to Right', 'demo-core' )
                ],
                'description' => __( 'Sets the direction of the Marquee.', 'demo-core' )
            ]
        );

        $this->add_control(
            'drag',
            [
                'label'        => __( 'Drag', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'return_value' => 'yes',
                'default'      => 'no',
                'description'  => __( 'Enable the opportunity to drag the Marquee by the mouse.', 'demo-core' )
            ]
        );

        $this->add_control(
            'stop_on_hover',
            [
                'label'        => __( 'Hover Stop', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'return_value' => 'yes',
                'default'      => 'yes',
                'description'  => __( 'Enable the opportunity to pause the Marquee when mouse hover.', 'demo-core' )
            ]
        );

        $this->add_control(
            'scroll_amount',
            [
                'label'       => __( 'Scroll Amount', 'demo-core' ),
                'type'        => Controls_Manager::NUMBER,
                'default'     => 70,
                'description' => __( 'Sets the amount of scrolling at each interval in pixels.', 'demo-core' )
            ]
        );

        $this->add_control(
            'scroll_delay',
            [
                'label'       => __( 'Scroll Delay', 'demo-core' ),
                'type'        => Controls_Manager::NUMBER,
                'default'     => 0,
                'description' => __( 'Sets the interval between each scroll movement in milliseconds.', 'demo-core' )
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'content_scroller_style',
            [
                'label'     => __( 'Styling', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE
            ]
        );


        $this->add_responsive_control(
            'inner_spacing',
            [
                'label'        => __( 'Spacing', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'size_units'   => [ 'px' ],
                'range'        => [
                    'px'       => [
                        'min'  => 0,
                        'step' => 1,
                        'max'  => 300
                    ]
                ],
                'default'      => [
                    'size'     => 40
                ],
                'selectors'    => [
                    '{{WRAPPER}} .tpc-content-marquee-container .tpc-content-scroller-item:not(:last-child)' => 'margin-right: {{SIZE}}{{UNIT}};'
                ]
            ]
        );


        $this->end_controls_section();

        $this->start_controls_section(
            'content_scroller_text_style',
            [
                'label'     => __( 'Text Style', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'text_typography',
                'selector' => '{{WRAPPER}} .tpc-content-scroller-type-text, {{WRAPPER}} .tpc-content-scroller-type-text a'
            ]
        );

        $this->add_control( 
            'text_color', 
            [
                'label'   => __( 'Text Color', 'demo-core' ),
                'type'    => Controls_Manager::COLOR,
                'selectors'    => [
                    '{{WRAPPER}} .tpc-content-scroller-type-text, {{WRAPPER}} .tpc-content-scroller-type-text a' => 'color: {{VALUE}};'
                ]
            ] 
        );

        $this->add_control( 
            'text_hover_color', 
            [
                'label'   => __( 'Text Hover Color', 'demo-core' ),
                'type'    => Controls_Manager::COLOR,
                'selectors'    => [
                    '{{WRAPPER}} .tpc-content-scroller-type-text:hover, {{WRAPPER}} .tpc-content-scroller-type-text a:hover' => 'color: {{VALUE}};'
                ]
            ] 
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'content_scroller_image_style',
            [
                'label'     => __( 'Image', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'      => 'image_size',
                'default'   => 'full'
            ]
        );

        $this->add_responsive_control(
            'image_top_spacing',
            [
                'label'        => __( 'Image Top Spacing', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'size_units'   => [ 'px' ],
                'range'        => [
                    'px'       => [
                        'min'  => 0,
                        'step' => 1,
                        'max'  => 300
                    ]
                ],
                'selectors'    => [
                    '{{WRAPPER}} .tpc-content-scroller-type-image' => 'margin-top: {{SIZE}}{{UNIT}};'
                ]
            ]
        );

        

        $this->add_control(
			'image_border_radius',
			[
				'label' => esc_html__( 'Image Border Radius', 'demo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default' => [
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .tpc-content-marquee-container .tpc-content-scroller-type-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .tpc-content-marquee-container .tpc-content-scroller-type-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

        $this->add_control(
			'image_shadow_options',
			[
				'label' => esc_html__( 'Image Box Shadow ', 'demo-core' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

        $this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'box_shadow',
				'selector' => '{{WRAPPER}} .tpc-content-marquee-container .tpc-content-scroller-type-image',
			]
		);

        $this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();

        $this->add_render_attribute( 
            'container', 
            [
                'class'             => 'tpc-content-marquee-container',
                'data-direction'    => esc_attr( $settings['direction'] ),
                'data-drag'         => 'yes' === $settings['drag'] ? true : false,
                'data-hoverstop'    => 'yes' === $settings['stop_on_hover'] ? true : false,
                'data-scrollamount' => $settings['scroll_amount'],
                'data-scrolldelay'  => $settings['scroll_delay'],
                'id'           => $this->get_id(),
            ]
        );

		echo '<div ' . $this->get_render_attribute_string( 'container' ) . '>';
            foreach ( $settings['items'] as $key => $item ) :
                $link_key = 'link_' . $key;
                $this->add_render_attribute( $link_key, 'class', 'tpc-content-scroller-item tpc-content-scroller-type-' . esc_attr( $item['content_type'] ) . ' elementor-repeater-item-'. esc_attr( $item['_id'] ) );
                echo '<span ' . $this->get_render_attribute_string( $link_key ) . '>';
                
                    if ( $item['link']['url'] ) :
                        $this->add_render_attribute( $link_key, 'href', esc_url( $item['link']['url'] ) );
                        if ( $item['link']['is_external'] ) :
                            $this->add_render_attribute( $link_key, 'target', '_blank' );
                        endif;
                        if ( $item['link']['nofollow'] ) :
                            $this->add_render_attribute( $link_key, 'rel', 'nofollow' );
                        endif;
                        echo '<a ' . $this->get_render_attribute_string( $link_key ) . '>';
                    endif;

                    if ( 'text' === $item['content_type'] ) :
                        echo wp_kses_post( $item['title'] );
                    elseif ( 'icon' === $item['content_type'] ) :
                        Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true' ] );
                    elseif ( 'image' === $item['content_type'] ) :
                        $image         = $item['image'];
                        $image_src_url = Group_Control_Image_Size::get_attachment_image_src( $image['id'], 'image_size', $settings );

                        if ( empty( $image_src_url ) ) :
                            $image_url = $image['url']; 
                        else :
                            $image_url = $image_src_url;
                        endif;
                        echo '<img src="' . esc_url( $image_url ) . '" alt="' . Control_Media::get_image_alt( $item['image'] ) . '">';
                    endif;

                    if ( ! empty( $item['link']['url'] ) ) :
                        echo '</a>';
                    endif;
                echo '</span>';
            endforeach;
		echo '</div>';
	}
}