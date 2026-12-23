<?php
/**
 * Site header with Elementor Theme Builder support.
 *
 * @package Hoordad
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content">رفتن به محتوای اصلی</a>
<?php
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) :
?>
<header class="site-header">
	<div class="container header-inner">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="brand-text" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="brand-mark" aria-hidden="true">هـ</span>
					<span><strong><?php bloginfo( 'name' ); ?></strong><small><?php bloginfo( 'description' ); ?></small></span>
				</a>
			<?php endif; ?>
		</div>
		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
			<span></span><span></span><span></span><b class="screen-reader-text">باز کردن منو</b>
		</button>
		<nav id="primary-navigation" class="primary-navigation" aria-label="منوی اصلی">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'primary-menu', 'fallback_cb' => 'hoordad_primary_menu_fallback', 'depth' => 2 ) ); ?>
			<a class="header-cta" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">درخواست مشاوره <span aria-hidden="true">←</span></a>
		</nav>
	</div>
</header>
<?php endif; ?>
