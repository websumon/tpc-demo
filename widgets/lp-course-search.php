<?php

namespace DemoCore\LP\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.

class Course_Search extends \DemoCore\Widgets\Course_Search {

	public function get_name() {
		return 'demo-lp-course-search';
	}

	public function get_title() {
		return __( 'Course Live Search(Ajax)', 'demo-core' );
	}

	public function get_keywords() {
		return [ 'demo', 'course', 'search', 'learnpress', 'form', 'course search' ];
	}
}