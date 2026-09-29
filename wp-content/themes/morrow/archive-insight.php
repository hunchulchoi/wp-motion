<?php
/**
 * Insights archive — filterable article list.
 */
get_header();
$all  = morrow_insights();
$cats = get_terms( array( 'taxonomy' => 'insight_cat', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC' ) );
if ( is_wp_error( $cats ) ) $cats = array();
?>
<main id="main">
	<section class="shell page-hero compact">
		<span class="eyebrow">Journal / Insights</span>
		<h1 class="page-title reveal">Notes from<br><em>our practice.</em></h1>
		<div class="page-hero-bottom">
			<span>IDEAS & PERSPECTIVES</span>
			<p>우리가 일하며 마주한 질문과 생각을 기록합니다. 모두 데모를 위한 가상 글입니다.</p>
		</div>
	</section>
	<section class="section shell archive">
		<div class="filter-bar" role="group" aria-label="글 분류">
			<button class="filter-button active" data-category="all" aria-pressed="true">All <sup><?php echo sprintf( '%02d', count( $all ) ); ?></sup></button>
			<?php foreach ( $cats as $cat ) : ?>
				<button class="filter-button" data-category="<?php echo esc_attr( $cat->name ); ?>" aria-pressed="false"><?php echo esc_html( $cat->name ); ?></button>
			<?php endforeach; ?>
		</div>
		<div class="article-list">
			<?php
			foreach ( $all as $i => $post ) {
				morrow_article_row( $post, sprintf( '%02d', $i + 1 ) );
			}
			?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
