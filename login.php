<?php
session_start();

include_once 'include/db.php';

// retrieve the values from the login form and store them in variables
$email = $password = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$email = test_input($_POST['email']);
	$password = test_input($_POST['password']);
}

function test_input($data) {
	$data = trim($data);
	$data = stripslashes($data);
	$data = htmlspecialchars($data);
	return $data;
}

$usersSQL = "SELECT firstname, lastname, customerid, email FROM `customer` WHERE email = '" . $email . "' AND password = '" . $password . "'";

$userDetails = $connection->query($usersSQL);

$row = $userDetails->fetch_array();

if ($row <> null) {
	$_SESSION["email"] = $row['email'];
	header("Location: home.php");
}

$connection->close();

?>
<!doctype html>
<html lan="en">
<head>
	<meta charset ="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE-edge">
	<meta name="viewpoint" content="width=device-width, initial-scale=1.0">
	<title>Login | McBank</title>
	
	<link rel="apple-touch-icon" sizes="180x180" href="./public/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="./public/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="./public/favicon-16x16.png">
	<link rel="manifest" href="./public/site.webmanifest">

	<!-- <link href="./public/styles/bootstrap.min.css" rel="stylesheet" type="text/css"/> -->
	<!-- <link href="./public/styles/style.css" rel="stylesheet" type="text/css"/> -->
	<link href="./public/styles/login.css" rel="stylesheet" type="text/css"/>
	<link href="https://fonts.googleapis.com/css?family=Sofia" rel='stylesheet' />
	<style>
		h1 {
			font-family: Sofia;
			color: green;
		}
	</style>	
</head>
<body>
	<div class="login-box">
		<div class="login-header">
			<header>McBank login</header>
		</div>	
		<form method="POST" action="">
			<div class="input-box">
				<input type="text" class="input-field" placeholder="Email" name="email" autocomplete="off" required>
			</div>
			<div class="input-box">
				<input type="password" class="input-field" placeholder="password" name="password" autocomplete="off" required>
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
			<!-- <div class="sign-up-link">
				<p>Dont have account? 
					<a href="signup.php">Sign Up</a>
				</p>
			</div> -->
			<a href="/mcbank" class="btn-link" type="button">Go to Home</a>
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