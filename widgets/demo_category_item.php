<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Demo_Elementor_Widget_Category_Item extends Widget_Base {

    public function get_name() {
        return 'demo-categoryitem-addons';
    }
    
    public function get_title() {
        return __( 'Category Item', 'demo-core' );
    }

    public function get_icon() {
        return 'demo-elementor-icon eicon-call-to-action';
    }
    public function get_categories() {
        return [ 'demo_elementor_widgets' ];
    }
    // public function get_style_depends(){
    //     return [
    //         'demo-widgets',
    //     ];
    // }
    public function get_keywords() {
        return ['category Item', 'category', 'addons'];
    }
    
    public function get_help_url() {
        return 'https://thepixelcurve.com/docs/general-widgets/call-to-action-widget/';
    }
    protected function register_controls() {

        $this->start_controls_section(
            'section_image',
            [
                'label' => __( 'Content', 'demo-core' ),
            ]
        );

        $this->add_control(
            'category_style',
            [
                'label' => __( 'Style', 'demo-core' ),
                'type' => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1'   => __( 'Style One', 'demo-core' ),
                    '2'   => __( 'Style Two', 'demo-core' ),
                    '3'   => __( 'Style Three', 'demo-core' ),
                    '4'   => __( 'Style Four', 'demo-core' ),
                ],
            ]
        );

        $this->add_control(
            'cat_text_align',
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
                    '{{WRAPPER}} .single-category' => 'text-align: {{VALUE}};',
                ],
                'condition' => [
                    'category_style!' => '3',
                ]
            ]
        );

        $this->add_control(
            'cat_flex_align',
            [
                'label' => esc_html__( 'Alignment', 'demo-core' ),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'start' => [
                        'title' => esc_html__( 'Top', 'demo-core' ),
                        'icon' => ' eicon-v-align-top',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'demo-core' ),
                        'icon' => 'eicon-v-align-middle',
                    ],
                    'end' => [
                        'title' => esc_html__( 'Bottom', 'demo-core' ),
                        'icon' => ' eicon-v-align-bottom',
                    ],
                ],
                'default' => 'center',
                'toggle' => true,
                'selectors' => [
                    '{{WRAPPER}} .category-style-3.single-category .category-wrap' => 'align-items: {{VALUE}};',
                ],
                'condition' => [
                    'category_style' => '3',
                ]
            ]
        );

        $this->add_control(
            'category_title',
            [
                'label'   => __( 'Title', 'demo-core' ),
                'type'    => Controls_Manager::TEXT,
                'placeholder' => __(' Category Title.','demo-core'),
                'default' => __('Category Title', 'demo-core')
            ]
        );

        $this->add_control(
            'category_image',
            [
                'label' => __( 'Image', 'demo-core' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'category_imagesize',
                'default' => 'large',
                'separator' => 'none',
            ]
        );

        $this->add_control(
            'cat_link',
            [
                'label' => __( 'Category Link', 'demo-core' ),
                'type' => Controls_Manager::URL,
                'dynamic' => [
                    'active' => true,
                ],
                'placeholder' => __( 'https://your-link.com', 'demo-core' ),
                'default' => [
                    'url' => '#',
                ],
                'separator' => 'before',
            ]
        );
        $this->end_controls_section();

       // Image Box style start
       $this->start_controls_section(
        'demo_category_item_tab',
        [
            'label' => __( 'Item Style', 'demo-core' ),
            'tab'       => Controls_Manager::TAB_STYLE,
            'condition' => [
                'category_style!' => ['4'],
            ]
        ]
    );


        $this->add_responsive_control(
            'demo_category_item_background_color',
            [
                'label' => __( 'Background Color', 'demo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .category-style-1.single-category' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .category-style-3.single-category' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'category_style' => ['1', '3'],
                ]
            ]
        );

        $this->add_responsive_control(
            'demo_category_item_margin',
            [
                'label' => __( 'Margin', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .single-category' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'demo_category_item_padding',
            [
                'label' => __( 'Padding', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .single-category' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' =>'before',
            ]
        );

        $this->start_controls_tabs(
            'cat_style_tabs'
        );

        $this->start_controls_tab(
            'style_normal_tab',
            [
                'label' => esc_html__( 'Normal', 'demo-core' ),
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'demo_category_item_border',
                'label' => __( 'Border', 'demo-core' ),
                'selector' => '{{WRAPPER}} .single-category',
            ]
        );

        $this->add_responsive_control(
            'demo_category_item_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .single-category' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'box_shadow',
                'selector' => '{{WRAPPER}} .single-category',
            ]
        );
        
        $this->add_control(
            'category_bg_shape_color_idle',
            [
                'label' => __( 'Background Shape Color', 'demo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .category-style-1.single-category::before' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'category_style' => '1',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'style_hover_tab',
            [
                'label' => esc_html__( 'Hover', 'demo-core' ),
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'demo_category_item_border_hover',
                'label' => __( 'Border', 'demo-core' ),
                'selector' => '{{WRAPPER}} .single-category:hover',
            ]
        );

        $this->add_responsive_control(
            'demo_category_item_border_radius_hover',
            [
                'label' => esc_html__( 'Border Radius', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .single-category:hover' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'box_shadow_hover',
                'selector' => '{{WRAPPER}} .single-category:hover',
            ]
        );

        $this->add_responsive_control(
            'category_bg_shape_color_hover',
            [
                'label' => __( 'Background Shape Color', 'demo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .category-style-1.single-category:hover:before' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'category_style' => '1',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();


    $this->end_controls_section();
    // Image Box style end


    // Title style start
    $this->start_controls_section(
        'demo_category_title_style',
        [
            'label'     => __( 'Title', 'demo-core' ),
            'tab'       => Controls_Manager::TAB_STYLE,
        ]
    );

    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'category_title_typography',
            'selector' => '{{WRAPPER}} .single-category .category-title',
        ]
    );

    $this->add_responsive_control(
        'title_top_space',
        [
            'label' => __( 'Title Spacing', 'demo-core' ),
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
                '{{WRAPPER}} .category-style-1.single-category .category-title' => 'margin-top: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .category-style-2.single-category .category-title' => 'margin-top: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .category-style-3.single-category .category-title' => 'margin-left: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .category-style-4.single-category .category-title' => 'margin-top: {{SIZE}}{{UNIT}};',
            ],
        ]
    );

    $this->start_controls_tabs(
        'title_style_tabs'
    );

    $this->start_controls_tab(
        'title_normal_tab',
        [
            'label' => esc_html__( 'Normal', 'demo-core' ),
        ]
    );

    $this->add_control(
        'text_color',
        [
            'label' => esc_html__( 'Title Color', 'demo-core' ),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .single-category .category-title' => 'color: {{VALUE}}',
            ],
        ]
    );

    $this->end_controls_tab();

    $this->start_controls_tab(
        'title_hover_tab',
        [
            'label' => esc_html__( 'Hover', 'demo-core' ),
        ]
    );

    $this->add_control(
        'text_color_hover',
        [
            'label' => esc_html__( 'Title Color Hover', 'demo-core' ),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .single-category:hover .category-title' => 'color: {{VALUE}}',
            ],
        ]
    );

    $this->end_controls_tab();

    $this->end_controls_tabs();


    $this->end_controls_section();
    // Title style end

        // Title style start
        $this->start_controls_section(
            'demo_category_image_style',
            [
                'label'     => __( 'Image', 'demo-core' ),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'category_style' => ['3', '4'],
                ],
            ]
        );
    
    
        $this->add_responsive_control(
            'image_width',
            [
                'label' => __( 'Image Width', 'demo-core' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .category-style-3.single-category .category-wrap .category-img img' => 'width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .category-style-4.single-category .category-wrap .category-img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_height',
            [
                'label' => __( 'Image Height', 'demo-core' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .category-style-3.single-category .category-wrap .category-img img' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .category-style-4.single-category .category-wrap .category-img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_line_height',
            [
                'label' => __( 'Image Line Height', 'demo-core' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .category-style-3.single-category .category-wrap .category-img img' => 'line-height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .category-style-4.single-category .category-wrap .category-img' => 'line-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'image_bg_color',
            [
                'label' => esc_html__( 'Image Background Color', 'demo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .category-style-4.single-category .category-wrap .category-img' => 'background-color: {{VALUE}}',
                ],
                'condition' => [
                    'category_style' => ['4'],
                ],
            ]
        );

        $this->add_control(
            'image_bg_shape_color',
            [
                'label' => esc_html__( 'Image Background Shape Color', 'demo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .category-style-4.single-category .category-wrap .category-img:before' => 'background-color: {{VALUE}}',
                ],
                'condition' => [
                    'category_style' => ['4'],
                ],
            ]
        );
    
    
    
        $this->end_controls_section();
        // Title style end

    }

    protected function render( $instance = [] ) {

        $settings = $this->get_settings_for_display();

        ?>

        

        <div class="demo-course-category">
            <?php if ($settings['category_style'] == '1'): ?>
                <div class="single-category category-style-<?php echo $settings['category_style']; ?>">
                    <?php if(!empty( $settings['cat_link']['url'])) : ?>
                        <a href="<?php echo  $settings['cat_link']['url'] ?>" <?php if ( $settings['cat_link']['is_external']): echo 'target="_blank"'; endif; ?>>
                    <?php endif; ?>

                        <div class="category-content">
                            <img class="shape-1" src="<?php echo get_template_directory_uri().'/assets/images/cat-shape-1.png';?>" alt="shape">
                                <?php 
                                    echo Group_Control_Image_Size::get_attachment_image_html( $settings, 'category_imagesize', 'category_image' );
                                ?>
                            <h3 class="category-title"><?php echo $settings['category_title']; ?></h3>
                        </div>

                    <?php if(!empty( $settings['cat_link']['url'])) : ?>
                        </a>
                    <?php endif; ?>
                </div>

            <?php elseif ($settings['category_style'] == '2'): ?>
                <div class="single-category category-style-<?php echo $settings['category_style']; ?>">
                    <?php if(!empty( $settings['cat_link']['url'])) : ?>
                        <a href="<?php echo  $settings['cat_link']['url'] ?>" <?php if ( $settings['cat_link']['is_external']): echo 'target="_blank"'; endif; ?>>
                    <?php endif; ?>

                        <div class="category-content">
                                <?php 
                                    echo Group_Control_Image_Size::get_attachment_image_html( $settings, 'category_imagesize', 'category_image' );
                                ?>
                            <h3 class="category-title"><?php echo $settings['category_title']; ?></h3>
                        </div>

                    <?php if(!empty( $settings['cat_link']['url'])) : ?>
                        </a>
                    <?php endif; ?>
                </div>
            
            <?php elseif ($settings['category_style'] == '3'): ?>
                <div class="single-category category-style-<?php echo $settings['category_style']; ?>">
                    <?php if(!empty( $settings['cat_link']['url'])) : ?>
                        <a href="<?php echo  $settings['cat_link']['url'] ?>" <?php if ( $settings['cat_link']['is_external']): echo 'target="_blank"'; endif; ?>>
                    <?php endif; ?>

                        <div class="category-wrap">
                            <div class="category-img">
                                <?php 
                                    echo Group_Control_Image_Size::get_attachment_image_html( $settings, 'category_imagesize', 'category_image' );
                                ?>
                            </div>
                            <div class="category-content">
                                <h3 class="category-title"><?php echo $settings['category_title']; ?></h3>
                            </div>
                        </div>

                    <?php if(!empty( $settings['cat_link']['url'])) : ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php elseif ($settings['category_style'] == '4'): ?>
                <div class="single-category category-style-<?php echo $settings['category_style']; ?>">
                    <?php if(!empty( $settings['cat_link']['url'])) : ?>
                        <a href="<?php echo  $settings['cat_link']['url'] ?>" <?php if ( $settings['cat_link']['is_external']): echo 'target="_blank"'; endif; ?>>
                    <?php endif; ?>

                        <div class="category-wrap">
                            <div class="category-img">
                                <?php 
                                    echo Group_Control_Image_Size::get_attachment_image_html( $settings, 'category_imagesize', 'category_image' );
                                ?>
                            </div>
                            <div class="category-content">
                                <h3 class="category-title"><?php echo $settings['category_title']; ?></h3>
                            </div>
                        </div>

                    <?php if(!empty( $settings['cat_link']['url'])) : ?>
                        </a>
                    <?php endif; ?>
                </div>
             <?php endif?>
        </div>
<?php
    }

}

