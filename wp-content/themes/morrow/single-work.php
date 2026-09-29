<?php
/**
 * Single work — challenge / approach / outcome + next project.
 */
get_header();
the_post();
$meta = morrow_work_meta( get_the_ID() );
$next = morrow_next_in( morrow_works(), get_post() );
?>
<main id="main">
	<section class="shell detail-hero">
		<a class="back-link" href="<?php echo esc_url( get_post_type_archive_link( 'work' ) ); ?>">← &nbsp; All works</a>
		<span class="eyebrow"><?php echo esc_html( $meta['category'] . ' / ' . $meta['year'] ); ?></span>
		<h1 class="page-title reveal"><?php the_title(); ?></h1>
		<p class="detail-lead"><?php echo esc_html( $meta['summary'] ); ?></p>
	</section>
	<div class="detail-image shell"><?php morrow_img( $meta['image'], get_the_title() . ' 가상 프로젝트 대표 그래픽' ); ?></div>
	<section class="section shell case-layout">
		<div><span class="eyebrow">The project</span><h2>가상의 프로젝트,<br>구체적인 접근.</h2></div>
		<div class="case-stages">
			<article><span>01 / CHALLENGE</span><h3>문제</h3><p><?php echo esc_html( $meta['problem'] ); ?></p></article>
			<article><span>02 / APPROACH</span><h3>접근</h3><p><?php echo esc_html( $meta['approach'] ); ?></p></article>
			<article><span>03 / OUTCOME</span><h3>결과</h3><p><?php echo esc_html( $meta['result'] ); ?></p></article>
		</div>
	</section>
	<?php if ( $next ) : ?>
	<section class="next-project">
		<div class="shell"><span class="eyebrow">Next project</span><a href="<?php echo esc_url( get_permalink( $next ) ); ?>"><span><?php echo esc_html( get_the_title( $next ) ); ?></span><span aria-hidden="true">↗</span></a></div>
	</section>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
