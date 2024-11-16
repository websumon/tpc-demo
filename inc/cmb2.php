<?php

// Sensei course custom features metxbox
add_action('cmb2_admin_init', 'demo_sensei_course_feature_metaboxes');
function demo_sensei_course_feature_metaboxes()
{

    $cmb = new_cmb2_box(array(
        'id'           => 'demo_sensei_course_feature_repeater', // Belgrove Bouncing Castles
        'title'        => 'Custom Course Features',
        'object_types' => array('course'), // Post type
        'context'      => 'normal',
        'priority'     => 'high',
        'show_names'   => true, // Show field names on the left
    ));

    $sensei_custom_feature_group_id = $cmb->add_field(array(
        'id'         => 'sensei_custom_feature_group',
        'type'       => 'group',
        'repeatable' => true,
        'options'    => array(
            'group_title'   => 'Course Features {#}',
            'add_button'    => 'Add Another Feature',
            'remove_button' => 'Remove Feature',
            'closed'        => true, // Repeater fields closed by default - neat & compact.
            'sortable'      => true, // Allow changing the order of repeated groups.
        ),
    ));
    $cmb->add_group_field($sensei_custom_feature_group_id, array(
        'name' => __('Add Icon', 'demo-core'),
        'desc' => __('Add your icon class here. Or find fontawesome icon from the url: https://fontawesome.com/v4.7.0/icons/', 'demo-core'),
        'id'   => 'sensei_custom_feature_group_icon',
        'type' => 'fontawesome_icon', // This field type
    ));
    $cmb->add_group_field($sensei_custom_feature_group_id, array(
        'name' => __('Label', 'demo-core'),
        'desc' => __('Add your custom course feature label', 'demo-core'),
        'id'   => 'sensei_custom_feature_group_label',
        'type' => 'text',
    ));
    $cmb->add_group_field($sensei_custom_feature_group_id, array(
        'name' => __('Value', 'demo-core'),
        'desc' => __('Add your custom course feature label value', 'demo-core'),
        'id'   => 'sensei_custom_feature_group_value',
        'type' => 'text',
    ));
}
// Demo sensei course features metabox
add_action('cmb2_admin_init', 'demo_sensei_course_video');

function demo_sensei_course_video()
{
    $prefix                = '_demo_';
    $cmb_ld_course_metabox = new_cmb2_box(array(
        'id'           => $prefix . 'demo_sensei_course_video_metabox',
        'title'        => __('Course Intro Video', 'demo-core'),
        'object_types' => array('course'), // Post type
        'context'      => 'side', //  'normal', 'advanced', or 'side'
        'priority'     => 'core', //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ));

    $cmb_ld_course_metabox->add_field(array(
        'name' => 'Add Intro Video URL',
        'id'   => 'demo_sensei_video',
        'type' => 'oembed',
    ));
}

// Demo sensei course features metabox
add_action('cmb2_admin_init', 'demo_sensei_course_levels');

function demo_sensei_course_levels()
{
    $prefix                = '_demo_';
    $cmb_sensei_course_metabox = new_cmb2_box(array(
        'id'           => $prefix . 'sensei_course_levels_metabox',
        'title'        => __('Course Levels', 'demo-core'),
        'object_types' => array('course'), // Post type
        'context'      => 'side', //  'normal', 'advanced', or 'side'
        'priority'     => 'core', //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ));

    $cmb_sensei_course_metabox->add_field( array(
        'name'             => 'Course Levels',
        'id'               => 'demo_sensei_course_level_key',
        'type'             => 'radio',
        // 'show_option_none' => true,
        'options'          => array(
            'all_levels' => __( 'All Levels', 'demo-core' ),
            'beginner' => __( 'Beginner', 'demo-core' ),
            'intermediate'   => __( 'Intermediate', 'demo-core' ),
            'expert'     => __( 'Expert', 'demo-core' ),
        ),
    ) );
}

// Demo course features metabox
add_action('cmb2_admin_init', 'demo_lp_course_features_metabox');
function demo_lp_course_features_metabox()
{
    $prefix                = '_demo_';
    $cmb_lp_course_metabox = new_cmb2_box(array(
        'id'           => $prefix . 'demo_lp_course_metabox',
        'title'        => __('<span>Course Options</span>', 'demo-core'),
        'object_types' => array('lp_course'), // Post type
        'context'      => 'normal',
        'priority'     => 'high',
        'show_names'   => true, // Show field names on the left
    ));
    $cmb_lp_course_metabox->add_field(array(
        'name' => 'Add Intro Video URL',
        'id'   => 'demo_lp_video',
        'type' => 'oembed',
    ));

}

// LearnPress course custom features metxbox
add_action('cmb2_admin_init', 'demo_lp_course_feature_metaboxes');
function demo_lp_course_feature_metaboxes()
{
    $prefix                = '_demo_';
    
    $cmb = new_cmb2_box(array(
        'id'           => 'demo_lp_course_feature_repeater', // Belgrove Bouncing Castles
        'title'        => 'Custom Course Features',
        'object_types' => array('lp_course'), // Post type
        'context'      => 'normal',
        'priority'     => 'high',
        'show_names'   => true, // Show field names on the left
    ));

    $lp_custom_feature_group_id = $cmb->add_field(array(
        'id'         => 'lp_custom_feature_group',
        'type'       => 'group',
        'repeatable' => true,
        'options'    => array(
            'group_title'   => 'Course Features {#}',
            'add_button'    => 'Add Another Feature',
            'remove_button' => 'Remove Feature',
            'closed'        => true, // Repeater fields closed by default - neat & compact.
            'sortable'      => true, // Allow changing the order of repeated groups.
        ),
    ));
    $cmb->add_group_field($lp_custom_feature_group_id, array(
        'name' => __('Add Icon', 'demo-core'),
        'desc' => __('Add your icon class here. Or find fontawesome icon from the url: https://fontawesome.com/v4.7.0/icons/', 'demo-core'),
        'id'   => 'lp_custom_feature_group_icon',
        'type' => 'fontawesome_icon', // This field type
    ));
    $cmb->add_group_field($lp_custom_feature_group_id, array(
        'name' => __('Label', 'demo-core'),
        'desc' => __('Add your custom course feature label', 'demo-core'),
        'id'   => 'lp_custom_feature_group_label',
        'type' => 'text',
    ));
    $cmb->add_group_field($lp_custom_feature_group_id, array(
        'name' => __('Value', 'demo-core'),
        'desc' => __('Add your custom course feature label value', 'demo-core'),
        'id'   => 'lp_custom_feature_group_value',
        'type' => 'text',
    ));
}

// The events calender metabox
add_action('cmb2_admin_init', 'demo_tribe_events_map_metabox');
function demo_tribe_events_map_metabox()
{
    $prefix               = '_demo_';
    $cmb_tribe_events_map = new_cmb2_box(array(
        'id'           => $prefix . 'tribe_events_metabox',
        'title'        => __('Location Maps', 'demo-core'),
        'object_types' => array('tribe_events'), // Post type
        'context'      => 'normal',
        'priority'     => 'high',
        'show_names'   => true, // Show field names on the left
    ));
   $cmb_tribe_events_map->add_field(array(
        'name' => 'Add Intro Video URL',
        'id'   => 'demo_tribe_events_video',
        'type' => 'oembed',
    ));
    $cmb_tribe_events_map->add_field(array(
        'name' => __('Google Maps HTML Code', 'demo-core'),
        'desc' => 'Add your google maps HTML code', 'demo-core',
        'id'   => 'demo_cmb2_tribe_events_map_html_code',
        'type' => 'textarea_code',
    ));
}

// Demo course features metabox
add_action('cmb2_admin_init', 'demo_ld_course_features_metabox');
function demo_ld_course_features_metabox()
{
    $prefix                = '_demo_';
    $cmb_ld_course_metabox = new_cmb2_box(array(
        'id'           => $prefix . 'demo_ld_course_metabox',
        'title'        => __('<span>Course Options</span>', 'demo-core'),
        'object_types' => array('sfwd-courses', 'groups'), // Post type
        'context'      => 'normal',
        'priority'     => 'high',
        'show_names'   => true, // Show field names on the left
    ));
   $cmb_ld_course_metabox->add_field(array(
        'name' => 'Add Intro Video URL',
        'id'   => 'demo_ld_video',
        'type' => 'oembed',
    ));
    $cmb_ld_course_metabox->add_field(array(
        'name' => __('Custom Views Number', 'demo-core'),
        'desc' => __('Add your course custom views number', 'demo-core'),
        'id'   => 'custom_views_number',
        'type' => 'text',
    ));
    $cmb_ld_course_metabox->add_field(array(
        'name' => __('Batch Timing', 'demo-core'),
        'desc' => __('Add your course custom Batch Timing', 'demo-core'),
        'id'   => 'batch_timing',
        'type' => 'text',
    ));

}

// Page meta
add_action('cmb2_admin_init', 'demo_page_metabox');
function demo_page_metabox()
{

    $prefix = '_demo_';
    
    // Page Options
    $page_options = new_cmb2_box(
        array(
            'id'           => 'page_options',
            'title'        => __('<span>Page Options</span>', 'demo-core'),
            'object_types' => get_post_types(),
            'context'      => 'normal',
            'priority'     => 'core',
            'show_names'   => true,
            'fields'       => array(

                array(
                    'name'    => __('Page Primary Color', 'demo-core'),
                    'id'      => $prefix . 'page_primary_color',
                    'type'    => 'colorpicker',
                    'default' => ''
                ),

                array(
                    'name'    => __('Page Secondary Color', 'demo-core'),
                    'id'      => $prefix . 'page_secondary_color',
                    'type'    => 'colorpicker',
                    'default' => ''
                ),

                 array(
                    'name'    => __('Page Background', 'demo-core'),
                    'id'      => $prefix . 'page_bg_color',
                    'type'    => 'colorpicker',
                    'default' => ''
                ),

            ),
        )
    );
 
    // Header Options
    $page_header_options = new_cmb2_box(
        array(
            'id'           => 'page_header_options',
            'title'        => __('<span>Header Options</span>', 'demo-core'),
            'object_types' => get_post_types(),
            'context'      => 'normal',
            'priority'     => 'core',
            'show_names'   => true,
            'fields'       => array(

                array(
                    'name'    => __('Page Header', 'demo-core'),
                    'id'      => $prefix . 'page_header_enable',
                    'type'    => 'radio_inline',
                    'default' => 'enable',
                    'options' => array(
                        'enable'  => __('Enable', 'demo-core'),
                        'disable' => __('Disable', 'demo-core'),
                    ),
                ),

                  array(
                    'name'       => __('Page Title Background Image', 'demo-core'),
                    'id'         => $prefix . 'header_img',
                    'type'       => 'file',
                    'default'    => ''
                ),

                array(
                    'name'       => __('Header Type', 'demo-core'),
                    'id'         => $prefix . 'mb_customize_header_layout',
                    'type'       => 'select',
                    'default'    => 'enable',
                    'options'    => array(
                        'mb_theme_header'     => __('Default Theme Header', 'demo-core'),
                        'mb_elementor_header' => __('Elementor Header', 'demo-core'),
                    )
                ),

                array(
                    'name'       => __('Select Header', 'demo-core'),
                    'id'         => $prefix . 'mb_elementor_header',
                    'type'       => 'select',
                    'default'    => 'enable',
                    'options'    => demo_get_elementor_header()
                ),               

            ),
        )
    );

    // Sidebar Options
    $page_sidebar_options = new_cmb2_box(
        array(
            'id'           => 'page_sidebar_options',
            'title'        => __('<span>Sidebar Options</span>', 'demo-core'),
            'object_types' => array('page'), // Post type,
            'remove_box_wrap' => true,
            'context'      => 'side',
            'priority'     => 'high',
            'show_names'   => true,
            'fields'       => array(
 
                array(
                    'name'    => 'Sidebar Align',
                    'id'      => $prefix . 'sidebar_align',
                    'type'    => 'radio_inline',
                    'options' => array(
                        'none' => __('None', 'demo-core'),
                        'left' => __('Left Sidebar', 'demo-core'),
                        'right' => __('Right Sidebar', 'demo-core'),
                    ),
                    'default' => 'none',
                ), 
                array(
                    'name'    => __('Sidebar Sticky', 'demo-core'),
                    'id'      => $prefix . 'sidebar_sticky',
                    'type'    => 'radio_inline',
                    'default' => 'disable',
                    'options' => array(
                        'enable'  => __('Enable', 'demo-core'),
                        'disable' => __('Disable', 'demo-core'),
                    ),
                ), 
                array(
                    'name'    => 'Sidebar Width',
                    'id'      => $prefix . 'sidebar_width',
                    'type'    => 'radio_inline',
                    'options' => array(
                        '3' => __('25%', 'demo-core'),
                        '4' => __('33%', 'demo-core'),
                    ),
                    'default' => '3',
                ),                
                array(
                    'name'    => 'Sidebar Side Gap',
                    'id'      => $prefix . 'sidebar_side_gap',
                    'type'    => 'radio_inline',
                    'options' => array(
                        '5' => __('05px', 'demo-core'),
                        '10' => __('10px', 'demo-core'),
                        '15' => __('15px', 'demo-core'),
                        '20' => __('20px', 'demo-core'),
                        '25' => __('25px', 'demo-core'),
                        '30' => __('30px', 'demo-core'),
                        '35' => __('35px', 'demo-core'),
                        '40' => __('40px', 'demo-core'),
                        '45' => __('45px', 'demo-core'),
                        '50' => __('50px', 'demo-core'),
                    ),
                    'default' => '30',
                ),

            ),
        )
    );

    // Footer Options
    $page_footer_options = new_cmb2_box(
        array(
            'id'           => 'page_footer_options',
            'title'        => __('<span>Footer Options</span>', 'demo-core'),
            'object_types' => get_post_types(),
            'context'      => 'normal',
            'priority'     => 'core',
            'show_names'   => true,
            'fields'       => array(
 
                array(
                    'name'       => __('Footer Type', 'demo-core'),
                    'id'         => $prefix . 'mb_customize_footer_layout',
                    'type'       => 'select',
                    'default'    => 'enable',
                    'options'    => array(
                        'mb_theme_footer'     => __('Default Theme Footer', 'demo-core'),
                        'mb_elementor_footer' => __('Elementor Footer', 'demo-core'),
                    )
                ),

                array(
                    'name'       => __('Select Footer', 'demo-core'),
                    'id'         => $prefix . 'mb_elementor_footer',
                    'type'       => 'select',
                    'default'    => 'enable',
                    'options'    => demo_get_elementor_footer()
                ),

            ),
        )
    );


}