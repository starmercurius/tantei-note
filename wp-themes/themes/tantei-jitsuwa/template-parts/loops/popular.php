<?php
/**
 * よく読まれている事例（サイドバー。直近7日間の閲覧数の多い順に、最大5件）
 *
 * 閲覧の記録がまだないときは「集計中...」と出す。集計用のプラグインが無効なら、枠ごと出さない.
 *
 * @package tantei-jitsuwa
 */

$tjtw_ids = tjtw_get_popular_case_ids( 5 );
if ( null === $tjtw_ids ) {
	return;
}
?>
<div class="widget">
	<h3 class="widget-title"><i class="fa-solid fa-crown" aria-hidden="true"></i>よく読まれている事例</h3>
	<?php if ( $tjtw_ids ) : ?>
		<ol class="rank-list">
			<?php
			$tjtw_query = new WP_Query(
				array(
					'post__in'            => $tjtw_ids,
					'orderby'             => 'post__in',
					'posts_per_page'      => count( $tjtw_ids ),
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				)
			);
			while ( $tjtw_query->have_posts() ) {
				$tjtw_query->the_post();
				get_template_part( 'template-parts/cards/rank-item', null, array( 'number' => $tjtw_query->current_post + 1 ) );
			}
			wp_reset_postdata();
			?>
		</ol>
	<?php else : ?>
		<p class="rank-empty">集計中...</p>
	<?php endif; ?>
</div>
