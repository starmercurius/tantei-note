<?php
/**
 * PHP ファイルの読み込み
 *
 * @package tantei-jitsuwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 定数はどのファイルでも使えるように、最初に読み込む.
require_once __DIR__ . '/_define.php';

require_once get_theme_file_path( 'functions-adminscreen.php' );
require_once get_theme_file_path( 'functions-plugins.php' );

require_once __DIR__ . '/categories.php';
require_once __DIR__ . '/cards.php';
require_once __DIR__ . '/breadcrumb.php';
require_once __DIR__ . '/toc.php';
require_once __DIR__ . '/related.php';
require_once __DIR__ . '/pickup.php';
require_once __DIR__ . '/seo.php';
