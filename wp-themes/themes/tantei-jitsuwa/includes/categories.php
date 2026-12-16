<?php
/**
 * カテゴリー（事例・調査の種類・コラム）に関わる処理
 *
 * @package tantei-jitsuwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 調査の種類のカテゴリーを、決めた順に返す（記事が0件のものも含む）
 *
 * @return WP_Term[]
 */
function tjtw_get_case_types() {
	$terms = array();
	foreach ( TJTW_CAT_TYPES as $slug ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( $term ) {
			$terms[] = $term;
		}
	}
	return $terms;
}

/**
 * 記事に付いている調査の種類を返す
 *
 * @param int $post_id 記事の ID.
 * @return WP_Term|null 付いていなければ（コラムなど） null.
 */
function tjtw_get_case_type( $post_id ) {
	foreach ( get_the_category( $post_id ) as $term ) {
		if ( in_array( $term->slug, TJTW_CAT_TYPES, true ) ) {
			return $term;
		}
	}
	return null;
}

/**
 * 記事ページに出すカテゴリーを返す（事例は調査の種類、コラムは「お役立ちコラム」）
 *
 * @param int $post_id 記事の ID.
 * @return WP_Term|null カテゴリーがなければ null.
 */
function tjtw_get_main_category( $post_id ) {
	$type = tjtw_get_case_type( $post_id );
	if ( $type ) {
		return $type;
	}
	$terms = get_the_category( $post_id );
	return $terms ? $terms[0] : null;
}

/**
 * 記事に付いている調査の種類の名前を返す
 *
 * @param int $post_id 記事の ID.
 * @return string 付いていなければ空文字.
 */
function tjtw_get_case_type_name( $post_id ) {
	$term = tjtw_get_case_type( $post_id );
	return $term ? $term->name : '';
}

/**
 * スラッグからカテゴリーの一覧ページの URL を返す
 *
 * @param string $slug カテゴリーのスラッグ.
 * @return string カテゴリーがなければ空文字.
 */
function tjtw_get_category_url( $slug ) {
	$term = get_term_by( 'slug', $slug, 'category' );
	return $term ? get_category_link( $term ) : '';
}
