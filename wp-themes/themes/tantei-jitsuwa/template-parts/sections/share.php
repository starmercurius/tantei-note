<?php
/**
 * SNS のシェアボタン（ループの中で使う。URL のコピーは js/share.js）
 *
 * @package tantei-jitsuwa
 */

$tjtw_permalink = get_permalink();
$tjtw_url       = rawurlencode( $tjtw_permalink );
$tjtw_title     = rawurlencode( wp_strip_all_tags( get_post()->post_title ) . '｜' . get_bloginfo( 'name', 'raw' ) );
?>
<div class="share">
	<div class="share-title"><?php echo tjtw_get_case_type( get_the_ID() ) ? 'この事例をシェアする' : 'この記事をシェアする'; ?></div>
	<div class="share-buttons">
		<a href="<?php echo esc_url( 'https://x.com/intent/post?url=' . $tjtw_url . '&text=' . $tjtw_title ); ?>" class="x" target="_blank" rel="noopener"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i><span>ポスト</span></a>
		<a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $tjtw_url ); ?>" class="fb" target="_blank" rel="noopener"><i class="fa-brands fa-facebook" aria-hidden="true"></i><span>シェア</span></a>
		<a href="<?php echo esc_url( 'https://b.hatena.ne.jp/entry/panel/?url=' . $tjtw_url . '&btitle=' . $tjtw_title ); ?>" class="hb" target="_blank" rel="noopener"><b aria-hidden="true">B!</b><span>はてブ</span></a>
		<a href="<?php echo esc_url( 'https://social-plugins.line.me/lineit/share?url=' . $tjtw_url ); ?>" class="ln" target="_blank" rel="noopener"><i class="fa-brands fa-line" aria-hidden="true"></i><span>LINE</span></a>
		<button type="button" class="cp" data-copy-url="<?php echo esc_url( $tjtw_permalink ); ?>"><i class="fa-regular fa-copy" aria-hidden="true"></i><span role="status">コピー</span></button>
	</div>
</div>
