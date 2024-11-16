<?php

namespace Demo_Core\Traits;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

use \DemoCore\Helper;
use \Elementor\Controls_Manager;
trait Posts {

    protected function query() {

        if ( NULL === $this->post_type ) :
            $this->post_type = 'post';
        endif;

        if ( NULL === $this->default_content_type ) :
            $this->start_controls_section(
                'query_settings',
                [
                    'label'     => __( 'Query Settings', 'demo-core' )
                ]
            );
        else :
            $this->start_controls_section(
                'query_settings',
                [
                    'label'     => __( 'Query Settings', 'demo-core' ),
                    'condition' => [
                        'content_type' => 'dynamic'
                    ]
                ]
            );
        endif;

        $this->add_control(
            'per_page',
            [
                'label'         => __( 'Number Of Posts', 'demo-core' ),
                'type'          => Controls_Manager::SLIDER,
                'description'   =>  __( 'Number of posts to show. Default 6. If you want to show all the posts then put <b>-1</b>', 'demo-core' ),
                'default'       => [
                    'size'      => 6,
                ],
                'range'         => [
                    'px'        => [
                        'min'   => -1
                    ]
                ]
            ]
        ); 

        $this->add_control(
            'order',
            [
                'type'          => Controls_Manager::SELECT,
                'label'         => __( 'Order', 'demo-core' ),
                'default'       => 'DESC',
                'description'   => __( 'Order', 'demo-core' ),
                'options'       => [
                    'ASC'       => __( 'Ascending', 'demo-core' ),
                    'DESC'      => __( 'Descending', 'demo-core' )
                ]
            ]
        );        

        $this->add_control(
            'order_by',
            [
                'type'              => Controls_Manager::SELECT,
                'label'             => __( 'Order by', 'demo-core' ),
                'default'           => 'date',
                'options'           => [
                    'none'            => __( 'No order', 'demo-core' ),
                    'ID'              => __( 'Post ID', 'demo-core' ),
                    'author'          => __( 'Author', 'demo-core' ),
                    'title'           => __( 'Title', 'demo-core' ),
                    'name'            => __( 'Name', 'demo-core' ),
                    'type'            => __( 'Type', 'demo-core' ),
                    'date'            => __( 'Published Date', 'demo-core' ),
                    'modified'        => __( 'Modified Date', 'demo-core' ),
                    'parent'          => __( 'By Parent', 'demo-core' ),
                    'rand'            => __( 'Random Order', 'demo-core' ),
                    'comment_count'   => __( 'Comment Count', 'demo-core' ),
                    'relevance'       => __( 'Relevance', 'demo-core' ),
                    'menu_order'      => __( 'Menu Order', 'demo-core' ),
                    'meta_value'      => __( 'Meta Value', 'demo-core' ),
                    'meta_value_num'  => __( 'Meta Value Num', 'demo-core' ),
                    'post__in'        => __( 'Post In( by include order )', 'demo-core' ),
                    'post_name__in'   => __( 'Post Name In', 'demo-core' ),
                    'post_parent__in' => __( 'post Parent In', 'demo-core' )
                ]
            ]
        );

        $this->add_control(
            'specific_post_include',
            [   
                'label'       => __( 'Specific Posts( Include )', 'demo-core' ),
                'label_block' => true,
                'type'        => Controls_Manager::SELECT2,
                'multiple'    => true,
                'options'     => Helper::retrieve_posts( $this->post_type ),
                'description' => __( 'It will show the selected posts only.', 'demo-core' )

            ]
        );

        $this->add_control(
            'specific_post_exclude',
            [   
                'label'       => __( 'Specific Posts( Exclude )', 'demo-core' ),
                'label_block' => true,
                'type'        => Controls_Manager::SELECT2,
                'multiple'    => true,
                'options'     => Helper::retrieve_posts( $this->post_type ),
                'description' => __( 'It will hide the selected posts only.', 'demo-core' )

            ]
        );

        $this->add_control(
            'enable_only_featured_posts',
            [
                'label'        => __( 'Only Has Featured Image', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,    
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'description'  => __( 'Only show posts which has feature image set.', 'demo-core' ),           
                'default'      => 'no',
                'return_value' => 'yes'
            ]
        );

        if ( 'post' === $this->post_type ) :
            $this->add_control(
                'ignore_sticky',
                [
                    'type'         => Controls_Manager::SWITCHER,
                    'label'        => __( 'Ignore Sticky Posts?', 'demo-core' ),
                    'label_on'     => __( 'Enable', 'demo-core' ),
                    'label_off'    => __( 'Disable', 'demo-core' ),
                    'default'      => 'no',
                    'return_value' => 'yes'
                ]
            );
        endif;

        $this->add_control(
            'enable_date',
            [
                'type'         => Controls_Manager::SWITCHER,
                'label'        => __( 'Date', 'demo-core' ),
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'yes',
                'return_value' => 'yes'
            ]
        );

        $this->add_control(
            'date_format',
            [
                'type'            => Controls_Manager::SELECT,
                'label'           => __( 'Date Format', 'demo-core' ),
                'default'         => 'default',
                'options'         => [
                    'default'     => __( 'Default', 'demo-core' ),
                    'F j, Y'      => __( 'F j, Y', 'demo-core' ),
                    'Y-m-d'       => __( 'Y-m-d', 'demo-core' ),
                    'm/d/Y'       => __( 'm/d/Y', 'demo-core' ),
                    'd/m/Y'       => __( 'd/m/Y', 'demo-core' ),
                    'j M, Y'      => __( 'j M, Y', 'demo-core' ),
                    'd M, Y'      => __( 'd M, Y', 'demo-core' ),
                    'l F j, Y'    => __( 'l F j, Y', 'demo-core' ),
                    'D M j'       => __( 'D M j', 'demo-core' ),
                    'dS M Y'      => __( 'dS M Y', 'demo-core' ),
                    'F Y'         => __( 'F Y', 'demo-core' ),
                    'custom'      => __( 'Custom', 'demo-core' )
                ],
                'condition'       => [
                    'enable_date' => 'yes'
                ]
            ]
        );

        $this->add_control(
            'custom_date_format',
            [   
                'label'           => __( 'Custom Date Format', 'demo-core' ),
                'type'            => Controls_Manager::TEXT,
                'default'         => __( 'F j, Y', 'demo-core' ),
                'condition'       => [
                    'enable_date' => 'yes',
                    'date_format' => 'custom'
                ]
            ]
        );

        $this->add_control(
            'enable_excerpt',
            [
                'label'        => __( 'Excerpt.', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'yes',
                'return_value' => 'yes'
            ]
        );  

        $this->add_control(
            'excerpt_length',
            [
                'label'       => __( 'Number of Words', 'demo-core' ),
                'type'        => Controls_Manager::NUMBER,
                'default'     => 20,
                'description' => __( 'Number of excerpt words.', 'demo-core' ),
                'condition'   => [
                    'enable_excerpt' => 'yes'
                ]
            ]
        );

        $this->add_control(
            'excerpt_end',
            [
                'label'       => __( 'Excerpt End Text', 'demo-core' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => '...',
                'condition'   => [
                    'enable_excerpt' => 'yes'
                ]
            ]
        );

        $this->add_control(
            'include_categories',
            [
                'label'       => __( 'Include Specific Category', 'demo-core' ),
                'label_block' => true,
                'type'        => Controls_Manager::SELECT2,
                'options'     => Helper::retrieve_categories( $this->category_taxonomy, true ),
                'multiple'    => true
            ]
        );

        $this->end_controls_section();
    }
}