<?php
/**
 * 記事ページ（事例・コラム共通）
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
				$tjtw_category = tjtw_get_main_category( get_the_ID() );
				?>
				<article <?php post_class(); ?>>
					<?php tjtw_the_breadcrumb(); ?>

					<header>
						<?php if ( $tjtw_category ) : ?>
							<div class="entry-cats"><a href="<?php echo esc_url( get_category_link( $tjtw_category ) ); ?>"><?php echo esc_html( $tjtw_category->name ); ?></a></div>
						<?php endif; ?>
						<h1 class="entry-title"><?php the_title(); ?></h1>
						<div class="entry-date">
							<span><i class="fa-regular fa-clock" role="img" aria-label="投稿日"></i><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time></span>
							<?php if ( get_the_modified_date( 'Ymd' ) > get_the_date( 'Ymd' ) ) : ?>
								<span><i class="fa-solid fa-rotate" role="img" aria-label="更新日"></i><time datetime="<?php echo esc_attr( get_the_modified_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_modified_date( 'Y.m.d' ) ); ?></time></span>
							<?php endif; ?>
						</div>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="eyecatch">
								<?php
								// sizes は本文の幅に合わせる（1023px 以下は1カラム）.
								the_post_thumbnail(
									'full',
									array(
										'alt'           => '',
										'sizes'         => '(max-width: 1023px) 100vw, 650px',
										'loading'       => 'eager',
										'fetchpriority' => 'high',
									)
								);
								?>
							</div>
							<p class="eyecatch-caption">※画像はイメージです</p>
						<?php endif; ?>
					</header>

					<div class="entry-content">
						<?php the_content(); ?>
					</div>

					<footer>
						<?php if ( $tjtw_category ) : ?>
							<div class="entry-tags"><a href="<?php echo esc_url( get_category_link( $tjtw_category ) ); ?>" class="cat"><?php echo esc_html( $tjtw_category->name ); ?></a></div>
						<?php endif; ?>
						<?php
						get_template_part( 'template-parts/sections/share' );
						get_template_part( 'template-parts/sections/author-box' );
						?>
					</footer>
				</article>
				<?php
				get_template_part( 'template-parts/loops/pager' );
				get_template_part( 'template-parts/loops/related' );
			endwhile;
			?>
		</main>

		<?php get_sidebar(); ?>
	</div>
</div>

<?php
get_footer();
