<?php
/**
 * 編集部のおすすめ（トップページに出す記事を選ぶための、非公開の分類）
 *
 * @package tantei-jitsuwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 分類「編集部おすすめ」を登録する
 *
 * 管理画面だけで使う。public を false にして、一覧ページ・サイトマップなど表側には出さない.
 */
function tjtw_register_pickup_taxonomy() {
	register_taxonomy(
		TJTW_TAX_PICKUP,
		'post',
		array(
			'labels'            => array(
				'name'          => '編集部おすすめ',
				'singular_name' => '編集部おすすめ',
				'menu_name'     => '編集部おすすめ',
				'all_items'     => 'すべての分類',
				'edit_item'     => '分類を編集',
				'update_item'   => '分類を更新',
				'add_new_item'  => '分類を追加',
				'new_item_name' => '新しい分類の名前',
				'parent_item'   => '親の分類',
				'search_items'  => '分類を検索',
				'not_found'     => '分類が見つかりませんでした',
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_tagcloud'     => false,
			'show_in_rest'      => false,
			'rewrite'           => false,
			// チェックボックスで選べるように、カテゴリーと同じ階層のある形にする.
			'hierarchical'      => true,
		)
	);
}
add_action( 'init', 'tjtw_register_pickup_taxonomy' );
