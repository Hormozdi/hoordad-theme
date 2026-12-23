<?php
/**
 * Hoordad child theme functions.
 *
 * @package Hoordad
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HOORDAD_THEME_VERSION', '1.0.0' );
define( 'HOORDAD_THEME_DIR', get_stylesheet_directory() );
define( 'HOORDAD_THEME_URI', get_stylesheet_directory_uri() );

function hoordad_theme_setup() {
	load_child_theme_textdomain( 'hoordad', HOORDAD_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 64,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );

	register_nav_menus( array(
		'primary' => __( 'منوی اصلی', 'hoordad' ),
		'footer'  => __( 'منوی فوتر', 'hoordad' ),
	) );
}
add_action( 'after_setup_theme', 'hoordad_theme_setup', 20 );

function hoordad_enqueue_assets() {
	$css_path = HOORDAD_THEME_DIR . '/assets/css/theme.css';
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : HOORDAD_THEME_VERSION;

	wp_enqueue_style( 'hoordad-theme', HOORDAD_THEME_URI . '/assets/css/theme.css', array(), $css_ver );
	wp_enqueue_script( 'hoordad-theme', HOORDAD_THEME_URI . '/assets/js/theme.js', array(), HOORDAD_THEME_VERSION, true );

	if ( is_rtl() ) {
		wp_style_add_data( 'hoordad-theme', 'rtl', 'replace' );
	}
}
add_action( 'wp_enqueue_scripts', 'hoordad_enqueue_assets', 30 );

/**
 * Register editable content collections used by the homepage.
 */
function hoordad_register_content_types() {
	$types = array(
		'hoordad_service' => array( 'خدمات', 'خدمت', 'dashicons-screenoptions', true ),
		'hoordad_course'  => array( 'دوره‌های آموزشی', 'دوره آموزشی', 'dashicons-welcome-learn-more', true ),
		'hoordad_project' => array( 'پروژه‌ها', 'پروژه', 'dashicons-portfolio', true ),
		'hoordad_person'  => array( 'مدرسان و متخصصان', 'متخصص', 'dashicons-groups', true ),
	);

	foreach ( $types as $type => $data ) {
		register_post_type( $type, array(
			'labels' => array(
				'name'          => $data[0],
				'singular_name' => $data[1],
				'add_new_item'  => 'افزودن ' . $data[1],
				'edit_item'     => 'ویرایش ' . $data[1],
				'menu_name'     => $data[0],
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => $data[2],
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => $type ),
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		) );
	}
}
add_action( 'init', 'hoordad_register_content_types' );

/**
 * Add a small admin note explaining the intended Elementor workflow.
 */
function hoordad_admin_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) || ! isset( $_GET['activated'] ) ) {
		return;
	}
	echo '<div class="notice notice-info is-dismissible"><p>پوسته هورداد فعال شد. برای ساخت صفحه اصلی با المنتور، یک برگه بسازید و آن را از مسیر تنظیمات ← خواندن به‌عنوان صفحه نخست انتخاب کنید. اگر برگه محتوای المنتور داشته باشد، همان محتوا نمایش داده می‌شود.</p></div>';
}
add_action( 'admin_notices', 'hoordad_admin_notice' );

/**
 * Add theme-specific body class without interfering with parent theme.
 */
function hoordad_body_classes( $classes ) {
	$classes[] = 'hoordad-site';
	if ( is_front_page() ) {
		$classes[] = 'hoordad-front-page';
	}
	return $classes;
}
add_filter( 'body_class', 'hoordad_body_classes' );

/**
 * Safe excerpt helper for templates.
 */
function hoordad_excerpt( $post_id, $length = 22 ) {
	$text = get_the_excerpt( $post_id );
	$text = wp_strip_all_tags( $text );
	$words = preg_split( '/\s+/', $text );
	if ( count( $words ) > $length ) {
		$text = implode( ' ', array_slice( $words, 0, $length ) ) . '…';
	}
	return $text;
}
