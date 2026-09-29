<?php
/**
 * Generic fallback template.
 */
get_header();
?>
<main id="main">
	<section class="shell page-hero compact">
		<h1 class="page-title reveal"><?php echo esc_html( wp_get_document_title() ); ?></h1>
	</section>
	<section class="section shell">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
		endif;
		?>
	</section>
</main>
<?php get_footer(); ?>
