<?php

namespace DemoCore\LD\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.

class Course_Search extends \DemoCore\Widgets\Course_Search {

	public function get_name() {
		return 'demo-ld-course-search';
	}

	public function get_title() {
		return __( 'Course Live Search(Ajax)( LearnDash )', 'demo-core' );
	}

	public function get_keywords() {
		return [ 'demo', 'course', 'search', 'form', 'course search', 'LearnDash', 'lms', 'LearnDash lms' ];
	}

    protected $post_type = 'sfwd-courses';
}