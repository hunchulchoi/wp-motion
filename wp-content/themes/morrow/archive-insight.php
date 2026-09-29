<?php
/**
 * Insights archive — filterable article list.
 */
get_header();
$all  = morrow_insights();
$cats = get_terms( array( 'taxonomy' => 'insight_cat', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC' ) );
$tags = get_terms( array( 'taxonomy' => 'insight_tag', 'hide_empty' => true, 'orderby' => 'name', 'order' => 'ASC' ) );
if ( is_wp_error( $cats ) ) $cats = array();
if ( is_wp_error( $tags ) ) $tags = array();
$active_tag = isset( $_GET['insight_tag'] ) ? sanitize_title( wp_unslash( $_GET['insight_tag'] ) ) : '';
if ( $active_tag && ! in_array( $active_tag, wp_list_pluck( $tags, 'slug' ), true ) ) $active_tag = '';
$is_en = function_exists( 'pll_current_language' ) && 'en' === pll_current_language( 'slug' );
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
		<div class="filter-bar" data-filter-group="category" role="group" aria-label="<?php echo esc_attr( $is_en ? 'Filter by category' : '카테고리 필터' ); ?>">
			<button class="filter-button active" data-category="all" aria-pressed="true">All <sup><?php echo sprintf( '%02d', count( $all ) ); ?></sup></button>
			<?php foreach ( $cats as $cat ) : ?>
				<button class="filter-button" data-category="<?php echo esc_attr( $cat->name ); ?>" aria-pressed="false"><?php echo esc_html( $cat->name ); ?></button>
			<?php endforeach; ?>
		</div>
		<?php if ( $tags ) : ?><div class="filter-bar insight-tag-filter" data-filter-group="tag" role="group" aria-label="<?php echo esc_attr( $is_en ? 'Filter by tag' : '태그 필터' ); ?>">
			<button type="button" class="filter-button<?php echo $active_tag ? '' : ' active'; ?>" data-tag="all" aria-pressed="<?php echo $active_tag ? 'false' : 'true'; ?>"><?php echo $is_en ? 'All tags' : '모든 태그'; ?></button>
			<?php foreach ( $tags as $tag ) : ?><button type="button" class="filter-button<?php echo $active_tag === $tag->slug ? ' active' : ''; ?>" data-tag="<?php echo esc_attr( $tag->slug ); ?>" aria-pressed="<?php echo $active_tag === $tag->slug ? 'true' : 'false'; ?>"><?php echo esc_html( $tag->name ); ?></button><?php endforeach; ?>
		</div><?php endif; ?>
		<div class="article-list">
			<?php
			$any_visible = false;
			foreach ( $all as $i => $post ) {
				$hidden = false;
				if ( $active_tag ) {
					$row_tags   = get_the_terms( $post->ID, 'insight_tag' );
					$row_slugs  = ( $row_tags && ! is_wp_error( $row_tags ) ) ? wp_list_pluck( $row_tags, 'slug' ) : array();
					$hidden     = ! in_array( $active_tag, $row_slugs, true );
				}
				$any_visible = $any_visible || ! $hidden;
				morrow_article_row( $post, sprintf( '%02d', $i + 1 ), $hidden );
			}
			?>
		</div>
		<p class="empty-state"<?php echo $any_visible ? ' hidden' : ''; ?>><?php echo $is_en ? 'No articles match these filters.' : '선택한 분류에 해당하는 글이 없습니다.'; ?></p>
	</section>
</main>
<?php get_footer(); ?>
