<?php
/**
 * Seed Morrow demo content (pages, works, insight posts, options).
 * Idempotent: posts are upserted by slug. Run via `wp eval-file`.
 */

function morrow_seed_find( $type, $slug ) {
	$q = new WP_Query( array(
		'post_type'              => $type,
		'post_name__in'          => array( $slug ),
		'posts_per_page'         => 1,
		'post_status'            => 'any',
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
	) );
	return $q->have_posts() ? $q->posts[0]->ID : 0;
}

function morrow_seed_post( $args, $meta = array() ) {
	$args = wp_parse_args( $args, array( 'post_status' => 'publish', 'post_type' => 'post' ) );
	$existing = morrow_seed_find( $args['post_type'], $args['post_name'] );
	if ( $existing ) {
		$args['ID'] = $existing;
	}
	$id = wp_insert_post( wp_slash( $args ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "seed failed for {$args['post_name']}: " . $id->get_error_message() );
		return 0;
	}
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, $k, $v );
	}
	return $id;
}

/* Pages — Insights is served by the insight CPT archive, not a page. */

$pages = array();
foreach ( array(
	'home'    => 'Home',
	'about'   => 'About',
	'contact' => 'Contact',
) as $slug => $title ) {
	$pages[ $slug ] = morrow_seed_post( array(
		'post_type'  => 'page',
		'post_name'  => $slug,
		'post_title' => $title,
	) );
}

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $pages['home'] );
update_option( 'page_for_posts', 0 );

/* Remove default install content and stale rows from earlier seeds. */
foreach ( array( 'hello-world', 'sample-page', 'privacy-policy', 'insights', 'insights-2', 'insights-3', 'motion-matters', 'quiet-design', 'better-stories' ) as $default_slug ) {
	foreach ( array( 'post', 'page' ) as $type ) {
		$default_id = morrow_seed_find( $type, $default_slug );
		if ( $default_id ) {
			wp_delete_post( $default_id, true );
		}
	}
}

/* Works */

$works = array(
	array(
		'post_name'  => 'aster',
		'post_title' => 'Aster Culture',
		'menu_order' => 0,
		'meta'       => array(
			'morrow_category' => 'Brand Experience',
			'morrow_filter'   => 'brand',
			'morrow_year'     => '2026',
			'morrow_image'    => 'aster.svg',
			'morrow_summary'  => '문화를 더 가까이 느끼는 새로운 방식.',
			'morrow_problem'  => '많은 프로그램을 소개하면서도 하나의 브랜드로 기억되어야 했습니다.',
			'morrow_approach' => '여러 장면을 이어 주는 원형 그래픽과 따뜻한 색을 경험의 중심에 두었습니다.',
			'morrow_result'   => '탐색부터 예약으로 이어지는 흐름을 하나의 리듬으로 정리한 가상 디자인 사례입니다.',
		),
	),
	array(
		'post_name'  => 'namu',
		'post_title' => 'Namu Systems',
		'menu_order' => 1,
		'meta'       => array(
			'morrow_category' => 'Digital Product',
			'morrow_filter'   => 'digital',
			'morrow_year'     => '2026',
			'morrow_image'    => 'namu.svg',
			'morrow_summary'  => '복잡한 데이터를 자연스러운 흐름으로.',
			'morrow_problem'  => '서로 다른 운영 지표를 한눈에 이해하기 어려웠습니다.',
			'morrow_approach' => '반복되는 원형 구조와 명료한 정보 위계로 중요한 결정을 돕는 화면을 설계했습니다.',
			'morrow_result'   => '데이터를 읽는 부담을 덜어 주는 가상 제품 경험을 제안했습니다.',
		),
	),
	array(
		'post_name'  => 'forma',
		'post_title' => 'Forma Place',
		'menu_order' => 2,
		'meta'       => array(
			'morrow_category' => 'Space & Identity',
			'morrow_filter'   => 'space',
			'morrow_year'     => '2025',
			'morrow_image'    => 'forma.svg',
			'morrow_summary'  => '공간의 가능성을 브랜드 언어로.',
			'morrow_problem'  => '공간마다 다른 개성이 하나의 브랜드 안에서 드러나야 했습니다.',
			'morrow_approach' => '건축적 선과 넓은 여백으로 공간의 표정을 디지털 화면에 옮겼습니다.',
			'morrow_result'   => '방문 전부터 장소의 분위기를 느낄 수 있는 가상 브랜드 경험을 구성했습니다.',
		),
	),
);

foreach ( $works as $work ) {
	$meta = $work['meta'];
	unset( $work['meta'] );
	morrow_seed_post( array_merge( $work, array( 'post_type' => 'work' ) ), $meta );
}

/* Insight posts (insight CPT + insight_cat taxonomy) */

$cat_perspective = term_exists( 'Perspective', 'insight_cat' ) ?: wp_insert_term( 'Perspective', 'insight_cat' );
$cat_notes       = term_exists( 'Design Notes', 'insight_cat' ) ?: wp_insert_term( 'Design Notes', 'insight_cat' );

$articles = array(
	array(
		'post_name'    => 'motion-matters',
		'post_title'   => '움직임은 어떻게 방향을 만드는가',
		'post_excerpt' => '좋은 모션은 시선을 붙잡는 동시에 다음 행동을 알려줍니다.',
		'post_date'    => '2026-09-24 10:00:00',
		'terms'        => array( (int) $cat_perspective['term_id'] ),
		'tags'         => array( '모션', '경험' ),
		'copy'         => array(
			'intro'    => '좋은 경험은 눈에 띄는 장면에서 시작될 수 있지만, 오래 기억되는 이유는 그 장면이 전하는 방향에 있습니다.',
			'heading1' => '무엇을 보여 줄지보다<br>왜 움직이는지',
			'para1'    => '모션은 장식이 아니라 이야기의 순서입니다. 사용자가 어디에 있는지, 다음에 무엇을 볼 수 있는지를 자연스럽게 알려줄 때 화면의 움직임은 의미를 갖습니다.',
			'para2'    => '브랜드의 이야기를 설계할 때도 같은 질문을 합니다. 이 변화가 내용을 더 잘 이해하게 하는가? 시선을 붙잡는 시간보다 이해를 돕는 순간을 먼저 살핍니다.',
			'quote'    => '좋은 움직임은 화면을 바꾸는 동시에 생각의 흐름을 이어 줍니다.',
			'heading2' => '작은 장면의 리듬',
			'para3'    => '페이지에 들어오는 첫 문장, 프로젝트를 넘겨보는 카드, 긴 글을 읽는 진행 표시. 작은 장면마다 서로 다른 역할이 있습니다. 모두가 같은 속도로 움직일 필요는 없습니다.',
			'para4'    => '그래서 우리는 필요한 곳에서만 움직이고, 사용자가 멈추고 싶을 때 함께 멈추는 경험을 지향합니다. 이 글은 가상 데모를 위한 샘플 콘텐츠입니다.',
		),
	),
	array(
		'post_name'    => 'quiet-design',
		'post_title'   => '조용한 디자인이 오래 남는 이유',
		'post_excerpt' => '요소를 덜어 낼수록 메시지는 더 선명해집니다.',
		'post_date'    => '2026-09-11 10:00:00',
		'terms'        => array( (int) $cat_notes['term_id'] ),
		'tags'         => array( '디자인', '타이포그래피' ),
		'copy'         => array(
			'intro'    => '조용한 디자인은 빈 화면이 아닙니다. 가장 중요한 것을 위해 나머지 요소의 역할을 신중히 정한 결과입니다.',
			'heading1' => '덜어낼수록<br>선명해지는 것',
			'para1'    => '화면에 더 많은 요소를 더하면 정보가 풍부해 보일 수 있습니다. 그러나 모든 요소가 동시에 말하면 사용자는 어디에 집중해야 할지 알기 어렵습니다.',
			'para2'    => '우리는 먼저 핵심 메시지를 한 문장으로 정리합니다. 그다음 이 문장을 돕지 않는 요소를 줄이고, 필요한 정보가 자연스럽게 드러나는 순서를 만듭니다.',
			'quote'    => '여백은 비어 있는 곳이 아니라 메시지가 숨 쉴 수 있는 공간입니다.',
			'heading2' => '오래 남는 리듬',
			'para3'    => '타이포그래피, 간격, 색의 대비가 안정적인 리듬을 만들면 특별한 효과 없이도 브랜드의 성격이 전달됩니다.',
			'para4'    => '절제는 개성을 줄이는 일이 아닙니다. 중요한 부분의 개성을 더 또렷하게 만드는 선택입니다. 이 글은 가상 데모용 샘플입니다.',
		),
	),
	array(
		'post_name'    => 'better-stories',
		'post_title'   => '브랜드의 다음 이야기를 찾는 질문',
		'post_excerpt' => '보여 주기 전에 무엇을 말할지부터 정합니다.',
		'post_date'    => '2026-08-28 10:00:00',
		'terms'        => array( (int) $cat_perspective['term_id'] ),
		'tags'         => array( '브랜드 전략', '스토리텔링' ),
		'copy'         => array(
			'intro'    => '브랜드의 다음 이야기를 찾으려면 새로운 표현을 고르기 전에 지금 사람들에게 무엇을 남기고 싶은지 물어야 합니다.',
			'heading1' => '첫 질문은<br>언제나 사람에게',
			'para1'    => '브랜드는 혼자 말하지 않습니다. 사람들이 겪는 문제와 기대를 이해할 때 비로소 이야기의 출발점이 생깁니다.',
			'para2'    => '우리는 고객의 목소리와 내부의 생각을 함께 듣고 반복해서 나타나는 단어를 찾습니다. 그 안에 브랜드가 앞으로 지켜야 할 태도가 있습니다.',
			'quote'    => '좋은 이야기는 큰 목소리보다 정확한 관찰에서 시작됩니다.',
			'heading2' => '다음 장면을 향해',
			'para3'    => '핵심을 찾은 뒤에는 이를 화면과 문구, 움직임으로 옮깁니다. 각 접점이 같은 약속을 전할 때 경험은 일관성을 얻습니다.',
			'para4'    => '한 번의 캠페인보다 오래 사용할 수 있는 언어와 시스템을 만드는 것이 목표입니다. 이 글은 가상 데모용 샘플입니다.',
		),
	),
);

foreach ( $articles as $article ) {
	$copy  = $article['copy'];
	$terms = $article['terms'];
	$tag_names = $article['tags'];
	unset( $article['copy'], $article['terms'], $article['tags'] );
	$article['post_type'] = 'insight';
	$article['post_content'] = sprintf(
		'<p class="article-intro">%s</p><h2>%s</h2><p>%s</p><p>%s</p><blockquote>%s</blockquote><h2>%s</h2><p>%s</p><p>%s</p>',
		$copy['intro'], $copy['heading1'], $copy['para1'], $copy['para2'], $copy['quote'], $copy['heading2'], $copy['para3'], $copy['para4']
	);
	$id = morrow_seed_post( $article );
	if ( $id ) {
		wp_set_post_terms( $id, $terms, 'insight_cat' );
		$tag_ids = array();
		foreach ( $tag_names as $tag_name ) {
			$tag = term_exists( $tag_name, 'insight_tag' );
			if ( ! $tag ) $tag = wp_insert_term( $tag_name, 'insight_tag' );
			if ( ! is_wp_error( $tag ) ) $tag_ids[] = (int) ( is_array( $tag ) ? $tag['term_id'] : $tag );
		}
		wp_set_post_terms( $id, $tag_ids, 'insight_tag' );
	}
}

WP_CLI::success( 'Morrow demo content seeded.' );
