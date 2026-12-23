<?php
/**
 * Homepage template. Uses Elementor content when the page is built with Elementor;
 * otherwise preserves the original Hoordad homepage automatically.
 *
 * @package Hoordad
 */
get_header();

$hoordad_elementor_page = false;
if ( did_action( 'elementor/loaded' ) && class_exists( '\\Elementor\\Plugin' ) ) {
	$document = \Elementor\Plugin::$instance->documents->get( get_queried_object_id() );
	$hoordad_elementor_page = $document && $document->is_built_with_elementor();
}

if ( $hoordad_elementor_page ) {
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
} else {
	include HOORDAD_THEME_DIR . '/template-parts/homepage-content.php';
}

get_footer();
