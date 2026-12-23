<?php
/**
 * Homepage: Elementor content takes precedence when the page is built with Elementor.
 *
 * @package Hoordad
 */
get_header();
?>
<main id="main-content">
<?php
while ( have_posts() ) :
	the_post();
	$elementor_data = get_post_meta( get_the_ID(), '_elementor_data', true );
	$has_elementor  = ! empty( $elementor_data ) && '[]' !== $elementor_data;
	if ( $has_elementor || trim( (string) get_the_content() ) ) :
	?>
		<div class="elementor-page-content"><?php the_content(); ?></div>
	<?php else : ?>
		<section class="hero-section">
			<div class="hero-pattern" aria-hidden="true"></div>
			<div class="container hero-layout">
				<div class="hero-copy">
					<span class="eyebrow"><i></i> همراه مسیر رشد و توسعه</span>
					<h1><?php echo esc_html( get_theme_mod( 'hoordad_hero_title', 'آموزش و راهکارهای تخصصی برای صنعت' ) ); ?></h1>
					<p><?php echo esc_html( get_theme_mod( 'hoordad_hero_text', 'از اتوماسیون صنعتی تا نگهداری و تعمیرات؛ دانش و تجربه را به راهکارهای کاربردی برای رشد و بهره‌وری تبدیل می‌کنیم.' ) ); ?></p>
					<div class="hero-actions">
						<a class="button button-primary" href="<?php echo esc_url( get_theme_mod( 'hoordad_hero_link', home_url( '/services/' ) ) ); ?>">آشنایی با خدمات <span aria-hidden="true">←</span></a>
						<a class="text-link" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">درباره هورداد</a>
					</div>
				</div>
				<div class="hero-visual" aria-hidden="true">
					<div class="visual-card visual-card-main"><span class="visual-kicker">HOORDAD</span><strong>رشد پایدار<br>با تصمیم‌های آگاهانه</strong><div class="visual-line"></div><small>دانش · تخصص · تجربه</small></div>
					<div class="visual-orbit orbit-one"></div><div class="visual-orbit orbit-two"></div>
					<div class="visual-stat"><b>01</b><span>نگاه راهبردی<br>به آینده</span></div>
				</div>
			</div>
			<div class="container hero-foot"><span>راهکارهای حرفه‌ای برای سازمان‌ها و کسب‌وکارها</span><span class="scroll-cue">کشف بیشتر <b>↓</b></span></div>
		</section>

		<section class="intro-section section-space">
			<div class="container intro-grid">
				<div><span class="eyebrow">درباره مجموعه</span><h2>دانش فنی برای<br><em>عملکردی مطمئن‌تر.</em></h2></div>
				<div class="intro-copy"><p><?php echo esc_html( get_theme_mod( 'hoordad_intro_text', 'هورداد با تمرکز بر آموزش‌های تخصصی صنعتی، اتوماسیون، هیدرولیک، پنوماتیک و مدیریت نگهداری و تعمیرات، به توسعه مهارت نیروی انسانی و بهبود عملکرد سازمان‌ها کمک می‌کند.' ) ); ?></p><a class="underlined-link" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">بیشتر درباره ما <span aria-hidden="true">←</span></a></div>
			</div>
		</section>

		<section class="services-section section-space">
			<div class="container">
				<div class="section-heading"><div><span class="eyebrow">حوزه‌های فعالیت</span><h2>راهکارهایی برای <em>حرکت رو به جلو</em></h2></div><a class="underlined-link" href="<?php echo esc_url( get_post_type_archive_link( 'hoordad_service' ) ); ?>">همه خدمات <span aria-hidden="true">←</span></a></div>
				<div class="service-grid">
					<?php
					$services = new WP_Query( array( 'post_type' => 'hoordad_service', 'posts_per_page' => 3, 'post_status' => 'publish' ) );
					if ( $services->have_posts() ) :
						$i = 0;
						while ( $services->have_posts() ) : $services->the_post(); $i++;
					?>
						<a class="service-card" href="<?php the_permalink(); ?>"><span class="card-number">۰<?php echo esc_html( $i ); ?></span><span class="card-arrow" aria-hidden="true">↗</span><h3><?php the_title(); ?></h3><p><?php echo esc_html( hoordad_excerpt( get_the_ID(), 20 ) ); ?></p><span class="card-more">مشاهده جزئیات <b>←</b></span></a>
					<?php endwhile; wp_reset_postdata(); else : ?>
						<div class="empty-state">خدمات مجموعه از بخش «خدمات» در پیشخوان وردپرس قابل افزودن هستند.</div>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<section class="feature-band">
			<div class="container feature-layout"><div><span class="eyebrow eyebrow-light">همراهی در مسیر تحول</span><h2>از شناخت مسئله<br>تا رسیدن به نتیجه</h2></div><p>هر سازمان مسیر و نیازهای منحصربه‌فرد خود را دارد. راهکار مؤثر از شنیدن، تحلیل و طراحی متناسب آغاز می‌شود.</p><a class="button button-light" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">شروع گفتگو <span aria-hidden="true">←</span></a></div>
		</section>

		<section class="courses-section section-space">
			<div class="container">
				<div class="section-heading"><div><span class="eyebrow">یادگیری و توانمندسازی</span><h2>دانش را به <em>مهارت تبدیل کنید</em></h2></div><a class="underlined-link" href="<?php echo esc_url( get_post_type_archive_link( 'hoordad_course' ) ); ?>">همه دوره‌ها <span aria-hidden="true">←</span></a></div>
				<div class="course-grid">
					<?php
					$courses = new WP_Query( array( 'post_type' => 'hoordad_course', 'posts_per_page' => 3, 'post_status' => 'publish' ) );
					if ( $courses->have_posts() ) :
						while ( $courses->have_posts() ) : $courses->the_post();
					?>
						<article class="course-card"><a class="course-image" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } else { echo '<span>HOORDAD</span>'; } ?></a><div class="course-content"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html( hoordad_excerpt( get_the_ID(), 18 ) ); ?></p><a class="card-more" href="<?php the_permalink(); ?>">اطلاعات بیشتر <b>←</b></a></div></article>
					<?php endwhile; wp_reset_postdata(); else : ?>
						<div class="empty-state">دوره‌های آموزشی از بخش «دوره‌های آموزشی» در پیشخوان قابل مدیریت هستند.</div>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<section class="news-section section-space">
			<div class="container">
				<div class="section-heading"><div><span class="eyebrow">تازه‌های هورداد</span><h2>خبرها و <em>دیدگاه‌ها</em></h2></div><a class="underlined-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' ) ); ?>">آرشیو مطالب <span aria-hidden="true">←</span></a></div>
				<div class="news-grid">
					<?php
					$news = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'post_status' => 'publish' ) );
					if ( $news->have_posts() ) :
						while ( $news->have_posts() ) : $news->the_post();
					?>
						<article class="news-card"><a class="news-thumb" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } else { echo '<span>یادداشت هورداد</span>'; } ?></a><div class="news-meta"><?php echo esc_html( get_the_date() ); ?> <span>•</span> <?php the_category( '، ' ); ?></div><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html( hoordad_excerpt( get_the_ID(), 22 ) ); ?></p><a class="card-more" href="<?php the_permalink(); ?>">ادامه مطلب <b>←</b></a></article>
					<?php endwhile; wp_reset_postdata(); else : ?>
						<div class="empty-state">نوشته‌های منتشرشده سایت در این بخش نمایش داده می‌شوند.</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
