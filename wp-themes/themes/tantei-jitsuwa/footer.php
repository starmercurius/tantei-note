<?php
/**
 * フッター
 *
 * @package tantei-jitsuwa
 */

?>
<footer class="footer">
	<div class="wrap">
		<div class="footer-widgets">
			<div>
				<div class="f-logo">探偵実話</div>
				<p>実録・調査事例集<br>探偵が受けた依頼の、相談から結末までの記録。</p>
			</div>
			<div>
				<h4>調査の種類</h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-category',
						'container'      => false,
						'menu_id'        => 'footer-category-menu',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>
			<div>
				<h4>探偵実話について</h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-about',
						'container'      => false,
						'menu_id'        => 'footer-about-menu',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>
		</div>
		<div class="copy">
			運営：<?php echo esc_html( TJTW_COMPANY_NAME ); ?>（探偵紹介サービス「探偵の窓口」運営）<br>
			掲載している事例は、提携探偵社から寄稿を受け、ご依頼者様の同意を得たうえで内容を一部変更しています。<br>
			&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> 探偵実話
		</div>
	</div>
</footer>

<a href="#" class="go-top" aria-label="ページトップへ"><i class="fa-solid fa-angle-up" aria-hidden="true"></i></a>

<nav class="mobile-menu" aria-label="モバイルメニュー">
	<button type="button" aria-haspopup="dialog" data-open-panel="menu-panel"><i class="fa-solid fa-bars" aria-hidden="true"></i>メニュー</button>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa-solid fa-house" aria-hidden="true"></i>ホーム</a>
	<button type="button" aria-haspopup="dialog" data-open-panel="search-panel"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>検索</button>
	<a href="#"><i class="fa-solid fa-arrow-up" aria-hidden="true"></i>トップ</a>
	<a href="#sidebar"><i class="fa-solid fa-outdent" aria-hidden="true"></i>サイドバー</a>
</nav>

<?php // スマホのパネル（開閉は js/panels.js）. ?>
<dialog class="panel menu-panel" id="menu-panel" aria-label="メニュー">
	<div class="panel-in">
		<button type="button" class="panel-close" aria-label="閉じる" data-close-panel><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'header',
				'container'      => 'nav',
				'menu_id'        => 'panel-menu',
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		?>
	</div>
</dialog>

<dialog class="panel search-panel" id="search-panel" aria-label="検索">
	<div class="panel-in">
		<?php get_search_form(); ?>
		<button type="button" class="panel-close" aria-label="閉じる" data-close-panel><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
	</div>
</dialog>

<?php wp_footer(); ?>
</body>
</html>
