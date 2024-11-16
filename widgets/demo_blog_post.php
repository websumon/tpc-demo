<?php
namespace DemoCore\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Background;
use \Elementor\Widget_Base;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Demo_Elementor_Widget_Latest_Post extends Widget_Base {

    public function get_name() {
        return 'demo-latest-post';
    }

    public function get_title() {
        return __( 'Blog Posts', 'demo-core' );
    }
    public function get_keywords() {
        return [ 'Blog Posts', 'blog', 'posts', 'post'];
    }

    public function get_icon() {
        return 'demo-icon eicon-posts-grid';
    }

    public function get_categories()
    {
        return ['demo_elementor_widgets'];
    }
    
    public function get_help_url() {
        return 'https://thepixelcurve.com/docs/general-widgets/call-to-action-widget/';
    }
    protected function register_controls() {

        $this->start_controls_section(
            'post_grid_section',
            [
                'label' => __( 'Post Grid', 'demo-core' ),
            ]
        );
    
        $this->add_control(
            'layout_style',
            [
                'label' => __( 'Style', 'demo-core' ),
                'type' => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1'   => __( 'Style 1', 'demo-core' ),
                    '2'   => __( 'Style 2', 'demo-core' ),
                    '3'   => __( 'Style 3', 'demo-core' ),
                    '4'   => __( 'Style 4', 'demo-core' ),
                    '5'   => __( 'Style 5', 'demo-core' ),
                    '6'   => __( 'Style 6', 'demo-core' ),
                ],
            ]
        );
        $this->add_control(
            'big_post_limit',
            [
                'label' => __('Limit Posts', 'demo-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 1,
            ]
        );            
    
        $this->add_control(
            'list_post_limit',
            [
                'label' => __('Limit Lists Posts', 'demo-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 3,
                'condition' => [
                    'layout_style' => array('2', '3', '4'),
                ]
            ]
        );
    $this->add_control(
        'column_layout',
        [
            'label' => __( 'Column Layout', 'demo-core' ),
            'type' => Controls_Manager::SELECT,
            'default' => '6',
            'options' => [
                '6'   => __( 'Column 6-6', 'demo-core' ),
                '5'   => __( 'Column 5-7', 'demo-core' ),
                '7'   => __( 'Column 7-5', 'demo-core' ),
            ],
            'condition' => [
                'layout_style' => array('2', '3', '4'),
            ]
        ]
    );
    $this->add_control(
        'column_layout_2',
        [
            'label' => __( 'Column Layout', 'demo-core' ),
            'type' => Controls_Manager::SELECT,
            'default' => '4',
            'options' => [
                '12'   => __( 'Column 1', 'demo-core' ),
                '6'   => __( 'Column 2', 'demo-core' ),
                '4'   => __( 'Column 3', 'demo-core' ),
                '3'   => __( 'Column 4', 'demo-core' ),
            ],
            'condition' => [
                'layout_style' => array('1', '5', '6'),
            ]
        ]
    );
        $this->add_control(
            'custom_order',
            [
                'label' => esc_html__( 'Custom Order', 'demo-core' ),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );
    
        $this->add_control(
            'order',
            [
                'label' => esc_html__( 'Order', 'demo-core' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'DESC'  => esc_html__('Descending','demo-core'),
                    'ASC'   => esc_html__('Ascending','demo-core'),
                ],
                'condition' => [
                    'custom_order!' => 'yes',
                ]
            ]
        );
    
        $this->add_control(
            'orderby',
            [
                'label' => esc_html__( 'Orderby', 'demo-core' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'none'          => esc_html__('None','demo-core'),
                    'ID'            => esc_html__('ID','demo-core'),
                    'date'          => esc_html__('Date','demo-core'),
                    'name'          => esc_html__('Name','demo-core'),
                    'title'         => esc_html__('Title','demo-core'),
                    'comment_count' => esc_html__('Comment count','demo-core'),
                    'rand'          => esc_html__('Random','demo-core'),
                ],
                'condition' => [
                    'custom_order' => 'yes',
                ]
            ]
        );
        $this->add_control(
            'posts_category',
            [
                'label' => __('Select Category', 'demo-core'),
                'type' => Controls_Manager::SELECT2,
                'options' => demo_posts_get_taxonomies(),
                'multiple' => true,
            ]
        );
    
    $this->add_responsive_control(
        'fixed_image_height',
        [
            'label' => __( 'Image Height', 'demo-core' ),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'size' => '',
            ],
            'range' => [
                'px' => [
                    'min' => 100,
                    'max' => 700,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news.layout-1 .news-thum' => 'height: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .demo-latest-news.layout-5 .news-thum' => 'height: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .demo-latest-news.layout-1 .news-thum img' => 'height: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .demo-latest-news.layout-5 .news-thum img' => 'height: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .demo-latest-news .news-thum.thum-single img' => 'height: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .layout-6 .single-news .news-thum img' => 'height: {{SIZE}}{{UNIT}};',
            ],
        ]
    );
    $this->add_responsive_control(
        'fixed_image_height_list_posts',
        [
            'label' => __( 'Image Height List Posts', 'demo-core' ),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'size' => '',
            ],
            'range' => [
                'px' => [
                    'min' => 100,
                    'max' => 500,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .news-thum.thum-list img' => 'height: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'layout_style' => array('2', '3', '4'),
            ]
        ]
    );
    
    $this->add_responsive_control(
        'fixed_image_width_list_posts',
        [
            'label' => __( 'Image Width List Posts', 'demo-core' ),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'size' => '',
            ],
            'range' => [
                'px' => [
                    'min' => 50,
                    'max' => 700,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .single-news .blog-list-img' => 'width: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'layout_style' => array('2', '3', '4'),
            ]
        ]
    );
    $this->end_controls_section(); // Content Option End
    
    $this->start_controls_section(
        'post_grid_title',
        [
            'label' => __( 'Title', 'demo-core' ),
        ]
    );
    $this->add_control(
        'show_title',
        [
            'label' => esc_html__( 'Title', 'demo-core' ),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
            'separator'=>'before',
        ]
    );
    $this->add_control(
        'title_length',
        [
            'label' => __('Title Length', 'demo-core'),
            'type' => Controls_Manager::NUMBER,
            'default' => 15,
        ]
    );
    $this->add_control(
        'show_title_list',
        [
            'label' => esc_html__( 'Title List Post', 'demo-core' ),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
            'separator'=>'before',
            'condition' => [
                'layout_style' => array('2', '3', '4'),
            ]
        ]
    );
    $this->add_control(
        'title_length_list',
        [
            'label' => __('Title Length List Posts', 'demo-core'),
            'type' => Controls_Manager::NUMBER,
            'default' => 15,
            'condition' => [
                'layout_style' => array('2', '3', '4'),
            ] 
        ]
    );
    $this->end_controls_section(); // Content Option End
    
    $this->start_controls_section(
        'post_grid_meta',
        [
            'label' => __( 'Meta', 'demo-core' ),
        ]
    );
    $this->add_control(
        'show_author',
        [
            'label' => esc_html__( 'Author', 'demo-core' ),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
        ]
    );
    
    $this->add_control(
        'show_date',
        [
            'label' => esc_html__( 'Date', 'demo-core' ),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
        ]
    );
    
    $this->end_controls_section(); // Content Option End
    
    $this->start_controls_section(
        'post_grid_content',
        [
            'label' => __( 'Content', 'demo-core' ),
        ]
    );
    $this->add_control(
        'show_content_big',
        [
            'label' => esc_html__( 'Content', 'demo-core' ),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
        ]
    ); 
    $this->add_control(
        'content_length_big',
        [
            'label' => __('Content Length', 'demo-core'),
            'type' => Controls_Manager::NUMBER,
            'default' => 45,
        ]
    );
      
    $this->add_group_control(
        Group_Control_Image_Size::get_type(),
        [
            'name' => 'image_size',
            'default' => 'large',
            'separator' => 'none',
        ]
    );
    
    $this->add_control(
        'show_content_list',
        [
            'label' => esc_html__( 'Content List Posts', 'demo-core' ),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => '',
            'separator'=>'before',
            'condition' => [
                'layout_style' => array('2', '3', '4'),
            ]
        ]
    );
    $this->add_control(
        'content_length',
        [
            'label' => __('Content Length List Post', 'demo-core'),
            'type' => Controls_Manager::NUMBER,
            'default' => 15,
            'condition' => [
                'layout_style' => array('2', '3', '4'),
            ]
        ]
    );
    $this->add_control(
        'show_list_image',
        [
            'label' => esc_html__( 'List Posts Image', 'demo-core' ),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
            'condition' => [
                'layout_style' => array('2', '3', '4'),
            ]
        ]
    );
    $this->add_group_control(
        Group_Control_Image_Size::get_type(),
        [
            'name' => 'list_image_size',
            'default' => 'medium',
            'condition' => [
                'layout_style' => array('2', '3', '4'),
            ]
        ]
    );
    $this->end_controls_section(); // Content Option End
    
    $this->start_controls_section(
        'read_more_section',
        [
            'label' => __( 'Read More', 'demo-core' ),
            'condition' => [
                'layout_style' => array('1','5'),
            ]
        ]
    );
    $this->add_control(
        'show_read_more',
        [
            'label' => esc_html__( 'Read More', 'demo-core' ),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => '',
    
        ]
    );
    $this->add_control(
        'read_more_text',
        [
            'label' => __( 'Read More Text', 'demo-core' ),
            'type' => Controls_Manager::TEXT,
            'default' => __( 'Read More', 'demo-core' ),
            'placeholder' => __( 'Read More', 'demo-core' ),
            'condition' => [
                'show_read_more' => 'yes',
            ],
        ]
    );
    $this->end_controls_section(); // Content Option End
    
    // Pagination 
    $this->start_controls_section(
        'pagination_section',
        [
            'label' => __( 'Pagination', 'demo-core' ),
            'condition' => [
                'layout_style' =>  array('1', '5', '6'),
            ]
        ]
    );
    
    $this->add_control(
        'pagi_on_off',
        [
            'label' => esc_html__( 'Pagination', 'demo-core' ),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => '',
        ]
    ); 
    $this->add_responsive_control(
        'pagi_align',
            [
                'label'         => esc_html__( 'Alignment', 'demo-core' ),
                'type'          => Controls_Manager::CHOOSE,
                'options'       => [
                    'left'      => [
                        'title'=> esc_html__( 'Left', 'demo-core' ),
                        'icon' => 'eicon-text-align-left',
                        ],
                    'center'    => [
                        'title'=> esc_html__( 'Center', 'demo-core' ),
                        'icon' => 'eicon-text-align-center',
                        ],
                    'right'     => [
                        'title'=> esc_html__( 'Right', 'demo-core' ),
                        'icon' => 'eicon-text-align-right',
                        ],
                    ],
                'toggle'        => false,
                'default'       => 'center',
                'selectors'     => [
                    '{{WRAPPER}} nav.navigation.pagination' => 'text-align: {{VALUE}};',
                    ],
            ]
    );
    $this->add_control(
        'pagi_end_size',
        [
            'label' => __('End Size', 'demo-core'),
            'type' => Controls_Manager::NUMBER,
            'default' => 2,
        ]
    );  
    $this->add_control(
        'pagi_mid_size',
        [
            'label' => __('Mid Size', 'demo-core'),
            'type' => Controls_Manager::NUMBER,
            'default' => 1,
        ]
    );  
    
    $this->add_control(
        'pagi_show_all',
        [   
            'label' => esc_html__( 'Show All', 'demo-core' ),
            'type' => Controls_Manager::SWITCHER,
            'label_off' => __('No', 'demo-core'),
            'label_on' => __('Yes', 'demo-core'),
            'return_value' => 'yes',
            'default' => '',
        ]
    );
    $this->end_controls_section();
    
    
    
    
    // Style content tab section
    $this->start_controls_section(
        'post_grid_style_section',
        [
            'label' => __( 'Styles', 'demo-core' ),
            'tab' => Controls_Manager::TAB_STYLE,
        ]
    );
    
    $this->add_group_control(
        Group_Control_Background::get_type(),
        [
            'name' => 'gradient_image_overlay_color',
            'label' => __('Image Overlay', 'demo-core'),
            'types' => ['classic', 'gradient'],
            'selector' => '{{WRAPPER}} .demo-latest-news .news-thum.thum-single.overlay-layout-3>a:before, .demo-latest-news.layout-5 .single-news',
        ]
    );
    $this->end_controls_section();
    $this->start_controls_section(
        'section_title_style',
        [
            'label' => __( 'Title', 'demo-core' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]
    );
    
    $this->start_controls_tabs( 'tabs_title_style' );
    
    $this->start_controls_tab(
        'tab_title_normal',
        [
            'label' => __( 'Normal', 'demo-core' ),
        ]
    );
    
    $this->add_control(
        'title_color',
        [
            'label'     => __( 'Title Color', 'demo-core' ),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .single-news .news-cont a .news-title' => 'color: {{VALUE}};',
            ],
        ]
    );
    
    $this->end_controls_tab();      
    
    $this->start_controls_tab(
        'tab_title_hover',
        [
            'label' => __( 'Hover', 'demo-core' ),
        ]
    );
    
    $this->add_control(
        'title_hover_color',
        [
            'label'     => __( 'Title Hover Color', 'demo-core' ),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .single-news .news-cont a:hover .news-title' => 'color: {{VALUE}};',
            ],
        ]
    );
    
    $this->end_controls_tab();
    
    $this->end_controls_tabs();
    
    
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'title_typography',
            'label' => __( 'Typography', 'demo-core' ),
            'global' => [
                'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
            ],
            'selector' => '{{WRAPPER}} .single-news .news-cont a .news-title',
        ]
    );
    $this->add_responsive_control(
        'title_padding',
        [
            'label' => __( 'Padding', 'demo-core' ),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors' => [
                '{{WRAPPER}} .single-news .news-cont a .news-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );
    
    $this->add_responsive_control(
        'title_align',
        [
            'label' => __( 'Alignment', 'demo-core' ),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'left' => [
                    'title' => __( 'Left', 'demo-core' ),
                    'icon' => 'eicon-text-align-left',
                ],
                'center' => [
                    'title' => __( 'Center', 'demo-core' ),
                    'icon' => 'eicon-text-align-center',
                ],
                'right' => [
                    'title' => __( 'Right', 'demo-core' ),
                    'icon' => 'eicon-text-align-right',
                ]
            ],
            'selectors' => [
                '{{WRAPPER}} .single-news .news-cont a .news-title' => 'text-align: {{VALUE}};',
            ],
            'default' => 'left',
        ]
    );
     
    $this->end_controls_section();
    
    // List items
    $this->start_controls_section(
        'section_title_list_style',
        [
            'label' => __( 'List Posts Title', 'demo-core' ),
            'tab'   => Controls_Manager::TAB_STYLE,
            'condition' => [
                'layout_style' => array('2', '3', '4'),
            ]
        ]
    );
    $this->start_controls_tabs( 'tabs_title_list_style' );
    
    $this->end_controls_tabs();
    
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'title_list_typography',
            'label' => __( 'Typography', 'demo-core' ),
            'global' => [
                'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
            ],
            'selector' => '{{WRAPPER}} .single-news .news-cont a .news-title.news-list-title',
        ]
    );
    $this->add_responsive_control(
        'title_list_padding',
        [
            'label' => __( 'Padding', 'demo-core' ),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors' => [
                '{{WRAPPER}} .single-news .news-cont a .news-title.news-list-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );
    
    $this->end_controls_section();
    
    // Style meta tab section
    $this->start_controls_section(
        'post_grid_meta_style_section',
        [
            'label' => __( 'Meta', 'demo-core' ),
            'tab' => Controls_Manager::TAB_STYLE,
        ]
    );
    $this->add_control(
        'meta_color',
        [
            'label' => __( 'Text Color', 'demo-core' ),
            'type' => Controls_Manager::COLOR,
            'default'=>'',
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .demo-news-meta ul li a' => 'color: {{VALUE}}',
                '{{WRAPPER}} .demo-latest-news .demo-blog-date p' => 'color: {{VALUE}}',
                '{{WRAPPER}} .demo-latest-news .demo-blog-date p span' => 'color: {{VALUE}}',
            ],
        ]
    );
    $this->add_control(
        'meta_bg_color',
        [
            'label' => __( 'Date Background Color', 'demo-core' ),
            'type' => Controls_Manager::COLOR,
            'default'=>'',
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .demo-blog-date' => 'background: {{VALUE}}',
            ],
            'condition' => [
                'layout_style' => '4',
            ]
        ]
    );
    $this->add_control(
        'meta_icon_color',
        [
            'label' => __( 'Icon Color', 'demo-core' ),
            'type' => Controls_Manager::COLOR,
            'default'=>'',
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news.layout-1 .single-news .news-cont ul li a i' => 'color: {{VALUE}}',
                '{{WRAPPER}} .demo-latest-news.layout-5 .single-news .news-cont ul li a i' => 'color: {{VALUE}}',
                '{{WRAPPER}} .demo-latest-news.layout-1 .single-news .news-cont ul li i' => 'color: {{VALUE}}',
                '{{WRAPPER}} .demo-latest-news.layout-5 .single-news .news-cont ul li i' => 'color: {{VALUE}}',
                '{{WRAPPER}} .demo-latest-news .demo-news-meta ul li a i' => 'color: {{VALUE}}',
                '{{WRAPPER}} .demo-latest-news .single-news .news-cont ul li a i' => 'color: {{VALUE}}',
                '{{WRAPPER}} .demo-latest-news .news-cont > ul > li > i' => 'color: {{VALUE}}',
                '{{WRAPPER}} .demo-latest-news .demo-news-meta ul li a span' => 'color: {{VALUE}}',
            ],
        ]
    );
    
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'meta_typography',
            'label' => __( 'Date Typography', 'demo-core' ),
            'global' => [
                'default' => Global_Typography::TYPOGRAPHY_TEXT,
            ],
            'selector' => '{{WRAPPER}} .demo-latest-news.layout-1 .single-news .news-cont ul li a, .demo-latest-news.layout-5 .single-news .news-cont ul li a, .demo-latest-news .demo-news-meta ul li a',
        ]
    );
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'meta_typography_big',
            'label' => __( 'Date Typography Big', 'demo-core' ),
            'global' => [
                'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
            ],
            'selector' => '{{WRAPPER}} .demo-latest-news .demo-blog-date p span',
        ]
    );
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'meta_typography_month',
            'label' => __( 'Month Typography', 'demo-core' ),
            'global' => [
                'default' => Global_Typography::TYPOGRAPHY_TEXT,
            ],
            'selector' => '{{WRAPPER}} .demo-latest-news .demo-blog-date p',
            'condition' => [
                'layout_style' => '4',
            ]
        ]
    );
    $this->add_responsive_control(
        'meta_padding',
        [
            'label' => __( 'Padding', 'demo-core' ),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .demo-news-meta' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                '{{WRAPPER}} .demo-latest-news .demo-blog-date' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );
    
    $this->end_controls_section();
    // Style meta tab section
    $this->start_controls_section(
        'post_lists_meta_style_section',
        [
            'label' => __( 'Meta List Posts', 'demo-core' ),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => [
                'layout_style' => array('2', '3', '4'),
            ]
        ]
    );
    $this->add_control(
        'List_meta_color',
        [
            'label' => __( 'Text Color', 'demo-core' ),
            'type' => Controls_Manager::COLOR,
            'default'=>'',
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .single-news .news-cont ul li a' => 'color: {{VALUE}}',
                '{{WRAPPER}} .demo-latest-news.layout-5 .single-news .news-cont ul li a' => 'color: {{VALUE}}',
            ],
        ]
    );
    $this->add_control(
        'list_meta_icon_color',
        [
            'label' => __( 'Icon Color', 'demo-core' ),
            'type' => Controls_Manager::COLOR,
            'default'=>'',
            'selectors' => [
                '{{WRAPPER}} .single-news .news-cont ul li a i' => 'color: {{VALUE}}',
                '{{WRAPPER}} .single-news .news-cont ul li a span' => 'color: {{VALUE}}',
                '{{WRAPPER}} .demo-latest-news.layout-1 .single-news .news-cont ul li i' => 'color: {{VALUE}}',
                '{{WRAPPER}} .demo-latest-news.layout-5 .single-news .news-cont ul li i' => 'color: {{VALUE}}',
            ],
        ]
    );
    
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'list_meta_typography',
            'label' => __( 'Typography', 'demo-core' ),
            'global' => [
                'default' => Global_Typography::TYPOGRAPHY_TEXT,
            ],
            'selector' => '{{WRAPPER}} .single-news .news-cont ul li a',
        ]
    );
    $this->add_responsive_control(
        'list_meta_padding',
        [
            'label' => __( 'Padding', 'demo-core' ),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors' => [
                '{{WRAPPER}} .single-news .news-cont ul li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );
    
    $this->end_controls_section();
    
    $this->start_controls_section(
        'post_grid_content_style_section',
        [
            'label' => __( 'Content', 'demo-core' ),
            'tab' => Controls_Manager::TAB_STYLE,
        ]
    );
    
    $this->add_control(
        'contetn_color',
        [
            'label' => __( 'Text Color', 'demo-core' ),
            'type' => Controls_Manager::COLOR,
            'default'=>'',
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .content' => 'color: {{VALUE}}',
                '{{WRAPPER}} .demo-latest-news .single-news' => 'color: {{VALUE}}',
            ],
        ]
    );
    
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'content_typography',
            'label' => __( 'Typography', 'demo-core' ),
            'global' => [
                'default' => Global_Typography::TYPOGRAPHY_TEXT,
            ],
            'selector' => '{{WRAPPER}} .demo-latest-news .content, .demo-latest-news.layout-5 .news-cont',
        ]
    );
    $this->add_responsive_control(
        'content_padding',
        [
            'label' => __( 'Padding', 'demo-core' ),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                '{{WRAPPER}} .demo-latest-news.layout-5 .news-cont' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );
    
    $this->end_controls_section();
    
    
    
    $this->start_controls_section(
        'post_list_content_style_section',
        [
            'label' => __( 'Content List Posts', 'demo-core' ),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => [
                'layout_style' => array('2', '3', '4'),
            ]
        ]
    );
    
    $this->add_control(
        'list_contetn_color',
        [
            'label' => __( 'Text Color', 'demo-core' ),
            'type' => Controls_Manager::COLOR,
            'default'=>'',
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .blog-list-content .content' => 'color: {{VALUE}}',
                '{{WRAPPER}} .demo-latest-news.layout-5 .news-cont' => 'color: {{VALUE}}',
            ],
        ]
    );
    
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'list_content_typography',
            'label' => __( 'Typography', 'demo-core' ),
            'global' => [
                'default' => Global_Typography::TYPOGRAPHY_TEXT,
            ],
            'selector' => '{{WRAPPER}} .demo-latest-news .blog-list-content .content, .demo-latest-news.layout-5 .news-cont',
        ]
    );
    $this->add_responsive_control(
        'list_content_padding',
        [
            'label' => __( 'Padding', 'demo-core' ),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .blog-list-content .content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                '{{WRAPPER}} .demo-latest-news.layout-5 .news-cont' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );
    
    $this->end_controls_section();
    
    $this->start_controls_section(
        'section_read_more_style',
        [
            'label' => __( 'Read More', 'demo-core' ),
            'tab'   => Controls_Manager::TAB_STYLE,
            'condition' => [
                'layout_style' => array('1', '5', '6'),
            ]
        ]
    );
    
    $this->start_controls_tabs( 'tabs_read_more_style' );
    
    $this->start_controls_tab(
        'tab_read_more_normal',
        [
            'label' => __( 'Normal', 'demo-core' ),
        ]
    );
    
    $this->add_control(
        'read_more_color',
        [
            'label'     => __( 'Color', 'demo-core' ),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .demo-blog-readmore a' => 'color: {{VALUE}};',
            ],
        ]
    );
    $this->add_control(
        'read_more_bg_color',
        [
            'label'     => __( 'Background Color', 'demo-core' ),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .demo-blog-readmore a' => 'background: {{VALUE}};',
            ],
        ]
    );
    $this->add_group_control(
        Group_Control_Border::get_type(),
        [
            'name'     => 'read_more_btn_border',
            'label'    => __('Border', 'demo-core'),
            'selector' => '{{WRAPPER}} .demo-latest-news .demo-blog-readmore a',
        ]
    );
    $this->end_controls_tab();      
    
    $this->start_controls_tab(
        'tab_read_more_hover',
        [
            'label' => __( 'Hover', 'demo-core' ),
        ]
    );
    
    $this->add_control(
        'read_more_hover_color',
        [
            'label'     => __( 'Hover Color', 'demo-core' ),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .demo-blog-readmore:hover a' => 'color: {{VALUE}};',
            ],
        ]
    );
    $this->add_control(
        'read_more_hover_bg_color',
        [
            'label'     => __( 'Background Hover Color', 'demo-core' ),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .demo-blog-readmore:hover a' => 'background: {{VALUE}};',
            ],
        ]
    );
    $this->add_group_control(
        Group_Control_Border::get_type(),
        [
            'name'     => 'read_more_btn_hover_border',
            'label'    => __('Border', 'demo-core'),
            'selector' => '{{WRAPPER}} .demo-latest-news .demo-blog-readmore:hover a',
        ]
    );
    $this->end_controls_tab();
    
    $this->end_controls_tabs();
    
    
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'read_more_typography',
            'label' => __( 'Typography', 'demo-core' ),
            'global' => [
                'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
            ],
            'selector' => '{{WRAPPER}} .demo-latest-news .demo-blog-readmore a',
        ]
    );
    
    $this->add_responsive_control(
        'btn_border_radius',
        [
            'label' => esc_html__( 'Border Radius', 'demo-core' ),
            'type' => Controls_Manager::DIMENSIONS,
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .demo-blog-readmore a' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
            ],
        ]
    );
    $this->add_responsive_control(
        'read_more_padding',
        [
            'label' => __( 'Padding', 'demo-core' ),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .demo-blog-readmore a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );
    
    $this->add_responsive_control(
        'read_more_margin',
        [
            'label' => __( 'Margin', 'demo-core' ),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors' => [
                '{{WRAPPER}} .demo-latest-news .demo-blog-readmore' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );
    
     
    $this->end_controls_section();
    } // End options
    
    protected function render( $instance = [] ) {
    
        $settings   = $this->get_settings_for_display();
    
        global $post;
        $prefix = '_demo_';
    
        $custom_order_ck    = $this->get_settings_for_display('custom_order');
        $orderby            = $this->get_settings_for_display('orderby');
        $postorder          = $this->get_settings_for_display('postorder');
    
        $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
        // Single Big
        $single_args = array(
            'post_type' => 'post',
            'posts_per_page' => $settings['big_post_limit'],
            'post_status'    => 'publish',
            'paged' => $paged,
            'ignore_sticky_posts'   => 1,
            'order'                 => $postorder
    
        );
    
        // Skip single big
        $lists_args = array(
            'post_type' => 'post',
            'posts_per_page' => $settings['list_post_limit'],
            'post_status'    => 'publish',
            'paged' => $paged,
            'ignore_sticky_posts'   => 1,
            'offset' => 1,
            'order'  => $postorder
        ); 
    
        // Custom Order
        if( $custom_order_ck == 'yes' ){
            $single_args['orderby']    = $orderby;
        }
        if( $custom_order_ck == 'yes' ){
            $lists_args['orderby']    = $orderby;
        }
     
        if( !empty($settings['posts_category']) ){
            $get_categories = $settings['posts_category'];
        }else{
           $get_categories = $settings['posts_category'];
        }
    
    
        $posts_cats = str_replace(' ', '', $get_categories);
    
        if (  !empty( $get_categories ) ) {
            if( is_array($posts_cats) && count($posts_cats) > 0 ){
                $field_name = is_numeric( $posts_cats[0] ) ? 'term_id' : 'slug';
                $single_args['tax_query'] = array(
                    array(
                        'taxonomy' => 'category',
                        'terms' => $posts_cats,
                        'field' => $field_name,
                        'include_children' => false
                    )
            );
         }
    }
    
        if (  !empty( $get_categories ) ) {
            if( is_array($posts_cats) && count($posts_cats) > 0 ){
                $field_name = is_numeric( $posts_cats[0] ) ? 'term_id' : 'slug';
                $lists_args['tax_query'] = array(
                    array(
                        'taxonomy' => 'category',
                        'terms' => $posts_cats,
                        'field' => $field_name,
                        'include_children' => false
                    )
            );
         }
    }
    
        ?>
        <?php if ($settings['layout_style'] == '1' || $settings['layout_style'] == '5' || $settings['layout_style'] == '6') : ?>
    
            <div class="row tpc_g_30 demo-latest-news layout-<?php echo esc_attr($settings['layout_style']);?>">
    
                <?php 
                $query = new \WP_Query($single_args);
                if($query->have_posts()): 
                    while($query->have_posts()): 
                        $query->the_post(); 
                        $video_link = get_post_meta(get_the_id(), $prefix . 'video_format', true);?>
    
                           <?php 
                            if ( $settings['column_layout'] == '5' ) : 
                                $column_layout_left = '5';
                            elseif( $settings['column_layout'] == '6' ) :
                                 $column_layout_left = '6';
                            elseif( $settings['column_layout'] == '7' ) :
                                 $column_layout_left = '7';
                            endif;
    
    
                            // $layout_style = $settings['layout_style'];
                            $clm_layout_2 = $settings['column_layout_2'];
                         ?>
    
                    
              
                        <div class="<?php if( $settings['layout_style'] == '6') : echo 'demo-no-gutters'; endif; ?> demo-col-12 demo-col-sm-6 demo-col-md-6 demo-col-lg-<?php echo esc_attr($clm_layout_2); ?> <?php if( $settings['layout_style'] == '1' || $settings['layout_style'] == '5' || $settings['layout_style'] == '6') : echo $clm_layout_2; else : echo $column_layout_left; endif; ?> ">
                            <div class="single-news">
                                <?php if (has_post_thumbnail()): ?>
                                    <div class="news-thum">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail( $settings['image_size_size'] );?>
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <?php echo wp_oembed_get($video_link);?>
                                <?php endif; ?>
    
                                    <div class="news-cont">
                                        <?php   
                                        $archive_year  = get_the_time('Y'); 
                                        $archive_month = get_the_time('m'); 
                                        $archive_day   = get_the_time('d'); 
                                        ?>
                                        <ul>
                                            <?php if( !empty($settings['show_date']) ): ?>
                                                <li><a href="<?php echo esc_url( get_day_link( $archive_year, $archive_month, $archive_day) ); ?>"><i class="flaticon-calendar-1"></i><?php the_time(esc_html__('d F Y','demo-core'));?> </a></li>
                                            <?php endif; ?>
                                            <?php if( !empty($settings['show_author']) ): ?>
                                                <li><i class="flaticon-user-4"></i><a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"> <?php echo esc_html( get_the_author() ); ?></a></li>
                                            <?php endif; ?>
                                        </ul>
                                        <?php if( !empty($settings['show_title']) ): ?>
                                            <a href="<?php the_permalink();?>"><h3 class="news-title"><?php echo wp_trim_words( get_the_title(), $settings['title_length'], ''); ?></h3></a>
                                        <?php endif; ?>
                                        <?php if( !empty($settings['show_content_big']) ): ?>
                                            <p><?php echo wp_trim_words(get_the_excerpt(), $settings['content_length_big'], ''); ?></p>
                                        <?php endif; ?>
                                        <?php if( $settings['show_read_more'] ): ?>
                                        <div class="demo-blog-readmore">
                                        <a href="<?php the_permalink(); ?>"><?php echo $settings['read_more_text']; ?></a>
                                        </div>
                                        <?php endif; ?>
    
                                    </div>
                            </div> <!-- single news -->
                        </div>
          
    
                        <?php endwhile; 
                        wp_reset_postdata(); ?>
    
                        <?php if ($settings['pagi_on_off']) : ?>
    
                        <nav class="navigation pagination" role="navigation" aria-label="Posts">
                            <div class="nav-links">
                                <?php 
                                    echo paginate_links( array(
                                        'base'         => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
                                        'total'        => $query->max_num_pages,
                                        'current'      => max( 1, get_query_var( 'paged' ) ),
                                        'format'       => '?paged=%#%',
                                        'show_all'     => $settings['pagi_show_all'],
                                        'type'         => 'plain',
                                        'end_size'     => $settings['pagi_end_size'],
                                        'mid_size'     => $settings['pagi_mid_size'],
                                        'prev_next'    => true,
                                        'prev_text' => '<i class="flaticon-back" aria-hidden="true"></i>',
                                        'next_text' => '<i class="flaticon-next" aria-hidden="true"></i>',
                                        'add_args'     => false,
                                        'add_fragment' => '',
                                    ) );
                                ?>
                            </div> <!-- row -->  
                        </nav>
                    <?php endif; //end pagination ?>
                 <?php endif; ?>
            </div>
    
        <?php elseif( $settings['layout_style'] == '2' || $settings['layout_style'] == '3'  || $settings['layout_style'] == '4' ) : ?>
            <div class="row tpc_g_30 demo-latest-news">
                <?php 
                    if ( $settings['column_layout'] == '5' ) : 
                        $column_layout_left = '5';
                    elseif( $settings['column_layout'] == '6' ) :
                            $column_layout_left = '6';
                    elseif( $settings['column_layout'] == '7' ) :
                            $column_layout_left = '7';
                    endif;
                    ?>
                <div class="demo-col-lg-<?php echo $column_layout_left; ?> ">
                    <?php 
                    $query = new \WP_Query($single_args);
                    if($query->have_posts()): 
                        while($query->have_posts()): 
                            $query->the_post(); 
                            $video_link = get_post_meta(get_the_id(), $prefix . 'video_format', true);?>

                            <div class="single-news news-big">
                                <?php if (has_post_thumbnail()): ?>
                                    <div class="news-thum thum-single <?php if ($settings['layout_style'] == '3') : echo "overlay-layout-3"; endif; ?>">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail( $settings['image_size_size'] );?>
                                        </a>
                                        <?php if ( $settings['layout_style'] == '2' || $settings['layout_style'] == '3') : ?>
                                            <div class="demo-news-meta">
                                                <?php   
                                                $archive_year  = get_the_time('Y'); 
                                                $archive_month = get_the_time('m'); 
                                                $archive_day   = get_the_time('d'); 
                                                ?>
                                            
                                                    <ul>
                                                        <?php if( !empty($settings['show_date']) ): ?>
                                                            <li><a href="<?php echo esc_url( get_day_link( $archive_year, $archive_month, $archive_day) ); ?>"><i class="flaticon-calendar-1"></i><?php the_time(esc_html__('d F Y','demo-core'));?> </a></li>
                                                        <?php endif; ?>

                                                        <?php if( !empty($settings['show_author']) ): ?>
                                                            <li><a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"> <span><i class="flaticon-user-4"></i></span> <?php echo esc_html( get_the_author() ); ?></a></li>
                                                        <?php endif; ?>
                                                    </ul>
                            
                                            </div>
                                        <?php endif; ?>

                                        <?php if ( $settings['layout_style'] == '4' ) : ?>
                                            <div class="demo-blog-date">
                                                <?php   
                                                $archive_month_M = get_the_time('M'); 
                                                $archive_day_d   = get_the_time('d'); 
                                                ?>
                                                <p>
                                                    <span><?php echo esc_attr( $archive_day_d ); ?></span>
                                                    <?php echo esc_attr( $archive_month_M ); ?>
                                                </p>
                                            </div>
                                        <?php endif; ?>
                                    
                                    </div>
                                    <?php else: ?>
                                        <?php echo wp_oembed_get($video_link);?>
                                    <?php endif; ?>

                                    <div class="news-cont">

                                        <?php if( !empty($settings['show_title']) ): ?>
                                            <a href="<?php the_permalink();?>"><h3 class="news-title"><?php echo wp_trim_words( get_the_title(), $settings['title_length'], ''); ?></h3></a>
                                        <?php endif; ?>
                                        <?php if( !empty($settings['show_content_big']) ): ?>
                                            <p class="content"><?php echo wp_trim_words(get_the_excerpt(), $settings['content_length_big'], ''); ?></p>
                                        <?php endif; ?>

                                    </div>
                            </div> <!-- single news -->

                            <?php endwhile; wp_reset_postdata(); endif; ?>

                </div>
                        <?php 
                            if ( $settings['column_layout'] == '5' ) : 
                                $column_layout_right = '7';
                            elseif( $settings['column_layout'] == '6' ) :
                                    $column_layout_right = '6';
                            elseif( $settings['column_layout'] == '7' ) :
                                    $column_layout_right = '5';
                            endif;
                            ?>
                        <div class="demo-col-lg-<?php echo $column_layout_right; ?>">
                            <?php 
                            $query = new \WP_Query($lists_args);
                            if($query->have_posts()): 
                                while($query->have_posts()): 
                                    $query->the_post(); 
                                    $video_link = get_post_meta(get_the_id(), $prefix . 'video_format', true); ?>

                                    <div class="single-news news-list">
                                        <?php if( !empty($settings['show_list_image'] ) ) : ?>
                                            <div class="blog-list-img">
                                                <?php if ( has_post_thumbnail() ): ?>
                                                    <div class="news-thum thum-list <?php if ($settings['layout_style'] == '3') : echo "overlay-layout-3"; endif; ?>">
                                                        <a href="<?php the_permalink(); ?>">
                                                            <?php the_post_thumbnail();?>
                                                        </a>
                                                    </div>
                                                    <?php else: ?>
                                                        <?php echo wp_oembed_get($video_link);?>
                                                    <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                            <div class="blog-list-content">
                                                <div class="news-cont">
                                                
                                                    <?php   
                                                    $archive_year  = get_the_time('Y'); 
                                                    $archive_month = get_the_time('m'); 
                                                    $archive_day   = get_the_time('d'); 
                                                    ?>
                                                    <ul>
                                                        <?php if( !empty($settings['show_date']) ): ?>
                                                            <li><a href="<?php echo esc_url( get_day_link( $archive_year, $archive_month, $archive_day) ); ?>"><i class="flaticon-calendar-1"></i><?php the_time(esc_html__('d F Y','demo-core'));?> </a></li>
                                                        <?php endif; ?>

                                                        <?php if( !empty($settings['show_author']) ): ?>
                                                            <li><a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"> <span><i class="flaticon-user-4"></i></span> <?php echo esc_html( get_the_author() ); ?></a></li>
                                                        <?php endif; ?>
                                                    </ul>
                            
                                                    <?php if( !empty($settings['show_title_list']) ): ?>
                                                        <a href="<?php the_permalink();?>"><h3 class="news-title news-list-title"><?php echo wp_trim_words( get_the_title(), $settings['title_length_list'], ''); ?></h3></a>
                                                    <?php endif; ?>
                                                    <?php if( !empty($settings['show_content_list']) ): ?>
                                                        <p class="content"><?php echo wp_trim_words(get_the_excerpt(), $settings['content_length'], ''); ?></p>
                                                    <?php endif; ?>
                                        
                                                </div>
                                            </div>
                                    </div> 
                                    <?php endwhile; wp_reset_postdata(); endif; ?>
                        </div>
                            
        </div> <!-- row -->
        <?php endif; ?>

            <?php

        }

    }
    
    