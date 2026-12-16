<?php
/**
 * 関連記事・前後の記事の取得
 *
 * @package tantei-jitsuwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 事例を新しい順に取得する
 *
 * @param array $args WP_Query の引数（追加・上書きする分）.
 * @return WP_Post[]
 */
function tjtw_query_cases( $args ) {
	$query = new WP_Query(
		array_merge(
			array(
				'category_name'       => TJTW_CAT_CASE,
				'post_status'         => 'publish',
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			),
			$args
		)
	);
	return $query->posts;
}

/**
 * 関連記事を返す
 *
 * 同じ調査の種類の新しい事例を優先し、足りない分はほかの種類の新しい事例で埋める。
 * コラムでは、種類に関係なく新しい事例を返す。
 *
 * @param int $post_id 記事の ID.
 * @param int $count   件数.
 * @return WP_Post[]
 */
function tjtw_get_related_cases( $post_id, $count = 3 ) {
	$type  = tjtw_get_case_type( $post_id );
	$posts = array();

	if ( $type ) {
		$posts = tjtw_query_cases(
			array(
				'category_name'  => $type->slug,
				'posts_per_page' => $count,
				'post__not_in'   => array( $post_id ),
			)
		);
	}

	$shortage = $count - count( $posts );
	if ( $shortage > 0 ) {
		$exclude = array_merge( array( $post_id ), wp_list_pluck( $posts, 'ID' ) );
		$posts   = array_merge(
			$posts,
			tjtw_query_cases(
				array(
					'posts_per_page' => $shortage,
					'post__not_in'   => $exclude,
				)
			)
		);
	}
	return $posts;
}

/**
 * 前後の事例を返す（調査の種類は問わない。コラムは含めない）
 *
 * コラムでは、そのコラムの投稿日時を基準に、前後の事例を返す。
 *
 * @param int|WP_Post $post     記事.
 * @param bool        $previous true なら1つ古い事例、false なら1つ新しい事例.
 * @return WP_Post|null
 */
function tjtw_get_adjacent_case( $post, $previous ) {
	$posts = tjtw_query_cases(
		array(
			'posts_per_page' => 1,
			'order'          => $previous ? 'DESC' : 'ASC',
			'date_query'     => array( array( $previous ? 'before' : 'after' => get_post( $post )->post_date ) ),
		)
	);
	return $posts ? $posts[0] : null;
}
