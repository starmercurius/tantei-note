<?php
/**
 * 調査の種類から探す
 *
 * @package tantei-jitsuwa
 */

$tjtw_types = tjtw_get_case_types();
if ( ! $tjtw_types ) {
	return;
}
?>
<section class="recommended">
	<div class="wrap">
		<nav class="cat-band" aria-labelledby="cat-band-title">
			<p class="cat-band-title" id="cat-band-title">調査の種類から探す</p>
			<ul class="cat-band-list">
				<?php foreach ( $tjtw_types as $tjtw_type ) : ?>
					<li><a href="<?php echo esc_url( get_category_link( $tjtw_type ) ); ?>"><?php echo esc_html( $tjtw_type->name ); ?><span class="cnt"><?php echo esc_html( number_format_i18n( $tjtw_type->count ) ); ?></span></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
	</div>
</section>
