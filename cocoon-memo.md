# トップページ（Cocoon版）実装メモ（クラシックエディター前提）

`index.html` は、WordPress + Cocoon で作ることを前提にしたトップページのモックです。
ページ左下の「Cocoon機能を表示」ボタンを押すと、各ブロックをどの方法で作るかがラベルで出ます。

## 方針

- **ブロックエディターはサイト全体で使わず、クラシックエディターで作る**
- 親テーマ（Cocoon）のファイルは編集しない。子テーマは作るが、できるだけ最小限にする（子テーマのルールはテーマ担当の `docs/themes.md`）
- 画面は、できるだけ次の4つの方法で作る
  1. **Cocoon設定**（管理画面で設定するだけ）
  2. **Cocoonのショートコード**（`[new_list]` `[navi_list]`）
  3. **クラシックエディターの「スタイル」**（白抜きボックス）と**ウィジェット**
  4. **テキストモードで貼るHTML**＋**追加CSS**（このメモの5と6をそのままコピー。追加CSSは子テーマの style.css に置いてもよい）
- 色はほぼ「サイトキーカラー」の設定で決まるようにし、追加CSSは見出し・FAQ・導線ボックスなどの装飾だけにする
- 事例ごとの「結末・費用」は、テンプレートを触らずに **抜粋（excerpt）** に書いてカードに出す
- サムネイル（CSSのグラデーション）・件数・「株式会社○○」などはモック用の仮の内容

---

## 1. クラシックエディターにする

| 対象 | 方法 |
|---|---|
| 投稿・固定ページ | Cocoon設定 > エディター で「Gutenbergエディターを有効にする」をオフ（または Classic Editor プラグイン） |
| ウィジェット画面 | ブロック型のウィジェット画面になっている場合は Classic Widgets プラグインを入れる |

※ Cocoonのバージョンによって設定項目の名前が違うことがあります。見つからない場合は Classic Editor プラグインで対応してください。

---

## 2. 配色

姉妹サイト「探偵の窓口」（ロゴのクリムゾン、申し込みボタンの赤、サブの青、薄いグレー背景）と同じ系統の色を選び、色味は少しずらして別サイトとわかるようにしています。

| 役割 | 色 | 使う場所 |
|---|---|---|
| キーカラー | `#9c1c38` | Cocoon「サイトキーカラー」。通知エリア、見出し、ラベル、ボタン |
| キーカラー（濃） | `#6f1427` | ホバー時 |
| キーカラー（淡） | `#fbf1f3` | 見出しの背景、アイコンの背景 |
| サブカラー | `#2d78c0` | テキストリンク、FAQの「A」 |
| 窓口ボタン | `#e4473c`（影 `#a2302a`） | 「探偵の窓口」への導線だけに使う |
| 背景 | `#f4f4f2` | サイト背景 |
| フッター | `#2c2a2e` | フッター背景 |

---

## 3. Cocoon設定（管理画面だけで済む部分）

| ブロック | 設定場所 | 内容 |
|---|---|---|
| 全体 | Cocoon設定 > 全体 | サイトキーカラー `#9c1c38`、サイトフォント「Noto Sans JP」、サイト背景色 `#f4f4f2` |
| 通知エリア | Cocoon設定 > 通知 | メッセージ「探偵選びに迷ったら、姉妹サイト『探偵の窓口』で…」、リンク先 tantei-mado.jp、色はキーカラー |
| ヘッダー | Cocoon設定 > ヘッダー | レイアウト「トップメニュー」、背景色は白。ロゴ画像は `images/logo.png`（表示の高さ PC 41px／スマホ 32px） |
| グローバルナビ | 外観 > メニュー | 各メニュー項目の「説明」に英語（HOME / AFFAIR …）を入れると、小さな英字が下に出る |
| アピールエリア | Cocoon設定 > アピールエリア | 表示：フロントページのみ。背景画像（モックは `images/case-012.jpg`）、タイトル、メッセージ、ボタン（白・リンク先 `#new`） |
| 調査の種類から探す | 外観 > ウィジェット「コンテンツ上部」 | おすすめカードは使わない（Cocoon設定 > おすすめカードは「表示しない」）。代わりに「カスタムHTML」ウィジェットを置き、表示はフロントページのみ（ウィジェットの表示設定）。HTMLは下の「調査の種類から探す（カスタムHTML）」、見た目は6の追加CSS |
| カラム | Cocoon設定 > 全体 | 2カラム・右サイドバー |
| インデックス | Cocoon設定 > インデックス | カードタイプ「縦型カード2列」（`[new_list]` の見た目にも反映） |
| フロントページ | 設定 > 表示設定 | 「固定ページ」を選び、下の4で作るページを指定 |
| モバイル | Cocoon設定 > モバイル | フッターモバイルボタン：メニュー／ホーム／検索／トップ／サイドバー |
| トップへ戻る | Cocoon設定 > ボタン | 「トップへ戻るボタン」表示、色はキーカラー |
| フッター | Cocoon設定 > フッター | 背景色 `#2c2a2e`。ウィジェット3列（下部の横並びフッターメニューは使わない） |

### 調査の種類から探す（カスタムHTML）

画像を使わない、テキストだけの帯。件数（`cnt`）は自動では変わらないので、記事が増えたら手で書き換える（件数が不要なら `<span class="cnt">…</span>` ごと消してよい）。リンク先は各カテゴリーページのURLにする。

```html
<nav class="cat-band">
  <p class="cat-band-title">調査の種類から探す</p>
  <ul class="cat-band-list">
    <li><a href="/category/uwaki/">浮気・不倫調査<span class="cnt">32</span></a></li>
    <li><a href="/category/sokou/">素行調査<span class="cnt">16</span></a></li>
    <li><a href="/category/kekkon/">結婚前調査<span class="cnt">7</span></a></li>
    <li><a href="/category/hitosagashi/">人探し<span class="cnt">9</span></a></li>
  </ul>
</nav>
```

（`/category/…/` は仮のURL。実際のカテゴリーのスラッグに合わせる）

---

## 4. 事前に作っておくメニューと記事のルール（外観 > メニュー）

| メニュー名 | 中身 | 使う場所 |
|---|---|---|
| グローバルメニュー | ホーム／浮気・不倫調査／素行調査／結婚前調査／人探し／このサイトについて | ヘッダー |
| おすすめ事例 | 編集部が選んだ事例記事2本 | `[navi_list]` |
| お役立ちコラム | コラム記事5本＋一覧へのリンク | 記事ページのサイドバー（ナビメニュー） |
| 調査の種類（フッター） | 浮気・不倫調査／素行調査／結婚前調査／人探し | フッターウィジェット2列目 |
| 探偵実話について | 運営者情報／利用規約／プライバシーポリシー／お問い合わせ | フッターウィジェット3列目 |

### 記事側のルール（テンプレートを触らずにカードへ「結末」を出す）

- **カテゴリー** ＝ 調査の種類（浮気・不倫調査／素行調査／結婚前調査／人探し）。カードのラベルになります
- **コラム** ＝ 「お役立ちコラム」用のカテゴリーを別に作る。新着の事例には出さない
- **タグ** ＝ 使わない（結末・費用帯などのタグも付けない）
- **抜粋** ＝ 事例は `結末：慰謝料120万円・再構築｜30代後半・女性／調査3日間・297,000円` の形で書く。コラムはサブタイトル（例：「探偵の調査報告書には何が書かれているのか」）を書く

---

## 5. フロントページ（固定ページ）の本文

クラシックエディターの **「テキスト」タブ** に、下のHTMLをそのまま貼り付けます。
`#` になっているリンク先は、実際のカテゴリー・ページのURLに差し替えてください。

> 注意：クラシックエディターは、テキストタブとビジュアルタブを切り替えると、空のタグ（`<i></i>` など）や改行を勝手に整形することがあります。
> そのため、本文のHTMLにはアイコン用のタグを入れず、アイコンはすべて追加CSS側で出しています。
> 貼り付けた後は**ビジュアルタブに切り替えずに**保存するのが安全です。

```html
<h2 id="new">新着の事例<small>NEW FILES</small></h2>
[new_list count=6 type="default" cats="事例カテゴリーのID（カンマ区切り）"]
<p class="center-btn"><a class="btn-key" href="/case/">事例一覧を見る</a></p>

<h2 id="pickup">編集部のおすすめ<small>PICK UP</small></h2>
[navi_list name="おすすめ事例" type="large_thumb_on"]

<h2 id="column">お役立ちコラム<small>COLUMN</small></h2>
<div class="column-list">
[new_list count=5 type="default" cats="コラムのカテゴリーID" snippet=1]
</div>
<p class="center-btn"><a class="btn-key" href="/category/column/">お役立ちコラムをもっと読む</a></p>

<h2 id="about">このサイトについて<small>ABOUT</small></h2>
<p>探偵に調査を依頼する方の多くは、「本当に頼んでいいのか」「頼んだらどうなるのか」がわからないまま、一人で悩み続けています。</p>
<p>「探偵実話」は、株式会社○○が運営する探偵の事例メディアです。提携する探偵社から実際に受けたご依頼の記録を寄稿していただき、編集部が内容を確認・編集して掲載しています。</p>
<div class="blank-box policy-box">
<ul class="check-list">
<li>掲載しているのは、提携探偵社が実際に受けたご依頼の記録です</li>
<li>寄稿は、探偵業の届出を行っている探偵社に限り、編集部が届出を確認しています</li>
<li>掲載にあたっては、探偵社を通じてご依頼者様の同意をいただいています</li>
<li>個人や探偵社が特定されないよう、地名・職業・日時などの一部を変更しています</li>
<li>費用や調査内容は各探偵社の実例です。記事中の画像はすべてイメージです</li>
</ul>
</div>

<div class="sister-cta">
<p class="head">どの探偵社に相談すればいいか迷ったら</p>
<p>当社の探偵紹介サービス「探偵の窓口」で、ご相談内容をうかがい、状況や予算に合った探偵社をご紹介します。</p>
<p class="disclose">※ 事例を寄稿している探偵社は「探偵の窓口」の提携先です。</p>
<p class="micro-copy">＼ 相談無料・匿名OK ／</p>
<p><a class="btn-cta" href="https://tantei-mado.jp/" target="_blank" rel="noopener">探偵の窓口で相談する</a></p>
</div>

<h2 id="faq">よくある質問<small>Q &amp; A</small></h2>
<div class="faq">
<details open><summary>掲載されている事例は本当にあった話ですか？</summary><p>はい。すべて提携探偵社が実際に受けたご依頼をもとにしています。ただし、ご依頼者様や関係者、探偵社が特定されないよう、地名・職業・年齢・日時などの一部を変更しています。</p></details>
<details><summary>記事に出てくる調査費用は、どの探偵社でも同じですか？</summary><p>いいえ。掲載している費用は、その事例を寄稿した探偵社の実例です。料金体系や調査の進め方は探偵社によって異なるため、目安としてご覧ください。</p></details>
<details><summary>「浮気はなかった」事例も掲載しているのはなぜですか？</summary><p>調査の結果、疑いが晴れるケースも少なくありません。調査が必ずしも「浮気の証拠を探すため」だけのものではないことを知っていただくため、こうした事例も掲載しています。</p></details>
<details><summary>探偵実話に調査を依頼できますか？</summary><p>探偵実話は事例メディアで、探偵社ではないため、調査のご依頼は直接お受けしていません。調査をご検討の方は、当社が運営する探偵紹介サービス<a href="https://tantei-mado.jp/">「探偵の窓口」</a>をご利用ください。</p></details>
<details><summary>探偵実話と「探偵の窓口」はどういう関係ですか？</summary><p>どちらも株式会社○○が運営しています。探偵実話に事例を寄稿している探偵社は、「探偵の窓口」の提携先です。</p></details>
</div>
```

- 固定ページのタイトルは表示しない設定にします（固定ページ編集画面の Cocoon「ページ設定」、またはCSSで非表示）。
- `[new_list]` の `type` は、見た目を確認しながら `default` / `large_thumb` などから選んでください。
- `[new_list]` の `cats` はカテゴリーIDで指定します。新着の事例にはコラムを含めず、お役立ちコラムにはコラムのカテゴリーだけを指定します。`snippet`（抜粋の表示）などのパラメーター名は、Cocoonのマニュアル「新着記事ショートコード」で確認してください。
- 見出しの `<small>` は英字の小見出しです（追加CSSで小さく表示）。
- 「白抜きボックス」はビジュアルタブの「スタイル」からも入れられますが、上のHTMLにすでに含めています。

---

## 6. 追加CSS（外観 > カスタマイズ > 追加CSS）

```css
/* ===== 見出し ===== */
.article h2 {
  background: #fbf1f3; border-left: 6px solid #9c1c38; border-radius: 0 6px 6px 0;
  color: #333; padding: 12px 16px 12px 18px; font-size: 21px;
}
.article h2 small { font-size: 11px; color: #9c1c38; letter-spacing: .18em; font-weight: 500; margin-left: 12px; }
.article h3 { border: none; border-bottom: 2px solid #e2e2e2; position: relative; padding: 0 0 8px; }
.article h3::after { content: ""; position: absolute; left: 0; bottom: -2px; width: 64px; height: 2px; background: #9c1c38; }

/* ===== リード文・中央ボタン ===== */
.article .lead { color: #666; font-size: 14.5px; }
.article .center-btn { text-align: center; margin-top: 30px; }
.article .btn-key {
  display: inline-block; background: #9c1c38; color: #fff; text-decoration: none; font-weight: 700;
  padding: 12px 44px; border-radius: 40px;
}
.article .btn-key:hover { background: #6f1427; color: #fff; }

/* ===== お役立ちコラム（[new_list] を番号付きのテキストリストにする） ===== */
.column-list { counter-reset: col; border-top: 1px solid #e2e2e2; }
.column-list .card-thumb { display: none; }
.column-list a {
  counter-increment: col; display: flex; align-items: center; gap: 16px;
  padding: 16px 8px; border-bottom: 1px solid #e2e2e2; text-decoration: none; color: #333;
}
.column-list a::before {
  content: counter(col, decimal-leading-zero); flex: none; width: 28px;
  font: 700 18px Georgia, "Times New Roman", serif; color: #9c1c38;
}
.column-list a::after { content: "›"; margin-left: auto; padding-left: 8px; color: #9c1c38; font-weight: 700; }
.column-list a:hover { background: #fbf1f3; }
.column-list a:hover .card-title { color: #9c1c38; }
.column-list .card-title { font-size: 15px; font-weight: 700; line-height: 1.6; }
.column-list .card-snippet { font-size: 12.5px; color: #666; line-height: 1.6; }

/* ===== 掲載ポリシー（白抜きボックス＋チェックリスト） ===== */
.policy-box { border-color: #9c1c38; border-radius: 8px; position: relative; padding-top: 26px; }
.policy-box::before {
  content: "掲載ポリシー"; position: absolute; top: -14px; left: 16px;
  background: #9c1c38; color: #fff; font-size: 13px; font-weight: 700; padding: 2px 14px; border-radius: 4px;
}
.article .check-list { list-style: none; margin: 0; padding: 0; }
.article .check-list li { position: relative; padding: 6px 0 6px 28px; }
.article .check-list li::before { content: "✓"; position: absolute; left: 4px; top: 6px; color: #9c1c38; font-weight: 700; }

/* ===== 探偵の窓口への導線 ===== */
.sister-cta {
  margin-top: 36px; border-radius: 10px; background: #fff7f5; border: 1px solid #f3cfc9;
  padding: 28px 24px 30px; text-align: center;
}
.sister-cta p { margin: 0 0 6px; }
.sister-cta .head { font-size: 19px; font-weight: 700; }
.sister-cta .disclose { font-size: 12px; color: #666; }
.sister-cta .micro-copy { font-size: 13px; font-weight: 700; color: #e4473c; margin: 18px 0 8px; }
.sister-cta .btn-cta {
  display: inline-block; width: min(100%, 420px); background: #e4473c; color: #fff; text-decoration: none;
  font-weight: 700; font-size: 16px; padding: 15px 20px; border-radius: 8px; box-shadow: 0 5px 0 #a2302a;
}
.sister-cta .btn-cta:hover { transform: translateY(3px); box-shadow: 0 2px 0 #a2302a; color: #fff; }

/* ===== FAQ（details 要素） ===== */
.faq details { border: 1px solid #e2e2e2; border-radius: 8px; margin-bottom: 10px; background: #fff; }
.faq summary { list-style: none; cursor: pointer; position: relative; padding: 15px 46px 15px 56px; font-weight: 700; }
.faq summary::-webkit-details-marker { display: none; }
.faq summary::before, .faq details p::before {
  position: absolute; left: 16px; width: 28px; height: 28px; border-radius: 50%;
  text-align: center; line-height: 28px; font-size: 13px; font-weight: 700; color: #fff;
}
.faq summary::before { content: "Q"; top: 13px; background: #9c1c38; }
.faq summary::after { content: "+"; position: absolute; right: 18px; top: 11px; font-size: 22px; color: #999; }
.faq details[open] summary::after { content: "−"; }
.faq details p {
  position: relative; margin: 0 16px; padding: 14px 4px 16px 40px;
  border-top: 1px dashed #e2e2e2; font-size: 14.5px; color: #666;
}
.faq details p::before { content: "A"; left: 0; top: 13px; background: #2d78c0; }

/* ===== 調査の種類から探す（コンテンツ上部のカスタムHTML） ===== */
.cat-band { display: flex; align-items: stretch; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,.05); margin: 0 0 28px; }
.cat-band-title { display: flex; align-items: center; justify-content: center; background: #9c1c38; color: #fff; font-weight: 700; font-size: 13.5px; padding: 0 22px; white-space: nowrap; margin: 0; }
.cat-band-list { flex: 1; display: grid; grid-template-columns: repeat(4, 1fr); list-style: none; margin: 0; padding: 0; }
.cat-band-list li { border-left: 1px solid #eee; margin: 0; }
.cat-band-list li:first-child { border-left: none; }
.cat-band-list a { display: flex; align-items: center; justify-content: center; gap: 8px; height: 100%; padding: 18px 8px; text-decoration: none; color: #333; font-weight: 700; font-size: 15px; transition: background .2s, color .2s; }
.cat-band-list a:hover { background: #fbf1f3; color: #9c1c38; }
.cat-band-list .cnt { font-size: 11px; font-weight: 700; color: #9c1c38; background: #fbf1f3; border-radius: 20px; padding: 0 8px; line-height: 1.7; }
@media (max-width: 834px) {
  .cat-band { flex-direction: column; }
  .cat-band-title { padding: 8px 14px; }
  .cat-band-list { grid-template-columns: 1fr 1fr; }
  .cat-band-list li { border-left: none; border-top: 1px solid #eee; }
  .cat-band-list li:nth-child(even) { border-left: 1px solid #eee; }
  .cat-band-list a { justify-content: space-between; padding: 14px; font-size: 14px; }
}
@media (max-width: 380px) { .cat-band-list a { padding: 14px 8px 14px 10px; font-size: 13px; gap: 4px; } }

/* ===== カード・ウィジェットの角丸 ===== */
.main, .sidebar .widget { border-radius: 8px; }
```

本文の装飾は `.article` 配下に限定しているので、記事ページへの影響は見出しの装飾（h2・h3）だけです。
クラス名 `.article` `.main` `.sidebar` `.widget` `.card-thumb` `.card-title` `.card-snippet` は Cocoon の標準のものを想定しています。バージョンによって違う場合があるので、実装するときに開発者ツールで確認してください。

---

## 7. サイドバー（外観 > ウィジェット）

1. 検索
2. [C] プロフィール（「探偵実話 編集部」）
3. [C] 人気記事（見出し「よく読まれている事例」、ランキング表示・5件）
4. カテゴリー（見出し「調査の種類」、投稿数を表示。コラムのカテゴリーを出したくない場合はナビメニューで作る）
5. カスタムHTML または 画像：探偵の窓口バナー ← Cocoon設定 > サイドバーで「最後のウィジェットを追従」をオン

---

## 8. 用意する素材

- ロゴ画像（作成済み：`images/logo.png`、574×120 の透過PNG）
- アピールエリアの背景画像（1枚、横 1920px 程度）
- 「探偵の窓口」バナー画像（サイドバー用、幅 300px 程度）
