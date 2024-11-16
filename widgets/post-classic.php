<?php

namespace DemoCore\Widgets;

use \DemoCore\Helper;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Widget_Base;
if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.
class Post_Classic extends Widget_Base {
    use \Demo_Core\Traits\Posts;

    public function get_name() {
        return 'demo-post-classic';
    }

    public function get_title() {
        return __( 'Post Classic Layout', 'demo-core' );
    }

    public function get_icon() {
        return 'demo-elementor-icon eicon-post-list';
    }

    public function get_keywords() {
        return [ 'demo', 'query', 'blog', 'post', 'archive', 'posts', 'loop' ];
    }

    public function get_categories() {
        return [ 'demo_elementor_widgets' ];
    }

    protected $category_taxonomy = 'category';

    // =========== Register Controls ===========
    protected function _register_controls() {

        $this->start_controls_section(
            'section_posts',
            [
                'label' => __( 'Post', 'demo-core' )
            ]
        );
        
        $this->add_control(
            'layout',
            [
                'label'   => __( 'Layout', 'demo-core' ),
                'type'    => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1'   => __( 'Layout 1', 'demo-core' ),
                    '2'   => __( 'Layout 2', 'demo-core' ),
                    '3'   => __( 'Layout 3', 'demo-core' )
                ]
            ]
        );

        $this->add_control(
            'default_scroll_animation',
            [
                'type'         => Controls_Manager::SWITCHER,
                'label'        => __( 'Default Scroll Animation', 'demo-core' ),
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
                ]
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'featured_post_section',
            [
                'label' => __( 'Featured Post', 'demo-core' )
            ]
        );

        $this->add_control(
			'always_show_the_latest_post', [
				'label'        => __( 'Always Show The Latest Post?', 'demo-core' ),
				'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'description'  => __( 'Always show the latest post as the Featured Post', 'demo-core' ),
				'default'      => 'yes',
				'return_value' => 'yes'
			]
		);

        $this->add_control(
            'featured_post',
            [   
                'label'       => __( 'Featured Post', 'demo-core' ),
                'label_block' => true,
                'type'        => Controls_Manager::SELECT,
                'multiple'    => true,
                'default'     => array_key_first( Helper::retrieve_posts( 'post' ) ),
                'options'     => Helper::retrieve_posts( 'post' ),
                'condition'   => [
                    'always_show_the_latest_post!' => 'yes'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'      => 'featured_post_thumb_size',
                'default'   => 'demo-post-thumb'
            ]
        );

        $this->add_control(
            'featured_post_must_have_featured_post',
            [
                'label'        => __( 'Only Has Featured Image', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,    
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'description'  => __( 'Featured Post Must Have a Featured Image.', 'demo-core' ),           
                'default'      => 'yes',
                'return_value' => 'yes'
            ]
        );

        $this->add_responsive_control(
            'featured_post_image_height',
            [
                'label'        => __( 'Image Height', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'size_units'   => [ 'px', 'em' ],
                'range'        => [
                    'px'       => [
                        'min'  => 300,
                        'step' => 5,
                        'max'  => 1250
                    ]
                ],
                'selectors'    => [
                    '{{WRAPPER}} .demo-classic-post-layout .featured-post .thumbnail a img' => 'height: {{SIZE}}{{UNIT}};'
                ]
            ]
        );

        $this->add_control(
            'excerpt_length',
            [
                'label'       => __( 'Number of Words', 'demo-core' ),
                'type'        => Controls_Manager::NUMBER,
                'default'     => 15,
                'description' => __( 'Number of excerpt words.', 'demo-core' ),
                'condition'   => [
                    'layout'  => ['2']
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
                    'layout'  => ['2']
                ]
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'specific_posts_section',
            [
                'label' => __( 'Other Specific Posts', 'demo-core' )
            ]
        );

        $this->add_control(
            'specific_posts',
            [   
                'label'       => __( 'Specific Posts', 'demo-core' ),
                'label_block' => true,
                'type'        => Controls_Manager::SELECT2,
                'multiple'    => true,
                'options'     => Helper::retrieve_posts( 'post' ),
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'      => 'specific_posts_size',
                'default'   => 'demo-post-thumb'
            ]
        );

        $this->add_control(
            'specific_posts_order',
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
            'specific_posts_order_by',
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
            'specific_posts_must_have_featured_post',
            [
                'label'        => __( 'Only Has Featured Image', 'demo-core' ),
                'type'         => Controls_Manager::SWITCHER,    
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'description'  => __( 'Only show posts which has feature image set.', 'demo-core' ),           
                'default'      => 'yes',
                'return_value' => 'yes'
            ]
        );

        $this->add_responsive_control(
            'specific_posts_image_height',
            [
                'label'        => __( 'Image Height', 'demo-core' ),
                'type'         => Controls_Manager::SLIDER,
                'size_units'   => [ 'px', 'em' ],
                'range'        => [
                    'px'       => [
                        'min'  => 100,
                        'step' => 1,
                        'max'  => 500
                    ]
                ],
                'selectors'    => [
                    '{{WRAPPER}} .demo-classic-post-layout .specific-posts .thumbnail a img' => 'height: {{SIZE}}{{UNIT}};'
                ]
            ]
        );

        $this->add_control(
			'specific_posts_active_white_bg', [
				'label'        => __( 'Active White Background', 'demo-core' ),
				'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
				'default'      => 'no',
				'return_value' => 'yes'
			]
		);

        $this->add_control(
			'specific_posts_title_in_line_two', [
				'label'        => __( 'Post Title in 2 Lines(max)?', 'demo-core' ),
				'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'description'  => __( 'By enabling this option, the post title will appear in a maximum of 2 lines.', 'demo-core' ),
				'default'      => 'yes',
				'return_value' => 'yes'
			]
		);

        $this->end_controls_section();
    }

    
    protected function render_image( $image_id, $settings ) {
        $image_size = $settings['thumb_size_size'];

        if ( 'custom' === $image_size ) :
            $image_src = Group_Control_Image_Size::get_attachment_image_src( $image_id, 'thumb_size', $settings );
        else :
            $image_src = wp_get_attachment_image_src( $image_id, $image_size );
            $image_src = $image_src[0];
        endif;
        
        return '<img src="' . esc_url( $image_src ). '" alt="' . esc_attr( demo_thumbanil_alt_text( $image_id ) ) . '" />';
    }

   // =========== Render ===========
    protected function render() {
        $settings  = $this->get_settings_for_display();
        $direction = is_rtl() ? 'true' : 'false';
        $settings['comment_text'] = demo_set_value( 'blog_post_comment_short_text', __( 'Com', 'demo-core' ) );

        $this->add_render_attribute( 'container', 'class', 'demo-classic-post-layout layout-' . esc_attr( $settings['layout'] ) );

        if ( 'yes' === $settings['specific_posts_title_in_line_two'] ) :
            $this->add_render_attribute( 'container', 'class', 'specific-post-title-line-two' );
        endif;

        if ( 'yes' === $settings['specific_posts_active_white_bg'] ) :
            $this->add_render_attribute( 'container', 'class', 'specific-post-active-white-bg' );
        endif;
        
        if ( 'yes' === $settings['always_show_the_latest_post'] ) :
            $featured_post_id = array_key_first( Helper::retrieve_posts( 'post' ) );
        else :
            $featured_post_id = $settings['featured_post'];
        endif;

        $this->add_render_attribute( 'featured-wrapper', 'class', 'tpc-post-featured-item' );
        $this->add_render_attribute( 'specific-wrapper', 'class', 'tpc-post-specific-item' );

        if ( 'yes' === $settings['default_scroll_animation'] ) :
            $this->add_render_attribute( 'featured-wrapper', 'data-sal' );
            $this->add_render_attribute( 'specific-wrapper', 'data-sal' );
        endif;
        
        $per_page = 2;
        if ( '2' === $settings['layout'] ) :
            $per_page = 3;
        elseif ( '3' === $settings['layout'] ) :
            $per_page = 4;
        endif;

        $args_for_featured_post = array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'ignore_sticky_posts' => true,
            'posts_per_page'      => 1,
            'post__in'            => array( $featured_post_id )
        );

        $args_for_specific_post = array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'ignore_sticky_posts' => true,
            'orderby'             => $settings['specific_posts_order_by'],
            'order'               => $settings['specific_posts_order'],
            'posts_per_page'      => $per_page,
            'post__in'            => $settings['specific_posts'],
            'post__not_in'        => array( $featured_post_id )
        );

        if ( 'default' === $settings['date_format'] ) :
            $date = get_option( 'date_format' );
        elseif ( 'custom' === $settings['date_format'] ) :
            $date = $settings['custom_date_format'];
        else :
            $date = $settings['date_format'];
        endif;

        if ( 'yes' === $settings['featured_post_must_have_featured_post'] ) :
            $args_for_featured_post['meta_query'][] = array( 'key' => '_thumbnail_id' );
        endif;

        if ( 'yes' === $settings['specific_posts_must_have_featured_post'] ) :
            $args_for_specific_post['meta_query'][] = array( 'key' => '_thumbnail_id' );
        endif;

        $wp_featured_post_query = new \WP_Query( $args_for_featured_post );
        $wp_specific_post_query = new \WP_Query( $args_for_specific_post );

        if ( $wp_featured_post_query->have_posts() || $wp_specific_post_query->have_posts() ) :
            echo '<div ' . $this->get_render_attribute_string( 'container' ) . '>';
                echo '<div class="demo-row">';
                    include DEMO_PLUGIN_DIR . 'widgets/styles/post-classic/layout-' . $settings['layout'] . '.php';
                echo '</div>';
            echo '</div>';
        endif;
    }

    protected function render_image_for_featured_post( $image_id, $settings ) {
        $image_size = $settings['featured_post_thumb_size_size'];

        if ( 'custom' === $image_size ) :
            $image_src = Group_Control_Image_Size::get_attachment_image_src( $image_id, 'featured_post_thumb_size', $settings );
        else :
            $image_src = wp_get_attachment_image_src( $image_id, $image_size );
            $image_src = $image_src[0];
        endif;
        
        return '<img src="' . esc_url( $image_src ). '" alt="' . esc_attr( demo_thumbanil_alt_text( $image_id ) ) . '" />';
    }


    protected function render_image_for_specific_post( $image_id, $settings ) {
        $image_size = $settings['specific_posts_size_size'];

        if ( 'custom' === $image_size ) :
            $image_src = Group_Control_Image_Size::get_attachment_image_src( $image_id, 'specific_posts_size', $settings );
        else :
            $image_src = wp_get_attachment_image_src( $image_id, $image_size );
            $image_src = $image_src[0];
        endif;
        
        return '<img src="' . esc_url( $image_src ). '" alt="' . esc_attr( demo_thumbanil_alt_text( $image_id ) ) . '" />';
    }
}