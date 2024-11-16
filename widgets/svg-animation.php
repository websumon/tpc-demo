<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Icons_Manager;
use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.


class SVG_Animation extends Widget_Base {
	public function get_name() {
		return 'demo-svg-animation';
	}

	public function get_title() {
		return __( 'SVG Animation', 'demo-core' );
	}

	public function get_icon() {
		return 'demo-elementor-icon eicon-icon-box';
	}

	public function get_keywords() {
		return [ 'demo', 'animation', 'vivus', 'icon', 'svg animation', 'path animation' ];
	}

	public function get_script_depends() {
		return [ 'vivus' ];
	}

	public function get_categories() {
		return [ 'demo_elementor_widgets' ];
	}

	// =========== Register Controls ===========
	protected function register_controls() {

		$helpLink = 'https://github.com/maxwellito/vivus#principles';

		$this->start_controls_section( 
			'section_svg_animation', 
			[
				'label' => __( 'Icon Box', 'demo-core' )
			] 
		);

		$this->add_control( 'icon', 
			[
				'label'      => __( 'Icon', 'demo-core' ),
				'show_label' => false,
				'type'       => Controls_Manager::ICONS,
				'default'    => [
					'value'   => 'fas fa-star',
					'library' => 'fa-solid'
				]
			] 
		);

		$this->end_controls_section();

		$this->start_controls_section( 
			'icon_svg_animate_section', 
			[
				'label'     => __( 'Icon SVG Animate', 'demo-core' ),
				'condition' => [
					'icon[library]' => 'svg'
				]
			] 
		);

		$this->add_control( 'icon_svg_animate_alert', 
			[
				'type'            => Controls_Manager::RAW_HTML,
				'content_classes' => 'elementor-control-field-description',
				'raw'             => sprintf( __( 'Note: Animate works only with Stroke SVG Icon. For more information please visit <a href="%s" target="_blank" rel="noopener">here</a>.', 'demo-core' ), esc_url( $helpLink ) ),
				'separator'       => 'after'
			] 
		);

		$this->add_control( 'icon_svg_animate', 
			[
				'label' => __( 'SVG Animate', 'demo-core' ),
				'type'  => Controls_Manager::SWITCHER
			] 
		);

		$this->add_control( 'icon_svg_animate_play_on_hover', 
			[
				'label' => __( 'Play on hover', 'demo-core' ),
				'type'  => Controls_Manager::SWITCHER
			] 
		);
		$this->add_control( 'icon_svg_animate_play_on_hover_left', 
			[
				'label' => __( 'Play while leaving hover', 'demo-core' ),
				'type'  => Controls_Manager::SWITCHER
			] 
		);

		$this->add_control( 'icon_svg_animate_type', 
			[
				'label'   => __( 'Type', 'demo-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'delayed'  => __( 'Delayed', 'demo-core' ),
					'sync'     => __( 'Sync', 'demo-core' ),
					'oneByOne' => __( 'One By One', 'demo-core' )
				],
				'default' => 'delayed'
			] 
		);

		$this->add_control( 'icon_svg_animate_duration', 
			[
				'label'   => __( 'Transition Duration', 'demo-core' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 150
			] 
		);

		$this->end_controls_section();

		$this->start_controls_section(
            'icon_style',
            [
                'label'     => __( 'Icon', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
					'icon[library]' => 'svg'
				]
            ]
        );

        $this->add_responsive_control(
            'stroke_width',
            [
                'label'        => __( 'Stroke Width', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'range'        => [
                    'px'       => [
                        'step' => 1
                    ]
                ],
                'selectors'    => [
                    '{{WRAPPER}} .demo-svg-animation-wrapper svg path' => 'stroke-width: {{SIZE}}'
                    
                ]
            ]
        );

        $this->add_control(
          'icon_stroke_color',
            [
                'label'     => __( 'Stroke Color', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-svg-animation-wrapper svg path' => 'stroke: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
          'icon_fill_color',
            [
                'label'     => __( 'Fill Color', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-svg-animation-wrapper svg path'   => 'fill: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
          'icon_stroke_hover_color',
            [
                'label'     => __( 'Stroke Color( Hover )', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-svg-animation-wrapper:hover svg path' => 'stroke: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
          'icon_fill_hover_color',
            [
                'label'     => __( 'Fill Color( Hover )', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .demo-svg-animation-wrapper:hover svg path'   => 'fill: {{VALUE}};'
                ]
            ]
        );

		$this->end_controls_section();
	}

	// =========== Render ===========
	protected function render() {
		$settings = $this->get_settings_for_display();

		$this->add_render_attribute( 'box', 'class', 'demo-svg-animation-wrapper' );

		if ( ! empty( $settings['icon_svg_animate'] ) && 'yes' === $settings['icon_svg_animate'] ) :
			$vivus_settings = [
				'enable'        => esc_attr( $settings['icon_svg_animate'] ),
				'type'          => esc_attr( $settings['icon_svg_animate_type'] ),
				'duration'      => esc_attr( $settings['icon_svg_animate_duration'] ),
				'play_on_hover' => esc_attr( $settings['icon_svg_animate_play_on_hover'] ),
			];
			$this->add_render_attribute( 'box', 'data-vivus', wp_json_encode( $vivus_settings ) );

			$enable_while_leaving = 'disable';
			if ( 'yes' === $settings['icon_svg_animate_play_on_hover_left'] ) :
				$enable_while_leaving = 'enable';
			endif;
			$this->add_render_attribute( 'box', 'data-hover-left', $enable_while_leaving );
		endif;
		
		echo '<div ' . $this->get_render_attribute_string( 'box' ) . '>';
			$this->print_icon( $settings );
		echo '</div>';
	}

	private function print_icon( array $settings ) {
		$is_svg = isset( $settings['icon']['library'] ) && 'svg' === $settings['icon']['library'] ? true : false;
		if ( $is_svg ) :
			$this->add_render_attribute( 'icon', 'class', 'demo-icon-type-svg' );
		endif;
		
		echo '<div class="demo-svg-icon">';
			Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true' ] );
		echo '</div>';
	}
}