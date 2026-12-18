<?php
/**
 * ページが見つからないとき（404）
 *
 * 見た目は固定ページ（page.php）と同じ。文章はここに固定で書く.
 *
 * @package tantei-jitsuwa
 */

$tjtw_title = 'ページが見つかりません';

get_header();
?>

<div class="content single">
	<div class="wrap content-in">
		<main class="main">
			<?php tjtw_the_breadcrumb( $tjtw_title ); ?>

			<header>
				<h1 class="entry-title"><?php echo esc_html( $tjtw_title ); ?></h1>
			</header>

			<div class="entry-content">
				<p>お探しのページは、移動または削除されたか、URL が間違っている可能性があります。</p>
				<p>お手数ですが、URL をもう一度お確かめいただくか、トップページやサイト内の検索からお探しください。</p>
				<div class="center-btn"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-key">トップページへ戻る</a></div>
			</div>
		</main>

		<?php get_sidebar(); ?>
	</div>
</div>

<?php
get_footer();
