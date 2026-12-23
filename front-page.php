<?php
/**
 * Static, mobile-first homepage for Hoordad.
 *
 * @package Hoordad
 */
get_header();
?>
<main id="main-content" class="hoordad-home">
	<section class="hh-hero">
		<div class="hh-hero-image" role="img" aria-label="مهندسان در حال بررسی تجهیزات و فرایندهای صنعتی"></div>
		<div class="hh-hero-shade"></div>
		<div class="container hh-hero-inner">
			<div class="hh-hero-copy">
				<span class="hh-kicker"><i></i> آموزش، مهندسی و مشاوره صنعتی</span>
				<h1>دانش تخصصی؛<br><em>راهکار عملی برای صنعت</em></h1>
				<p>هورداد با بیش از ۱۶ سال تجربه، در کنار سازمان‌ها و صنایع است؛ از آموزش نیروی انسانی و توسعه مهارت‌های فنی تا مشاوره مهندسی، نگهداری و تعمیرات و اجرای راهکارهای صنعتی.</p>
				<div class="hh-hero-actions">
					<a class="hh-button hh-button-primary" href="#services">آشنایی با خدمات <span>←</span></a>
					<a class="hh-button hh-button-ghost" href="tel:02188531259">تماس با هورداد</a>
				</div>
				<div class="hh-hero-proof"><span class="hh-proof-mark">۱۶+</span><span>سال تجربه در آموزش و خدمات تخصصی سازمان‌ها و صنایع</span></div>
			</div>
			<div class="hh-hero-caption"><span>HOORDAD</span><b>توانمندسازی نیروی انسانی<br>و بهبود عملکرد صنعتی</b></div>
		</div>
		<a class="hh-scroll" href="#about" aria-label="رفتن به بخش معرفی">↓</a>
	</section>

	<section class="hh-intro" id="about">
		<div class="container hh-intro-grid">
			<div class="hh-section-label"><span>درباره هورداد</span><b>01</b></div>
			<div class="hh-intro-content">
				<h2>از یادگیری تا اجرا،<br><em>همراهِ توسعه صنعت</em></h2>
				<p>ما باور داریم توسعه پایدار صنعت از ترکیب دانش به‌روز، مهارت عملی و تصمیم‌گیری مهندسی آغاز می‌شود. هورداد با تکیه بر تجربه آموزشی و تخصص فنی، خدمات خود را متناسب با نیاز واقعی سازمان‌ها طراحی و اجرا می‌کند.</p>
				<div class="hh-inline-facts"><span><b>۱۶ سال</b> سابقه فعالیت</span><span><b>سازمانی</b> و صنعتی</span><span><b>کاربردی</b> و مسئله‌محور</span></div>
			</div>
			<div class="hh-intro-photo"><img src="https://images.unsplash.com/photo-1748256223955-5d5eb7fe7893?auto=format&fit=crop&w=760&q=72&fm=webp" alt="کارشناس فنی در محیط صنعتی" loading="lazy"><span>تخصصی برای نیازهای واقعی صنعت</span></div>
		</div>
	</section>

	<section class="hh-services" id="services">
		<div class="container">
			<div class="hh-section-head">
				<div><span class="hh-overline">آنچه ارائه می‌کنیم</span><h2>خدمات هورداد</h2><p>راهکارهایی یکپارچه برای ارتقای دانش، مهارت و بهره‌وری سازمان</p></div>
				<span class="hh-section-index">02 / SERVICES</span>
			</div>
			<div class="hh-service-grid">
				<a class="hh-service-card hh-service-featured" href="<?php echo esc_url( '#contact' ); ?>">
					<div class="hh-service-image"><img src="https://images.unsplash.com/photo-1581092580497-e0d23cbdf1dc?auto=format&fit=crop&w=760&q=72&fm=webp" alt="تجهیزات و فرایندهای مهندسی صنعتی" loading="lazy"></div>
					<div class="hh-service-body"><span class="hh-card-number">۰۱</span><h3>آموزش فنی و مهندسی</h3><p>هیدرولیک، پنوماتیک، پمپ و کمپرسور، گیربکس، چیلر صنعتی، برق، ابزار دقیق و PLC.</p><b>جزئیات و مشاوره <i>←</i></b></div>
				</a>
				<a class="hh-service-card" href="<?php echo esc_url( '#contact' ); ?>"><div class="hh-service-image"><img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=760&q=72&fm=webp" alt="کارشناس در حال بررسی و تعمیر تجهیزات صنعتی" loading="lazy" decoding="async"></div><div class="hh-service-body"><span class="hh-card-number">۰۲</span><h3>نگهداری و تعمیرات</h3><p>استقرار و بهبود سیستم‌های نگهداری و تعمیرات و مدیریت دارایی‌های فیزیکی.</p><b>جزئیات و مشاوره <i>←</i></b></div></a>
				<a class="hh-service-card" href="<?php echo esc_url( '#contact' ); ?>"><div class="hh-service-image"><img src="https://images.unsplash.com/photo-1581092335878-2d9ff86ca2bf?auto=format&fit=crop&w=760&q=72&fm=webp" alt="تابلو برق و سامانه کنترل اتوماسیون صنعتی" loading="lazy" decoding="async"></div><div class="hh-service-body"><span class="hh-card-number">۰۳</span><h3>اتوماسیون و مشاوره مهندسی</h3><p>مشاوره و اجرای پروژه‌های هیدرولیک، پنوماتیک، PLC و راهکارهای مهندسی صنعتی.</p><b>جزئیات و مشاوره <i>←</i></b></div></a>
				<a class="hh-service-card" href="<?php echo esc_url( '#contact' ); ?>"><div class="hh-service-image"><img src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=760&q=72&fm=webp" alt="همکاری و آموزش تیمی در محیط سازمانی" loading="lazy" decoding="async"></div><div class="hh-service-body"><span class="hh-card-number">۰۴</span><h3>آموزش‌های مدیریتی و سازمانی</h3><p>دوره‌های مدیریت، منابع انسانی، امور اداری، تشریفات و توسعه توانمندی‌های سازمانی.</p><b>جزئیات و مشاوره <i>←</i></b></div></a>
				<a class="hh-service-card" href="<?php echo esc_url( '#contact' ); ?>"><div class="hh-service-image"><img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=760&q=72&fm=webp" alt="رعایت اصول ایمنی و تجهیزات حفاظت فردی در کارگاه" loading="lazy" decoding="async"></div><div class="hh-service-body"><span class="hh-card-number">۰۵</span><h3>ایمنی، مالی و بازرگانی</h3><p>آموزش‌های ایمنی، بهداشت و آتش‌نشانی، مالی و حسابداری، بازرگانی و بازاریابی.</p><b>جزئیات و مشاوره <i>←</i></b></div></a>
				<a class="hh-service-card" href="<?php echo esc_url( '#contact' ); ?>"><div class="hh-service-image"><img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=760&q=72&fm=webp" alt="بررسی نقشه‌ها و برنامه‌ریزی طرح مهندسی" loading="lazy" decoding="async"></div><div class="hh-service-body"><span class="hh-card-number">۰۶</span><h3>مطالعات و طرح‌های صنعتی</h3><p>تهیه طرح توجیهی و امکان‌سنجی پروژه‌های صنعتی و معدنی برای ارائه به بانک و دریافت تسهیلات.</p><b>جزئیات و مشاوره <i>←</i></b></div></a>
			</div>
		</div>
	</section>

	<section class="hh-training">
		<div class="hh-training-photo"><img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1100&q=72&fm=webp" alt="آموزش و کار عملی در محیط فنی" loading="lazy"></div>
		<div class="hh-training-copy">
			<span class="hh-overline hh-overline-light">آموزش اثربخش برای سازمان‌ها</span>
			<h2>یادگیری وقتی ارزشمند است<br>که به مهارت تبدیل شود.</h2>
			<p>دوره‌های هورداد با توجه به نیازهای شغلی و عملیاتی طراحی می‌شوند؛ با تمرکز بر انتقال تجربه، شناخت تجهیزات و توانایی به‌کارگیری آموخته‌ها در محیط کار.</p>
			<ul><li>دوره‌های تخصصی و کاربردی</li><li>آموزش متناسب با نیاز هر سازمان</li><li>اساتید و کارشناسان باتجربه</li></ul>
			<a class="hh-button hh-button-light" href="<?php echo esc_url( '#contact' ); ?>">دریافت فهرست دوره‌ها <span>←</span></a>
		</div>
	</section>

	<section class="hh-credentials">
		<div class="container">
			<div class="hh-section-head">
				<div><span class="hh-overline">تجربه و اعتبار</span><h2>اعتماد، حاصل همکاری مستمر</h2><p>بخشی از سوابق و همکاری‌های آموزشی هورداد</p></div>
				<span class="hh-section-index">03 / EXPERIENCE</span>
			</div>
			<div class="hh-credential-grid">
				<div class="hh-credential"><b>۱۶+</b><span>سال سابقه فعالیت آموزشی و تخصصی</span></div>
				<div class="hh-credential"><strong>سازمان آموزش فنی‌وحرفه‌ای</strong><span>دارای پروانه بهره‌برداری آموزشکده</span></div>
				<div class="hh-credential"><strong>المپیاد جهانی مکاترونیک</strong><span>انتخاب به‌عنوان پایلوت آموزش و آمادگی</span></div>
				<div class="hh-credential"><strong>صنعت نفت و خودروسازی</strong><span>سوابق همکاری آموزشی با مرکز آموزش نفت محمودآباد و دریافت تقدیرنامه از سایپا</span></div>
			</div>
		</div>
	</section>

	<section class="hh-contact" id="contact">
		<div class="container hh-contact-inner">
			<div><span class="hh-overline hh-overline-light">همکاری با هورداد</span><h2>برای نیاز آموزشی یا مسئله فنی سازمانتان، گفتگو را آغاز کنید.</h2><p>کارشناسان هورداد آماده‌اند تا درباره دوره‌ها، خدمات مهندسی و مشاوره صنعتی راهنمایی‌تان کنند.</p></div>
			<div class="hh-contact-actions"><a class="hh-button hh-button-light" href="tel:02188531259">۰۲۱ ـ ۸۸۵۳۱۲۵۹ <span>←</span></a><a href="mailto:info@hoordad.net">INFO@HOORDAD.NET</a></div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
