<?php
/**
 * Single post template.
 *
 * @package Hoordad
 */
get_header();
?>
<main id="main-content" class="content-area">
	<?php while ( have_posts() ) : the_post(); ?>
		<header class="page-hero"><div class="container"><span class="eyebrow"><?php echo esc_html( get_the_date() ); ?></span><h1><?php the_title(); ?></h1></div></header>
		<article <?php post_class( 'container article-content' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?><div class="article-featured"><?php the_post_thumbnail( 'full' ); ?></div><?php endif; ?>
			<div class="entry-content"><?php the_content(); wp_link_pages(); ?></div>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
