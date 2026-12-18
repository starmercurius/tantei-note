<?php
/**
 * トップページ
 *
 * 「このサイトについて」〜「よくある質問」は、フロントページに指定した固定ページの本文。
 *
 * @package tantei-jitsuwa
 */

get_header();

get_template_part( 'template-parts/sections/appeal' );
get_template_part( 'template-parts/sections/cat-band' );
?>

<div class="content">
	<div class="wrap content-in">
		<main class="main">
			<?php
			get_template_part( 'template-parts/loops/new-cases' );
			get_template_part( 'template-parts/loops/pickup' );

			// お役立ちコラムは、公開時には表示しない。表示するときは、次の行のコメントを外す.
			// get_template_part( 'template-parts/loops/columns' );

			// 表示設定が「最新の投稿」のときは、記事の本文が並ばないように何も出さない.
			if ( is_page() ) {
				while ( have_posts() ) {
					the_post();
					the_content();
				}
			}
			?>
		</main>

		<?php get_sidebar(); ?>
	</div>
</div>

<?php
get_footer();
