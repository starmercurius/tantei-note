<?php
/**
 * よく読まれている事例（サイドバー。5件）
 *
 * 集計方法が決まるまで、仮に新着の事例を表示する.
 *
 * @package tantei-jitsuwa
 */

$tjtw_query = new WP_Query(
	array(
		'category_name'       => TJTW_CAT_CASE,
		'posts_per_page'      => 5,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $tjtw_query->have_posts() ) {
	return;
}
?>
<div class="widget">
	<h3 class="widget-title"><i class="fa-solid fa-crown" aria-hidden="true"></i>よく読まれている事例</h3>
	<ol class="rank-list">
		<?php
		while ( $tjtw_query->have_posts() ) {
			$tjtw_query->the_post();
			get_template_part( 'template-parts/cards/rank-item', null, array( 'number' => $tjtw_query->current_post + 1 ) );
		}
		wp_reset_postdata();
		?>
	</ol>
</div>
