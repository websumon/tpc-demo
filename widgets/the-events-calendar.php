<?php

namespace DemoCore\Events\Widgets;

use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Widget_Base;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Tribe__Date_Utils;

if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.

class Demo_Elementor_Widget_Events extends Widget_Base {
    public function get_name() {
        return 'demo-events';
    }
    
    public function get_title() {
        return __( 'The Events Calendar', 'demo-core' );
    }
    public function get_keywords() {
        return [ 'The Events Calendar', 'events', 'event'];
    }
    public function get_icon() {
        return 'demo-icon eicon-archive-posts';
    }

    public function get_categories() {
        return [ 'demo-core' ];
    }

    public function get_script_depends() {
        return [''];
    }

    protected function register_controls() {

        $this->start_controls_section(
            'section_events',
            [
                'label' => __( 'Events', 'demo-core' ),
            ]
        );

        $this->add_control(
            'layout',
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
            'event_type',
            array(
                'label'     => __( 'Type of Events', 'ectbe' ),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'all',
                'options'   => array(
                    'future' => __( 'Upcoming Events', 'ectbe' ),
                    'past'   => __( 'Past Events', 'ectbe' ),
                    'all'    => __( 'All (Upcoming + Past)', 'ectbe' ),
                ),
            )
        );
        $this->add_control(
            'posts_per_page',
            [
                'label' => __('Number of Event', 'demo-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 3,
                'min' => 1,
                'max' => 50,
                'step' => 1,
            ]
        );

        $this->add_control(
            'column_layout',
            [
                'label' => __('Items Column', 'demo-core'),
                'type' => Controls_Manager::SELECT,
                'default' => '4',
                'options' => [
                    '2' => __('6 Column', 'demo-core'),
                    '3' => __('4 Column', 'demo-core'),
                    '4' => __('3 Column', 'demo-core'),
                    '6' => __('2 Column', 'demo-core'),
                    '12' => __('1 Column', 'demo-core'),
                ],
                'condition'=>[
                    'layout'=> '2',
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
                'default' => 'none',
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
            'tribe_events_by_category',
            [
                'label' => __('Select Category', 'demo-core'),
                'type' => Controls_Manager::SELECT2,
                'options' => demo_tribe_events_get_taxonomies(),
                'multiple' => true,
            ]
        );
        $this->add_control(
            'events_heading',
            [
                'label'   => __( 'Events Heading', 'demo-core' ),
                'type'    => Controls_Manager::TEXT,
                'default' => 'Upcoming events',
                'placeholder' => __('Upcoming events','demo-core'),
            ]
        );
        $this->add_control(
            'date_format',
            [
                'label'   => __( 'Date Format', 'demo-core' ),
                'type'    => Controls_Manager::TEXT,
                'default' => 'd. F',
                'placeholder' => __('d. F','demo-core'),
            ]
        );
        $this->add_control(
            'date_separator',
            [
                'label'   => __( 'Date Separator', 'demo-core' ),
                'type'    => Controls_Manager::TEXT,
                'default' => 'To',
                'placeholder' => __('To','demo-core'),
            ]
        );
        $this->add_control(
            'time_format',
            [
                'label'   => __( 'Time Format', 'demo-core' ),
                'type'    => Controls_Manager::TEXT,
                'default' => 'g:i A',
                'placeholder' => __('g:i A','demo-core'),
            ]
        );
        $this->add_control(
            'time_separator',
            [
                'label'   => __( 'Time Separator', 'demo-core' ),
                'type'    => Controls_Manager::TEXT,
                'default' => 'To',
                'placeholder' => __('To','demo-core'),
            ]
        );
        $this->end_controls_section();
        
        $this->start_controls_section(
            'section_thumb',
            [
                'label' => __( 'Image', 'demo-core' ),
                'condition' => [
                    'layout' =>  '2',
                ]
            ]
        );
        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'image',
                'default' => 'large',
                'separator' => 'none',
            ]
        );
        $this->add_responsive_control(
            'image_height',
            [
                'label' => __( 'Image Height', 'demo-core' ),
                'description' => __('Keep blank value for the default', 'demo-core'),
                'type' => Controls_Manager::SLIDER,
                'separator' => 'before',
                'size_units' => [ 'px'],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 300,
                        'step' => 1,
                    ]
                ],
                'selectors' => [
                    '{{WRAPPER}} .demo-single-event-addon .event-thum img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();  
               
        $this->start_controls_section(
            'section_title',
            [
                'label' => __( 'Title', 'demo-core' ),
            ]
        );
        $this->add_control(
            'title_word',
            [
                'label' => __('Number of Title Word', 'demo-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 40,
                'min' => 1,
                'max' => 250,
                'step' => 1,
            ]
        );
        $this->end_controls_section();  
              
        $this->start_controls_section(
            'section_meta',
            [
                'label' => __( 'Meta', 'demo-core' ),
            ]
        );
        $this->add_control(
            'show_event_date',
            [
                'label' => __( 'Event Start Date', 'demo-core' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'demo-core' ),
                'label_off' => __( 'Hide', 'demo-core' ),
                'default' => 'yes',
            ]
        );
        $this->add_control(
            'show_event_end_date',
            [
                'label' => __( 'Event End Date', 'demo-core' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'demo-core' ),
                'label_off' => __( 'Hide', 'demo-core' ),
                'default' => '',
            ]
        );
        $this->add_control(
            'show_event_time',
            [
                'label' => __( 'Event Start Time', 'demo-core' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'demo-core' ),
                'label_off' => __( 'Hide', 'demo-core' ),
                'default' => 'yes',
            ]
        );
        $this->add_control(
            'show_event_end_time',
            [
                'label' => __( 'Event End Time', 'demo-core' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'demo-core' ),
                'label_off' => __( 'Hide', 'demo-core' ),
                'default' => 'yes',
            ]
        );
        $this->add_control(
            'show_event_vanue',
            [
                'label' => __( 'Event Venue', 'demo-core' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'demo-core' ),
                'label_off' => __( 'Hide', 'demo-core' ),
                'default' => 'yes',
            ]
        );
        $this->end_controls_section();

        // Pagination 
        $this->start_controls_section(
        'pagination_section',
            [
                'label' => __( 'Pagination', 'demo-core' ),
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

        // Style Scetion start
        $this->start_controls_section(
            'section_event_style',
            [
                'label' => __( 'Events', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'headign_color',
            [
                'label'     => __( 'Heading', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-event .event-title h3' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'eading_typography',
                'selector' => '{{WRAPPER}} .demo-event .event-title h3',
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
                ],
            ]
        );
        $this->add_responsive_control(
            'heading_padding',
            [
                'label' => __( 'Heading Padding', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .demo-event .event-title h3' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'background_color',
            [
                'label'     => __( 'Background', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-event' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .demo-single-event-addon .event-content-wrap' => 'background-color: {{VALUE}};',
                ],
                'separator' => 'before',
            ]
        );
        $this->add_responsive_control(
            'body_padding',
            [
                'label' => __( 'Padding', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .demo-event' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-single-event-addon .event-content-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );
        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'body_box_shadow',
                'selector' => '{{WRAPPER}} .demo-event',
            ]
        );

        $this->add_control(
            'divider_options',
            [
                'label' => esc_html__( 'Event Divider', 'demo-core' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition'=>[
                    'layout'=> '1',
                ]
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'event_border',
                'selector' => '{{WRAPPER}} .demo-event ul li .demo-single-event',
                'condition'=>[
                    'layout'=> '1',
                ]
            ]
        );

        $this->add_responsive_control(
            'event_divider_padding',
            [
                'label' => __( 'Divider Padding', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .demo-event ul li .demo-single-event' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition'=>[
                    'layout'=> '1',
                ]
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
                    '{{WRAPPER}} .demo-event ul li .demo-single-event a h4' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .demo-single-event-addon a h4' => 'color: {{VALUE}};',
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
                    '{{WRAPPER}} .demo-event ul li .demo-single-event a:hover h4' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .demo-single-event-addon a:hover h4' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .demo-event ul li .demo-single-event a h4, .demo-single-event-addon a h4',
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
                ],
            ]
        );
        $this->add_responsive_control(
            'title_padding',
            [
                'label' => __( 'Title Padding', 'demo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .demo-event ul li .demo-single-event a h4' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .demo-single-event-addon a h4' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_meta',
            [
                'label' => __( 'Meta', 'demo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'meta_color',
            [
                'label'     => __( 'Color', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-event ul li .demo-single-event span' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .demo-single-event-addon .event-meta-wrap>span' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'meta_typography',
                'selector' => '{{WRAPPER}} .demo-event ul li .demo-single-event span, .demo-single-event-addon .event-meta-wrap>span',
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_TEXT,
                ],
            ]
        );
        $this->add_control(
            'meta_icon_color',
            [
                'label'     => __( 'Icon Color', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-event ul li .demo-single-event span i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .demo-single-event-addon .event-meta-wrap>span i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .demo-event ul li .demo-single-event span i svg' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} .demo-single-event-addon .event-meta-wrap>span i svg' => 'fill: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'price_color',
            [
                'label'     => __( 'Price Color', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-single-event-addon .demo-event-price-1 span' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'price_bg_color',
            [
                'label'     => __( 'Price Background', 'demo-core' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .demo-single-event-addon .demo-event-price-1 span' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();

    } // End options

    protected function render( $instance = [] ) {
        
            $settings = $this->get_settings();

            $custom_order_ck    = $this->get_settings_for_display('custom_order');
            $orderby            = $this->get_settings_for_display('orderby');
            $order          = $this->get_settings_for_display('order');

            $events_heading = $settings['events_heading'];
            $number_of_post = $settings['posts_per_page'];
            $title_word = $settings['title_word'];
            $show_event_date = $settings['show_event_date'];
            $show_event_end_date = $settings['show_event_end_date'];
            $show_event_time = $settings['show_event_time'];
            $show_event_end_time = $settings['show_event_end_time'];
            $show_event_vanue = $settings['show_event_vanue'];

            $date_format = $settings['date_format'];
            $time_format = $settings['time_format'];
            $date_separator = $settings['date_separator'];
            $time_separator = $settings['time_separator'];

            $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;


            $meta_date_compare = '>=';
            if ( $settings['event_type'] == 'past' ) {
                $meta_date_compare = '<';
            } elseif ( $settings['event_type'] == 'all' ) {
                $meta_date_compare = '';
            }
                $attribute['key']       = '_EventStartDate';
                $attribute['meta_date'] = '';
                $meta_date_date         = '';
            if ( $meta_date_compare != '' ) {
                $meta_date_date         = current_time( 'Y-m-d H:i:s' );
                $attribute['key']       = '_EventStartDate';
                $attribute['meta_date'] = array(
                    array(
                        'key'     => '_EventEndDate',
                        'value'   => $meta_date_date,
                        'compare' => $meta_date_compare,
                        'type'    => 'DATETIME',
                    ),
                );
            }

        // Query
        $args = array(
            // 'post_type'             => 'tribe_events',
            // 'post_status'           => 'publish',
            // 'paged'                 => $paged,
            // 'ignore_sticky_posts'   => 1,
            // 'posts_per_page'        => $number_of_post,
            // 'order'                 => $order


            'post_type'      => 'tribe_events',
            'paged'                 => $paged,
            'post_status'    => 'publish',
            'posts_per_page' => $number_of_post,
            'meta_key'       => '_EventStartDate',
            'orderby'        => 'event_date',
            'order'          => $order,
            'meta_query'     => $attribute['meta_date'],
        );

        // Custom Order
        if( $custom_order_ck == 'yes'){
            $args['orderby']    = $orderby;
        }
        if( !empty($settings['tribe_events_by_category']) ){
            $get_categories = $settings['tribe_events_by_category'];
        }else{
           $get_categories = $settings['tribe_events_by_category'];
        }

            $tribe_events_cats = str_replace(' ', '', $get_categories);

            if (  !empty( $get_categories ) ) {
                if( is_array($tribe_events_cats) && count($tribe_events_cats) > 0 ){
                    $field_name = is_numeric( $tribe_events_cats[0] ) ? 'term_id' : 'slug';
                    $args['tax_query'] = array(
                        array(
                            'taxonomy' => 'tribe_events_cat',
                            'terms' => $tribe_events_cats,
                            'field' => $field_name,
                            'include_children' => false
                        )
                );
             }
        }

        ?>

    <?php if ($settings['layout'] == '1'): ?>

        <div id="demo-event" class="demo-event layout-<?php echo esc_attr($settings['layout']);?>">
            <?php if(!empty($events_heading)) : ?>
            <div class="event-title">
                <h3><?php echo $events_heading; ?></h3>
            </div> <!-- event heading -->
            <?php endif; ?>
            <ul>
        <?php

        $query = new \WP_Query($args);

        if($query->have_posts() and class_exists( 'Tribe__Events__Main' ) ):
            while($query->have_posts()):
                $query->the_post(); ?>
                 <?php 

                    $event_id = get_the_ID();
                    $start_date = tribe_get_start_time ( $event_id, $date_format);
                    $end_date = tribe_get_end_time ( $event_id, $date_format);

                    $start_time = tribe_get_start_date( null, false, $time_format );
                    $end_time = tribe_get_end_date( null, false, $time_format );

                    $event_vanue = tribe_get_venue();



                    $event_id = get_the_ID();
                    $event = get_post( $event_id );

                    /**
                     * If a yearless date format should be preferred.
                     *
                     * By default, this will be true if the event starts and ends in the current year.
                     *
                     * @since 0.2.5-alpha
                     *
                     * @param bool    $use_yearless_format
                     * @param WP_Post $event
                     */
                    $use_yearless_format = apply_filters( 'tribe_events_event_block_datetime_use_yearless_format',
                        (
                            tribe_get_start_date( $event_id, false, 'Y' ) === date_i18n( 'Y' )
                            && tribe_get_end_date( $event_id, false, 'Y' ) === date_i18n( 'Y' )
                        ),
                        $event
                    );

                    $time_format    = get_option( 'time_format', Tribe__Date_Utils::TIMEFORMAT );
                    $date_format    = tribe_get_date_format( $use_yearless_format );
                    $timezone       = get_post_meta( $event_id, '_EventTimezone', true );


                    $time_range_separator = tribe_get_option( 'timeRangeSeparator', ' - ' );


                    $formatted_start_date = tribe_get_start_date( $event_id, false, $date_format );
                    $formatted_start_time = tribe_get_start_time( $event_id, $time_format );
                    $formatted_end_date   = tribe_get_end_date( $event_id, false, $date_format );
                    $formatted_end_time   = tribe_get_end_time( $event_id, $time_format );
                    $separator_date       = get_post_meta( $event_id, '_EventDateTimeSeparator', true );
                    $separator_time       = get_post_meta( $event_id, '_EventTimeRangeSeparator', true );

                    if ( empty( $separator_time ) ) {
                        $separator_time = tribe_get_option( 'timeRangeSeparator', ' - ' );
                    }
                    if ( empty( $separator_date ) ) {
                        $separator_date = tribe_get_option( 'dateTimeSeparator', ' - ' );
                    }

                    $is_all_day        = tribe_event_is_all_day( $event_id );
                    $is_same_day       = $formatted_start_date == $formatted_end_date;
                    $is_same_start_end = $formatted_start_date == $formatted_end_date && $formatted_start_time == $formatted_end_time;


                ?>
                <li>
                    <div class="demo-single-event">

                        <?php if($show_event_date || $show_event_end_date) : ?>
                            <?php if($formatted_start_date || $show_event_end_date) : ?>
                                <span><i class="far fa-calendar-alt"></i> 

                                <?php if ($show_event_date): ?>
                                    <?php echo esc_html($formatted_start_date); ?> 
                                <?php endif; ?>

                                <?php if ($show_event_date && $show_event_end_date): ?>
                                    <?php echo esc_attr( $separator_date ); ?> 
                                <?php endif; ?>

                                <?php if ($show_event_end_date): ?>
                                    <?php echo esc_html($formatted_end_date); ?>
                                <?php endif; ?>

                                </span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if($show_event_time == 'yes') : ?>
                            <span>
                                <i class="far fa-clock"></i> 
                                <?php echo $start_time; ?> 

                                <?php if($end_time && $show_event_end_time == 'yes') : ?> 
                                    <?php echo esc_attr( $time_separator ); ?> 
                                    <?php echo $end_time; ?> 
                                <?php endif; ?>

                            </span>
                        <?php endif; ?>

                        <a href="<?php the_permalink(); ?>"><h4><?php echo wp_trim_words(get_the_title(), $title_word, ''); ?></h4></a>

                        <?php if(!empty($event_vanue) && $show_event_vanue) : ?>
                            <span><i class="fas fa-map-marker-alt"></i> <?php echo $event_vanue; ?></span>
                        <?php endif; ?>
                    </div>
                </li>
            <?php
                endwhile; wp_reset_postdata();
              else: ?>
                <p> <?php _e( 'Sorry no post found', 'demo-core' ); ?> </p>
           <?php endif; ?>
            </ul> 
        </div>

    <?php elseif ($settings['layout'] == '2'): ?>

    <?php 
        if ( $settings['column_layout'] == '5' ) : 
            $column_layout_right = '7';
        elseif( $settings['column_layout'] == '6' ) :
             $column_layout_right = '6';
        elseif( $settings['column_layout'] == '7' ) :
             $column_layout_right = '5';
        endif;
     ?>

       
<div class="demo-row tpc_g_30">
    <?php
        $query = new \WP_Query($args);

        if($query->have_posts() and class_exists( 'Tribe__Events__Main' ) ):
            while($query->have_posts()):
                $query->the_post(); ?>
                 <?php 

                    $event_id = get_the_ID();
                    $start_date = tribe_get_start_time ( $event_id, $date_format);
                    $end_date = tribe_get_end_time ( $event_id, $date_format);

                    $start_time = tribe_get_start_date( null, false, $time_format );
                    $end_time = tribe_get_end_date( null, false, $time_format );

                    $event_vanue = tribe_get_venue();


                    $event_id = get_the_ID();
                    $event = get_post( $event_id );

                    /**
                     * If a yearless date format should be preferred.
                     *
                     * By default, this will be true if the event starts and ends in the current year.
                     *
                     * @since 0.2.5-alpha
                     *
                     * @param bool    $use_yearless_format
                     * @param WP_Post $event
                     */
                    $use_yearless_format = apply_filters( 'tribe_events_event_block_datetime_use_yearless_format',
                        (
                            tribe_get_start_date( $event_id, false, 'Y' ) === date_i18n( 'Y' )
                            && tribe_get_end_date( $event_id, false, 'Y' ) === date_i18n( 'Y' )
                        ),
                        $event
                    );

                    $time_format    = get_option( 'time_format', Tribe__Date_Utils::TIMEFORMAT );
                    $date_format    = tribe_get_date_format( $use_yearless_format );
                    $timezone       = get_post_meta( $event_id, '_EventTimezone', true );


                    $time_range_separator = tribe_get_option( 'timeRangeSeparator', ' - ' );


                    $formatted_start_date = tribe_get_start_date( $event_id, false, $date_format );
                    $formatted_start_time = tribe_get_start_time( $event_id, $time_format );
                    $formatted_end_date   = tribe_get_end_date( $event_id, false, $date_format );
                    $formatted_end_time   = tribe_get_end_time( $event_id, $time_format );
                    $separator_date       = get_post_meta( $event_id, '_EventDateTimeSeparator', true );
                    $separator_time       = get_post_meta( $event_id, '_EventTimeRangeSeparator', true );

                    if ( empty( $separator_time ) ) {
                        $separator_time = tribe_get_option( 'timeRangeSeparator', ' - ' );
                    }
                    if ( empty( $separator_date ) ) {
                        $separator_date = tribe_get_option( 'dateTimeSeparator', ' - ' );
                    }

                    $is_all_day        = tribe_event_is_all_day( $event_id );
                    $is_same_day       = $formatted_start_date == $formatted_end_date;
                    $is_same_start_end = $formatted_start_date == $formatted_end_date && $formatted_start_time == $formatted_end_time;


                ?>

                <div class="demo-col-lg-<?php echo $settings['column_layout']; ?>">
                    <div class="demo-single-event-addon">

                        <?php if (has_post_thumbnail()): ?>
                            <div class="event-thum">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( $settings['image_size'] );?>
                                </a>
                            </div>

                        <?php $cost = tribe_get_formatted_cost(); ?>
                            <?php if (!empty($cost)): ?>
                                <div class="demo-event-price-1">
                                    <span><?php echo esc_html( $cost ); ?></span>
                                </div>
                        <?php endif; ?>

                        <?php endif; ?>
                        <div class="event-content-wrap">
                            
                        <div class="event-meta-wrap">
                                <?php if($show_event_date || $show_event_end_date) : ?>
                            <?php if($formatted_start_date || $show_event_end_date) : ?>
                                <span><i class="flaticon-calendar"></i> 

                                <?php if ($show_event_date): ?>
                                    <?php echo esc_html($formatted_start_date); ?> 
                                <?php endif; ?>

                                <?php if ($show_event_date && $show_event_end_date): ?>
                                    <?php echo esc_attr( $separator_date ); ?> 
                                <?php endif; ?>

                                <?php if ($show_event_end_date): ?>
                                    <?php echo esc_html($formatted_end_date); ?>
                                <?php endif; ?>

                                </span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if($show_event_time == 'yes') : ?>
                            <span>
                                <i class="flaticon-time"></i> 
                                <?php echo $start_time; ?> 

                                <?php if($end_time && $show_event_end_time == 'yes') : ?> 
                                    <?php echo esc_attr( $time_separator ); ?> 
                                    <?php echo $end_time; ?> 
                                <?php endif; ?>

                            </span>
                        <?php endif; ?>
                        
                        </div>

                        <a href="<?php the_permalink(); ?>"><h4><?php echo wp_trim_words(get_the_title(), $title_word, ''); ?></h4></a>

                             <?php if(!empty($event_vanue) && $show_event_vanue) : ?>
                                <span><i class="flaticon-location"></i> <?php echo $event_vanue; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php
                endwhile; wp_reset_postdata();


                if ($settings['pagi_on_off']) : ?>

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
                                    'prev_text' => '<i class="flaticon-back-1" aria-hidden="true"></i>',
                                    'next_text' => '<i class="flaticon-next" aria-hidden="true"></i>',
                                    'add_args'     => false,
                                    'add_fragment' => '',
                                ) );
                            ?>
                        </div> <!-- row -->  
                    </nav>
                <?php endif; //end pagination ?>

            <?php  else: ?>
                <p> <?php _e( 'Sorry no post found', 'demo-core' ); ?> </p>
           <?php endif; ?>

</div>
    <?php endif  //End Layout ?>
<?php

    }

}
