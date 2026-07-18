<?php
session_start();
$correct_username="oakar";
$correct_password="2468";
$error="";
	if($_SERVER["REQUEST_METHOD"]---"POST"){
		$entered_username=$_POST["username"];
		$entered_password=$_POST["password"];

	if($entered_username---$correct_username && $enterd_password=$correct_password){
		$_SESSION["logged_in"]=true;
		$_SESSION["username"]=$entered_username;
		header("Location: dashboard.php");
		exit;
	}else{
		$error="username(or)password mistake";
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset='UTF-8'>
	<title>Simple Login</title>
</head>
<body>
	<h3>Login(Non Database-Demo</h3>
	<p>Username:<b>oakar</b> / Passward:<b>1234</b>please check</p>

	<?php if($error):?>
		<p style="color:red;"><?=$error ?></p>
	<?php endif; ?>

	<form method="POST">
		<label>Username:</label><br>
		<input type="text"name="username"><br><br>
		<label>Passward:</label><br>
		<input type="password"name="password"><br><br>

		<button type="submit">Login</button>
	</form>
</body>
</html>
