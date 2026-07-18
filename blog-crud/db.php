<?php
// db.php - データベース接続
$host = "localhost";
$user = "root";
$pass = "";       // XAMPPのデフォルトは空パスワード
$dbname = "blog_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("接続失敗しました: " . mysqli_connect_error());
}
?>
