# 単語帳アプリ（Laravel学習用）

Laravelの基本的なCRUD操作を学ぶために作成したアプリです。
コードを1行ずつ意味を確認しながら書くことで、仕組みの理解を深めることを目的としています。

---

## 機能

- 単語の一覧表示
- 単語の新規登録
- 単語の詳細表示
- 単語の編集
- 単語の削除

---

## 技術スタック

| 項目 | 技術 |
|---|---|
| フレームワーク | Laravel 13 |
| 言語 | PHP 8.5 |
| データベース | MySQL 8 |
| 実行環境 | Laravel Sail（Docker） |
| UI | Bootstrap 5 |
| テンプレート | Blade |

---

## データ構造

`words` テーブル1本のみ使用しています。

| カラム名 | 型 | 説明 |
|---|---|---|
| id | 自動連番 | 主キー |
| english | string | 英単語 |
| japanese | string | 日本語訳 |
| example_sentence | text | 例文（任意） |
| difficulty | enum | 難易度（easy / medium / hard） |
| created_at | timestamp | 作成日時 |
| updated_at | timestamp | 更新日時 |

---

## 環境構築手順

```bash
# リポジトリをクローン
git clone https://github.com/mamimitome/tango-app.git
cd tango-app

# .envファイルを作成
cp .env.example .env

# .envのポートを変更（80番が使用中の場合）
# APP_PORT=8080

# Sailで起動
./vendor/bin/sail up

# テーブルを作成
./vendor/bin/sail artisan migrate
```

ブラウザで `http://localhost:8080/words` を開くと一覧画面が表示されます。


