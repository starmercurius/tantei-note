<?php
/**
 * サイドバー
 *
 * 記事ページ（事例・コラム）とトップとで中身を変える（ガイド 7章）。固定ページと404は記事と同じ.
 * - 記事など: 検索、よく読まれている事例、調査の種類、お役立ちコラム（公開時は表示しない）、探偵の窓口のバナー（小）
 * - それ以外（トップなど）: 検索、プロフィール、よく読まれている事例、調査の種類、探偵の窓口のバナー
 *
 * @package tantei-jitsuwa
 */

// トップページも固定ページなので、is_page() だけでは分けられない.
$tjtw_is_article = is_single() || is_404() || ( is_page() && ! is_front_page() );
$tjtw_types      = tjtw_get_case_types();
?>
<aside class="sidebar" id="sidebar">
	<div class="widget">
		<?php get_search_form(); ?>
	</div>

	<?php if ( ! $tjtw_is_article ) : ?>
		<div class="widget profile">
			<div class="avatar"><i class="fa-solid fa-book-open" aria-hidden="true"></i></div>
			<div class="name">探偵実話 編集部</div>
			<p>提携探偵社から寄稿された調査記録を、編集部が確認・編集して掲載しています。相談から調査、その後までをありのままにお伝えします。</p>
			<a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">このサイトについて<i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
		</div>
	<?php endif; ?>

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

	<?php if ( $tjtw_is_article ) : ?>
		<?php
		// お役立ちコラムは、公開時には表示しない。表示するときは、次の行のコメントを外す.
		// get_template_part( 'template-parts/loops/side-columns' );
		?>
		<a href="<?php echo esc_url( TJTW_MADO_URL ); ?>" class="side-sister">
			<div class="s">どの探偵社がいいか迷ったら</div>
			<div class="m">探偵の窓口</div>
			<span class="go">探偵社の紹介を受ける</span>
		</a>
	<?php else : ?>
		<a href="<?php echo esc_url( TJTW_MADO_URL ); ?>" class="sister-banner">
			<div class="s">どの探偵社がいいか迷ったら</div>
			<div class="m"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>探偵の窓口</div>
			<div class="chips"><span>相談無料</span><span>匿名OK</span><span>優良探偵のみ</span></div>
			<span class="go">探偵社の紹介を受ける</span>
		</a>
	<?php endif; ?>
</aside>
