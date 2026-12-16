<?php
/**
 * サイト全体の基本的な挙動に関わる、短い処理
 *
 * @package tantei-jitsuwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/_imports.php';

/**
 * テーマの基本設定
 */
function tjtw_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'header'          => 'ヘッダー',
			'footer-category' => 'フッター「調査の種類」',
			'footer-about'    => 'フッター「探偵実話について」',
		)
	);
}
add_action( 'after_setup_theme', 'tjtw_setup' );

// 記号の自動変換を止める（日本語の文中の "…" が、両側とも閉じる引用符になるため）.
add_filter( 'run_wptexturize', '__return_false' );

/**
 * テーマ内のファイルの更新日時を返す（CSS・JS の更新をブラウザーに反映させるための番号）
 *
 * @param string $path テーマフォルダからのパス.
 * @return string
 */
function tjtw_asset_version( $path ) {
	return (string) filemtime( get_theme_file_path( $path ) );
}

/**
 * 外部のフォント・アイコンの読み込み
 *
 * 仮に CDN から読み込んでいる。テーマに同梱する場合は、この関数と tjtw_resource_hints() を変える。
 */
function tjtw_enqueue_fonts() {
	// URL にバージョンを付けると Google Fonts が正しく動かないことがあるため null にする.
	wp_enqueue_style( 'tjtw-noto-sans-jp', 'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'tjtw-font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css', array(), '6.5.2' );
}

/**
 * Google Fonts への事前接続
 *
 * @param array  $urls          URL の一覧.
 * @param string $relation_type link の rel.
 * @return array
 */
function tjtw_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'tjtw_resource_hints', 10, 2 );

/**
 * CSS・JS の読み込み
 */
function tjtw_enqueue_assets() {
	tjtw_enqueue_fonts();

	wp_enqueue_style( 'tjtw-style', get_stylesheet_uri(), array(), tjtw_asset_version( 'style.css' ) );

	wp_enqueue_script(
		'tjtw-panels',
		get_theme_file_uri( 'js/panels.js' ),
		array(),
		tjtw_asset_version( 'js/panels.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	if ( is_singular( 'post' ) ) {
		wp_enqueue_script(
			'tjtw-share',
			get_theme_file_uri( 'js/share.js' ),
			array(),
			tjtw_asset_version( 'js/share.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'tjtw_enqueue_assets' );

/**
 * ヘッダーのメニューで、項目の「説明」（英字）を項目名のうしろに出す
 *
 * @param string   $title     項目名.
 * @param WP_Post  $menu_item メニュー項目.
 * @param stdClass $args      wp_nav_menu() の引数.
 * @return string
 */
function tjtw_header_menu_description( $title, $menu_item, $args ) {
	if ( 'header' === $args->theme_location && '' !== trim( $menu_item->description ) ) {
		$title .= '<small>' . esc_html( $menu_item->description ) . '</small>';
	}
	return $title;
}
add_filter( 'nav_menu_item_title', 'tjtw_header_menu_description', 10, 3 );

// ヘッダーのメニューはスマホのパネルにも出すため、li の id が重複しないように出力をやめる.
add_filter( 'nav_menu_item_id', '__return_empty_string' );
