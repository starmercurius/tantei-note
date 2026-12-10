<?php //スキン jitsuwa：Cocoon設定の値を固定する
if ( !defined( 'ABSPATH' ) ) exit;

/*
///////////////////////////////////////////
// 書き方
// - Cocoon設定の値は $_THEME_OPTIONS に配列で書いて固定する
//   （Cocoon公式サンプルスキン skin-demo-php と同じ形）
//   ここに書いた項目は、Cocoon設定画面で「スキン制御」となり変更できなくなる
// - キーは設定名。親テーマ lib/page-settings/*-funcs.php の OP_* 定数の値で確認する
// - 各値には、設定画面での場所と理由をコメントで書く
//     例）
//     // 全体 > サイトキーカラー（top2 のキー色）
//     'site_key_color' => '#9c1c38',
// - 値に __() などの翻訳関数を使う場合は、公式サンプルと同じく
//   after_setup_theme で設定する（日本語の値をそのまま書くなら不要）
// - 設定名がない項目だけ、下の「設定取得関数の上書き」で対応する
//   （!function_exists で囲む。設定画面はロックされない）
// - 有効にするには、Cocoon設定 > スキン で「jitsuwa」を選ぶ
///////////////////////////////////////////
*/

///////////////////////////////////////////
// Cocoon設定の固定値
///////////////////////////////////////////
// 元にしたモック: top2（top2/cocoon-memo.md、top2/cocoon-memo-article.md）
// キーは Cocoon 2.9.6.3 の lib/page-settings/*-funcs.php で確認済み
// 子テーマの画像は get_stylesheet_directory_uri() で組み立てる
$jitsuwa_img = get_stylesheet_directory_uri() . '/images/';

global $_THEME_OPTIONS;
$_THEME_OPTIONS = array(

  //-----------------------------------------
  // 全体
  //-----------------------------------------
  // 全体 > サイトキーカラー（top2 のキー色。通知・ボタン・ラベルなどに使われる）
  'site_key_color' => '#9c1c38',
  // 全体 > サイトキーテキストカラー（キー色の上の文字は白）
  'site_key_text_color' => '#ffffff',
  // 全体 > サイトフォント（モックは Noto Sans JP のみ）
  'site_font_family' => 'noto_sans_jp',
  // 全体 > サイト背景色（モックの --bg）
  'site_background_color' => '#f4f4f2',
  // 全体 > リンク色（モックのサブカラー --sub）
  'site_link_color' => '#2d78c0',
  // 全体 > サイトアイコンフォント（Font Awesome 4。子テーマCSSのアイコンコード \f0eb などは FA4 前提）
  'site_icon_font' => 'font_awesome_4',
  // 全体 > サイドバーの位置（2カラム・右サイドバー）
  'sidebar_position' => 'sidebar_right',
  // 全体 > 日付フォーマット（モックの表記 2026.11.28）
  'site_date_format' => 'Y.m.d',

  //-----------------------------------------
  // ヘッダー
  //-----------------------------------------
  // ヘッダー > ヘッダーレイアウト（ロゴ左・メニュー右の「トップメニュー」）
  'header_layout_type' => 'top_menu',
  // ヘッダー > ヘッダー全体背景色（白。未設定だとキー色になる）
  'header_container_background_color' => '#ffffff',
  // ヘッダー > ヘッダーロゴ（top2/images/logo.png を子テーマにコピーしたもの）
  'the_site_logo_url' => $jitsuwa_img . 'logo.png',
  // ヘッダー > ロゴ画像の幅・高さ（PC で高さ 38px。元画像 574×120 の比率。スマホの 30px は style.css）
  'the_site_logo_width' => 182,
  'the_site_logo_height' => 38,

  //-----------------------------------------
  // 通知エリア
  //-----------------------------------------
  // 通知 > 通知エリアの表示（姉妹サイトへの案内）
  'notice_area_visible' => 1,
  // 通知 > 通知メッセージ（モックの文言）
  'notice_area_message' => '探偵選びに迷ったら、姉妹サイト「探偵の窓口」で探偵社の紹介を受けられます',
  // 通知 > リンク先（相談導線はすべて「探偵の窓口」に統一）
  'notice_area_url' => 'https://tantei-mado.jp/',
  // 通知 > 背景色・文字色（キー色に白文字）
  'notice_area_background_color' => '#9c1c38',
  'notice_area_text_color' => '#ffffff',

  //-----------------------------------------
  // アピールエリア
  //-----------------------------------------
  // アピールエリア > 表示（フロントページのみ）
  'appeal_area_display_type' => 'front_page_only',
  // アピールエリア > 背景画像（images/case-012.jpg を子テーマにコピーしたもの）
  'appeal_area_image_url' => $jitsuwa_img . 'case-012.jpg',
  // アピールエリア > 背景色（画像が読めないときの色。モックの #2b2230）
  'appeal_area_background_color' => '#2b2230',
  // アピールエリア > タイトル（HTML可。英字の小見出しと赤い下線の強調はモックどおり。装飾は style.css）
  'appeal_area_title' => '<span class="appeal-eyebrow">REAL CASE FILES</span>疑惑から真実へ。<br><span class="appeal-em">探偵調査の実録</span>を公開。',
  // アピールエリア > メッセージ（モックの文言）
  'appeal_area_message' => '小さな違和感から始まった依頼の、相談・調査・費用、そして依頼者が選んだ「その後」まで。探偵が実際に行った調査記録をもとに紹介します。',
  // アピールエリア > ボタン（白ボタン。リンク先はフロントページ本文の「新着の事例」見出し）
  'appeal_area_button_message' => '新着の事例を読む',
  'appeal_area_button_url' => '#new',
  'appeal_area_button_background_color' => '#ffffff',

  //-----------------------------------------
  // おすすめカード
  //-----------------------------------------
  // おすすめカード > 表示（フロントページのみ）
  'recommended_cards_display_type' => 'front_page_only',
  // おすすめカード > メニュー名（外観 > メニューで「おすすめカード」を作り、調査の種類4カテゴリーを入れる）
  'recommended_cards_menu_name' => 'おすすめカード',
  // おすすめカード > 表示スタイル（タイトル重ね＝画像下段を黒背景にしタイトルを重ねる）
  'recommended_cards_style' => 'large_thumb_on',
  // おすすめカード > カード余白（モックはカードの間に隙間がある）
  'recommended_cards_margin_enable' => 1,

  //-----------------------------------------
  // インデックス
  //-----------------------------------------
  // インデックス > カードタイプ（縦型カード2列。[new_list] の見た目にも反映）
  'entry_card_type' => 'vertical_card_2',
  // インデックス > スマホで縦型カードを1カラムにする（モックはスマホで1列）
  'smartphone_entry_card_1_column' => 1,

  //-----------------------------------------
  // 投稿（記事ページ）
  //-----------------------------------------
  // 投稿 > パンくずリストの位置（メイン上）
  'single_breadcrumbs_position' => 'main_before',
  // 投稿 > カテゴリー・タグの表示（タグは使わないのでカテゴリーのみ）
  'category_tag_display_type' => 'category_only',
  // 投稿 > カテゴリー・タグの表示位置（タイトルの上）
  'category_tag_display_position' => 'title_top',
  // 投稿 > 関連記事（見出し・縦型カード3列・3件・抜粋を表示）
  'related_entry_heading' => 'あわせて読みたい事例',
  'related_entry_type' => 'vertical_card_3',
  'related_entry_count' => 3,
  'related_entry_card_snippet_visible' => 1,
  // 投稿 > コメント（表示しない）
  'single_comment_visible' => 0,
  // 固定ページ > コメント（表示しない）
  'page_comment_visible' => 0,

  //-----------------------------------------
  // 本文
  //-----------------------------------------
  // 本文 > 投稿日・更新日・投稿者を表示（記事メモのとおり）
  'post_date_visible' => 1,
  'post_update_visible' => 1,
  'post_author_visible' => 1,
  // 本文 > レスポンシブテーブル（スマホで表を横スクロール）
  'responsive_table_enable' => 1,

  //-----------------------------------------
  // 画像
  //-----------------------------------------
  // 画像 > アイキャッチのキャプションを表示（「※画像はイメージです」を入れる）
  'eyecatch_caption_visible' => 1,

  //-----------------------------------------
  // 目次
  //-----------------------------------------
  // 目次 > 表示（投稿のみ。フロントページの固定ページには出さない）
  'toc_visible' => 1,
  'single_toc_visible' => 1,
  'page_toc_visible' => 0,
  // 目次 > 開閉ボタンを出し、初期状態は閉じる
  'toc_toggle_switch_enable' => 1,
  'toc_content_visible' => 0,
  // 目次 > 表示条件（見出し2つ以上）・深さ（H2のみ）・番号付き
  'toc_display_count' => 2,
  'toc_depth' => 2,
  'toc_number_type' => 'number',

  //-----------------------------------------
  // SNSシェア
  //-----------------------------------------
  // SNSシェア > 本文上は表示しない
  'sns_top_share_buttons_visible' => 0,
  // SNSシェア > 本文下は投稿ページのみ（フロントページ・固定ページには出さない）
  'sns_bottom_share_buttons_visible' => 1,
  'sns_single_bottom_share_buttons_visible' => 1,
  'sns_page_bottom_share_buttons_visible' => 0,
  'sns_front_page_bottom_share_buttons_visible' => 0,
  // SNSシェア > ボタン（X／Facebook／はてブ／LINE／コピーのみ）
  'bottom_twitter_share_button_visible' => 1,
  'bottom_facebook_share_button_visible' => 1,
  'bottom_hatebu_share_button_visible' => 1,
  'bottom_line_at_share_button_visible' => 1,
  'bottom_copy_share_button_visible' => 1,
  'bottom_pocket_share_button_visible' => 0,
  'bottom_pinterest_share_button_visible' => 0,
  // SNSシェア > ボタンの色（ブランドカラー（白抜き））
  'sns_bottom_share_button_color' => 'brand_color_white',

  //-----------------------------------------
  // ボタン・モバイル
  //-----------------------------------------
  // ボタン > トップへ戻るボタン（表示・キー色）
  'go_to_top_button_visible' => 1,
  'go_to_top_background_color' => '#9c1c38',
  // モバイル > フッターモバイルボタン（メニュー／ホーム／検索／トップ／サイドバー）
  'mobile_button_layout_type' => 'footer_mobile_buttons',

  //-----------------------------------------
  // フッター
  //-----------------------------------------
  // フッター > 背景色・文字色（モックの --footer と文字色）
  'footer_background_color' => '#2c2a2e',
  'footer_text_color' => '#c8c4c9',
  // フッター > 表示タイプ（中央揃え。下部のフッターメニューは割り当てない）
  'footer_display_type' => 'up_and_down',
  // フッター > クレジット表記（独自表記：運営表記と掲載ポリシーの一文。「株式会社○○」は仮）
  'credit_notation' => 'user_credit',
  'user_credit_notation' => '運営：株式会社○○（探偵紹介サービス「探偵の窓口」運営）<br>掲載している事例は、提携探偵社から寄稿を受け、ご依頼者様の同意を得たうえで内容を一部変更しています。<br>&copy; 2026 探偵実話',

  //-----------------------------------------
  // エディター
  //-----------------------------------------
  // エディター > Gutenbergエディターを使わない（サイト全体をクラシックエディターで作る）
  'gutenberg_editor_enable' => 0,
);
unset( $jitsuwa_img );

///////////////////////////////////////////
// 設定取得関数の上書き（設定名がない項目のみ）
///////////////////////////////////////////
