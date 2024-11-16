<?php
$event = new WPEMS_Event( get_the_ID() );


    echo '<div class="demo-single-event">';
    //echo '<span>';

    if ( $start_time ) :
        echo '<span class="demo-event-date">';
            echo '<i class="far fa-calendar-alt"></i>' . esc_html( wp_date( get_option( 'date_format' ), $start_time ) );
        echo '</span>';

    endif;

        echo '<span class="demo-event-time">';
            echo '<i class="far fa-clock"></i>' . esc_html( $time_start );
        echo '</span>';

        the_title( '<h4><a href="' . esc_url( get_the_permalink() ) . '">', '</a></h4>' );

        if ( $location ) :
            echo '<span class="demo-event-location">';
                echo '<i class="flaticon-pin"></i>' . esc_html( $location );
            echo '</span>';
        endif;


     //echo '</span>';
    echo '</div>';


