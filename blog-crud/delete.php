<?php
// delete.php - 投稿削除 (Delete)
include "db.php";

$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM posts WHERE id=$id");

header("Location: index.php");
exit;
?>
