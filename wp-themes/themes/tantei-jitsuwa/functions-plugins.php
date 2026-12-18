<?php
/**
 * 特定のプラグインの挙動に関わる処理
 *
 * @package tantei-jitsuwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * ---------- WP Popular Posts（「よく読まれている事例」の集計） ----------
 *
 * プラグインは閲覧数を数えるためだけに使い、一覧の表示はテーマの部品で行う.
 */

/**
 * 直近7日間（今日を含む）でよく読まれている事例の ID を、閲覧数の多い順に返す
 *
 * @param int $limit 最大の件数.
 * @return int[]|null 閲覧の記録がなければ空の配列。プラグインが無効なら null.
 */
function tjtw_get_popular_case_ids( $limit ) {
	if ( ! class_exists( '\WordPressPopularPosts\Query' ) ) {
		return null;
	}

	// プラグインは子カテゴリーを自動で含めないので、調査の種類をすべて渡す.
	$terms = tjtw_get_case_types();
	if ( ! $terms ) {
		// 空のまま渡すと絞り込みが効かず、コラムも混ざる.
		return array();
	}

	$query = new \WordPressPopularPosts\Query(
		array(
			'range'     => 'last7days',
			'order_by'  => 'views',
			'post_type' => 'post',
			'limit'     => $limit,
			'taxonomy'  => 'category',
			'term_id'   => implode( ',', wp_list_pluck( $terms, 'term_id' ) ),
		)
	);
	return array_map( 'intval', wp_list_pluck( (array) $query->get_posts(), 'id' ) );
}

/**
 * プラグインの一覧用の CSS を読み込まない（一覧はテーマの部品で表示するため）
 */
function tjtw_dequeue_popular_posts_css() {
	wp_dequeue_style( 'wordpress-popular-posts-css' );
}
add_action( 'wp_enqueue_scripts', 'tjtw_dequeue_popular_posts_css', 20 );
add_filter( 'wpp_insert_loading_animation_styles', '__return_false' );
