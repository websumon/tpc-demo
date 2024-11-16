<?php

namespace DemoCore\LD\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Course_Categories extends \DemoCore\Widgets\Course_Categories { 

    public function get_name() {
        return 'demo-ld-course-category';
    }

    public function get_title() {
        return __( 'LearnDash Course Category', 'demo-core' );
    }

    public function get_keywords() {
        return [ 'demo', 'category', 'learndash', 'lms', 'taxonomy', 'categories' ];
    }

    protected $taxomy_name = 'ld_course_category';
}