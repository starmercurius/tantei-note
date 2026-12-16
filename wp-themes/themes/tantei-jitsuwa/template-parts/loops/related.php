<?php
/**
 * あわせて読みたい事例（3件）
 *
 * @package tantei-jitsuwa
 */

$tjtw_posts = tjtw_get_related_cases( get_the_ID() );
if ( ! $tjtw_posts ) {
	return;
}
?>
<section>
	<div class="related-title">あわせて読みたい事例</div>
	<div class="related-cards">
		<?php
		global $post;
		foreach ( $tjtw_posts as $post ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			setup_postdata( $post );
			get_template_part( 'template-parts/cards/entry-card', null, array( 'compact' => true ) );
		}
		wp_reset_postdata();
		?>
	</div>
</section>
