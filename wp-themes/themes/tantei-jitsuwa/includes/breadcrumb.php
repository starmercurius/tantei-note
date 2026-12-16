<?php
/**
 * パンくず
 *
 * @package tantei-jitsuwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 記事のパンくずを出力する（ホーム > カテゴリー > タイトル）
 *
 * ループの中で使う。長いタイトルは20文字で省略する。
 */
function tjtw_the_breadcrumb() {
	$category = tjtw_get_main_category( get_the_ID() );
	$title    = wp_strip_all_tags( get_post()->post_title );
	if ( mb_strlen( $title ) > 20 ) {
		$title = mb_substr( $title, 0, 20 ) . '…';
	}
	$separator = '<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>';
	?>
	<nav class="breadcrumb" aria-label="パンくずリスト">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa-solid fa-house" aria-hidden="true"></i>ホーム</a><?php echo $separator; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php if ( $category ) : ?>
			<a href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a><?php echo $separator; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
		<span aria-current="page"><?php echo esc_html( $title ); ?></span>
	</nav>
	<?php
}
