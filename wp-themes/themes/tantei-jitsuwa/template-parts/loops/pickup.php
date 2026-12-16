<?php
/**
 * 編集部のおすすめ（2件）
 *
 * 選び方が決まるまでの仮の条件：アイキャッチのある事例を古い順に2件。
 *
 * @package tantei-jitsuwa
 */

$tjtw_query = new WP_Query(
	array(
		'category_name'       => TJTW_CAT_CASE,
		'posts_per_page'      => 2,
		'order'               => 'ASC',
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
