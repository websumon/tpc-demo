<?php

namespace Demo_Core\Traits;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

use \DemoCore\Helper;
use \Elementor\Controls_Manager;
trait Users {

    protected function query() {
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
            'image_size',
            [
                'label'       => __( 'Image Size', 'demo-core' ),
                'type'        => Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'range'       => [
                    'px'      => [
                        'min' => 100,
                        'max' => 1200
                    ]
                ],
                'default'     => [
                    'unit'    => 'px',
                    'size'    => $this->image_size
                ]
            ]
        );

        $this->add_control(
            'per_page',
            [
                'label'         => __( 'Number Of Instructors', 'demo-core' ),
                'type'          => Controls_Manager::SLIDER,
                'description'   =>  __( 'Number of instructors to show. Default -1, it will show all.', 'demo-core' ),
                'default'       => [
                    'size'      => -1,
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
                'description'       => __( 'Orderby', 'demo-core' ),
                'options'           => [
                    'none'            => __( 'No order', 'demo-core' ),
                    'ID'              => __( 'User ID', 'demo-core' ),
                    'display_name'    => __( 'Display Name', 'demo-core' ),
                    'user_name'       => __( 'User Name', 'demo-core' ),
                    'include'         => __( 'Include', 'demo-core' ),
                    'user_login'      => __( 'User Login', 'demo-core' ),
                    'user_nicename'   => __( 'User Nicename', 'demo-core' ),
                    'user_url'        => __( 'User URL', 'demo-core' ),
                    'user_registered' => __( 'User Registered', 'demo-core' ),
                    'post_count'      => __( 'Post Count', 'demo-core' )
                ]
            ]
        );
        
        $this->add_control(
            'specific_user_include',
            [   
                'label'       => __( 'Specific Instructors( Include )', 'demo-core' ),
                'label_block' => true,
                'type'        => Controls_Manager::SELECT2,
                'multiple'    => true,
                'options'     => demo_get_all_instructors( $this->instructor ),
                'description' => __( 'It will show the selected instructors only.', 'demo-core' )

            ]
        );

        $this->add_control(
            'specific_user_exclude',
            [   
                'label'       => __( 'Specific Instructors( Exclude )', 'demo-core' ),
                'label_block' => true,
                'type'        => Controls_Manager::SELECT2,
                'multiple'    => true,
                'options'     => demo_get_all_instructors( $this->instructor ),
                'description' => __( 'It will hide the selected instructors only.', 'demo-core' )

            ]
        );

        $this->end_controls_section();
    }
}