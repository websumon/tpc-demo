<?php

namespace DemoCore\Widgets;

use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.
class Post extends Widget_Base {
    use \Demo_Core\Traits\Posts;
    use \Demo_Core\Traits\Slider_Arrows;
    use \Demo_Core\Traits\Slider_Dots;
    use \Demo_Core\Traits\Grid, \Demo_Core\Traits\Slider {
        \Demo_Core\Traits\Slider::settings insteadof \Demo_Core\Traits\Grid;
        \Demo_Core\Traits\Grid::settings as grid_settings;
    }

    public function get_name() {
        return 'demo-post';
    }

    public function get_title() {
        return __( 'Post( Grid / Carousel / Masonry )', 'demo-core' );
    }

    public function get_icon() {
        return 'demo-elementor-icon eicon-posts-grid';
    }

    public function get_keywords() {
        return [ 'demo', 'query', 'blog', 'post', 'archive', 'posts', 'loop', 'slider', 'carousel', 'masonry' ];
    }

    public function get_categories() {
        return [ 'demo_elementor_widgets' ];
    }

    protected $desktop_max_slider     = 6;
    protected $desktop_default_slider = 3;
    protected $desktop_default_grid   = 3;
    protected $tablet_max_slider      = 3;
    protected $tablet_default_slider  = 2;
    protected $tablet_default_grid    = 2;
    protected $mobile_max_slider      = 2;
    protected $mobile_default_slider  = 1;
    protected $mobile_default_grid    = 1;
    protected $category_taxonomy    = 'category';
    protected $default_content_type, $default_display_type, $post_type;

    protected function _register_controls() {

        $this->start_controls_section(
            'section_posts',
            [
                'label' => __( 'Post', 'demo-core' )
            ]
        );

        $this->add_control(
            'display_type',
            [
                'label'      => __( 'Display Type', 'demo-core' ),
                'type'       => Controls_Manager::SELECT,
                'default'    => 'grid',
                'options'    => [
                    'grid'   => __( 'Grid', 'demo-core' ),
                    'slider' => __( 'Slider', 'demo-core' )
                ]
            ]
        );

        $this->add_control(
            'style',
            [
                'label'   => __( 'Style', 'demo-core' ),
                'type'    => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1'   => __( 'Style 1', 'demo-core' ),
                    '2'   => __( 'Style 2', 'demo-core' ),
                    '3'   => __( 'Style 3', 'demo-core' ),
                    '4'   => __( 'Style 4', 'demo-core' ),
                    '5'   => __( 'Style 5', 'demo-core' ),
                    '6'   => __( 'Style 6', 'demo-core' ),
                    '7'   => __( 'Style 7', 'demo-core' )
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'      => 'thumb_size',
                'default'   => 'demo-post-thumb'
            ]
        );

        $this->add_control(
            'random_excerpt_number',
            [
                'type'         => Controls_Manager::SWITCHER,
                'label'        => __( 'Random Excerpt Number', 'demo-core' ),
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'no',
                'return_value' => 'yes'
            ]
        );

        $this->add_control(
            'random_excerpt_length_2',
            [
                'label'       => __( 'Random Excerpt Length 1', 'demo-core' ),
                'type'        => Controls_Manager::NUMBER,
                'default'     => 18,
                'description' => __( 'This value will be applicable only for specific post items which get divided by 2.', 'demo-core' ),
                'condition'   => [
                    'random_excerpt_number' => 'yes'
                ]
            ]
        );

        $this->add_control(
            'random_excerpt_length_3',
            [
                'label'       => __( 'Random Excerpt Length 2', 'demo-core' ),
                'type'        => Controls_Manager::NUMBER,
                'default'     => 12,
                'description' => __( 'This value will be applicable only for specific post items which get divided by 3.', 'demo-core' ),
                'condition'   => [
                    'random_excerpt_number' => 'yes'
                ]
            ]
        );

        $this->add_control(
            'button_text',
            [
                'type'      => Controls_Manager::TEXT,
                'label'     => __( 'Button Text', 'demo-core' ),
                'default'   => __( 'Learn More', 'demo-core' ),
                'condition' => [
                    'style' => ['5']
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
                'return_value' => 'yes',
                'condition'    => [
                    'display_type' => 'grid'
                ]
            ]
        );

        $this->add_control(
            'enable_masonry',
            [
                'type'         => Controls_Manager::SWITCHER,
                'label'        => __( 'Masonry Layout', 'demo-core' ),
                'label_on'     => __( 'Enable', 'demo-core' ),
                'label_off'    => __( 'Disable', 'demo-core' ),
                'default'      => 'no',
                'return_value' => 'yes',
                'condition'    => [
                    'display_type' => 'grid'
                ]
            ]
        );

        $this->add_control(
            'container_alert_text',
            [
                'type'            => Controls_Manager::RAW_HTML,
                'raw'             => __( 'It will work only in FrontEnd mode.', 'demo-core' ),
                'content_classes' => 'demo-elementor-widget-alert elementor-panel-alert elementor-panel-alert-info',
                'condition'       => [
                    'display_type'   => 'grid',
                    'enable_masonry' => 'yes'
                ]
            ]
        );
        
        $this->end_controls_section();

        $this->query();

        $this->grid_settings();

        $this->settings();

        $this->arrows();

        $this->dots();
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

        $this->add_render_attribute( 'container', 'class', 'tpc-blog-post-wrapper' );
        $this->add_render_attribute( 'container', 'class', 'tpc-post-style-' . esc_attr( $settings['style'] ) );
        $this->add_render_attribute( 'container', 'class', 'tpc-post-' . esc_attr( $settings['display_type'] ) );
        $this->add_render_attribute( 'single', 'class', 'tpc-post-one-single-' . esc_attr( $settings['display_type'] ) );

        if ( 'grid' === $settings['display_type'] ) :
            $this->add_render_attribute( 'container', 'class', 'demo-row' );
            if ( '5' === $settings['desktop_grid_columns'] ) :
                $grid_desktop_column = 'el-5';
            else :
                $grid_desktop_column = 12/$settings['desktop_grid_columns'];
            endif;
            $grid_tablet_column  = 12/$settings['tablet_grid_columns'];
            $grid_mobile_column  = 12/$settings['mobile_grid_columns'];
            $grid_column = 'demo-col-lg-' . esc_attr( $grid_desktop_column ) . ' demo-col-md-' . esc_attr( $grid_tablet_column ) . ' demo-col-sm-' . esc_attr( $grid_mobile_column );

            $this->add_render_attribute( 'single', 'class', $grid_column );
            if ( 'yes' === $settings['default_scroll_animation'] ) :
                $this->add_render_attribute( 'single', 'data-sal' );
            endif;
            
            if ( 'yes' === $settings['enable_masonry'] ) :
                $this->add_render_attribute( 'container', 'class', 'tpc-masonry-grid-wrapper' );
                $this->add_render_attribute( 'single', 'class', 'tpc-masonry-item' );
            endif;
        else :
            $this->add_render_attribute( 'wrapper', 'class', 'tpc-slider-wrapper' );
            $this->add_render_attribute( 'container', 'class', 'swiper swiper-container' );
            $this->add_render_attribute( 'single', 'class', 'demo-slider-item swiper-slide' );

            $this->add_render_attribute( 
                'swiper', 
                [
                    'class'                   => 'swiper-wrapper',
                    'data-slidestoshow'       => intval( esc_attr( $settings['desktop_columns']['size'] ) ),
                    'data-tablet-items'       => intval( esc_attr( $settings['tablet_columns']['size'] ) ),
                    'data-mobile-items'       => intval( esc_attr( $settings['mobile_columns']['size'] ) ), 
                    'data-small-mobile-items' => intval( esc_attr( $settings['small_mobile_columns']['size'] ) ),
                    'data-speed'              => intval( esc_attr( $settings['transition_duration'] ) ),
                    'data-direction'          => esc_attr( $direction )
                ]
            );
    
            if ( 'yes' === $settings['autoplay'] ) :
                $this->add_render_attribute( 'swiper', 'data-autoplay', 'true' );
                $this->add_render_attribute( 'swiper', 'data-autoplayspeed', intval( esc_attr( $settings['autoplay_speed'] ) ) );
            endif;
    
            if ( 'yes' === $settings['loop'] ) :
                $this->add_render_attribute( 'swiper', 'data-loop', 'true' );
            endif;

            if ( 'arrows' === $settings['arrows_and_dots'] || 'both' === $settings['arrows_and_dots'] ) :
                $this->add_render_attribute( 'wrapper', 'class', 'tpc-slider-wrapper-arrows-enable' );
            endif;

            if ( 'dots' === $settings['arrows_and_dots'] || 'both' === $settings['arrows_and_dots'] ) :
                $this->add_render_attribute( 'wrapper', 'class', 'tpc-slider-wrapper-dots-enable' );
                $this->add_render_attribute( 'container', 'class', 'tpc-slider-dots-enable' );
            endif;
        endif;

        if ( 'default' === $settings['date_format'] ) :
            $date = get_option( 'date_format' );
        elseif ( 'custom' === $settings['date_format'] ) :
            $date = $settings['custom_date_format'];
        else :
            $date = $settings['date_format'];
        endif;

        $args = array(
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => $settings['per_page']['size'],
            'orderby'        => $settings['order_by'],
            'order'          => $settings['order'],
            'post__in'       => $settings['specific_post_include'],
            'post__not_in'   => $settings['specific_post_exclude']
        );

        if ( 'yes' === $settings['enable_only_featured_posts'] ) :
            $args['meta_query'][] = array( 'key' => '_thumbnail_id' );
        endif;

        if ( 'yes' === $settings['ignore_sticky'] ) :
            $args['ignore_sticky_posts'][] = true;
        endif;

        if ( ! empty( $settings['include_categories'] ) ) :
            $args['tax_query'] = array(
                'relation' => 'AND',
                array(
                    'taxonomy' => 'category',
                    'field'    => 'term_id',
                    'terms'    => $settings['include_categories']
                )
            );
        endif;

        $i = 1;

        $wp_query = new \WP_Query( $args );
        if ( $wp_query->have_posts() ) :
            echo '<div ' . $this->get_render_attribute_string( 'wrapper' ) . '>';
                echo '<div ' . $this->get_render_attribute_string( 'container' ) . '>';
                    if ( 'slider' === $settings['display_type'] ) : 
                        echo '<div ' . $this->get_render_attribute_string( 'swiper' ) . '>';
                    endif;

                    while ( $wp_query->have_posts() ) : $wp_query->the_post();
                        global $post;
                        $the_id = get_the_ID();
                        $cat_item = demo_category_by_id( get_the_ID() );
                        $excerpt_length = $settings['excerpt_length'];

                        if ( 'yes' === $settings['random_excerpt_number'] ) :
                            if ( $i % 3 == 0 ) :
                                $excerpt_length = $settings['random_excerpt_length_3'] ? $settings['random_excerpt_length_3'] : 12;
                            elseif ( $i % 2 == 0 ) :
                                $excerpt_length = $settings['random_excerpt_length_2'] ? $settings['random_excerpt_length_2'] : 18;
                            endif;
                        endif;

                        echo '<div ' . $this->get_render_attribute_string( 'single' ) . '>';
                            include DEMO_PLUGIN_DIR . 'widgets/styles/posts/post-' . $settings['style'] . '.php';
                        echo '</div>';
                        $i++;
                    endwhile;

                    if ( 'slider' === $settings['display_type'] ) : 
                        echo '</div>';
                    endif;
                    
                    if ( 'slider' === $settings['display_type'] ) : 
                        if ( 'dots' === $settings['arrows_and_dots'] || 'both' === $settings['arrows_and_dots'] ) :
                            echo '<div class="swiper-pagination"></div>';
                        endif;
                    endif;
                echo '</div>';

                if ( 'slider' === $settings['display_type'] ) : 
                    if ( 'arrows' === $settings['arrows_and_dots'] || 'both' === $settings['arrows_and_dots'] ) :
                        echo '<div class="swiper-slide-controls slide-prev">';
                            echo '<i class="icon-west"></i>';
                        echo '</div>';
                        echo '<div class="swiper-slide-controls slide-next">';
                            echo '<i class="icon-east"></i>';
                        echo '</div>';
                    endif;
                endif;
            echo '</div>';
        endif;
        wp_reset_postdata();
    }
}