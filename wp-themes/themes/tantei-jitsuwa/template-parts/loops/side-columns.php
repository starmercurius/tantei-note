<?php
/**
 * お役立ちコラム（記事ページのサイドバー。新着5件と一覧へのリンク）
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
$tjtw_column_url = tjtw_get_category_url( TJTW_CAT_COLUMN );
?>
<div class="widget">
	<h3 class="widget-title"><i class="fa-solid fa-book-open" aria-hidden="true"></i>お役立ちコラム</h3>
	<ul class="cat-list">
		<?php
		while ( $tjtw_query->have_posts() ) :
			$tjtw_query->the_post();
			?>
			<li><a href="<?php the_permalink(); ?>"><span><?php the_title(); ?></span></a></li>
			<?php
		endwhile;
		wp_reset_postdata();
		?>
	</ul>
	<?php if ( $tjtw_column_url ) : ?>
		<a href="<?php echo esc_url( $tjtw_column_url ); ?>" class="widget-more">お役立ちコラム一覧へ<i class="fa-solid fa-angle-right" aria-hidden="true"></i></a>
	<?php endif; ?>
</div>
