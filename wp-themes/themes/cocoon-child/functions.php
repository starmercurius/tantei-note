<?php //子テーマ用関数
if ( !defined( 'ABSPATH' ) ) exit;

//子テーマ用のビジュアルエディタースタイルを適用
add_editor_style();

//以下に子テーマ用の関数を書く

///////////////////////////////////////////
// タブボックスのラベルを data-label の文言にする（top2 記事ページ）
// - 記事本文に <div class="blank-box bb-tab bb-point" data-label="探偵の見立て"> と書くと、
//   タブのラベルが「POINT」ではなく「探偵の見立て」になる
// - Cocoon 2.9.6.3 は、ページ出力時にタブボックスの直後へ
//   <div class="bb-label"><span class="fa"></span></div> を挿入し、文字は CSS の ::after（POINT など）で出す。
//   CSS の attr() では親要素の data-label を読めないため、挿入後の HTML を書き換えて文言を入れる
// - code_minify_call_back は、Cocoon がこの挿入をしたあとのページ全体の HTML に掛かるフィルター
//   （lib/page-speed-up/minify-html.php）
// - 表示の調整は style.css の「タブボックス」
///////////////////////////////////////////
add_filter( 'code_minify_call_back', 'jitsuwa_tab_box_custom_label' );
if ( !function_exists( 'jitsuwa_tab_box_custom_label' ) ):
function jitsuwa_tab_box_custom_label( $html ) {
  if ( strpos( $html, 'data-label=' ) === false ) {
    return $html;
  }
  return preg_replace(
    '#(<div class="[^"]*blank-box bb-tab bb-[^"]*"[^>]*?\sdata-label="([^"]*)"[^>]*>)<div class="bb-label"><span class="fa"></span></div>#',
    '$1<div class="bb-label bb-label-custom"><span class="fa"></span><span class="bb-label-text">$2</span></div>',
    $html
  );
}
endif;