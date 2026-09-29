<?php
/**
 * Home — cinematic hero, selected works, services, latest insights.
 */
get_header();
$works = array_slice( morrow_works(), 0, 2 );
$posts = array_slice( morrow_insights(), 0, 2 );
?>
<main id="main">
	<section class="cinematic-hero">
		<div class="hero-media" aria-hidden="true"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/hero-dream.jpg' ) ); ?>" alt="" fetchpriority="high" decoding="async"></div>
		<div class="shell cinematic-inner">
			<div class="cinematic-top"><span class="eyebrow">Independent creative studio</span><span class="hero-frame">MORROW / VISUAL STUDY 001</span></div>
			<div class="cinematic-center">
				<h1 class="cinematic-title">Make<br>tomorrow<br><em>move.</em></h1>
				<p class="cinematic-lead">브랜드의 내일을 말하는 방식.<br>우리는 그 다음 장면을 디자인합니다.</p>
			</div>
			<div class="cinematic-bottom">
				<a class="cinematic-cta" href="<?php echo esc_url( morrow_url( '/works/' ) ); ?>"><span>Explore our work</span><span aria-hidden="true">↗</span></a>
				<span class="cinematic-scroll">SCROLL TO EXPLORE <span aria-hidden="true">↓</span></span>
				<a class="cinematic-down" href="#intro" aria-label="소개 영역으로 이동">↓</a>
			</div>
		</div>
	</section>
	<section class="intro-band" id="intro">
		<div class="shell intro-layout">
			<span class="eyebrow">Our point of view</span>
			<p class="intro-copy reveal">형태에 이유를 담고,<br>움직임에 <em>방향을 더합니다.</em></p>
		</div>
	</section>
	<section class="section shell">
		<div class="section-heading">
			<div><span class="eyebrow">Selected work / 01—03</span><h2 class="section-title reveal">Work that<br>speaks for itself.</h2></div>
			<a class="text-link" href="<?php echo esc_url( morrow_url( '/works/' ) ); ?>"><span>모든 프로젝트</span><span>↗</span></a>
		</div>
		<div class="project-grid"><?php foreach ( $works as $work ) morrow_project_card( $work ); ?></div>
	</section>
	<section class="dark-section section">
		<div class="shell">
			<span class="eyebrow">What we do</span>
			<div class="service-layout">
				<h2 class="section-title reveal">We make<br>the next feel<br><i>closer.</i></h2>
				<div class="service-list">
					<div><span>01</span><h3>Strategy</h3><p>질문에서 시작해 브랜드의 방향을 찾습니다.</p></div>
					<div><span>02</span><h3>Design</h3><p>의미 있는 형태로 이야기를 전달합니다.</p></div>
					<div><span>03</span><h3>Digital</h3><p>화면 위에 살아 있는 경험을 만듭니다.</p></div>
				</div>
			</div>
		</div>
	</section>
	<section class="section shell">
		<div class="section-heading">
			<div><span class="eyebrow">Latest thinking</span><h2 class="section-title reveal">Ideas worth<br>sharing.</h2></div>
			<a class="text-link" href="<?php echo esc_url( morrow_url( '/insights/' ) ); ?>"><span>모든 인사이트</span><span>↗</span></a>
		</div>
		<div class="article-list">
			<?php
			foreach ( $posts as $i => $post ) {
				morrow_article_row( $post, sprintf( '%02d', $i + 1 ) );
			}
			?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
