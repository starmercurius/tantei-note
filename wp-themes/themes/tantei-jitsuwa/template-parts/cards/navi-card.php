<?php
/**
 * 編集部のおすすめのカード（画像の上に文字を重ねる。ループの中で使う）
 *
 * @package tantei-jitsuwa
 */

$tjtw_summary = tjtw_get_case_summary( get_the_ID() );
$tjtw_text    = $tjtw_summary['outcome'] ? $tjtw_summary['outcome'] : $tjtw_summary['detail'];
?>
<a href="<?php the_permalink(); ?>" class="navi-card">
	<span class="ribbon">PICK UP</span>
	<div class="img"><?php tjtw_the_card_image(); ?></div>
	<?php if ( has_post_thumbnail() ) : ?>
		<span class="img-note">※イメージ</span>
	<?php endif; ?>
	<div class="body">
		<span class="t"><?php the_title(); ?></span>
		<?php if ( $tjtw_text ) : ?>
			<span class="d"><?php echo esc_html( $tjtw_text ); ?></span>
		<?php endif; ?>
	</div>
</a>
