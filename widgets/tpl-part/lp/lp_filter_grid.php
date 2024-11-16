<?php

    $settings   = $this->get_settings_for_display();

    if (class_exists('LearnPress') ) : // Check lp lms active

?>

    <div <?php echo $this->get_render_attribute_string( 'demo_posts_column' ); ?> >

        <?php 
            learn_press_get_template( 'custom/course-block/blocks.php', compact( 'block_data' ) );
            ?>

    </div>
<?php endif; ?>