# サードアイズ公式サイト — WordPress 構築 技術的紹介

## 概要

監視カメラ販売・レンタル会社「株式会社サードアイズ」のコーポレートサイトのリニューアルコーディング。フルスクラッチのカスタムテーマ **`3rd-eyes`** を WordPress 上に構築。受発注フローを含む複数サービスを 1 つのテーマで管理している。

---

## テーマ構成

**ベース**: WordPress 標準テーマ `Twenty Sixteen` を起点に全面カスタム  
**テーマ名**: `3rd-eyes`

```
themes/3rd-eyes/
├── functions.php          # コア設定・CPT登録・フィルター
├── inc/
│   ├── enqueue.php        # スタイル/スクリプト条件分岐ロード
│   ├── cart.php           # カート AJAX ハンドラ・MW WP Form フィルター
│   ├── csv-importer.php   # 製品CSVインポーター（管理画面）
│   └── admin-productlist.php  # 製品管理画面カスタマイズ
├── page-templates/        # 目的別ページテンプレート
├── template-parts/        # セクション単位のパーツ
├── common/
│   ├── css/scss/          # SCSS構成（ページ・コンポーネント別分割）
│   └── js/                # カスタムJS・jQuery プラグイン群
```

---

## カスタム投稿タイプ（CPT）

| CPT スラッグ | 用途 |
|---|---|
| `topics` | お知らせ（`functions.php` 直接登録） |
| `productlist` | 製品情報（Custom Post Type UI プラグイン） |

### `productlist` の ACF フィールド構成

`pl_maker`・`pl_category`・`pl_model`・`pl_pdf_url`・`pl_main_image`・`pl_description`・`pl_appearance_images`・`pl_spec_headers`・`pl_spec_table`・`pl_price`・`pl_cart_id`

スラッグをそのままカートIDとして自動設定することで、URL・製品ID・カートIDを一元管理している。

---

## 製品情報パーサー（独自マークアップ）

`pl_description` フィールドに独自の軽量マークアップを定義し、PHP でリアルタイムに HTML へ変換。

| 記法 | 変換後 |
|---|---|
| `## 見出し` | `<div class="headbar"><h3>…</h3></div>` |
| `[TABLE]…[/TABLE]` | 2列の `<table class="spec_table">` |
| `[GRID]…[/GRID]` | `<div class="grid grid_2">` 画像グリッド |

仕様表は `||` 行区切り・`=` で colspan 結合に対応した専用レンダラー `render_spec_table()` で処理。

---

## CSVインポーター

管理画面 > 製品情報 > **CSVインポート** から製品データを一括登録・更新できる独自機能。

- **UTF-8 BOM 自動除去**（Excel 出力対応）
- スラッグ重複時は **自動更新**、新規スラッグは新規作成
- nonce による CSRF 対策
- サンプル CSV ダウンロード機能付き
- 12列のカラム定義（製品名・メーカー・カテゴリー・型番・PDF URL・画像 URL・説明・外観画像・仕様表・価格）

---

## カート機能（プラグインレス実装）

WooCommerce を使わず、**localStorage + AJAX** による独自カートを実装。

**フロント（JavaScript）**
- `localStorage` でカートデータを永続化
- `sessionStorage` でフォーム入力値を一時保持
- 4ステップフロー：商品選択 → 顧客情報入力 → 支払い・配送選択 → 確認 → 完了
- ヘッダーのカートバッジをリアルタイム更新

**バックエンド（PHP / AJAX）**
- `wp_ajax` / `wp_ajax_nopriv` フックで両対応
- nonce 検証で CSRF 対策
- `wp_mail()` で管理者宛 + 顧客 CC 自動送信

---

## 管理画面カスタマイズ

製品一覧の管理を効率化するための 5 つのカスタマイズ：

1. 組み込みカテゴリ・タグを productlist から除外
2. 一覧画面にメーカー・カテゴリー列を追加
3. 上部にメーカー／カテゴリーの絞り込みドロップダウン（DBから動的取得）
4. 一括編集でメーカー・カテゴリーを変更可能
5. `pre_get_posts` フックで絞り込みクエリを動的生成

---

## アセット管理（条件分岐ロード）

ページテンプレートに応じて読み込むアセットを切り替え：

| テンプレート | 読み込むアセット |
|---|---|
| 通常ページ | Bootstrap・bxSlider・Velocity.js・カスタムCSS/JS |
| `page-rental-*.php` | 共通CSSを全て dequeue し、レンタル専用 CSS（SCSS コンパイル済み）+ タブ・申し込みJS |
| `page-salesporta.php` | 共通CSS を読み込まず、営業ポータル専用 CSS のみ |

ファイルの `filemtime()` をバージョン番号として使用し、キャッシュバスティングを自動化。

---

## CSS 構成（SCSS）

`common/css/scss/` 配下をページ・コンポーネント・ユーティリティで分割管理し、ブレークポイントは `_breakpoints.scss` に集約。レンタルサービスは完全独立した `rental.css` として分離。

---

## 使用プラグイン（最小構成）

| プラグイン | 用途 |
|---|---|
| Advanced Custom Fields | 製品フィールド管理 |
| Custom Post Type UI | `productlist` CPT 登録補助 |
| Classic Editor | エディター制御 |
| All-in-One WP Migration | バックアップ・移行 |

WooCommerce・ページビルダーは不使用。カート・フィルター・インポーターはすべてテーマ内カスタムコードで実装。
