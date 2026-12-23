<?php
/**
 * Site footer with Elementor Theme Builder support.
 *
 * @package Hoordad
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) :
?>
<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-about">
			<a class="footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
		</div>
		<?php if ( has_nav_menu( 'footer' ) ) : ?>
		<div class="footer-links">
			<h2>دسترسی سریع</h2>
			<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer-menu', 'fallback_cb' => false ) ); ?>
		</div>
		<?php endif; ?>
		<div class="footer-contact">
			<h2>ارتباط با هورداد</h2>
			<p>برای آشنایی بیشتر با خدمات و همکاری، با ما در ارتباط باشید.</p>
			<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">تماس با ما <span aria-hidden="true">←</span></a>
		</div>
	</div>
	<div class="footer-bottom">
		<div class="container"><span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> تمامی حقوق محفوظ است.</span><span>طراحی و توسعه با وردپرس</span></div>
	</div>
</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
