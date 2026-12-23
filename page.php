<?php
/**
 * Default page template.
 *
 * @package Hoordad
 */
get_header();
?>
<main id="main-content" class="content-area">
	<?php while ( have_posts() ) : the_post(); ?>
		<header class="page-hero"><div class="container"><span class="eyebrow">هورداد</span><h1><?php the_title(); ?></h1></div></header>
		<div class="container page-content"><?php the_content(); wp_link_pages(); ?></div>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
