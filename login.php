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
	<style>
		body{
			margin: 0;
			height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			background-color: black;
			overflow: hidden
		}
		.loder, .loder span {
			width: 10em;
			height: 10em;
			border: 0.25em solid white;
			font-size: 10px;
			border-radius: 1em;
			position: absolute;
			mix-blend-mode:  screen;
		}
		.loder {
			background-color: white;
			animation: rotating 2s linear infinite;
		}
		@keyframes rotating {
			to {
				transform: rotate(1turn);
			}
		}
	   .loder span {
		animation: de-rotating 4s linear infinite;
	   }
        @keyframes de-rotating {
			from,to {
				transform: rotate(0deg)scale(0.5);
			}
			50% {
				transform: rotate(-180deg)scale(1.2);
			}
		}
		.loder span:nth-child(1) {
			top: 5em;
			left: 5em;
			background-color: dodgerblue;
		}
		.loder span:nth-child(2) {
			top: -5em;
			left: 5em;
			background-color: hotpink;
		}
		.loder span:nth-child(3) {
			top: 5em;
			left: -5em;
			background-color: limegreen;
		}
		.loder span:nth-child(4) {
			top: -5em;
			left: -5em;
			background-color: yellow;
		}
		
	</style>
	<meta charset="UTF-8">
	<title>Simple Login</title>
</head>
<body>
	<h1>ログインシステムの練習</h1>
	<p><font color='blue'>Username: <b>面接のご担当様</b> /
		 Password:<b>1234</b>を入れてください </font>
	</p>

	<div class="loder">
		<span></span>
		<span></span>
		<span></span>
		<span></span>
	</div>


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
