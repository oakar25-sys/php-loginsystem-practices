<?php
session_start();
$correct_username = "面接のご担当様";
$correct_password = "oakar";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$entered_username = $_POST["username"];
	$entered_password = $_POST["password"];

	if ($entered_username === $correct_username && $entered_password === $correct_password) {

		$_SESSION["logged_in"] = true;
		$_SESSION["username"] = $entered_username;

		header("Location: mywebsite.php");
		exit;
	} else {
		$error = "Username (または) Password パスワードが間違っています";
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Simple Login</title>
</head>
<body>
	<h1>ログインシステムの練習</h1>
	<p><font color='blue'>Username: <b>面接のご担当様</b> /
		 Password:<b>1234</b>を入れてください </font>
	</p>
	<?php if ($error): ?>
		<p style="color:red;"><?= $error ?></p>
	<?php endif; ?>

	<form method="POST">
		<label>Username:</label><br>
		<input type="text" name="username"><br><br>

		<label>Password:</label><br>
		<input type="password" name="password"><br><br>

		<button type="submit">Login</button>
	</form>
</body>
</html>
