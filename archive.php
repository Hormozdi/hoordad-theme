<?php
/**
 * Archive template.
 *
 * @package Hoordad
 */
get_header();
?>
<main id="main-content" class="content-area">
	<header class="page-hero"><div class="container"><span class="eyebrow">هورداد</span><h1><?php the_archive_title(); ?></h1><?php the_archive_description( '<div class="archive-description">', '</div>' ); ?></div></header>
	<div class="container archive-grid">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'archive-card' ); ?>>
				<a class="archive-thumb" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } else { echo '<span>HOORDAD</span>'; } ?></a>
				<div class="archive-card-content"><span class="news-meta"><?php echo esc_html( get_the_date() ); ?></span><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html( hoordad_excerpt( get_the_ID(), 24 ) ); ?></p><a class="card-more" href="<?php the_permalink(); ?>">ادامه مطلب <b>←</b></a></div>
			</article>
		<?php endwhile; the_posts_pagination(); else : ?><p>محتوایی برای نمایش وجود ندارد.</p><?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
