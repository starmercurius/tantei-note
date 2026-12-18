<?php
/**
 * 固定ページ（トップページ以外）
 *
 * モックができるまでの仮の形。記事ページの見た目とサイドバーを流用する.
 *
 * @package tantei-jitsuwa
 */

get_header();
?>

<div class="content single">
	<div class="wrap content-in">
		<main class="main">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class(); ?>>
					<?php tjtw_the_breadcrumb(); ?>

					<header>
						<h1 class="entry-title"><?php the_title(); ?></h1>
					</header>

					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		</main>

		<?php get_sidebar(); ?>
	</div>
</div>

<?php
get_footer();
