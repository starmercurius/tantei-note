<?php
/**
 * お役立ちコラム（新着5件）
 *
 * @package tantei-jitsuwa
 */

$tjtw_query = new WP_Query(
	array(
		'category_name'       => TJTW_CAT_COLUMN,
		'posts_per_page'      => 5,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $tjtw_query->have_posts() ) {
	return;
}
?>
<h2 id="column">お役立ちコラム<small>COLUMN</small></h2>
<ol class="column-list">
	<?php
	while ( $tjtw_query->have_posts() ) {
		$tjtw_query->the_post();
		get_template_part( 'template-parts/cards/column-item', null, array( 'number' => $tjtw_query->current_post + 1 ) );
	}
	wp_reset_postdata();
	?>
</ol>
<div class="center-btn"><a href="<?php echo esc_url( tjtw_get_category_url( TJTW_CAT_COLUMN ) ); ?>" class="btn-key">お役立ちコラムをもっと読む</a></div>
