<?php
/**
 * サイト内で使う定数
 *
 * @package tantei-jitsuwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 姉妹サイト「探偵の窓口」の URL.
define( 'TJTW_MADO_URL', 'https://tantei-mado.jp/' );

// 運営会社名。仮の値なので、公開前に正式な会社名に置き換える.
define( 'TJTW_COMPANY_NAME', '株式会社○○' );

// アイキャッチのないページの OGP の画像。仮の画像なので、公開前に専用の画像（1200×630px）に置き換える.
define( 'TJTW_OGP_IMAGE', 'images/case-012.jpg' );

// カテゴリーのスラッグ。仮の値で、変えるときは管理画面のカテゴリーとここを合わせる.
define( 'TJTW_CAT_CASE', 'jirei' );
define( 'TJTW_CAT_COLUMN', 'column' );

// 調査の種類（「事例」の子カテゴリー）。この順に表示する.
define( 'TJTW_CAT_TYPES', array( 'uwaki', 'sokou', 'kekkon', 'hitosagashi' ) );

// トップの「編集部のおすすめ」の記事を選ぶための分類（管理画面だけで使う）と、表示する件数.
define( 'TJTW_TAX_PICKUP', 'tjtw_pickup' );
define( 'TJTW_PICKUP_COUNT', 2 );
