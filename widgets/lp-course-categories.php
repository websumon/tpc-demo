<?php

namespace DemoCore\LP\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Course_Categories extends \DemoCore\Widgets\Course_Categories {

	public function get_name() {
		return 'demo-lp-course-category';
	}

    public function get_title() {
        return __( 'LearnPress Course Category', 'demo-core' );
    }

    public function get_keywords() {
        return [ 'demo', 'category', 'learnpress', 'lms', 'taxonomy', 'categories' ];
    }
}