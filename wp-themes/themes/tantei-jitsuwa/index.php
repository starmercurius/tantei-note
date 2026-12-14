<?php
/**
 * どのテンプレートにも当てはまらないときの表示（仮。タイトルと本文だけ）
 *
 * @package tantei-jitsuwa
 */

get_header();
?>

<div class="content">
	<div class="wrap content-in">
		<main class="main">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class(); ?>>
						<?php
						if ( is_singular() ) {
							the_title( '<h1>', '</h1>' );
						} else {
							the_title( '<h2><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' );
						}
						the_content();
						?>
					</article>
				<?php endwhile; ?>
			<?php else : ?>
				<p>記事が見つかりませんでした。</p>
			<?php endif; ?>
		</main>

		<?php // サイドバーの枠だけ。中身は sidebar.php を作るときに入れる. ?>
		<aside class="sidebar" id="sidebar"></aside>
	</div>
</div>

<?php
get_footer();
