<?php
/**
 * 記事のカードに関わる処理
 *
 * @package tantei-jitsuwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * トップの2列のカードに、アイキャッチを出力する
 *
 * sizes は scss/_cards.scss のカードの幅に合わせる（520px 以下は1列、1023px 以下は画面の半分）。
 */
function tjtw_the_card_image() {
	the_post_thumbnail(
		'medium_large',
		array(
			'alt'   => '',
			'sizes' => '(max-width: 520px) 100vw, (max-width: 1023px) 50vw, 340px',
		)
	);
}

/**
 * 事例の抜粋を、最初の「｜」で結末と詳細に分ける
 *
 * 例：「結末：慰謝料120万円・再構築｜30代後半・女性／調査3日間・297,000円」
 * 「｜」がない抜粋は、全体を詳細として返す。抜粋が未入力なら、どちらも空文字（本文からは作らない）。
 *
 * @param int|WP_Post $post 記事.
 * @return array{outcome: string, detail: string}
 */
function tjtw_get_case_excerpt( $post ) {
	$parts = explode( '｜', trim( get_post( $post )->post_excerpt ), 2 );

	if ( 2 === count( $parts ) ) {
		return array(
			'outcome' => trim( $parts[0] ),
			'detail'  => trim( $parts[1] ),
		);
	}
	return array(
		'outcome' => '',
		'detail'  => $parts[0],
	);
}
