<?php
/**
 * サイドバー
 *
 * 今の中身はトップページ用。記事ページ用の並びは、記事のサイドバーを作るときに足す.
 *
 * @package tantei-jitsuwa
 */

$tjtw_types = tjtw_get_case_types();
?>
<aside class="sidebar" id="sidebar">
	<div class="widget">
		<?php get_search_form(); ?>
	</div>

	<div class="widget profile">
		<div class="avatar"><i class="fa-solid fa-book-open" aria-hidden="true"></i></div>
		<div class="name">探偵実話 編集部</div>
		<p>提携探偵社から寄稿された調査記録を、編集部が確認・編集して掲載しています。相談から調査、その後までをありのままにお伝えします。</p>
		<a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">このサイトについて<i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
	</div>

	<?php get_template_part( 'template-parts/loops/popular' ); ?>

	<?php if ( $tjtw_types ) : ?>
		<div class="widget">
			<h3 class="widget-title"><i class="fa-solid fa-folder-open" aria-hidden="true"></i>調査の種類</h3>
			<ul class="cat-list">
				<?php foreach ( $tjtw_types as $tjtw_type ) : ?>
					<li><a href="<?php echo esc_url( get_category_link( $tjtw_type ) ); ?>"><span><?php echo esc_html( $tjtw_type->name ); ?></span><span class="cnt">(<?php echo esc_html( number_format_i18n( $tjtw_type->count ) ); ?>)</span></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<div class="widget-sticky">
		<a href="<?php echo esc_url( TJTW_MADO_URL ); ?>" class="sister-banner">
			<div class="s">どの探偵社がいいか迷ったら</div>
			<div class="m"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>探偵の窓口</div>
			<div class="chips"><span>相談無料</span><span>匿名OK</span><span>優良探偵のみ</span></div>
			<span class="go">探偵社の紹介を受ける</span>
		</a>
	</div>
</aside>
