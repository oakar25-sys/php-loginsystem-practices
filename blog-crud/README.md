# CRUD Blog Project

シンプルなブログ投稿システム(Create / Read / Update / Delete)

## セットアップ手順

1. このフォルダを `htdocs` の中にコピーする(例: `htdocs/blog-crud`)
2. XAMPPで Apache と MySQL を起動
3. phpMyAdmin を開き、「SQL」タブに `setup.sql` の内容を貼り付けて実行
   → `blog_db` データベースと `posts` テーブルが作成されます
4. ブラウザで `http://localhost/blog-crud/index.php` を開く

## ファイル構成

- `db.php` — データベース接続
- `index.php` — 投稿一覧表示(Read)
- `create.php` — 新規投稿(Create)
- `edit.php` — 投稿編集(Update)
- `delete.php` — 投稿削除(Delete)
- `setup.sql` — データベース作成用SQL

## 学んだこと

- mysqli を使った基本的なCRUD操作
- `mysqli_real_escape_string` によるSQLインジェクション対策の基礎
- `htmlspecialchars` によるXSS対策の基礎
