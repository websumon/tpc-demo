<?php

namespace DemoCore\LL\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Course_Categories extends \DemoCore\Widgets\Course_Categories { 

    public function get_name() {
        return 'demo-ll-course-category';
    }

    public function get_title() {
        return __( 'Lifter LMS Course Category', 'demo-core' );
    }

    public function get_keywords() {
        return [ 'demo', 'category', 'lifterlms', 'lifter lms', 'lms', 'taxonomy', 'categories' ];
    }

    protected $taxomy_name = 'course_cat';
}