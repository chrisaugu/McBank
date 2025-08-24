<?php 
session_start();
include_once '../include/db.php';

// retrieve the values from the login form and store them in variables
$email = $password = "";
$is_admin = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	global $email;
	global $password;
	$email = test_input($_POST['email']);
	$password = test_input($_POST['password']);
}

function test_input($data) {
	$data = trim($data);
	$data = stripslashes($data);
	$data = htmlspecialchars($data);
	return $data;
}

$usersSQL = "SELECT `adminID`, `email` FROM `admin` WHERE `email` = '" . $email . "' AND `password` = '" . $password . "'";

$userDetails = $connection->query($usersSQL);
$row = $userDetails->fetch_array();

if ($row <> null) {
	$_SESSION["email"] = $row['email'];
	$is_admin = true;
	header("Location: index.php");
}

$connection->close();

?>
<!doctype html>
<html lan="en">
<head>
	<meta charset ="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE-edge">
	<meta name="viewpoint" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="../public/styles/login.css">
	
	<title>Login | McBank</title>
</head>
<body>
	<div class="login-box">
		<div class="login-header">
			<header>McBank Admin login</header>
		</div>
		<form method="POST" action="">
		
			<div class="input-box">
				<input name="email" type="text" class="input-field" placeholder="Email" autocomplete="off" required>
			</div>
			<div class="input-box">
				<input name="password" type="password" class="input-field" placeholder="password" autocomplete="off" required>
			</div>
			<div class="forgot">
				<section>
					<input type="checkbox" id="check">
					<label for="check">Remember me</label>
				</section>
				<section>
					<a href="#">forget password?</a>
				</section>
			</div>
			<div class="input-submit">
				<button class="submit-btn" id="submit"></button>
				<label for="submit">Sign In</label>
			</div>
			<div class="sign-up-link">
				<p> 
					<a href="/mcbank">Go home</a>
				</p>
			</div>

		</form>
		<br>
		<br>
		<br>
		<br>

		<footer class="footer">
			<span>&copy; McBank</span>
			<br/> 
			<span>A production by Joddy & Christian.</span>
		</footer>

	</div>
</body>
</html>