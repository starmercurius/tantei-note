<?php
/**
 * 記事ページの目次
 *
 * @package tantei-jitsuwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 記事の本文に目次を入れ、見出しに id を付ける
 *
 * h2 が2つ以上あるとき、最初の h2 の直前に入れる。すでにある id は変えない。
 *
 * @param string $content 本文.
 * @return string
 */
function tjtw_insert_toc( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$pattern = '/<h2\b[^>]*>(.*?)<\/h2>/is';
	if ( preg_match_all( $pattern, $content ) < 2 ) {
		return $content;
	}

	// 自動で付ける id が、本文にある id と重ならないようにする.
	preg_match_all( '/\sid=["\']([^"\']+)["\']/i', $content, $matches );
	$used   = $matches[1];
	$number = 0;
	$items  = '';

	$content = preg_replace_callback(
		$pattern,
		function ( $heading ) use ( $used, &$number, &$items ) {
			$tag = new WP_HTML_Tag_Processor( $heading[0] );
			$tag->next_tag();
			$id = $tag->get_attribute( 'id' );

			if ( ! is_string( $id ) || '' === $id ) {
				do {
					++$number;
					$id = 'toc-' . $number;
				} while ( in_array( $id, $used, true ) );
				$tag->set_attribute( 'id', $id );
			}

			$items .= '<li><a href="#' . esc_attr( $id ) . '">' . esc_html( wp_strip_all_tags( $heading[1] ) ) . '</a></li>';
			return $tag->get_updated_html();
		},
		$content
	);

	$toc = '<details class="toc"><summary class="toc-title">目次</summary><nav class="toc-content" aria-label="目次"><ol>' . $items . '</ol></nav></details>' . "\n";

	$position = stripos( $content, '<h2' );
	return substr( $content, 0, $position ) . $toc . substr( $content, $position );
}
// 本文の自動整形（優先度10）とショートコード（11）のあとに動かす.
add_filter( 'the_content', 'tjtw_insert_toc', 12 );
