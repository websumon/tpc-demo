<?php

namespace DemoCore\MS\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Course_Categories extends \DemoCore\Widgets\Course_Categories { 

    public function get_name() {
        return 'demo-ms-course-category';
    }

    public function get_title() {
        return __( 'MasterStudy LMS Course Category', 'demo-core' );
    }

    public function get_keywords() {
        return [ 'demo', 'category', 'masterstudylms', 'master study lms', 'lms', 'taxonomy', 'categories' ];
    }

    protected $taxomy_name = 'stm_lms_course_taxonomy';
}