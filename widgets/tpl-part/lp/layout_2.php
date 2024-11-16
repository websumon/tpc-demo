<?php
 if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

    $settings   = $this->get_settings_for_display();

    // $lp_course_archive_style = '2';
    // $lp_course_archive_clm = $settings['posts_column'];
    // $lp_archive_media_show = $settings['media_show'];
    // $lp_cat_show = $settings['show_cat'];
    // $lp_price_show = $settings['show_price'];
    // $lp_review_show = $settings['show_review'];
    // $lp_review_text_show =  $settings['show_review_text'];
    // $lp_instructor_img_on_off = $settings['show_author_avator'];
    // $lp_instructor_name_on_off = $settings['show_author_name'];
    // $lp_archive_title_show = $settings['show_title'];
    // $lp_excerpt_show =  $settings['show_excerpt'];
    // $lp_enroll_show =  $settings['show_enroll'];
    // $lp_lesson_show =  $settings['show_lesson'];
    // $lp_quiz_show =  $settings['show_quiz'];
    // // $lp_level_show =  $settings['show_level'];
    // // $lp_wishlist_show =  $settings['show_wishlist'];
    
    // if ($settings['posts_column'] == '12') : 
    //     $lp_course_archive_clm = '1';
    // elseif ($settings['posts_column'] == '6') : 
    //     $lp_course_archive_clm = '2';
    // elseif ($settings['posts_column'] == '4') : 
    //     $lp_course_archive_clm = '3';
    // elseif ($settings['posts_column'] == '3') :
    //     $lp_course_archive_clm = '4';
    // elseif ($settings['course_style'] == '2') :
    //     $lp_course_archive_clm = '6';
    // endif; 


echo '<div class="demo-course layout__' . esc_attr( $block_data['style'] ) . '">';
    echo '<div class="course__container">';
        echo '<div class="course__media">';
            echo '<a class="course-thumb" href="' . esc_url( get_the_permalink() ) . '">';
                echo '<img class="w-100" src="' . esc_url( $block_data['thumb_url'] ) . '" alt="' . esc_attr( demo_thumbanil_alt_text( get_post_thumbnail_id( get_the_id() ) ) ). '">';
            echo '</a>';

            echo '<div class="course__meta-top">';
                get_template_part( 'learnpress/tpl-part/category'); 

                demo_lp_wishlist_icon( get_the_ID() );
            echo '</div>';

        echo '</div>';

        echo '<div class="course__content">';
            echo '<div class="course__content--info">';

                if ( class_exists( 'LP_Addon_Course_Review_Preload' ) ) :
                    echo '<div class="demo-course-rate">';
                        demo_lp_course_ratings();
                    echo '</div>';
                endif;

            echo '<div class="course__title--info">';
                echo demo_get_title();
            echo '</div>';

            ?>
                    <div class="author__name <?php echo esc_attr( $block_data['style'] ) == '1' ? ' tpc_mt_15' : ''; ?>">
                        <?php          
                          //  if ( $lp_instructor_img_on_off ) {
                                get_template_part( 'learnpress/tpl-part/author_avator'); 
                           // } 
                           // if ( $lp_instructor_name_on_off ) {
                                get_template_part( 'learnpress/tpl-part/author_name'); 
                            //}  
                        ?>
                    </div>  

            <?php

            echo '</div>';

            echo '<div class="course__border"></div>';
                echo '<div class="course__content--meta">';
                    echo '<div class="course__meta-left">';

echo '<span class="course-enroll"><i class="flaticon-user"></i>';
    echo esc_html( $block_data['enrolled'] );
    _e( ' Students', 'demo' );
echo '</span>';

                    //   get_template_part( 'learnpress/tpl-part/students');
                  //     get_template_part( 'learnpress/tpl-part/lesson');

                        // echo '<span class="course-quiz"><i class="flaticon-book"></i>';
                        //      get_template_part( 'learnpress/tpl-part/quiz');
                        //     _e( ' quiz', 'demo' );
                        // echo '</span>';
                    
                    echo '</div>';

                    echo '<div class="course__meta-right">';
                        echo '<div class="price__1">';
                           get_template_part( 'learnpress/tpl-part/price');
                        echo '</div>';
                    echo '</div>';

                echo '</div>';
        echo '</div>';
    echo '</div>';


echo '</div>';