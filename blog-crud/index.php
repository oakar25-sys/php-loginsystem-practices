<?php
// index.php - 投稿一覧を表示 (Read)
include "db.php";

$sql = "SELECT * FROM posts ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>ブログ - 投稿一覧</title>
<style>
    body { font-family: sans-serif; background:#0f172a; color:#e2e8f0; max-width:700px; margin:40px auto; padding:0 20px; }
    h1 { color:#3b82f6; }
    .post { background:#1e293b; padding:20px; border-radius:10px; margin-bottom:15px; }
    .post h3 { margin-top:0; color:#3b82f6; }
    .meta { font-size:12px; color:#94a3b8; }
    a.btn { display:inline-block; margin-top:8px; margin-right:8px; padding:6px 12px; border-radius:6px; text-decoration:none; font-size:14px; }
    .edit { background:#3b82f6; color:white; }
    .delete { background:#ef4444; color:white; }
    .new { background:#22c55e; color:white; padding:10px 16px; border-radius:8px; text-decoration:none; }
</style>
</head>
<body>

<h1>ブログ投稿一覧</h1>
<a class="new" href="create.php">+ 新規投稿</a>
<br><br>

<?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div class="post">
        <h3><?= htmlspecialchars($row['title']) ?></h3>
        <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
        <div class="meta">投稿日時: <?= $row['created_at'] ?></div>
        <a class="btn edit" href="edit.php?id=<?= $row['id'] ?>">編集</a>
        <a class="btn delete" href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('本当に削除しますか?');">削除</a>
    </div>
<?php endwhile; ?>

</body>
</html>
