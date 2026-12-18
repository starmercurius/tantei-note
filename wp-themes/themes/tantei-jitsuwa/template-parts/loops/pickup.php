<?php
/**
 * 編集部のおすすめ
 *
 * 分類「編集部おすすめ」のどれかが付いた記事から、表示のたびにランダムに選ぶ。
 * 事例・コラムのどちらも対象。画像の上に文字を重ねるため、アイキャッチのない記事は選ばない.
 *
 * @package tantei-jitsuwa
 */

$tjtw_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => TJTW_PICKUP_COUNT,
		'orderby'             => 'rand',
		'tax_query'           => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => TJTW_TAX_PICKUP,
				'operator' => 'EXISTS',
			),
		),
		'meta_key'            => '_thumbnail_id', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $tjtw_query->have_posts() ) {
	return;
}
?>
<h2 id="pickup">編集部のおすすめ<small>PICK UP</small></h2>
<div class="navi-cards">
	<?php
	while ( $tjtw_query->have_posts() ) {
		$tjtw_query->the_post();
		get_template_part( 'template-parts/cards/navi-card' );
	}
	wp_reset_postdata();
	?>
</div>
