<?php

namespace DemoCore\TL\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Course_Categories extends \DemoCore\Widgets\Course_Categories { 

    public function get_name() {
        return 'demo-tl-course-category';
    }

    public function get_title() {
        return __( 'Tutor LMS Course Category', 'demo-core' );
    }

    public function get_keywords() {
        return [ 'demo', 'category', 'tutorlms', 'tutor lms', 'lms', 'taxonomy', 'categories' ];
    }

    protected $taxomy_name = 'course-category';
}