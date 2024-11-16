<?php

namespace DemoCore\SS\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Course_Categories extends \DemoCore\Widgets\Course_Categories { 

    public function get_name() {
        return 'demo-ss-course-category';
    }

    public function get_title() {
        return __( 'Sensei LMS Course Category', 'demo-core' );
    }

    public function get_keywords() {
        return [ 'demo', 'category', 'senseilms', 'sensei lms', 'lms', 'taxonomy', 'categories' ];
    }

    protected $taxomy_name = 'course-category';
}