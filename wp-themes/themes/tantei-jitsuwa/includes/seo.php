<?php
/**
 * 検索エンジン・SNS 向けの出力（description、OGP、JSON-LD）
 *
 * 出力するのは、トップ・記事・固定ページ・カテゴリーの一覧だけ。
 * title タグと、記事・固定ページの canonical は WordPress の標準の機能、
 * XML サイトマップはプラグインに任せる。
 *
 * @package tantei-jitsuwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 固定ページでも抜粋を使えるようにする（description に使うため）
 */
function tjtw_add_page_excerpt() {
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'tjtw_add_page_excerpt' );

/**
 * HTML を、改行やタグのない1行の文字にする
 *
 * @param string $html HTML または文字.
 * @return string
 */
function tjtw_to_plain_text( $html ) {
	$text = wp_strip_all_tags( strip_shortcodes( $html ) );
	$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return trim( preg_replace( '/\s+/u', ' ', $text ) );
}

/**
 * 記事・固定ページの説明文を返す
 *
 * 抜粋を使う。未入力なら、本文の最初の段落を120文字までにして使う。
 *
 * @param WP_Post $post 記事・固定ページ.
 * @return string パスワードで保護されているときや、本文もないときは空文字.
 */
function tjtw_get_post_description( $post ) {
	if ( post_password_required( $post ) ) {
		return '';
	}

	$description = tjtw_to_plain_text( $post->post_excerpt );
	if ( '' !== $description ) {
		return $description;
	}

	if ( preg_match( '/<p\b[^>]*>(.*?)<\/p>/is', wpautop( $post->post_content ), $matches ) ) {
		$description = tjtw_to_plain_text( $matches[1] );
	}
	return mb_strlen( $description ) > 120 ? mb_substr( $description, 0, 119 ) . '…' : $description;
}

/**
 * OGP の画像を返す（記事・固定ページはアイキャッチ。なければ共通の画像）
 *
 * @param WP_Post|null $post 記事・固定ページ.
 * @return array{url: string, width: int, height: int}
 */
function tjtw_get_seo_image( $post ) {
	$image = $post ? wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'full' ) : false;
	if ( $image ) {
		return array(
			'url'    => $image[0],
			'width'  => (int) $image[1],
			'height' => (int) $image[2],
		);
	}

	$size = wp_getimagesize( get_theme_file_path( TJTW_OGP_IMAGE ) );
	return array(
		'url'    => get_theme_file_uri( TJTW_OGP_IMAGE ),
		'width'  => $size ? $size[0] : 0,
		'height' => $size ? $size[1] : 0,
	);
}

/**
 * 表示中のページの、タイトル・説明文・URL・画像をまとめて返す
 *
 * @return array|null 出力の対象でないページ（検索結果、404など）は null.
 */
function tjtw_get_seo_data() {
	if ( is_front_page() ) {
		// 表示設定が「最新の投稿」のときは、固定ページがない.
		$post = is_page() ? get_queried_object() : null;
		return array(
			'type'        => 'front',
			'title'       => get_bloginfo( 'name', 'raw' ),
			'description' => $post ? tjtw_get_post_description( $post ) : tjtw_to_plain_text( get_bloginfo( 'description', 'raw' ) ),
			'url'         => home_url( '/' ),
			'image'       => tjtw_get_seo_image( $post ),
		);
	}

	if ( is_singular( array( 'post', 'page' ) ) ) {
		$post = get_queried_object();
		return array(
			'type'        => $post->post_type,
			'title'       => tjtw_to_plain_text( $post->post_title ),
			'description' => tjtw_get_post_description( $post ),
			'url'         => get_permalink( $post ),
			'image'       => tjtw_get_seo_image( $post ),
		);
	}

	if ( is_category() ) {
		$term = get_queried_object();
		return array(
			'type'        => 'category',
			'title'       => tjtw_to_plain_text( $term->name ),
			// 2ページ目以降は、1ページ目と同じ説明文を出さない.
			'description' => is_paged() ? '' : tjtw_to_plain_text( $term->description ),
			'url'         => is_paged() ? get_pagenum_link( get_query_var( 'paged' ), false ) : get_category_link( $term ),
			'image'       => tjtw_get_seo_image( null ),
		);
	}

	return null;
}

/**
 * JSON-LD の Organization（このメディア。運営会社は parentOrganization）を返す
 *
 * @return array
 */
function tjtw_get_organization_schema() {
	return array(
		'@type'              => 'Organization',
		'@id'                => home_url( '/#organization' ),
		'name'               => get_bloginfo( 'name', 'raw' ),
		'url'                => home_url( '/' ),
		'logo'               => array(
			'@type' => 'ImageObject',
			'url'   => get_theme_file_uri( 'images/logo.png' ),
		),
		'parentOrganization' => array(
			'@type' => 'Organization',
			'name'  => TJTW_COMPANY_NAME,
		),
	);
}

/**
 * JSON-LD の Article を返す
 *
 * @param WP_Post $post 記事.
 * @param array   $data tjtw_get_seo_data() の値.
 * @return array
 */
function tjtw_get_article_schema( $post, $data ) {
	$published = get_post_datetime( $post );
	$modified  = get_post_datetime( $post, 'modified' );

	$schema = array(
		'@type'            => 'Article',
		'headline'         => $data['title'],
		'mainEntityOfPage' => $data['url'],
		'author'           => array(
			'@type' => 'Organization',
			'name'  => '探偵実話 編集部',
			'url'   => home_url( '/' ),
		),
		'publisher'        => tjtw_get_organization_schema(),
	);
	if ( '' !== $data['description'] ) {
		$schema['description'] = $data['description'];
	}
	// 構造化データの画像は、その記事のものだけにする（共通の画像は入れない）.
	if ( has_post_thumbnail( $post ) ) {
		$schema['image'] = $data['image']['url'];
	}
	if ( $published && $modified ) {
		$schema['datePublished'] = $published->format( DATE_W3C );
		$schema['dateModified']  = max( $published, $modified )->format( DATE_W3C );
	}
	return $schema;
}

/**
 * JSON-LD の BreadcrumbList を返す（中身は、画面のパンくずと同じ。タイトルは省略しない）
 *
 * @param array $data tjtw_get_seo_data() の値.
 * @return array
 */
function tjtw_get_breadcrumb_schema( $data ) {
	$items    = array( array( 'ホーム', home_url( '/' ) ) );
	$category = 'post' === $data['type'] ? tjtw_get_main_category( get_queried_object_id() ) : null;
	if ( $category ) {
		$items[] = array( tjtw_to_plain_text( $category->name ), get_category_link( $category ) );
	}
	$items[] = array( $data['title'], $data['url'] );

	$list = array();
	foreach ( $items as $index => $item ) {
		$list[] = array(
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'name'     => $item[0],
			'item'     => $item[1],
		);
	}
	return array(
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $list,
	);
}

/**
 * Description と OGP・X カードの meta タグを出力する
 *
 * @param array $data tjtw_get_seo_data() の値.
 */
function tjtw_the_meta_tags( $data ) {
	if ( '' !== $data['description'] ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $data['description'] ) );
	}

	$tags = array(
		'og:site_name'   => get_bloginfo( 'name', 'raw' ),
		'og:locale'      => 'ja_JP',
		'og:type'        => 'post' === $data['type'] ? 'article' : 'website',
		'og:title'       => $data['title'],
		'og:description' => $data['description'],
		'og:url'         => $data['url'],
		'og:image'       => $data['image']['url'],
	);
	if ( $data['image']['width'] && $data['image']['height'] ) {
		$tags['og:image:width']  = $data['image']['width'];
		$tags['og:image:height'] = $data['image']['height'];
	}
	foreach ( $tags as $property => $content ) {
		if ( '' !== $content ) {
			printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
		}
	}

	// タイトル・説明文・画像は、X も OGP の値を使う.
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}

/**
 * JSON-LD を出力する
 *
 * @param array $data tjtw_get_seo_data() の値.
 */
function tjtw_the_json_ld( $data ) {
	if ( 'front' === $data['type'] ) {
		$graph = array(
			array(
				'@type'     => 'WebSite',
				'@id'       => home_url( '/#website' ),
				'name'      => $data['title'],
				'url'       => $data['url'],
				'publisher' => array( '@id' => home_url( '/#organization' ) ),
			),
			tjtw_get_organization_schema(),
		);
	} else {
		$graph = array( tjtw_get_breadcrumb_schema( $data ) );
		if ( 'post' === $data['type'] ) {
			array_unshift( $graph, tjtw_get_article_schema( get_queried_object(), $data ) );
		}
	}

	$json = wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		// HEX の指定は、値に </script> などがあってもタグとして扱われないようにするため.
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
	);
	if ( $json ) {
		echo '<script type="application/ld+json">' . $json . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Head に、検索エンジン・SNS 向けの情報を出力する
 */
function tjtw_the_seo_head() {
	$data = tjtw_get_seo_data();
	if ( $data ) {
		tjtw_the_meta_tags( $data );
		tjtw_the_json_ld( $data );
	}
}
// title タグ（優先度1）のすぐ後に出す.
add_action( 'wp_head', 'tjtw_the_seo_head', 2 );
