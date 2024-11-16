<?php
use \Elementor\Group_Control_Image_Size;

$cat_link_url = $cat_carousel['link']['url'];
$is_external = ($cat_carousel['link']['is_external']) ? ('target="_blank"'): (''); 
$link_tag = ($cat_carousel['link']['url']) ? ('<a href="'.esc_url($cat_link_url).'" '.$is_external.'>'): ('');
$link_end_tag = ($cat_carousel['link']['url']) ? ('</a>'): ('');

    echo '<div class="demo-icon-category">';
        echo '<div class="single-category text-center" style="background: '.esc_attr__($cat_carousel['bg_colors']).'">';
            echo $link_tag;
                echo Group_Control_Image_Size::get_attachment_image_html($cat_carousel, 'carosul_imagesize', 'carosul_image');
            echo $link_end_tag;

            echo $link_tag;
                echo '<h3 class="icon-category-title" style="color:'.esc_attr__($cat_carousel['title_colors']).'">';
                    echo $cat_carousel['carosul_image_title'];
                echo '</h3>';
            echo $link_end_tag;

        echo '</div>';
    echo '</div>';

?>