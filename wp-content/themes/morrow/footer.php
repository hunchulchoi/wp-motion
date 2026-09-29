<?php
/**
 * Site footer + document close.
 */
?>
<footer class="site-footer">
	<div class="shell">
		<span class="eyebrow">Have something in mind?</span>
		<h2 class="footer-title"><a href="<?php echo esc_url( morrow_url( '/contact/' ) ); ?>">Let's make<br>it move ↗</a></h2>
		<div class="footer-bottom">
			<a class="brand" href="<?php echo esc_url( morrow_url( '/' ) ); ?>" aria-label="Morrow Studio 홈"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/morrow-logo-light.svg' ) ); ?>" alt="" width="134" height="33"></a>
			<p class="demo-mark">가상의 브랜드와 콘텐츠로 만든 제안용 데모입니다.</p>
			<div class="footer-links">
				<a href="<?php echo esc_url( morrow_url( '/works/' ) ); ?>">Works</a>
				<a href="<?php echo esc_url( morrow_url( '/insights/' ) ); ?>">Insights</a>
				<a href="<?php echo esc_url( morrow_url( '/contact/' ) ); ?>">Contact</a>
			</div>
			<span>© 2026 Morrow Studio</span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
