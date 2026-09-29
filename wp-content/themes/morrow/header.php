<?php
/**
 * Document head + site header.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#bd4b11">
	<meta name="description" content="<?php echo esc_attr( morrow_meta_description() ); ?>">
	<meta property="og:title" content="<?php echo esc_attr( wp_get_document_title() ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( morrow_meta_description() ); ?>">
	<meta property="og:image" content="<?php echo esc_url( get_theme_file_uri( 'assets/hero-dream.jpg' ) ); ?>">
	<meta property="og:type" content="website">
	<link rel="icon" type="image/svg+xml" href="<?php echo esc_url( get_theme_file_uri( 'assets/favicon.svg' ) ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
$nav_current  = '';
$morrow_slug  = morrow_ko_slug();
if ( 'about' === $morrow_slug )       $nav_current = 'about';
elseif ( is_post_type_archive( 'work' ) || is_singular( 'work' ) ) $nav_current = 'works';
elseif ( is_post_type_archive( 'insight' ) || is_singular( 'insight' ) ) $nav_current = 'insights';
elseif ( 'contact' === $morrow_slug ) $nav_current = 'contact';
$nav_items = array(
	array( 'about/', 'About', 'about' ),
	array( 'works/', 'Works', 'works' ),
	array( 'insights/', 'Insights', 'insights' ),
	array( 'contact/', 'Contact', 'contact' ),
);
?>
<a class="skip-link" href="#main">본문으로 건너뛰기</a>
<header class="site-header">
	<div class="shell header-inner">
		<a class="brand" href="<?php echo esc_url( morrow_url( '/' ) ); ?>" aria-label="Morrow Studio 홈"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/morrow-logo.svg' ) ); ?>" alt="" width="134" height="33"></a>
		<nav class="site-nav" id="site-nav" aria-label="주요 메뉴">
			<?php foreach ( $nav_items as [ $path, $label, $key ] ) : ?>
				<a href="<?php echo esc_url( morrow_url( '/' . $path ) ); ?>" <?php echo 'contact' === $key ? 'class="nav-contact" ' : ''; ?><?php echo $nav_current === $key ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="header-actions">
			<?php if ( function_exists( 'pll_the_languages' ) ) :
				$morrow_langs = pll_the_languages( array( 'raw' => 1 ) );
				$morrow_cur   = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : 'ko';
				$morrow_other = 'ko' === $morrow_cur ? 'en' : 'ko';
				$morrow_url   = ! empty( $morrow_langs[ $morrow_other ]['url'] ) ? $morrow_langs[ $morrow_other ]['url'] : morrow_url( '/' );
				?>
				<a class="lang-button" href="<?php echo esc_url( $morrow_url ); ?>" aria-label="<?php echo esc_attr( 'ko' === $morrow_cur ? 'Switch to English' : '한국어로 전환' ); ?>"><?php echo 'ko' === $morrow_cur ? 'KR <span aria-hidden="true">/</span> EN' : 'EN <span aria-hidden="true">/</span> KR'; ?></a>
			<?php else : ?>
				<button class="lang-button" type="button" aria-label="언어 전환, 현재 한국어">KR <span aria-hidden="true">/</span> EN</button>
			<?php endif; ?>
			<a class="contact-pill" href="<?php echo esc_url( morrow_url( '/contact/' ) ); ?>">Let's talk ↗</a>
			<button class="menu-button" type="button" aria-controls="site-nav" aria-expanded="false" aria-label="메뉴 열기">☰</button>
		</div>
	</div>
</header>
