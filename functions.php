<?php
/**
 * Hoordad child theme functions.
 *
 * @package Hoordad
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'HOORDAD_THEME_VERSION', '2.0.0' );
define( 'HOORDAD_THEME_DIR', get_stylesheet_directory() );
define( 'HOORDAD_THEME_URI', get_stylesheet_directory_uri() );

require_once HOORDAD_THEME_DIR . '/inc/github-updater.php';

function hoordad_theme_setup() {
	load_child_theme_textdomain( 'hoordad', HOORDAD_THEME_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 64, 'width' => 220, 'flex-height' => true, 'flex-width' => true ) );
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


/**
 * Consistent fallback menus when no WordPress menu is assigned.
 * Keep the same CSS classes as registered menus so desktop and mobile
 * navigation remain styled and functional.
 */
function hoordad_primary_menu_fallback() {
	wp_page_menu( array(
		'menu_class'  => 'primary-menu',
		'container'   => false,
		'echo'        => true,
		'depth'       => 2,
		'show_home'   => false,
	) );
}

function hoordad_footer_menu_fallback() {
	wp_page_menu( array(
		'menu_class'  => 'footer-menu',
		'container'   => false,
		'echo'        => true,
		'depth'       => 1,
		'show_home'   => false,
	) );
}

function hoordad_enqueue_assets() {
	$css_path = HOORDAD_THEME_DIR . '/assets/css/theme.css';
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : HOORDAD_THEME_VERSION;
	wp_enqueue_style( 'hoordad-theme', HOORDAD_THEME_URI . '/assets/css/theme.css', array(), $css_ver );

	$js_path = HOORDAD_THEME_DIR . '/assets/js/theme.js';
	$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : HOORDAD_THEME_VERSION;
	wp_enqueue_script( 'hoordad-theme', HOORDAD_THEME_URI . '/assets/js/theme.js', array(), $js_ver, true );
}
add_action( 'wp_enqueue_scripts', 'hoordad_enqueue_assets', 30 );

/** Register editable content collections used by the homepage. */
function hoordad_register_content_types() {
	$types = array(
		'hoordad_service' => array( 'خدمات', 'خدمت', 'dashicons-screenoptions', 'services' ),
		'hoordad_course'  => array( 'دوره‌های آموزشی', 'دوره آموزشی', 'dashicons-welcome-learn-more', 'courses' ),
		'hoordad_project' => array( 'پروژه‌ها', 'پروژه', 'dashicons-portfolio', 'projects' ),
		'hoordad_person'  => array( 'مدرسان و متخصصان', 'متخصص', 'dashicons-groups', 'instructors' ),
	);
	foreach ( $types as $type => $data ) {
		register_post_type( $type, array(
			'labels' => array(
				'name' => $data[0],
				'singular_name' => $data[1],
				'add_new_item' => 'افزودن ' . $data[1],
				'edit_item' => 'ویرایش ' . $data[1],
				'menu_name' => $data[0],
			),
			'public' => true,
			'has_archive' => true,
			'menu_icon' => $data[2],
			'show_in_rest' => true,
			'rewrite' => array( 'slug' => $data[3] ),
			'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		) );
	}
}
add_action( 'init', 'hoordad_register_content_types' );

/** Homepage text controls. */
function hoordad_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'hoordad_homepage', array(
		'title' => 'محتوای صفحه اصلی هورداد',
		'priority' => 35,
	) );
	$fields = array(
		'hoordad_hero_title' => array( 'عنوان اصلی', 'text', 'آموزش و راهکارهای تخصصی برای صنعت' ),
		'hoordad_hero_text' => array( 'متن معرفی اصلی', 'textarea', 'از اتوماسیون صنعتی تا نگهداری و تعمیرات؛ دانش و تجربه را به راهکارهای کاربردی برای رشد و بهره‌وری تبدیل می‌کنیم.' ),
		'hoordad_hero_link' => array( 'لینک دکمه اصلی', 'url', home_url( '/services/' ) ),
		'hoordad_intro_text' => array( 'متن معرفی مجموعه', 'textarea', 'هورداد با تمرکز بر آموزش‌های تخصصی صنعتی، اتوماسیون، هیدرولیک، پنوماتیک و مدیریت نگهداری و تعمیرات، به توسعه مهارت نیروی انسانی و بهبود عملکرد سازمان‌ها کمک می‌کند.' ),
	);
	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting( $id, array( 'default' => $field[2], 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'refresh' ) );
		if ( 'textarea' === $field[1] ) {
			$wp_customize->get_setting( $id )->sanitize_callback = 'sanitize_textarea_field';
		} elseif ( 'url' === $field[1] ) {
			$wp_customize->get_setting( $id )->sanitize_callback = 'esc_url_raw';
		}
		$wp_customize->add_control( $id, array(
			'label' => $field[0],
			'section' => 'hoordad_homepage',
			'type' => $field[1],
		) );
	}
}
add_action( 'customize_register', 'hoordad_customize_register' );

function hoordad_admin_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) || ! isset( $_GET['activated'] ) ) { return; }
	echo '<div class="notice notice-info is-dismissible"><p>پوسته هورداد فعال شد. برای استفاده از طراحی آماده، صفحه اصلی را خالی بگذارید. برای طراحی با المنتور، محتوای همان برگه را با المنتور بسازید؛ هدر و فوتر پوسته با Theme Builder المنتور نیز سازگار هستند.</p></div>';
}
add_action( 'admin_notices', 'hoordad_admin_notice' );

function hoordad_body_classes( $classes ) {
	$classes[] = 'hoordad-site';
	if ( is_front_page() ) { $classes[] = 'hoordad-front-page'; }
	return $classes;
}
add_filter( 'body_class', 'hoordad_body_classes' );

function hoordad_excerpt( $post_id, $length = 22 ) {
	$text = wp_strip_all_tags( get_the_excerpt( $post_id ) );
	$words = preg_split( '/\s+/', $text );
	if ( count( $words ) > $length ) {
		$text = implode( ' ', array_slice( $words, 0, $length ) ) . '…';
	}
	return $text;
}
