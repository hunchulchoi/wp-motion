<?php
/**
 * Home — cinematic hero, selected works, services, latest insights.
 */
get_header();
$works = array_slice( morrow_works(), 0, 2 );
$posts = array_slice( morrow_insights(), 0, 2 );
$is_en = function_exists( 'pll_current_language' ) && 'en' === pll_current_language( 'slug' );
?>
<main id="main">
	<section class="cinematic-hero">
		<div class="hero-media" aria-hidden="true"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/hero-dream.jpg' ) ); ?>" alt="" fetchpriority="high" decoding="async"></div>
		<div class="hero-orbits" aria-hidden="true"><span></span><span></span><span></span><i></i></div>
		<div class="shell cinematic-inner">
			<div class="cinematic-top"><span class="eyebrow">Independent creative studio</span><span class="hero-frame">BRAND · DESIGN · MOTION</span></div>
			<div class="cinematic-center">
				<h1 class="cinematic-title" aria-label="Make tomorrow move."><span class="hero-line"><span>Make</span></span> <span class="hero-line"><span class="hero-outline">tomorrow</span></span> <span class="hero-line"><em>move<span class="hero-period">.</span></em></span></h1>
				<div class="hero-story"><span class="hero-story-rule" aria-hidden="true"></span><p class="cinematic-lead"><?php echo $is_en ? 'A new language for tomorrow’s brands.<br>We design the scene that comes next.' : '브랜드의 내일을 말하는 방식.<br>우리는 그 다음 장면을 디자인합니다.'; ?></p></div>
			</div>
			<a class="hero-study-link" href="#motion-study"><span class="study-symbol" aria-hidden="true">✳</span><span><strong>Motion in practice</strong><small><?php echo $is_en ? 'Explore the motion study' : '모션 스터디 살펴보기'; ?></small></span><span aria-hidden="true">↗</span></a>
			<div class="cinematic-bottom"><a class="cinematic-cta" href="<?php echo esc_url( morrow_url( '/works/' ) ); ?>"><span><?php echo $is_en ? 'Explore our work' : '프로젝트 살펴보기'; ?></span><span aria-hidden="true">↗</span></a><span class="cinematic-scroll">SCROLL TO FEEL THE DIFFERENCE <span aria-hidden="true">↓</span></span><button class="motion-toggle" type="button" aria-pressed="false"><span class="pause-symbol" aria-hidden="true">Ⅱ</span><span class="motion-toggle-label"><?php echo $is_en ? 'Pause motion' : '모션 멈추기'; ?></span></button></div>
		</div>
	</section>
	<div class="motion-ribbon" aria-hidden="true"><div class="ribbon-track"><?php for ( $i = 0; $i < 4; $i++ ) : ?><span>BRAND THINKING <i>✳</i> DESIGN FEELING <i>✳</i> ALWAYS MOVING <i>✳</i></span><?php endfor; ?></div></div>
	<section class="intro-band" id="intro">
		<div class="shell intro-layout">
			<span class="eyebrow">Our point of view</span>
			<p class="intro-copy reveal"><?php echo $is_en ? 'We give form a reason,<br>and motion a <em>sense of direction.</em>' : '형태에 이유를 담고,<br>움직임에 <em>방향을 더합니다.</em>'; ?></p><span class="intro-index" aria-hidden="true">(01 — ∞)</span>
		</div>
	</section>
	<section class="motion-study section" id="motion-study" aria-labelledby="motion-title" data-mode="shape">
		<div class="shell motion-layout">
			<div class="motion-copy"><span class="eyebrow">The art of moving / 01</span><h2 class="section-title reveal" id="motion-title">Ideas into<br><em>motion.</em></h2>
				<p class="motion-description"><?php echo $is_en ? 'Form catches the eye. Motion carries the story forward.' : '형태는 시선을 붙잡고, 움직임은 이야기를 이어갑니다.'; ?></p>
				<div class="motion-options" role="group" aria-label="<?php echo $is_en ? 'Motion graphic styles' : '모션 그래픽 스타일'; ?>"><button type="button" data-motion-mode="shape" aria-pressed="true"><span>01</span> <?php echo $is_en ? 'Shape' : '형태'; ?></button><button type="button" data-motion-mode="rhythm" aria-pressed="false"><span>02</span> <?php echo $is_en ? 'Rhythm' : '리듬'; ?></button><button type="button" data-motion-mode="flow" aria-pressed="false"><span>03</span> <?php echo $is_en ? 'Flow' : '흐름'; ?></button><span class="motion-auto-status" data-motion-status aria-hidden="true">AUTO · 05 SEC</span></div>
				<div class="motion-captions" aria-live="off"><p data-motion-caption="shape"><?php echo $is_en ? 'One continuous line gathers into a sculptural form.' : '하나의 선이 모여 입체적인 형태를 만듭니다.'; ?></p><p data-motion-caption="rhythm" hidden><?php echo $is_en ? 'Repetition and spacing create a distinct rhythm.' : '반복과 간격이 브랜드만의 리듬을 만듭니다.'; ?></p><p data-motion-caption="flow" hidden><?php echo $is_en ? 'A fluid line guides the eye from one point to the next.' : '유연하게 이어지는 선이 시선의 흐름을 만듭니다.'; ?></p></div>
			</div>
			<div class="motion-stage" role="img" aria-label="<?php echo $is_en ? 'Three-dimensional motion graphic made of lines' : '선으로 이루어진 입체 모션 그래픽'; ?>"><div class="stage-top"><span>MORROW — MOTION EXPLORATIONS</span><span class="stage-mark" aria-hidden="true">✳</span></div><div class="kinetic-scene" aria-hidden="true"><div class="kinetic-tilt"><div class="kinetic-sculpture"><?php for ( $i = 0; $i < 24; $i++ ) : ?><span class="kinetic-ring" style="--ring:<?php echo esc_attr( $i ); ?>"></span><?php endfor; ?></div></div></div><div class="stage-bottom"><span>FORM / RHYTHM / FLOW</span><span>STUDY — 001</span></div></div>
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
