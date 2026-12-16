<?php
/**
 * 新着の事例（6件。コラムは含めない）
 *
 * @package tantei-jitsuwa
 */

$tjtw_query = new WP_Query(
	array(
		'category_name'       => TJTW_CAT_CASE,
		'posts_per_page'      => 6,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $tjtw_query->have_posts() ) {
	return;
}
?>
<h2 id="new">新着の事例<small>NEW FILES</small></h2>
<div class="entry-cards">
	<?php
	while ( $tjtw_query->have_posts() ) {
		$tjtw_query->the_post();
		get_template_part( 'template-parts/cards/entry-card' );
	}
	wp_reset_postdata();
	?>
</div>
<div class="center-btn"><a href="<?php echo esc_url( tjtw_get_category_url( TJTW_CAT_CASE ) ); ?>" class="btn-key">事例一覧を見る</a></div>
