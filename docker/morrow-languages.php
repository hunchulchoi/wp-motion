<?php
/**
 * Polylang setup: ko (default) + en, /en/ URL prefix, EN translations of
 * pages, works, insights and taxonomy. Idempotent. Run via `wp eval-file`
 * after morrow-seed.php with the polylang plugin active.
 */

if ( ! function_exists( 'PLL' ) || ! PLL() ) {
	WP_CLI::warning( 'Polylang is not active — skipping language setup.' );
	return;
}

$model = PLL()->model;

/* Languages */

$langs = $model->get_languages_list( array( 'fields' => 'slug' ) );
if ( ! in_array( 'ko', $langs, true ) ) {
	$model->add_language( array( 'name' => '한국어', 'slug' => 'ko', 'locale' => 'ko_KR', 'rtl' => 0, 'flag' => 'kr' ) );
}
if ( ! in_array( 'en', $langs, true ) ) {
	$model->add_language( array( 'name' => 'English', 'slug' => 'en', 'locale' => 'en_US', 'rtl' => 0, 'flag' => 'us' ) );
}

$options = get_option( 'polylang' );
if ( is_array( $options ) ) {
	$options['default_lang']  = 'ko';
	$options['force_lang']    = 1; // language directory in URLs
	$options['hide_default']  = 1; // no /ko/ prefix for the default language
	$options['rewrite']       = 1;
	$options['redirect_lang'] = 1; // front page url keeps the language code (/en/)
	$options['browser']       = 0; // never redirect by browser language (demo)
	update_option( 'polylang', $options );
}

/* Helpers */

function morrow_lang_find( $type, $slug, $lang, $ko_id = 0 ) {
	if ( 'ko' !== $lang && $ko_id ) {
		$tr = pll_get_post_translations( $ko_id );
		if ( ! empty( $tr[ $lang ] ) ) {
			return $tr[ $lang ];
		}
	}
	$slugs = array( $slug );
	for ( $i = 2; $i <= 5; $i++ ) {
		$slugs[] = "{$slug}-{$i}";
	}
	$q = new WP_Query( array(
		'post_type'              => $type,
		'post_name__in'          => $slugs,
		'posts_per_page'         => 10,
		'post_status'            => 'any',
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'lang'                   => '',
	) );
	foreach ( $q->posts as $p ) {
		if ( pll_get_post_language( $p->ID, 'slug' ) === $lang ) {
			return $p->ID;
		}
	}
	return 0;
}

function morrow_link( $ko_id, $en_id ) {
	if ( $ko_id && $en_id ) {
		pll_save_post_translations( array( 'ko' => $ko_id, 'en' => $en_id ) );
	}
}

/** Polylang allows identical slugs across languages — normalize after the language is set. */
function morrow_normalize_slug( $post_id, $slug ) {
	global $wpdb;
	if ( get_post_field( 'post_name', $post_id ) === $slug ) return;
	wp_update_post( array( 'ID' => $post_id, 'post_name' => $slug ) );
	if ( get_post_field( 'post_name', $post_id ) !== $slug ) {
		$wpdb->update( $wpdb->posts, array( 'post_name' => $slug ), array( 'ID' => $post_id ) );
		clean_post_cache( $post_id );
	}
}

/* Tag every existing post/page as Korean */

foreach ( get_posts( array( 'post_type' => array( 'page', 'work', 'insight' ), 'posts_per_page' => -1, 'lang' => '' ) ) as $p ) {
	if ( ! pll_get_post_language( $p->ID ) ) {
		$model->post->set_language( $p->ID, 'ko' );
	}
}

/* Terms: EN variants linked to KO ones */

$term_pairs = array(
	'insight_cat' => array(
		array( 'ko' => 'Perspective', 'en' => 'Perspective' ),
		array( 'ko' => 'Design Notes', 'en' => 'Design Notes' ),
	),
	'insight_tag' => array(
		array( 'ko' => '모션', 'en' => 'Motion' ),
		array( 'ko' => '경험', 'en' => 'Experience' ),
		array( 'ko' => '디자인', 'en' => 'Design' ),
		array( 'ko' => '타이포그래피', 'en' => 'Typography' ),
		array( 'ko' => '브랜드 전략', 'en' => 'Brand strategy' ),
		array( 'ko' => '스토리텔링', 'en' => 'Storytelling' ),
	),
);
$term_links = array();
foreach ( $term_pairs as $taxonomy => $pairs ) {
	foreach ( $pairs as $pair ) {
		$ko_term = term_exists( $pair['ko'], $taxonomy );
		if ( ! $ko_term ) continue;
		$ko_tid = (int) ( is_array( $ko_term ) ? $ko_term['term_id'] : $ko_term );
		if ( ! pll_get_term_language( $ko_tid ) ) $model->term->set_language( $ko_tid, 'ko' );
		$en_tid = 0;
		$en_slug = sanitize_title( $pair['en'] ) . '-en';
		foreach ( get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false, 'lang' => 'en', 'slug' => $en_slug ) ) as $t ) {
			$en_tid = (int) $t->term_id;
		}
		if ( ! $en_tid ) {
			$new = wp_insert_term( $pair['en'], $taxonomy, array( 'slug' => $en_slug ) );
			if ( ! is_wp_error( $new ) ) $en_tid = (int) $new['term_id'];
		}
		if ( $en_tid ) {
			$model->term->set_language( $en_tid, 'en' );
			pll_save_term_translations( array( 'ko' => $ko_tid, 'en' => $en_tid ) );
		}
		$term_links[ $taxonomy ][ $pair['ko'] ] = array( 'ko' => $ko_tid, 'en' => $en_tid );
		$term_links[ $taxonomy ][ $pair['en'] ] = array( 'ko' => $ko_tid, 'en' => $en_tid );
	}
}

/* Pages: EN counterparts */

foreach ( array( 'home' => array( 'Home', 'home-en' ), 'about' => array( 'About', 'about-us' ), 'contact' => array( 'Contact', 'contact-us' ) ) as $slug => $page_en ) {
	[ $en_title, $en_slug ] = $page_en;
	$ko_id = morrow_lang_find( 'page', $slug, 'ko' );
	$en_id = morrow_lang_find( 'page', $en_slug, 'en', $ko_id );
	if ( ! $en_id ) {
		$en_id = wp_insert_post( array( 'post_type' => 'page', 'post_name' => $en_slug, 'post_title' => $en_title, 'post_status' => 'publish' ), true );
		$en_id = is_wp_error( $en_id ) ? 0 : $en_id;
	}
	if ( $en_id ) {
		wp_update_post( array( 'ID' => $en_id, 'post_title' => $en_title, 'post_status' => 'publish' ) );
		$model->post->set_language( $en_id, 'en' );
		morrow_link( $ko_id, $en_id );
		morrow_normalize_slug( $en_id, $en_slug );
	}
}

/* Works: EN counterparts with translated fields */

$works_en = array(
	'aster' => array(
		'slug'            => 'aster-culture',
		'morrow_summary'  => 'A new way to feel closer to culture.',
		'morrow_problem'  => 'Many programs needed to feel like one memorable brand.',
		'morrow_approach' => 'Circular graphics and warm color connect the different moments.',
		'morrow_result'   => 'A fictional design study that gives discovery and booking a shared rhythm.',
	),
	'namu'  => array(
		'slug'            => 'namu-systems',
		'morrow_summary'  => 'Making complex data feel natural.',
		'morrow_problem'  => 'Different operational metrics were hard to understand at a glance.',
		'morrow_approach' => 'Repeating circles and clear hierarchy help people make decisions.',
		'morrow_result'   => 'A fictional product experience that makes data easier to read.',
	),
	'forma' => array(
		'slug'            => 'forma-place',
		'morrow_summary'  => 'Turning the potential of space into brand language.',
		'morrow_problem'  => 'Each space needed its own character within one brand.',
		'morrow_approach' => 'Architectural lines and generous space carry its character onto the screen.',
		'morrow_result'   => 'A fictional brand experience that conveys the place before a visit.',
	),
);

foreach ( $works_en as $slug => $en_meta ) {
	$en_slug = $en_meta['slug'];
	unset( $en_meta['slug'] );
	$ko_id = morrow_lang_find( 'work', $slug, 'ko' );
	$en_id = morrow_lang_find( 'work', $en_slug, 'en', $ko_id );
	if ( ! $ko_id ) continue;
	if ( ! $en_id ) {
		$en_id = wp_insert_post( array(
			'post_type'  => 'work',
			'post_name'  => $en_slug,
			'post_title' => get_the_title( $ko_id ),
			'post_status' => 'publish',
			'menu_order' => (int) get_post_field( 'menu_order', $ko_id ),
		), true );
		$en_id = is_wp_error( $en_id ) ? 0 : $en_id;
	}
	if ( ! $en_id ) continue;
	wp_update_post( array(
		'ID'          => $en_id,
		'post_title'  => get_the_title( $ko_id ),
		'post_status' => 'publish',
		'menu_order'  => (int) get_post_field( 'menu_order', $ko_id ),
	) );
	$model->post->set_language( $en_id, 'en' );
	foreach ( array( 'category', 'filter', 'year', 'image' ) as $f ) {
		update_post_meta( $en_id, "morrow_{$f}", get_post_meta( $ko_id, "morrow_{$f}", true ) );
	}
	foreach ( $en_meta as $k => $v ) {
		update_post_meta( $en_id, $k, $v );
	}
	morrow_link( $ko_id, $en_id );
	morrow_normalize_slug( $en_id, $en_slug );
}

/* Insights: EN counterparts with translated copy */

$insights_en = array(
	'motion-matters' => array(
		'slug'    => 'how-motion-gives-direction',
		'title'   => 'How motion gives direction',
		'excerpt' => 'Good motion catches the eye and guides the next action.',
		'tags'    => array( 'Motion', 'Experience' ),
		'copy'    => array(
			'intro'    => 'A strong experience may begin with a striking scene, but its direction is what stays with us.',
			'heading1' => 'Before asking what to show,<br>ask why it moves',
			'para1'    => 'Motion is the order of a story. It has meaning when it helps people see where they are and what comes next.',
			'para2'    => 'We ask the same question when shaping a brand story: does this change make the content easier to understand?',
			'quote'    => 'Good motion changes the screen while keeping the thought in motion.',
			'heading2' => 'The rhythm of small moments',
			'para3'    => 'The opening line, a project card, and the progress of a long read each serve a different purpose. They need not move at the same pace.',
			'para4'    => 'We move only where it helps, and pause when the reader wants to pause. This is sample content for a fictional demo.',
		),
	),
	'quiet-design'   => array(
		'slug'    => 'why-quiet-design-stays-with-us',
		'title'   => 'Why quiet design stays with us',
		'excerpt' => 'The message becomes clearer as we remove what is unnecessary.',
		'tags'    => array( 'Design', 'Typography' ),
		'copy'    => array(
			'intro'    => 'Quiet design is not an empty screen. It is the result of choosing what matters most.',
			'heading1' => 'The less we add,<br>the clearer it becomes',
			'para1'    => 'Adding more elements can make a screen feel rich, but when everything speaks at once, focus becomes difficult.',
			'para2'    => 'We start by stating the core message in one sentence, then remove what does not support it.',
			'quote'    => 'Space is where a message can breathe.',
			'heading2' => 'A lasting rhythm',
			'para3'    => 'Type, spacing, and contrast can give a brand character without extra effects.',
			'para4'    => 'Restraint does not erase character. It makes what matters more distinct. This is fictional demo content.',
		),
	),
	'better-stories' => array(
		'slug'    => 'questions-that-find-a-brands-next-story',
		'title'   => 'Questions that find a brand’s next story',
		'excerpt' => 'We decide what to say before deciding what to show.',
		'tags'    => array( 'Brand strategy', 'Storytelling' ),
		'copy'    => array(
			'intro'    => 'To find a brand’s next story, ask what it should leave with people before choosing a new expression.',
			'heading1' => 'The first question<br>is always about people',
			'para1'    => 'A brand does not speak alone. Its story begins by understanding people’s needs and hopes.',
			'para2'    => 'We listen to customers and teams, then look for recurring words that reveal the brand’s enduring promise.',
			'quote'    => 'A good story starts with close observation, not a louder voice.',
			'heading2' => 'Toward the next scene',
			'para3'    => 'Once we find the core idea, we carry it into screens, words, and motion.',
			'para4'    => 'The goal is a lasting language and system, beyond one campaign. This is fictional demo content.',
		),
	),
);

foreach ( $insights_en as $slug => $data ) {
	$en_slug = $data['slug'];
	$ko_id = morrow_lang_find( 'insight', $slug, 'ko' );
	$en_id = morrow_lang_find( 'insight', $en_slug, 'en', $ko_id );
	if ( ! $ko_id ) continue;
	$copy = $data['copy'];
	$content = sprintf(
		'<p class="article-intro">%s</p><h2>%s</h2><p>%s</p><p>%s</p><blockquote>%s</blockquote><h2>%s</h2><p>%s</p><p>%s</p>',
		$copy['intro'], $copy['heading1'], $copy['para1'], $copy['para2'], $copy['quote'], $copy['heading2'], $copy['para3'], $copy['para4']
	);
	$args = array(
		'post_type'    => 'insight',
		'post_name'    => $en_slug,
		'post_title'   => $data['title'],
		'post_excerpt' => $data['excerpt'],
		'post_content' => $content,
		'post_status'  => 'publish',
		'post_date'    => get_post_field( 'post_date', $ko_id ),
	);
	if ( $en_id ) {
		$args['ID'] = $en_id;
	}
	$en_id = wp_insert_post( wp_slash( $args ), true );
	$en_id = is_wp_error( $en_id ) ? 0 : $en_id;
	if ( ! $en_id ) continue;
	$model->post->set_language( $en_id, 'en' );
	$ko_terms = wp_get_post_terms( $ko_id, 'insight_cat', array( 'fields' => 'names' ) );
	$en_term_ids = array();
	foreach ( $ko_terms as $name ) {
		if ( ! empty( $term_links['insight_cat'][ $name ]['en'] ) ) $en_term_ids[] = $term_links['insight_cat'][ $name ]['en'];
	}
	if ( $en_term_ids ) {
		wp_set_post_terms( $en_id, $en_term_ids, 'insight_cat' );
	}
	$en_tag_ids = array();
	foreach ( $data['tags'] as $tag_name ) {
		if ( ! empty( $term_links['insight_tag'][ $tag_name ]['en'] ) ) $en_tag_ids[] = $term_links['insight_tag'][ $tag_name ]['en'];
	}
	if ( $en_tag_ids ) wp_set_post_terms( $en_id, $en_tag_ids, 'insight_tag' );
	morrow_link( $ko_id, $en_id );
	morrow_normalize_slug( $en_id, $en_slug );
}

/* Remove stale EN leftovers: posts still carrying a KO slug (or its -N variant)
   that are not the linked translation. */
foreach ( array( 'page', 'work', 'insight' ) as $type ) {
	foreach ( get_posts( array( 'post_type' => $type, 'posts_per_page' => -1, 'lang' => 'en' ) ) as $p ) {
		$base = preg_replace( '/-\d+$/', '', $p->post_name );
		$ko_sibling = morrow_lang_find( $type, $base, 'ko' );
		if ( ! $ko_sibling ) continue;
		$tr = pll_get_post_translations( $ko_sibling );
		if ( (int) ( $tr['en'] ?? 0 ) !== (int) $p->ID ) {
			wp_delete_post( $p->ID, true );
		}
	}
}

WP_CLI::success( 'Polylang languages + EN translations seeded.' );
