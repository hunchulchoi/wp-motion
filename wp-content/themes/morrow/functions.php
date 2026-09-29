<?php
/**
 * Morrow theme setup, content types, and template helpers.
 */

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script' ) );
} );

add_filter( 'document_title_separator', fn() => '—' );

add_action( 'wp_enqueue_scripts', function () {
	$ver = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'morrow-site', get_theme_file_uri( 'assets/site.css' ), array(), $ver );
	wp_enqueue_script( 'morrow-theme', get_theme_file_uri( 'assets/theme.js' ), array(), $ver, true );
	if ( is_front_page() ) {
		wp_enqueue_script( 'morrow-atmosphere', get_theme_file_uri( 'assets/hero-atmosphere.js' ), array(), $ver, true );
	}
} );

/* Work custom post type + editable fields. */

define( 'MORROW_WORK_FIELDS', array( 'category', 'filter', 'year', 'image', 'summary', 'problem', 'approach', 'result' ) );

add_action( 'init', function () {
	register_post_type( 'work', array(
		'label'         => 'Works',
		'public'        => true,
		'has_archive'   => true,
		'rewrite'       => array( 'slug' => 'works', 'with_front' => false ),
		'menu_icon'     => 'dashicons-portfolio',
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		'show_in_rest'  => true,
	) );
	register_post_type( 'insight', array(
		'label'         => 'Insights',
		'public'        => true,
		'has_archive'   => true,
		'rewrite'       => array( 'slug' => 'insights', 'with_front' => false ),
		'menu_icon'     => 'dashicons-edit-large',
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		'show_in_rest'  => true,
	) );
	register_taxonomy( 'insight_cat', 'insight', array(
		'label'         => 'Insight categories',
		'hierarchical'  => true,
		'show_in_rest'  => true,
		'rewrite'       => false,
	) );
	register_taxonomy( 'insight_tag', 'insight', array(
		'label'             => 'Insight tags',
		'public'            => true,
		'hierarchical'      => false,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => false,
		'query_var'         => false,
	) );
	foreach ( MORROW_WORK_FIELDS as $field ) {
		register_post_meta( 'work', "morrow_{$field}", array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_textarea_field',
		) );
	}
} );

/* Polylang: translate our custom types (default is post/page only). */

add_filter( 'pll_get_post_types', fn( $types ) => is_array( $types ) ? array_merge( $types, array( 'work', 'insight' ) ) : $types );
add_filter( 'pll_get_taxonomies', fn( $taxes ) => is_array( $taxes ) ? array_merge( $taxes, array( 'insight_cat', 'insight_tag' ) ) : $taxes );

/** Slug of the Korean counterpart for the queried object (Polylang-aware). */
function morrow_ko_slug() {
	$id = get_queried_object_id();
	if ( ! $id ) return '';
	if ( function_exists( 'pll_get_post' ) ) {
		$id = pll_get_post( $id, 'ko' ) ?: $id;
	}
	return get_post_field( 'post_name', $id ) ?: '';
}

/* Translated pages never match page-{slug}.php (their slug differs), so they
 * fall back to index.php. Reuse the Korean counterpart's template instead. */
add_filter( 'template_include', function ( $template ) {
	if ( ! is_page() || 'index.php' !== basename( $template ) ) return $template;
	$slug = morrow_ko_slug();
	$alt  = $slug ? locate_template( "page-{$slug}.php" ) : '';
	return $alt ? $alt : $template;
} );

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'morrow_work_details', 'Work details', 'morrow_work_meta_box', 'work', 'normal', 'high' );
} );

function morrow_work_meta_box( WP_Post $post ) {
	wp_nonce_field( 'morrow_work_save', 'morrow_work_nonce' );
	$meta = morrow_work_meta( $post->ID );
	?>
	<style>.morrow-field{margin:12px 0}.morrow-field label{display:block;font-weight:600;margin-bottom:4px}.morrow-field input,.morrow-field textarea,.morrow-field select{width:100%;max-width:640px}</style>
	<div class="morrow-field"><label for="morrow_category">Category label (카드에 표시)</label><input id="morrow_category" name="morrow_category" value="<?php echo esc_attr( $meta['category'] ); ?>" placeholder="Brand Experience"></div>
	<div class="morrow-field"><label for="morrow_filter">Filter group (필터 버튼)</label><select id="morrow_filter" name="morrow_filter"><?php foreach ( array( 'brand' => 'Brand', 'digital' => 'Digital', 'space' => 'Space' ) as $v => $l ) : ?><option value="<?php echo $v; ?>" <?php selected( $meta['filter'], $v ); ?>><?php echo $l; ?></option><?php endforeach; ?></select></div>
	<div class="morrow-field"><label for="morrow_year">Year</label><input id="morrow_year" name="morrow_year" value="<?php echo esc_attr( $meta['year'] ); ?>" placeholder="2026"></div>
	<div class="morrow-field"><label for="morrow_image">Image file (테마 assets 파일명)</label><input id="morrow_image" name="morrow_image" value="<?php echo esc_attr( $meta['image'] ); ?>" placeholder="aster.svg"></div>
	<div class="morrow-field"><label for="morrow_summary">Summary (한 줄 소개)</label><textarea id="morrow_summary" name="morrow_summary" rows="2"><?php echo esc_textarea( $meta['summary'] ); ?></textarea></div>
	<div class="morrow-field"><label for="morrow_problem">문제 (Challenge)</label><textarea id="morrow_problem" name="morrow_problem" rows="3"><?php echo esc_textarea( $meta['problem'] ); ?></textarea></div>
	<div class="morrow-field"><label for="morrow_approach">접근 (Approach)</label><textarea id="morrow_approach" name="morrow_approach" rows="3"><?php echo esc_textarea( $meta['approach'] ); ?></textarea></div>
	<div class="morrow-field"><label for="morrow_result">결과 (Outcome)</label><textarea id="morrow_result" name="morrow_result" rows="3"><?php echo esc_textarea( $meta['result'] ); ?></textarea></div>
	<?php
}

add_action( 'save_post_work', function ( $post_id ) {
	if ( ! isset( $_POST['morrow_work_nonce'] ) || ! wp_verify_nonce( $_POST['morrow_work_nonce'], 'morrow_work_save' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;
	foreach ( MORROW_WORK_FIELDS as $field ) {
		if ( isset( $_POST[ "morrow_{$field}" ] ) ) {
			update_post_meta( $post_id, "morrow_{$field}", sanitize_textarea_field( wp_unslash( $_POST[ "morrow_{$field}" ] ) ) );
		}
	}
} );

/* Template helpers. */

function morrow_work_meta( $post_id ) {
	$meta = array();
	foreach ( MORROW_WORK_FIELDS as $field ) {
		$meta[ $field ] = get_post_meta( $post_id, "morrow_{$field}", true );
	}
	return $meta;
}

function morrow_works() {
	return get_posts( array(
		'post_type'      => 'work',
		'posts_per_page' => -1,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	) );
}

/**
 * Language-aware internal URL. On English pages resolves the translated page
 * when one exists, otherwise prefixes /en/.
 */
function morrow_url( $path = '/' ) {
	if ( function_exists( 'pll_current_language' ) && 'en' === pll_current_language( 'slug' ) ) {
		$slug = trim( $path, '/' );
		if ( $slug ) {
			$page = get_page_by_path( $slug );
			if ( $page && function_exists( 'pll_get_post' ) && ( $tr = pll_get_post( $page->ID, 'en' ) ) ) {
				return get_permalink( $tr );
			}
		}
		return home_url( '/en' . $path );
	}
	return home_url( $path );
}

function morrow_img( $file, $alt = '', $class = '' ) {
	printf(
		'<img class="%s" src="%s" alt="%s" loading="lazy">',
		esc_attr( $class ),
		esc_url( get_theme_file_uri( 'assets/' . $file ) ),
		esc_attr( $alt )
	);
}

function morrow_project_card( WP_Post $post ) {
	$meta = morrow_work_meta( $post->ID );
	?>
	<a class="project-card reveal" data-filter="<?php echo esc_attr( $meta['filter'] ); ?>" href="<?php echo esc_url( get_permalink( $post ) ); ?>">
		<div class="project-art"><?php morrow_img( $meta['image'], get_the_title( $post ) . ' 가상 프로젝트 그래픽' ); ?><span class="project-open" aria-hidden="true">↗</span></div>
		<div class="project-meta">
			<div><span class="card-kicker"><?php echo esc_html( $meta['category'] . ' / ' . $meta['year'] ); ?></span><h3><?php echo esc_html( get_the_title( $post ) ); ?></h3></div>
			<span class="project-arrow" aria-hidden="true">↗</span>
		</div>
	</a>
	<?php
}

function morrow_insights() {
	return get_posts( array(
		'post_type'      => 'insight',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );
}

function morrow_article_row( WP_Post $post, $number, $hidden = false ) {
	$cat = get_the_terms( $post->ID, 'insight_cat' );
	$cat_name = ( $cat && ! is_wp_error( $cat ) ) ? $cat[0]->name : '';
	$tags = get_the_terms( $post->ID, 'insight_tag' );
	$tags = ( $tags && ! is_wp_error( $tags ) ) ? $tags : array();
	$tag_slugs = wp_list_pluck( $tags, 'slug' );
	?>
	<a class="article-row reveal" data-category="<?php echo esc_attr( $cat_name ); ?>" data-tags="<?php echo esc_attr( implode( ' ', $tag_slugs ) ); ?>" href="<?php echo esc_url( get_permalink( $post ) ); ?>"<?php echo $hidden ? ' hidden' : ''; ?>>
		<span class="article-number"><?php echo esc_html( $number ); ?></span>
		<div>
			<span class="card-kicker"><?php echo esc_html( $cat_name . ' · ' . get_the_date( 'Y.m.d', $post ) ); ?></span>
			<h3><?php echo esc_html( get_the_title( $post ) ); ?></h3>
			<p><?php echo esc_html( get_the_excerpt( $post ) ); ?></p>
			<?php if ( $tags ) : ?><span class="insight-tags" aria-label="<?php echo esc_attr( function_exists( 'pll_current_language' ) && 'en' === pll_current_language( 'slug' ) ? 'Tags' : '태그' ); ?>"><?php foreach ( $tags as $tag ) : ?><span class="tag-chip"><?php echo esc_html( $tag->name ); ?></span><?php endforeach; ?></span><?php endif; ?>
		</div>
		<span class="project-arrow" aria-hidden="true">↗</span>
	</a>
	<?php
}

/** Position (01-padded) of an insight inside the date-desc article list. */
function morrow_article_number( WP_Post $post ) {
	$ids = wp_list_pluck( morrow_insights(), 'ID' );
	$pos = array_search( $post->ID, $ids, true );
	return sprintf( '%02d', ( false === $pos ? 0 : $pos ) + 1 );
}

/** Next item in a wrap-around ordered list. */
function morrow_next_in( array $posts, WP_Post $current ) {
	if ( count( $posts ) < 2 ) return null;
	$ids = wp_list_pluck( $posts, 'ID' );
	$i = array_search( $current->ID, $ids, true );
	return $posts[ ( ( false === $i ? 0 : $i ) + 1 ) % count( $posts ) ];
}

function morrow_meta_description() {
	$is_en = function_exists( 'pll_current_language' ) && 'en' === pll_current_language( 'slug' );
	if ( is_singular() ) {
		$post = get_post();
		if ( 'work' === $post->post_type ) {
			$summary = get_post_meta( $post->ID, 'morrow_summary', true );
			if ( $summary ) return $summary;
		}
		$excerpt = get_the_excerpt( $post );
		if ( $excerpt ) return $excerpt;
	}
	if ( is_post_type_archive( 'work' ) ) {
		return $is_en
			? 'Fictional projects for brands, products, and spaces. Different challenges, one clear experience.'
			: '브랜드와 제품, 공간을 위한 가상 프로젝트입니다. 서로 다른 과제를 하나의 선명한 경험으로 연결합니다.';
	}
	if ( is_post_type_archive( 'insight' ) ) {
		return $is_en
			? 'Notes on the questions we meet in practice.'
			: '현장의 질문들.';
	}
	$ko_slug = morrow_ko_slug();
	if ( 'about' === $ko_slug ) {
		return $is_en
			? 'We begin with questions to find a brand’s direction. We look for lasting purpose before polished outcomes.'
			: '질문에서 시작해 브랜드의 방향을 찾습니다. 우리는 보기 좋은 결과보다 오래 남는 이유를 먼저 찾습니다.';
	}
	if ( 'contact' === $ko_slug ) {
		return $is_en
			? 'A good start is a conversation. Tell us what you are thinking.'
			: '좋은 시작은 대화에서. 브랜드의 이야기를 들려주세요.';
	}
	return $is_en
		? 'A motion-website demo for a fictional creative studio. Meet the brand story, selected work, and insights.'
		: '가상의 크리에이티브 스튜디오 모션 웹사이트 데모. 브랜드 스토리, 프로젝트, 인사이트를 만나보세요.';
}
