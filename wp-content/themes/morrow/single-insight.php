<?php
/**
 * Single insight — reading progress, cover, body, next article.
 */
get_header();
the_post();
$cat      = get_the_terms( get_the_ID(), 'insight_cat' );
$cat_name = ( $cat && ! is_wp_error( $cat ) ) ? $cat[0]->name : '';
$number   = morrow_article_number( get_post() );
$next     = morrow_next_in( morrow_insights(), get_post() );
?>
<div class="reading-progress" aria-hidden="true"></div>
<main id="main">
	<section class="shell article-hero">
		<a class="back-link" href="<?php echo esc_url( get_post_type_archive_link( 'insight' ) ); ?>">← &nbsp; All insights</a>
		<span class="eyebrow"><?php echo esc_html( $cat_name . ' / ' . get_the_date( 'Y.m.d' ) ); ?></span>
		<h1 class="page-title reveal"><?php the_title(); ?></h1>
		<p class="detail-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
	</section>
	<div class="article-cover shell">
		<span>THOUGHTS IN MOTION</span>
		<div class="cover-shape" aria-hidden="true"></div>
		<b><?php echo esc_html( $number ); ?></b>
	</div>
	<article class="article-body"><?php the_content(); ?></article>
	<?php if ( $next ) : ?>
	<section class="shell related-article">
		<span class="eyebrow">Keep reading</span>
		<a href="<?php echo esc_url( get_permalink( $next ) ); ?>"><span><?php echo esc_html( get_the_title( $next ) ); ?></span><span aria-hidden="true">↗</span></a>
	</section>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
