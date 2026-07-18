<?php
// edit.php - 投稿編集 (Update)
include "db.php";

$id = (int)$_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    $sql = "UPDATE posts SET title='$title', content='$content' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "エラー: " . mysqli_error($conn);
    }
}

$result = mysqli_query($conn, "SELECT * FROM posts WHERE id=$id");
$post = mysqli_fetch_assoc($result);

if (!$post) {
    die("投稿が見つかりません。");
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>投稿編集</title>
<style>
    body { font-family: sans-serif; background:#0f172a; color:#e2e8f0; max-width:600px; margin:40px auto; padding:0 20px; }
    h1 { color:#3b82f6; }
    input, textarea { width:100%; padding:10px; margin-bottom:12px; border-radius:6px; border:1px solid #334155; background:#1e293b; color:white; box-sizing:border-box; }
    textarea { height:150px; }
    button { background:#3b82f6; color:white; border:none; padding:10px 18px; border-radius:8px; cursor:pointer; }
    a { color:#94a3b8; }
    .error { color:#ef4444; }
</style>
</head>
<body>

<h1>投稿編集</h1>
<?php if (isset($error)): ?><p class="error"><?= $error ?></p><?php endif; ?>

<form method="POST">
    <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>
    <textarea name="content" required><?= htmlspecialchars($post['content']) ?></textarea>
    <button type="submit">更新する</button>
</form>
<br>
<a href="index.php">← 一覧に戻る</a>

</body>
</html>
