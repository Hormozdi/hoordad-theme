<?php
/**
 * Elementor widget that renders the original Hoordad homepage.
 *
 * @package Hoordad
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Hoordad_Elementor_Homepage_Widget extends \\Elementor\\Widget_Base {
	public function get_name() {
		return 'hoordad_homepage';
	}

	public function get_title() {
		return 'صفحه اصلی هورداد';
	}

	public function get_icon() {
		return 'eicon-home';
	}

	public function get_categories() {
		return array( 'general' );
	}

	public function get_keywords() {
		return array( 'hoordad', 'homepage', 'صفحه اصلی', 'هورداد' );
	}

	protected function render() {
		$template = HOORDAD_THEME_DIR . '/template-parts/homepage-content.php';
		if ( file_exists( $template ) ) {
			include $template;
		}
	}
}
