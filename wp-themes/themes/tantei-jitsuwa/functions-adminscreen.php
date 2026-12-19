<?php
/**
 * 管理画面の挙動に関わる処理
 *
 * @package tantei-jitsuwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 投稿・固定ページの編集画面で、抜粋の欄を最初から表示する（description に使うため）
 *
 * 表示オプションを自分で変えたことがあるユーザーには効かない。
 *
 * @param string[] $hidden 最初は隠す欄の ID.
 * @return string[]
 */
function tjtw_show_excerpt_box( $hidden ) {
	return array_diff( $hidden, array( 'postexcerpt' ) );
}
add_filter( 'default_hidden_meta_boxes', 'tjtw_show_excerpt_box' );
