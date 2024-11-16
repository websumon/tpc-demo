<?php

 if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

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

                        echo '<span class="course-lessons"><i class="flaticon-book"></i>';
                            echo esc_html( $block_data['lessons'] );
                            _e( ' Lessons', 'demo' );
                        echo '</span>';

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