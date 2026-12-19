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
 * 事例のカードに出す、結末と詳細（依頼者・期間・費用）を返す
 *
 * 値は ACF の入力欄で入れる。表示が ACF に左右されないように、WordPress の関数で読む。
 * 抜粋は description 用の要約なので、カードには使わない。
 *
 * @param int $post_id 記事の ID.
 * @return array{outcome: string, detail: string} 例：「結末：慰謝料120万円・再構築」「30代後半・女性／調査3日間・297,000円」。未入力なら空文字.
 */
function tjtw_get_case_summary( $post_id ) {
	$outcome = trim( (string) get_post_meta( $post_id, 'tjtw_outcome', true ) );

	return array(
		'outcome' => '' !== $outcome ? '結末：' . $outcome : '',
		'detail'  => trim( (string) get_post_meta( $post_id, 'tjtw_case_detail', true ) ),
	);
}
