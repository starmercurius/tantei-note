# 記事ページ（Cocoon版）実装メモ（クラシックエディター前提）

`tantei-note-sample.html` は、事例記事をWordPress + Cocoonのクラシックエディターで作ることを前提にしたモックです。
ページ左下の「Cocoon機能を表示」ボタンを押すと、各部品をどの方法で作るかがラベルで出ます。

色・見出し・チェックリスト・「探偵の窓口」への導線は、トップページ（`cocoon-memo.md`）と同じ追加CSSを使います。
このメモでは、**記事ページで追加する分だけ**をまとめています。

> **サンプル記事02（`tantei-note-sample-02.html`）について**
> 記事01と同じ部品（このメモの追加CSS・スタイル・吹き出しなど）で作っています。02だけの追加CSSはありません。
> 01にない要素は、次の部品で置き換えています。
> - 「担当調査員からの補足」「最終的な解決内容」のボックス → タブボックス（ポイント）。ラベルは見出しの文言
> - 冒頭の「架空事例である旨」の注記 → 補足情報（メモ）
>
> **サンプル記事03（`tantei-note-sample-03.html`）について**
> 02と同じく、記事01と同じ部品だけで作っています。03だけの追加CSSはありません（モックのアイキャッチは `.im-sample03` で `images/sample-03.jpg` を表示。本番はアイキャッチ画像を設定する）。
> 01との違いは、車両費の行がない見積もり表と、「「浮気なし」も大切な調査結果」のタブボックス（ポイント）だけです。
>
> **サンプル記事04（`tantei-note-sample-04.html`）について**
> 01〜03と同じ部品だけで作っています。04だけの追加CSSはありません（モックのアイキャッチは `.im-sample04` で `images/sample-04.jpg` を表示。本番はアイキャッチ画像を設定する）。
> カテゴリーは「素行調査」です。01との違いは、車両費の行がない見積もり表と、「なぜ「3日間」の調査が必要なのか」のタブボックス（ポイント）、「その後」の注記（相談窓口の案内）だけです。

## 方針

- 親テーマ（Cocoon）のファイルは編集しない。子テーマは作るが、できるだけ最小限にする（子テーマのルールはテーマ担当の `docs/themes.md`）
- 記事の外側（パンくず・カテゴリー・タイトル・日付・アイキャッチ・目次・シェア・投稿者情報・ページ送り・関連記事）は、**Cocoon設定だけ**で出す。タグは表示しない
- 本文は、**毎回同じ骨組みの「記事テンプレート」**をテキストタブに貼り、中身を書き換えて作る
- 本文の装飾は、Cocoonの「スタイル」（補足情報ボックス・タブボックス・付箋風ボックス・マーカー）と**吹き出し**を使い、足りない部分だけ追加CSSで作る

---

## 1. Cocoon設定（管理画面だけで済む部分）

| 部品 | 設定場所 | 内容 |
|---|---|---|
| パンくずリスト | Cocoon設定 > 投稿 | 位置「メイン上」 |
| カテゴリー・タグ | Cocoon設定 > 投稿 | カテゴリーはタイトルの上（本文の下にもカテゴリーラベルを表示）。タグは表示しない |
| 日付 | Cocoon設定 > 投稿 | 投稿日・更新日の両方を表示 |
| アイキャッチ | Cocoon設定 > 投稿 | 本文上に表示。キャプション（「※画像はイメージです」）を表示 |
| 目次 | Cocoon設定 > 目次 | 表示「オン」、表示条件「見出し2つ以上」、表示深さ「H2のみ」、番号付き。開閉ボタンを出し、初期状態は「閉じる」（「目次 [表示]」をクリックで開く） |
| SNSシェア | Cocoon設定 > SNSシェア | 本文下のみ表示。X／Facebook／はてブ／LINE／コピー。ボタンは「ブランドカラー（白抜き）」 |
| 投稿者情報 | Cocoon設定 > 投稿 ＋ ユーザー > プロフィール | 投稿者を「探偵実話 編集部」にし、プロフィール文とアイコン画像を登録 |
| ページ送り | Cocoon設定 > 投稿 | 前後の記事を表示（サムネイルあり） |
| 関連記事 | Cocoon設定 > 投稿 | 見出し「あわせて読みたい事例」、表示タイプ「縦型カード3列」、表示数3、抜粋を表示 |
| コメント | Cocoon設定 > コメント | 表示しない |
| テーブル | Cocoon設定 > 本文 | 「レスポンシブテーブル（横スクロール）」をオン（スマホで表が横にスクロールする） |

### 吹き出しの登録（Cocoon設定 > 吹き出し）

| 名前 | アイコン | 位置 | 色 |
|---|---|---|---|
| ご依頼者 | 女性・男性のシルエット画像（依頼者の性別ごとに2つ作る） | 左 | 白（標準） |
| 担当調査員 | 調査員のシルエット画像 | 右 | 薄い青 |

---

## 2. 記事ごとの入力ルール

| 項目 | 入れる内容 |
|---|---|
| タイトル | 「依頼のきっかけ」――調査でわかったこと　の形にそろえる |
| カテゴリー | 調査の種類（1つだけ） |
| タグ | 付けない（結末・費用帯などのタグも使わない） |
| 抜粋 | `結末：慰謝料120万円・再構築｜30代後半・女性／調査3日間・297,000円`（トップと関連記事のカードに出る） |
| アイキャッチ | 1枚。キャプションに「※画像はイメージです」 |
| 本文 | 下の「3. 記事テンプレート」を貼って書き換える |

---

## 3. 記事テンプレート（本文）

下のHTMLを、クラシックエディターの**「テキスト」タブ**に貼り、文章を書き換えます。
Cocoonの「テンプレート」機能に登録しておくと、エディター上のプルダウンから毎回挿入できます（登録できない場合は、メモ帳などに保存して使い回してください）。

> 注意
> - 吹き出しは、`【吹き出し：…】` と書いてある場所に、ビジュアルタブの「吹き出し」プルダウンから挿入してください。
> - それ以外の部分は、テキストタブで編集するのが安全です（ビジュアルタブに切り替えると、HTMLが整形されることがあります）。

```html
<p>【リード文：依頼の概要を2〜3文で】</p>

<div class="memo-box">
<p>本記事は、提携探偵社A（主任調査員）から寄稿された事例を、探偵実話編集部が編集して掲載しています。ご依頼者様の同意を得て掲載しています。プライバシー保護のため、地名・職業・日時などの一部を変更しています。</p>
</div>

<div class="case-summary">
<table>
<tr><th>依頼者</th><td></td></tr>
<tr><th>調査対象</th><td></td></tr>
<tr><th>調査内容</th><td></td></tr>
<tr><th>調査期間</th><td></td></tr>
<tr><th>調査結果</th><td></td></tr>
</table>
</div>

<h2>ご相談内容 ― 依頼者の状況</h2>
<div class="person-boxes">
<div>
<p class="who">ご依頼者　Aさん（00歳）</p>
<ul>
<li></li>
</ul>
</div>
<div>
<p class="who">調査対象　夫・Bさん（00歳）</p>
<ul>
<li></li>
</ul>
</div>
</div>

<h3>Aさんが気づいていた「変化」</h3>
<ul class="check-list">
<li></li>
</ul>

【吹き出し：ご依頼者】

<div class="blank-box bb-tab bb-point" data-label="探偵の見立て">
<p></p>
</div>

<h2>ご提案した調査プランと費用</h2>
<p>【提案したプランと、そのプランを選んだ理由】</p>

<h3>お見積もりの内訳</h3>
<table class="std">
<thead><tr><th>項目</th><th>内容</th><th>金額（税込）</th></tr></thead>
<tbody>
<tr><td>調査員費用</td><td></td><td class="num"></td></tr>
<tr class="total"><td colspan="2">合計</td><td class="num"></td></tr>
</tbody>
</table>
<p class="note">※ 料金体系は探偵社によって異なります。上記は提携探偵社Aの一例です。</p>

<h2>実際の調査記録</h2>
<p>【調査の体制（調査員の人数・組み合わせなど）】</p>
<h3>DAY 1｜○週目・○曜日　【この日の見出し】</h3>
<p>【その日の流れを読み物として書く。重要な時刻や場面は <strong>21時50分</strong> のように太字にする】</p>
<div class="sticky"><b>この日の成果：</b></div>

<div class="blank-box bb-tab bb-point" data-label="【補足の見出し】">
<p></p>
</div>

<h2>調査結果</h2>
<div class="stat-boxes">
<div><b>0<small>回</small></b>不貞行為の証拠</div>
<div><b>0<small>枚</small></b>撮影写真</div>
<div><b>0<small>時間</small></b>総調査時間</div>
</div>
<h3>判明した事実</h3>
<p>【判明した事実を文章で】</p>

<h2>その後 ― 依頼者が選んだ道</h2>
<p>報告書を受け取ったあと、Aさんがどのように動かれたのかを時系列でご紹介します。</p>
<ol class="step-list">
<li><span class="when">報告から1週間後</span><strong>【見出し】</strong>【本文】</li>
</ol>
<p class="note">【補足（弁護士費用など）】</p>

<h2>担当調査員のコメント</h2>
【吹き出し：担当調査員】

<div class="sister-cta">
<p class="head">「もしかして」と感じたら、探偵の窓口へ</p>
<p>探偵紹介サービス「探偵の窓口」では、ご相談内容をうかがい、状況に合った探偵社をご紹介します。</p>
<p class="disclose">※「探偵の窓口」は、探偵実話の運営会社が運営する探偵紹介サービスです。本記事を寄稿した提携探偵社も、探偵の窓口の提携先です。</p>
<p class="micro-copy">＼ 相談無料・匿名OK ／</p>
<p><a class="btn-cta" href="https://tantei-mado.jp/" target="_blank" rel="noopener">探偵の窓口で相談する</a></p>
</div>
```

- タブボックスのラベルは「ポイント」ではなく、`data-label="…"` に書いた見出しを表示します（追加CSSで差し替え）。文言は記事ごとに `data-label` を書き換えます。
- `memo-box`（補足情報）・`blank-box bb-tab bb-point`（タブボックス・ポイント）・`sticky`（付箋風ボックス）・`marker-under-red`（赤マーカー）は Cocoon のスタイルのクラス名を想定しています。ビジュアルタブの「スタイル」プルダウンからも挿入できます。
- 文中のマーカーは、ビジュアルタブで文字を選んで「スタイル > マーカー（赤・下線）」を使います。

---

## 4. 追加CSS（トップ用の追加CSSの後ろに追記）

```css
/* ===== 色（トップと共通の値） ===== */
/* キー #9c1c38 / 淡 #fbf1f3 / サブ #2d78c0 / 線 #e2e2e2 */

/* ===== 事例の概要 ===== */
.case-summary { position: relative; border: 2px solid #9c1c38; border-radius: 8px; padding: 26px 18px 16px; margin: 0 0 32px; }
.case-summary::before {
  content: "この事例の概要"; position: absolute; top: -14px; left: 16px;
  background: #9c1c38; color: #fff; font-size: 13px; font-weight: 700; padding: 2px 14px; border-radius: 4px;
}
.case-summary table { width: 100%; border: none; margin: 0; }
.case-summary th, .case-summary td { border: none; border-bottom: 1px dashed #e2e2e2; background: none; padding: 9px 10px; text-align: left; }
.case-summary tr:last-child th, .case-summary tr:last-child td { border-bottom: none; }
.case-summary th { width: 7.5em; color: #9c1c38; white-space: nowrap; }
@media (max-width: 600px) {
  .case-summary th, .case-summary td { display: block; width: auto; padding: 0 4px; }
  .case-summary th { padding-top: 10px; border-bottom: none; font-size: 12.5px; }
  .case-summary td { padding-bottom: 10px; }
}

/* ===== 依頼者・調査対象（2列のボックス） ===== */
.person-boxes { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin: 0 0 24px; }
@media (max-width: 600px) { .person-boxes { grid-template-columns: 1fr; } }
.person-boxes > div { border: 1px solid #e2e2e2; border-radius: 8px; padding: 14px 18px 6px; }
.person-boxes .who { font-weight: 700; color: #9c1c38; margin: 0 0 6px; }
.person-boxes ul { font-size: 14px; }

/* ===== タブボックス（ポイント）：色をサブカラーに、ラベルを data-label の見出しに ===== */
.blank-box.bb-point { border-color: #2d78c0; }
.blank-box.bb-point::before { background-color: #2d78c0; }
.blank-box.bb-point[data-label]::before { content: "\f0eb  " attr(data-label); }

/* ===== 表：合計行 ===== */
.article table.std td.num { text-align: right; white-space: nowrap; }
.article table.std tr.total td { background: #fbf1f3; font-weight: 700; }
.article table.std tr.total td.num { color: #9c1c38; font-size: 16px; }
.article .note { font-size: 12.5px; color: #666; }

/* ===== 付箋風ボックス（この日の成果）の色 ===== */
.article .sticky { border-left-color: #9c1c38; }
.article .sticky b { color: #9c1c38; }

/* ===== 数字で見る調査結果 ===== */
.stat-boxes { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin: 0 0 30px; }
@media (max-width: 600px) { .stat-boxes { grid-template-columns: 1fr; } }
.stat-boxes > div { border: 1px solid #e2e2e2; border-top: 4px solid #9c1c38; border-radius: 6px; text-align: center; padding: 14px 10px 12px; font-size: 12.5px; color: #666; }
.stat-boxes b { display: block; font-size: 28px; color: #9c1c38; line-height: 1.3; }
.stat-boxes b small { font-size: 14px; }

/* ===== その後の経過（番号付きステップ） ===== */
.article .step-list { counter-reset: s; list-style: none; padding: 0; }
.article .step-list li { counter-increment: s; position: relative; padding: 0 0 22px 54px; }
.article .step-list li::before {
  content: counter(s); position: absolute; left: 0; top: 0; width: 36px; height: 36px; border-radius: 50%;
  background: #9c1c38; color: #fff; font-weight: 700; text-align: center; line-height: 36px;
}
.article .step-list li::after { content: ""; position: absolute; left: 17px; top: 40px; bottom: 4px; width: 2px; background: #e2e2e2; }
.article .step-list li:last-child::after { display: none; }
.article .step-list strong { display: block; }
.article .step-list .when { display: inline-block; font-size: 11.5px; font-weight: 700; color: #9c1c38; background: #fbf1f3; padding: 0 8px; border-radius: 3px; }

/* ===== スマホ（600px以下）だけ本文を大きく・左右の余白を狭く（PC・行間は変更なし） ===== */
@media (max-width: 600px) {
  .main { padding-left: 12px; padding-right: 12px; }
  .article { font-size: 17px; }
  .article .speech-balloon,
  .article .check-list li,
  .article .step-list li { font-size: 16px; }
  .article .case-summary table,
  .article .toc { font-size: 15.5px; }
  .article .person-boxes ul,
  .article .sticky { font-size: 15px; }
}
```

スマホの本文サイズは、Cocoon設定 > 全体 の「モバイルサイトフォント」（サイズ）で 17px にしてもよい。その場合は上の `.article { font-size: 17px; }` は不要。

クラス名 `.article` `.blank-box` `.bb-point` `.sticky` `.memo-box` は Cocoon の標準のものを想定しています。バージョンによって違う場合があるので、実装するときに開発者ツールで確認してください。
タブボックスのアイコン（`\f0eb`：電球）は、Cocoonが読み込むFont Awesomeのバージョンで表示が変わることがあります。

---

## 5. サイドバー（記事ページ）

1. 検索
2. [C] 人気記事（見出し「よく読まれている事例」、ランキング・5件）
3. カテゴリー（見出し「調査の種類」、投稿数を表示）
4. ナビメニュー「お役立ちコラム」（コラム5本。最後に「お役立ちコラム一覧へ」のリンク）
5. 探偵の窓口バナー（画像 または カスタムHTML）

サイドバーに目次ウィジェットは置きません（目次は本文中の自動挿入のみ）。
トップのサイドバーとの違い：プロフィールがなく、「お役立ちコラム」のナビメニューがあります。ウィジェットの表示ページはCocoonのウィジェット表示設定で分けます。

---

## 6. 用意する素材

- 吹き出し用アイコン（依頼者・女性／依頼者・男性／担当調査員）。顔写真ではなくシルエットやイラストにする
- 投稿者（編集部）のアイコン画像
