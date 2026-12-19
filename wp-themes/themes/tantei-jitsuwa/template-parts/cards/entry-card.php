<?php
/**
 * 事例のカード（縦型。ループの中で使う）
 *
 * @package tantei-jitsuwa
 *
 * @var array $args compact: true なら結末だけを出し、日付を省く（関連記事用。省略可）.
 */

$tjtw_compact = ! empty( $args['compact'] );
$tjtw_type    = tjtw_get_case_type_name( get_the_ID() );
$tjtw_summary = tjtw_get_case_summary( get_the_ID() );
?>
<a href="<?php the_permalink(); ?>" class="entry-card">
	<div class="thumb">
		<?php if ( $tjtw_type ) : ?>
			<span class="cat-label"><?php echo esc_html( $tjtw_type ); ?></span>
		<?php endif; ?>
		<div class="img"><?php tjtw_the_card_image(); ?></div>
		<?php if ( has_post_thumbnail() ) : ?>
			<span class="img-note">※イメージ</span>
		<?php endif; ?>
	</div>
	<div class="title"><?php the_title(); ?></div>
	<?php if ( $tjtw_summary['outcome'] ) : ?>
		<p class="snippet"><b><?php echo esc_html( $tjtw_summary['outcome'] ); ?></b><?php echo ! $tjtw_compact && $tjtw_summary['detail'] ? esc_html( '｜' . $tjtw_summary['detail'] ) : ''; ?></p>
	<?php elseif ( $tjtw_summary['detail'] ) : ?>
		<p class="snippet"><?php echo esc_html( $tjtw_summary['detail'] ); ?></p>
	<?php endif; ?>
	<?php if ( ! $tjtw_compact ) : ?>
		<div class="meta"><i class="fa-regular fa-clock" aria-hidden="true"></i><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time></div>
	<?php endif; ?>
</a>
