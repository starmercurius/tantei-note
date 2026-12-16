<?php
/**
 * 前後の事例へのリンク（前の記事＝古いほう、次の記事＝新しいほう）
 *
 * @package tantei-jitsuwa
 */

$tjtw_links = array_filter(
	array(
		'prev' => tjtw_get_adjacent_case( get_the_ID(), true ),
		'next' => tjtw_get_adjacent_case( get_the_ID(), false ),
	)
);
if ( ! $tjtw_links ) {
	return;
}
?>
<nav class="pager" aria-label="前後の記事">
	<?php foreach ( $tjtw_links as $tjtw_class => $tjtw_post ) : ?>
		<a href="<?php echo esc_url( get_permalink( $tjtw_post ) ); ?>" class="<?php echo esc_attr( $tjtw_class ); ?>">
			<span class="thumb"><span class="img">
			<?php
			echo get_the_post_thumbnail(
				$tjtw_post,
				'medium',
				array(
					'alt'   => '',
					'sizes' => '80px',
				)
			);
			?>
			</span></span>
			<span><small><?php echo 'prev' === $tjtw_class ? '&lt; 前の記事' : '次の記事 &gt;'; ?></small><?php echo esc_html( get_the_title( $tjtw_post ) ); ?></span>
		</a>
	<?php endforeach; ?>
</nav>
