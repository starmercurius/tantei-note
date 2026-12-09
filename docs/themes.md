このリポジトリ（Fork）の利用者はテーマ担当です。

# 子テーマ制作ガイド（テーマ担当用）

- 上流（モック担当）: `arakaki-11/tantei-note` ／ このFork: `starmercurius/tantei-note`
- デザインの詳細は `docs/site-mock.md`（モック担当の管理物。参照のみ）

## 1. 目的と前提

- モックを元に、Cocoon の子テーマを作る
- 親テーマは Cocoon（`cocoon-master`）。子テーマは `wp-themes/themes/cocoon-child/` に置く
- 親テーマ（`cocoon-master`）はリポジトリに含めない
- 編集してよいのは `wp-themes/` と `docs/themes.md` のみ。モック関連ファイル・`docs/site-mock.md`・`CLAUDE.md` は編集しない

## 2. パターンの呼び名

| 呼び名 | 実体 |
|---|---|
| top1 | ルートの `index.html` |
| top2 | `top2/`（Cocoon版の記事ページ `top2/tantei-note-sample.html` を含む） |
| top3 | `top3/`（削除予定。子テーマ化の対象外） |
| 記事ページの共通サンプル | ルートの `tantei-note-sample.html`（依頼では「article-sample.html」と呼ぶことがある。→ 要確認1） |
| 共通画像フォルダ | ルートの `images/` |

## 3. ブランチ運用

| ブランチ | 役割 |
|---|---|
| `main` | 上流 main の写し。Sync fork で更新するのみ。直接コミットしない |
| `theme` | 子テーマの統合ブランチ。PR経由でのみ変更する |
| `theme/topN` | パターンごとの作業ブランチ（`theme` から作成）。※名前は要確認8 |

- PR は必ず **Fork内の `theme` 宛て**。上流（`arakaki-11/tantei-note`）宛てにはしない
- PR作成後は、宛先リポジトリ名とURLを確認して報告する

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

## 6. 「topNのモックから子テーマ作成」と依頼されたときの標準手順

1. **分析**: `docs/site-mock.md` の構成マップと対象パターンの HTML/CSS を読み、構造・配色・フォント・レイアウト・依存ファイル（画像など）を洗い出す
2. **実装**: `wp-themes/themes/cocoon-child/` の `style.css`・`functions.php`・必要なテンプレートを作成・更新する（作業ブランチ `theme/topN`）
3. **報告**: 実装内容、使用画像のコピー状況、Cocoon側（カスタマイザー・ウィジェット・メニュー等）で必要な設定作業をまとめて報告する

## 7. 記事ページの共通サンプルの扱い

- ルートの `tantei-note-sample.html` は、投稿ページのテンプレート（`single.php` など）を作るときの元にする想定
- パターン内に記事ページがある場合はそちらを優先する（top2 → `top2/tantei-note-sample.html`）
- 実際のテンプレート構成は、依頼ごとに確認する

## 8. モックに不足や矛盾がある場合

- モックは修正しない。内容（ファイル・箇所・問題点）をまとめてモック担当に報告する

## 9. このファイルの更新ルール

- 子テーマに関するルールや知見は、このファイルに追記してよい
- 追記・変更は、依頼者に内容を確認してから行う
- 冒頭の役割の1行は、削除・変更しない

## 要確認（未決定事項）

1. 記事サンプルのファイル名: 依頼では `article-sample.html` だが、リポジトリにあるのは `tantei-note-sample.html`（ルートと `top2/`）。呼び名の対応で良いか
2. Cocoon のバージョン（親テーマのどのリリースを前提にするか）
3. WordPress・PHP のバージョン、動作確認の環境（ローカル／ステージング）
4. 子テーマの配置: 1つの `cocoon-child` を共有するか、パターンごとに分けるか（`theme/topN` ブランチが同じフォルダを編集すると衝突しうる）
5. 最初に子テーマ化するパターン（top1 / top2）と、top2 の記事ページを `single.php` で作るか Cocoon 標準＋設定で作るか
6. Font Awesome: Cocoon 側のバージョン（4系／5系）とモックの 6.5.2 の差の扱い
7. 子テーマの配布・デプロイ方法（ZIP化、FTP等。既存の FTP デプロイ workflow との関係）
8. 作業ブランチ名: Git の仕様上、`theme` ブランチがあると `theme/top1` のような `theme/` 配下のブランチは作れない。`theme-top1` などに変えるか
