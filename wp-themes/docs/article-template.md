# 事例の記事のひな形（探偵実話）

事例の記事を WordPress に登録するときの、入力のしかたと本文の HTML。テーマ tantei-jitsuwa 用。

## 入力する項目

| 項目 | 入れる内容 |
|---|---|
| タイトル | 「依頼のきっかけ」――調査でわかったこと |
| カテゴリー | 調査の種類を1つだけ付ける（浮気・不倫調査、素行調査、結婚前調査、人探し）。「事例」は付けない |
| タグ | 付けない |
| カードの表示 > 結末 | `慰謝料120万円・再構築` の形。「結末：」は自動で付くので書かない |
| カードの表示 > 依頼者・期間・費用 | `30代後半・女性／調査3日間・297,000円` の形 |
| カードの表示 > 副題 | コラム用。事例では空欄にする |
| 抜粋 | 記事の要約を80〜120字くらいの文章で書く。検索結果の説明文や、SNS でシェアされたときの説明文に使われる。例：`半年前から残業と休日出勤が増えた夫。30代女性の依頼で行った3日間の浮気調査の記録です。職場の同僚女性との関係が判明するまでの経緯と費用の内訳、慰謝料請求と再構築を選ぶまでを紹介します。` |
| アイキャッチ画像 | 1枚。横長（16:9）がよい。「※画像はイメージです」は自動で付く |
| 本文 | 下の HTML を貼り付けて書き換える |

「カードの表示」は、タイトルのすぐ下にある。「抜粋」の欄が見当たらないときは、画面右上の「表示オプション」で「抜粋」にチェックを入れる。

## 本文の入れ方

1. 本文の入力欄の右上のタブを **「コード」** に切り替える
2. 下の HTML を貼り付け、【 】の部分と、空の項目を書き換える
3. 使わない部品は、開始タグから終了タグまでまとめて消す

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

<div class="speech-wrap sbp-l">
<div class="speech-person">
<div class="speech-icon client"><i class="fa-solid fa-user"></i></div>
<div class="speech-name">ご依頼者<br>Aさん</div>
</div>
<div class="speech-balloon">
<p>【話した内容】</p>
</div>
</div>

<div class="blank-box bb-tab bb-point" data-label="探偵の見立て">
<p></p>
</div>

<h2>ご提案した調査プランと費用</h2>
<p>【提案したプランと、そのプランを選んだ理由】</p>

<h3>お見積もりの内訳</h3>
<div class="scrollable-table">
<table class="std">
<thead><tr><th>項目</th><th>内容</th><th>金額（税込）</th></tr></thead>
<tbody>
<tr><td>調査員費用</td><td></td><td class="num"></td></tr>
<tr class="total"><td colspan="2">合計</td><td class="num"></td></tr>
</tbody>
</table>
</div>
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
<div class="speech-wrap sbp-r">
<div class="speech-person">
<div class="speech-icon detective"><i class="fa-solid fa-user-tie"></i></div>
<div class="speech-name">提携探偵社A<br>担当調査員</div>
</div>
<div class="speech-balloon">
<p>【話した内容】</p>
</div>
</div>
<p class="note">【調査歴○年／担当件数○件以上】</p>

<div class="sister-cta">
<p class="head">「もしかして」と感じたら、探偵の窓口へ</p>
<p>探偵紹介サービス「探偵の窓口」では、ご相談内容をうかがい、状況に合った探偵社をご紹介します。</p>
<p class="disclose">※「探偵の窓口」は、探偵実話の運営会社が運営する探偵紹介サービスです。本記事を寄稿した提携探偵社も、探偵の窓口の提携先です。</p>
<p class="micro-copy">＼ 相談無料・匿名OK ／</p>
<p><a class="btn-cta" href="https://tantei-mado.jp/" target="_blank" rel="noopener">探偵の窓口で相談する</a></p>
</div>
```

## 書くときの注意

- 目次は、`<h2>` の見出しから自動で作られる。本文には書かない
- 青いボックスの見出しは、`data-label="…"` の中に書く
- 見積もりの表は、`<div class="scrollable-table">` で囲んだままにする。外すと、スマホで表の右側が切れる
- 文章の一部に赤いマーカーを引くときは、`<span class="marker-under-red">` と `</span>` で囲む
- 重要な時刻や場面は、`<strong>21時50分</strong>` のように太字にする
- 調査員の吹き出しのすぐ後に置いた `<p class="note">` は、右寄せになる
- `style="…"` は書かない
