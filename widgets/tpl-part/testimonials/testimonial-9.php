<?php
use \Elementor\Group_Control_Image_Size;


// echo '<div '.$this->get_render_attribute_string( 'testimonial_area_attr' ).'>';
//     foreach ($settings['demo_testimonial_list'] as $testimonial){
        echo '<div class="demo-testi-single layout-9">';


            echo '<div class="testi-content">';
                if( !empty($testimonial['client_say']) ){
                    echo '<p class="client-say">'.esc_html__( $testimonial['client_say'], 'demo-core' ).'</p>';
                }
            echo '</div>';

            echo '<div class="testi-thum-degree-wrap">';
                if( !empty($testimonial['client_image']['url']) ){
                    echo '<div class="testi-img">'.Group_Control_Image_Size::get_attachment_image_html( $testimonial, 'client_imagesize', 'client_image' ).'</div>';
                }

                echo '<div class="testi-name-degree">';
                    if( !empty($testimonial['client_name']) ){
                        echo '<h6 class="name">'.esc_html__( $testimonial['client_name'], 'demo-core' ).'</h6>';
                    }
                    if( !empty($testimonial['client_designation']) ){
                            echo '<p class="degree">'.esc_html__( $testimonial['client_designation'], 'demo-core' ).'</p>';
                    }
                echo '</div>';
            echo '</div>';
            
        echo '</div>';
//     };
// echo '</div>';