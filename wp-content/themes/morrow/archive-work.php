<?php
/**
 * Works archive — filterable project grid.
 */
get_header();
$works = morrow_works();
?>
<main id="main">
	<section class="shell page-hero compact">
		<span class="eyebrow">Selected work / 2025—2026</span>
		<h1 class="page-title reveal">Made to<br><em>make a mark.</em></h1>
		<div class="page-hero-bottom">
			<span>PORTFOLIO</span>
			<p>브랜드와 제품, 공간을 위한 가상 프로젝트입니다. 서로 다른 과제를 하나의 선명한 경험으로 연결합니다.</p>
		</div>
	</section>
	<section class="section shell archive">
		<div class="filter-bar" role="group" aria-label="프로젝트 분류">
			<button class="filter-button active" data-filter="all" aria-pressed="true">All <sup><?php echo sprintf( '%02d', count( $works ) ); ?></sup></button>
			<button class="filter-button" data-filter="brand" aria-pressed="false">Brand</button>
			<button class="filter-button" data-filter="digital" aria-pressed="false">Digital</button>
			<button class="filter-button" data-filter="space" aria-pressed="false">Space</button>
		</div>
		<div class="project-grid archive-grid"><?php foreach ( $works as $work ) morrow_project_card( $work ); ?></div>
		<p class="empty-state" hidden>해당 분류의 프로젝트가 없습니다.</p>
	</section>
</main>
<?php get_footer(); ?>
