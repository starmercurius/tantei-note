このリポジトリ（Fork）の利用者はテーマ担当です。

# 子テーマ制作ガイド（テーマ担当用）

- 上流（モック担当）: `arakaki-11/tantei-note` ／ このFork: `starmercurius/tantei-note`
- デザインの詳細は `docs/site-mock.md`（モック担当の管理物。参照のみ）

## 0. 方針の変更（2026-12-11）

- Cocoon の子テーマ制作は一旦止め、このメディア専用の独自テーマ **tantei-jitsuwa** の制作を進める
  - 子テーマに戻す可能性もあるため、子テーマは削除せずに残す
- テーマフォルダ: `wp-themes/themes/tantei-jitsuwa/`（親テーマなし。Cocoon を使わない）
  - テキストドメインは `tantei-jitsuwa`。PHP の関数・定数・クラス、オプション名、ACF のフィールド名、CSS/JS のハンドル名の接頭辞は `tjtw`（`tjtw_` `TJTW_` `tjtw-`）
- 元にするモック: top2（トップ `top2/index.html`、記事 `top2/tantei-note-sample.html`・`top2/tantei-note-sample-02.html`）
  - Cocoon の部品（目次・吹き出し・タブボックスなど）の見た目は、テーマ側で作り直す
- 事例データ（CASE No.・依頼者・対象・期間・費用・結果・その後・結末ラベル）は、本文・抜粋・カテゴリー・タグなど WordPress 標準の機能で持たせるのを基本とする
  - Advanced Custom Fields のカスタムフィールドにするのは、本文の外（カードの結末ラベル、一覧での絞り込みなど）で使う項目だけに絞る。むやみに増やさない（フィールドの管理と投稿の入力の手間を増やさないため）
  - どの項目をカスタムフィールドにするかは、制作を始めるときに決める
- 既存の子テーマ `wp-themes/themes/cocoon-child/`（スキン jitsuwa を含む）は凍結する（更新しない）
- 1〜10章は子テーマ前提の内容のまま。テーマ tantei-jitsuwa のルールは、制作を始めるときにこのファイルへ追記・書き換えする

## 1. 目的と前提

- モックを元に、Cocoon の子テーマを作る
- 親テーマは Cocoon（`cocoon-master`）。子テーマは `wp-themes/themes/cocoon-child/` に置く
- 親テーマ（`cocoon-master`）はリポジトリに含めない
- 編集してよいのは `wp-themes/` と `docs/themes.md` のみ。モック関連ファイル・`docs/site-mock.md`・`CLAUDE.md` は編集しない
- 子テーマは1つの `cocoon-child` で開発する（不都合が出たらパターンごとに分けることを検討する）
- 最初に子テーマ化するパターンは top2

### 動作環境

| 項目 | バージョン・内容 |
|---|---|
| Cocoon（親テーマ） | 2.9.6.3（アップデートすることもある。下記参照） |
| WordPress | 7.1.5 |
| PHP | 8.3.37 |
| 動作確認 | 基本はローカル環境（XAMPP）に子テーマをコピーして確認する |
| 本番への反映 | 子テーマフォルダをそのまま FTP でアップロードする（一般配布しないため ZIP 化は不要） |

### 子テーマの取り出し方（ローカル確認・本番反映の共通）

1. GitHub でこの Fork を開き、ブランチを **`theme`** に切り替える（`main` には子テーマがない）
2. 「Code」→「Download ZIP」でダウンロードする（リポジトリ全体が入っている）
3. 展開し、中の `wp-themes/themes/cocoon-child/` だけを `wp-content/themes/` に置く（ローカルは XAMPP、本番は FTP でアップロード）

- 親テーマのソースは、キー名（`OP_*` 定数）や公式サンプルスキンを確認するための参照用として、リポジトリの外に置く
  - 置き場所は各自のPCの任意の場所でよい（例: `tantei-note` と同じ階層に `ref-cocoon-theme/` を作る）。バージョンごとにフォルダを分ける（例: `ref-cocoon-theme/cocoon-master-2.9.6.3/cocoon-master/`）
  - 参照するのは、上の表と同じバージョンのフォルダ
  - このフォルダはリポジトリに入れない
- Cocoon をアップデートしたら、参照用フォルダに新しいバージョンのフォルダを追加し、上の表のバージョンを更新する。旧版と新版の `lib/page-settings/` を比べて、スキン jitsuwa で使っているキーに変更がないか確認したうえで、子テーマの動作を確認し直す。10章「Cocoon の仕様に関する知見」の内容がまだ正しいかも確認する
- `.github/workflows/ftp-deploy.yml` はモックのプレビュー用で、子テーマ制作とは関係ない。Sync fork で `main` が更新されると動いてしまうため、**この Fork では GitHub Actions を無効にしておく**（Settings → Actions → General → Actions permissions で「Disable actions」）

## 2. パターンの呼び名

| 呼び名 | 実体 |
|---|---|
| top1 | ルートの `index.html` |
| top2 | `top2/`（Cocoon版の記事ページ `top2/tantei-note-sample.html` を含む） |
| top3 | `top3/`（削除予定。子テーマ化の対象外） |
| 記事ページの共通サンプル | ルートの `tantei-note-sample.html` |
| 共通画像フォルダ | ルートの `images/` |

## 3. ブランチ運用

| ブランチ | 役割 |
|---|---|
| `main` | 上流 main の写し。Sync fork で更新するのみ。直接コミットしない |
| `theme` | 子テーマの統合ブランチ。PR経由でのみ変更する |
| `theme-topN` | パターンごとの作業ブランチ（`theme` から作成。例: `theme-top2`） |
| `theme-〇〇` | パターン以外の作業ブランチ（`theme` から作成。例: `theme-docs`） |

- PR は必ず **Fork内の `theme` 宛て**。上流（`arakaki-11/tantei-note`）宛てにはしない
- PR作成後は、宛先リポジトリ名とURLを確認して報告する
- 作業ブランチは `theme/topN` の形にしない（Git の仕様で、`theme` ブランチがあると `theme/` で始まるブランチは作れないため）

## 4. 上流の更新を取り込む手順

1. Fork のトップで「Sync fork」を押し、`main` を最新にする
2. Fork内で base=`theme`、compare=`main` の PR を作成してマージする
3. `docs/site-mock.md` の「更新履歴」を読み、変更のあったパターン・ファイルを確認する
4. 変更のあったパターンは、子テーマへの反映を依頼する（反映作業は別PR）

## 5. 子テーマ制作のルール

- `style.css` のヘッダーに `Template: cocoon-master` を必ず記載する
- 親テーマのファイルは複製・編集しない。上書きが必要な最小限のテンプレートだけを子テーマに置く（Cocoon設定・ウィジェット・ショートコード・追加CSSで済む部分はそれで作る）
- CSS はモックから移植し、Cocoon のクラス名・HTML構造との差分を最小限にする
- 動的部分は WordPress 関数（`the_title()`、`the_content()`、`wp_nav_menu()` など）に置き換える
- 画像
  - 使うものだけを、子テーマ内の `images/` にコピーする。パスは `get_stylesheet_directory_uri()` で組み立てる
  - ルートの `images/` はモック担当の管理物。移動・変更しない
  - `topN/` が単体で完結せず `../images/` などを参照している場合は、参照先を洗い出し、必要なものを子テーマにコピーする（パターン固有の画像 `top2/images/` なども同様）
  - コピーが必要な画像の一覧は `docs/site-mock.md` 8章を参照
  - ただし、記事のアイキャッチやサムネイルにしか使われていない画像は、子テーマにコピーしない。WordPress では投稿の「アイキャッチ画像」としてメディアにアップロードする（テーマのファイルからは参照しない）
    - 例: `top2/images/sample-02.jpg`（サンプル記事02のアイキャッチ）は子テーマに入れない。XAMPP で記事02を作るときに、アイキャッチとして設定する
    - 子テーマにコピーするのは、テーマや Cocoon 設定から参照する画像だけ（top2 では `logo.png`＝ヘッダーロゴ、`case-012.jpg`＝アピールエリアの背景）
- アイコン: Font Awesome は Cocoon 側で読み込むバージョンに合わせる。モック（6.5.2）のアイコン名がそのまま使えない場合は、Cocoon 側で使える名前に置き換える（`top2/cocoon-memo.md` 参照）
- Cocoon設定の値（スキン jitsuwa）
  - Cocoon設定の値を変える場合は、子テーマ内のスキン `skins/jitsuwa/` の `functions.php` で固定する（`$_THEME_OPTIONS` に配列で書く。Cocoon公式サンプルスキン `skin-demo-php` と同じ形）。ここに書いた項目は、Cocoon設定画面で「スキン制御」となり変更できなくなる
  - 各値には、設定画面での場所と理由をコメントで書く
  - キー（設定名）は、親テーマ `lib/page-settings/*-funcs.php` の `OP_*` 定数で確認する
  - 設定名がない項目だけ、同じ `functions.php` で設定取得関数を上書きする（`!function_exists` で囲む。設定画面はロックされない）
  - デプロイ後、Cocoon設定 → スキン で「jitsuwa」を一度選ぶ（スキンの選択はスキン自身では固定できない）

## 6. 「topNのモックから子テーマ作成」と依頼されたときの標準手順

1. **分析**: `docs/site-mock.md` の構成マップと対象パターンの HTML/CSS を読み、構造・配色・フォント・レイアウト・依存ファイル（画像など）を洗い出す
2. **実装**: `wp-themes/themes/cocoon-child/` の `style.css`・`functions.php`・必要なテンプレートを作成・更新する（作業ブランチ `theme-topN`）
3. **報告**: 実装内容、使用画像のコピー状況、Cocoon側（カスタマイザー・ウィジェット・メニュー等）で必要な設定作業をまとめて報告する

## 7. 記事ページの共通サンプルの扱い

- ルートの `tantei-note-sample.html` は、投稿ページのテンプレート（`single.php` など）を作るときの元にする想定
- パターン内に記事ページがある場合はそちらを優先する（top2 → `top2/tantei-note-sample.html`）
- top2 の記事ページは、まず Cocoon 標準の投稿ページ（`single.php` は置かない）で作り、Cocoon設定・追加CSSで見た目を合わせる
- 実際のテンプレート構成は、依頼ごとに確認する

## 8. モックに不足や矛盾がある場合

- モックは修正しない。内容（ファイル・箇所・問題点）をまとめてモック担当に報告する

## 9. このファイルの更新ルール

- 子テーマに関するルールや知見は、このファイルに追記してよい
- 追記・変更は、依頼者に内容を確認してから行う
- 冒頭の役割の1行は、削除・変更しない

## 10. Cocoon の仕様に関する知見

親テーマのソースで確認した仕様のうち、モックの実装メモと食い違うものや、子テーマの実装に関わるものを記録する。見出しに確認したバージョンを書き、Cocoon をアップデートしたら内容がまだ正しいか確認する。

### タブボックスのラベル（2.9.6.3 で確認）

- クラシックエディターの「スタイル」で入れるタブボックス（`blank-box bb-tab bb-point` など）のラベルは、`::before` ではない。ページ出力時に、タブボックスの開始タグの直後へ `<div class="bb-label"><span class="fa"></span></div>` が挿入される（`lib/page-speed-up/minify-html.php`）
  - アイコンは `.bb-label .fa::before`、文字（POINT など）は `.bb-label::after` の CSS で出している
- そのため、`top2/cocoon-memo-article.md` 4章の `.blank-box.bb-point[data-label]::before { content: ... attr(data-label); }` は効かない。CSS の `attr()` では親要素の `data-label` も読めない
- 子テーマでの対応: `functions.php` の `jitsuwa_tab_box_custom_label()` が、`data-label` のあるタブボックスのラベルを `<div class="bb-label bb-label-custom">…<span class="bb-label-text">（data-label の文言）</span></div>` に書き換える。フィルターは `code_minify_call_back`（Cocoon がラベルを挿入したあとのページ全体の HTML に掛かる）。表示の調整は `style.css` の「タブボックス」の部分
  - 記事本文の書き方は実装メモのまま（`data-label="…"` を書く）でよい
- 枠とラベルの色は `.blank-box.bb-point`（枠）と `.blank-box.bb-tab.bb-point .bb-label`（ラベルの背景）で変える

### サイドバーの追従（2.9.6.3 で確認）

- `top2/cocoon-memo.md` 7章にある「Cocoon設定 > サイドバーで『最後のウィジェットを追従』」という設定は存在しない
- 追従させたいウィジェット（探偵の窓口バナー）は、外観 > ウィジェットの「サイドバースクロール追従」エリア（ID `sidebar-scroll`）に置く

### 新着記事ショートコード `[new_list]` の見た目（2.9.6.3 で確認）

- Cocoon設定 > インデックス の「カードタイプ」（縦型カード2列など）は、カテゴリーページなどの記事一覧にだけ効く。`[new_list]` には効かない
  - `top2/cocoon-memo.md` 3章の「縦型カード2列（`[new_list]` の見た目にも反映）」は誤り
- `[new_list]` はウィジェット用のカードで、見た目はショートコードの `type` で決まる
  - `type="default"`: 左に小さなサムネイル、右にタイトルの1列リスト
  - `type="large_thumb"`: 画像が上・タイトルが下の縦型カード（1列）
- 抜粋 `snippet` と日付 `date` は、初期値が「表示しない」（0）。出すときは `snippet=1` `date=1` を付ける
- カードにはカテゴリーラベルが出ない（出すには子テーマに PHP の処理が必要。top2 では省いている）。抜粋はただの文字なので、太字などの装飾はできない
- 子テーマでの対応: フロントページの「新着の事例」は、次の形で貼る。`class="case-cards"` を目印に、`style.css` の「新着の事例」の部分で2列（520px 以下は1列）にしている

  ```
  [new_list count=6 type="large_thumb" snippet=1 date=1 cats="事例カテゴリーのID" class="case-cards"]
  ```
