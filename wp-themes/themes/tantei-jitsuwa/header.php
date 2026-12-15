<?php
/**
 * ヘッダー
 *
 * @package tantei-jitsuwa
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php // 通知エリア（文言は仮に固定）. ?>
<a class="notice-area" href="<?php echo esc_url( TJTW_MADO_URL ); ?>">探偵選びに迷ったら、姉妹サイト「探偵の窓口」で探偵社の紹介を受けられます<i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>

<header class="header">
	<div class="wrap header-in">
		<button type="button" class="menu-btn" aria-label="メニュー" aria-haspopup="dialog" data-open-panel="menu-panel"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
			<img src="<?php echo esc_url( get_theme_file_uri( 'images/logo.png' ) ); ?>" alt="探偵実話" class="logo-img" width="196" height="41">
		</a>
		<?php
		wp_nav_menu(
			array(
				'theme_location'       => 'header',
				'container'            => 'nav',
				'container_class'      => 'navi',
				'container_aria_label' => 'メインメニュー',
				'menu_id'              => 'header-menu',
				'depth'                => 1,
				'fallback_cb'          => false,
			)
		);
		?>
	</div>
</header>
