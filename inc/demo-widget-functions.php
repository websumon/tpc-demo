<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Admin Menu Page
 * 
 * @since 1.0.0
 */
add_action( 'admin_menu', 'demo_add_admin_menu' );

if ( ! function_exists( 'demo_add_admin_menu' ) ) :
    function demo_add_admin_menu() {
        
        add_menu_page( 'Demo',  __( 'Demo', 'demo-core' ), 'manage_options', 'demo_settings', 'demo_admin_welcome_text', plugins_url( 'demo-core/assets/images/dashboard-icon.png' ), 5 );

        add_submenu_page( 'demo_settings', __( 'Welcome', 'demo-core' ), __( 'Welcome', 'demo-core' ), 'manage_options', 'demo_settings' );

        add_submenu_page( 'demo_settings', __( 'Headers', 'demo-core' ), __( 'Headers', 'demo-core' ), 'manage_options', 'edit.php?post_type=eb_header' );
        
        add_submenu_page( 'demo_settings', __( 'Footers', 'demo-core' ), __( 'Footers', 'demo-core' ), 'manage_options', 'edit.php?post_type=eb_footer' );

        add_submenu_page( 'demo_settings', __( 'Mega Menu', 'demo-core' ), __( 'Mega Menus', 'demo-core' ), 'manage_options', 'edit.php?post_type=demo_megamenu' );

        if ( class_exists( 'OCDI_Plugin' ) ) :
            add_submenu_page( 'demo_settings', __( 'Import Demo Data', 'demo-core' ), __( 'Import Demo Data', 'demo-core' ), 'manage_options', 'themes.php?page=one-click-demo-import' );
        endif;
        
        if ( class_exists( 'Redux_Framework_Plugin' ) ) :
            add_submenu_page( 'demo_settings', __( 'Theme Options', 'demo-core' ), __( 'Theme Options', 'demo-core' ), 'manage_options', 'admin.php?page=demo_options' );
        endif;
    }
endif;

if ( ! function_exists( 'demo_admin_welcome_text' ) ) :
    function demo_admin_welcome_text(){
        echo '<h2>'. __( 'Welcome to Demo', 'demo-core' ) . '</h2>';
        echo '<p>' . __( 'Demo is a complete WordPress LMS( Learning Management System ) theme developed by Pixelcurve. Pixelcurve is a very young team of developers and designers. Our goal is ensuring product quality and customer satisfaction, so we\'ve gathered people who are driven by the passion to create an excellent product and be a helpful hand to their customers. Please let us know if you\'ve any query. Our support Engineer will reply to you within 10 minutes to 8 hours( maximum ). If you need any development related task then please feel free to let us know. We\'re ready to get hired and would love to help you out. If you are interested in Premium WordPress Theme, React and HTML Template then one of our products may please you. We love what we do and your review would be a great inspiration for our product development and enriching feature for you. Thanks...', 'demo-core' ) . '</p>';
    }
endif;


/**
 * Author additional fields
 */
if ( ! function_exists( 'demo_additional_user_fields' ) ) :
    function demo_additional_user_fields( $contactmethods ) {
        $contactmethods['demo_job']   = __( 'Instructor Job', 'demo-core' );
        $contactmethods['demo_facebook']  = __( 'Facebook', 'demo-core' );
        $contactmethods['demo_twitter']   = __( 'Twitter', 'demo-core' );
        $contactmethods['demo_youtube']  = __( 'YoutTube', 'demo-core' );
        $contactmethods['demo_linkedin']   = __( 'LinkedIn', 'demo-core' );
    
        return $contactmethods;
    }
endif;
add_filter( 'user_contactmethods', 'demo_additional_user_fields', 10, 1 );


/*
 * HTML Tag list
 * return array
 */
if( !function_exists('demo_html_tag_lists') ){
    function demo_html_tag_lists() {
        $html_tag_list = [
            'h1'   => __( 'H1', 'demo-core' ),
            'h2'   => __( 'H2', 'demo-core' ),
            'h3'   => __( 'H3', 'demo-core' ),
            'h4'   => __( 'H4', 'demo-core' ),
            'h5'   => __( 'H5', 'demo-core' ),
            'h6'   => __( 'H6', 'demo-core' ),
            'p'    => __( 'p', 'demo-core' ),
            'div'  => __( 'div', 'demo-core' ),
            'span' => __( 'span', 'demo-core' ),
        ];
        return $html_tag_list;
    }
}

/*
 * HTML Tag Validation
 * return strig
 */
function demo_validate_html_tag( $tag ) {
    $allowed_html_tags = [
        'article',
        'aside',
        'footer',
        'header',
        'section',
        'nav',
        'main',
        'div',
        'h1',
        'h2',
        'h3',
        'h4',
        'h5',
        'h6',
        'p',
        'span',
    ];
    return in_array( strtolower( $tag ), $allowed_html_tags ) ? $tag : 'div';
}

/*
 * Contact form list
 * return array
 */
if( !function_exists('demo_contact_form_seven') ){
    function demo_contact_form_seven(){
        $countactform = array();
        $demo_forms_args = array( 'posts_per_page' => -1, 'post_type'=> 'wpcf7_contact_form' );
        $demo_forms = get_posts( $demo_forms_args );

        if( $demo_forms ){
            foreach ( $demo_forms as $demo_form ){
                $countactform[$demo_form->ID] = $demo_form->post_title;
            }
        }else{
            $countactform[ esc_html__( 'No contact form found', 'demo-core' ) ] = 0;
        }
        return $countactform;
    }
}

/*
 * All list of allowed html tags.
 *
 * @param string $tag_type Allowed levels are title and desc
 * @return array
 */
function demo_get_html_allowed_tags($tag_type = 'title') {
    $accept_html_tags = [
        'span'   => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
        'strong' => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
        'br'     => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],        
        'b'      => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
        'sub'    => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
        'sup'    => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
        'i'      => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
        'u'      => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
        's'      => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
        'em'     => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
        'del'    => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
        'ins'    => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],

        'code'   => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
        'mark'   => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
        'small'  => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
        'strike' => [
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
        'abbr'   => [
            'title' => [],
            'class' => [],
            'id'    => [],
            'style' => [],
        ],
    ];

    if ('desc' === $tag_type) {
        $desc_tags = [
            'h1' => [
                'class' => [],
                'id'    => [],
                'style' => [],
            ],
            'h2' => [
                'class' => [],
                'id'    => [],
                'style' => [],
            ],
            'h3' => [
                'class' => [],
                'id'    => [],
                'style' => [],
            ],
            'h4' => [
                'class' => [],
                'id'    => [],
                'style' => [],
            ],
            'h5' => [
                'class' => [],
                'id'    => [],
                'style' => [],
            ],
            'h6' => [
                'class' => [],
                'id'    => [],
                'style' => [],
            ],
            'p' => [
                'class' => [],
                'id'    => [],
                'style' => [],
            ],
            'a'       => [
                'href'  => [],
                'title' => [],
                'class' => [],
                'id'    => [],
                'style' => [],
            ],
            'q'       => [
                'cite'  => [],
                'class' => [],
                'id'    => [],
                'style' => [],
            ],
            'img'     => [
                'src'    => [],
                'alt'    => [],
                'height' => [],
                'width'  => [],
                'class'  => [],
                'id'     => [],
                'title'  => [],
                'style'  => [],
            ],
            'dfn'     => [
                'title' => [],
                'class' => [],
                'id'    => [],
                'style' => [],
            ],
            'time'    => [
                'datetime' => [],
                'class'    => [],
                'id'       => [],
                'style'    => [],
            ],
            'cite'    => [
                'title' => [],
                'class' => [],
                'id'    => [],
                'style' => [],
            ],
            'acronym' => [
                'title' => [],
                'class' => [],
                'id'    => [],
                'style' => [],
            ],
            'hr'      => [
                'class' => [],
                'id'    => [],
                'style' => [],
            ],
            'div' => [
                'class' => [],
                'id'    => [],
                'style' => []
            ],
           
            'button' => [
                'class' => [],
                'id'    => [],
                'style' => [],
            ],

        ];

        $accept_html_tags = array_merge($accept_html_tags, $desc_tags);
    }

    return $accept_html_tags;
}
/*
 * Escaping function for allow html tags
 * Title escaping function
 */

function demo_kses_title( $string = '' ) {
    return wp_kses($string, demo_get_html_allowed_tags( 'title' ));
}

/*
 * Escaping function for allow html tags
 * Description escaping function
 */
function demo_kses_desc( $string = '' ) {
    return wp_kses($string, demo_get_html_allowed_tags( 'desc' ));
}


/*
 * Get Taxonomy
 * return array
 */
if( !function_exists('demo_get_taxonomies') ){
    function demo_get_taxonomies( $demo_texonomy = 'category' ){
        $terms = get_terms( array(
            'taxonomy' => $demo_texonomy,
            'hide_empty' => true,
        ));
        $options = array();
        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ){
            foreach ( $terms as $term ) {
                $options[ $term->slug ] = $term->name;
            }
            return $options;
        }
    }
}


/*
 * All Taxonomie Category Load
 * return Array
*/
if( !function_exists('all_object_taxonomie_show_catagory') ){
    function all_object_taxonomie_show_catagory($taxonomieName){

        $allTaxonomie =  get_object_taxonomies($taxonomieName);
        if(isset($allTaxonomie['0'])){
            if($allTaxonomie['0'] == "product_type"){
                $allTaxonomie['0'] = 'product_cat';
            }
            return demo_get_taxonomies($allTaxonomie['0']);
        }
    }
}


/*
 * Get Post Type
 * return array
 */
if( !function_exists('demo_get_post_types') ){
    function demo_get_post_types( $args = [] ) {
        $post_type_args = [
            'show_in_nav_menus' => true,
        ];
        if ( ! empty( $args['post_type'] ) ) {
            $post_type_args['name'] = $args['post_type'];
        }
        $_post_types = get_post_types( $post_type_args , 'objects' );

        $post_types  = [];
        if( !empty( $args['defaultadd'] ) ){
            $post_types[ strtolower($args['defaultadd']) ] = ucfirst($args['defaultadd']);
        }
        foreach ( $_post_types as $post_type => $object ) {
            $post_types[ $post_type ] = $object->label;
        }
        return $post_types;
    }
}

/**
 * Get all Authors List
 *
 * @return array
 */
if( !function_exists('demo_get_authors_list') ){
    function demo_get_authors_list() {
        $args = [
            'capability'          => [ 'edit_posts' ],
            'has_published_posts' => true,
            'fields'              => [
                'ID',
                'display_name',
            ],
        ];

        // Version check 5.9.
        if ( version_compare( $GLOBALS['wp_version'], '5.9-alpha', '<' ) ) {
            $args['who'] = 'authors';
            unset( $args['capability'] );
        }

        $authors = get_users( $args );

        if ( ! empty( $authors ) ) {
            return wp_list_pluck( $authors, 'display_name', 'ID' );
        }

        return [];
    }
}


/**
 * Escaped title html tags
 *
 * @param string $tag input string of title tag
 * @return string $default default tag will be return during no matches
 */
if (!function_exists('demo_escape_tags')) {
    function demo_escape_tags($tag, $default = 'span', $extra = [])
    {

        $supports = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'span', 'p'];

        $supports = array_merge($supports, $extra);

        if (!in_array($tag, $supports, true)) {
            return $default;
        }

        return $tag;
    }
}


/*
 * Elementor Templates List
 * return array
 */
if( !function_exists('demo_elementor_template') ){
    function demo_elementor_template( $args = [] ) {
        if( class_exists('\Elementor\Plugin') ){
            $template_instance = \Elementor\Plugin::instance()->templates_manager->get_source( 'local' );
            
            $defaults = [
                'post_type' => 'elementor_library',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'orderby' => 'title',
                'order' => 'ASC',
                'meta_query' => [
                    [
                        'key' => '_elementor_template_type',
                        'value' => $template_instance::get_template_types()
                    ],
                ],
            ];
            $query_args = wp_parse_args( $args, $defaults );

            $templates_query = new \WP_Query( $query_args );

            $templates = [];
            if ( $templates_query->have_posts() ) {
                $templates = [ '0' => __( 'Select Template', 'demo-core' ) ];
                foreach ( $templates_query->get_posts() as $post ) {
                    $templates[$post->ID] = $post->post_title . '(' . $template_instance::get_template_type( $post->ID ). ')';
                }
            }else{
                $templates = [ '0' => __( 'Do not Saved Templates.', 'demo-core' ) ];
            }

            wp_reset_query();

            return $templates;

        }else{
            return array( '0' => __( 'Do not Saved Templates.', 'demo-core' ) );
        }
    }
}

/*=============================================
=  * Get Taxonomy for posts * return array   =
=============================================*/
if (!function_exists('demo_posts_get_taxonomies')) {
    function demo_posts_get_taxonomies($posts_category = 'category')
    {
        $terms = get_terms(array(
            'taxonomy'   => $posts_category,
            'hide_empty' => false,
        ));
        if (!empty($terms) && !is_wp_error($terms)) {
            foreach ($terms as $term) {
                $options[$term->slug] = $term->name;
            }
            return $options;
        }
    }
}

/*=============================================
Retrieves all registered navigation menu.
=============================================*/
if (!function_exists('demo_get_custom_menu')) {

    function demo_get_custom_menu()
    {
        $nav_menus = [];
        $terms     = wp_get_nav_menus();
        foreach ($terms as $term) {
            $nav_menus[$term->name] = $term->name;
        }

        return $nav_menus;
    }
}