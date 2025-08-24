<?php   
	//start a session
	session_start();

	// include_once 'include/db.php';
	
	// retrieve the values from the login form and store them in variables
	$username = $password = "";
	
	if ($_SERVER["REQUEST_METHOD"] == "POST") {
		$username = test_input($_POST['username']);
		$password = test_input($_POST['password']);
	}

	function test_input($data) {
		$data = trim($data);
		$data = stripslashes($data);
		$data = htmlspecialchars($data);
		return $data;
	}

	// print($username);

	// $_SESSION['cuser'] = "Christian";

	// redirect the user to login.php
	// header("location: home.php");

	// //setup the sql statement
	// $usersSQL = "SELECT firstname, lastname FROM LIBUSER WHERE username= '" . $username . "' AND Password = '" . $password . "'";
	
	// //execute sql statement and store results in a variable
	// $userDetails = $connection->query($usersSQL);
			
	// //check if first row is not null
	// $row = $userDetails->fetch_array();
	
	// $connection->close();
	
	// //if login is successful, store the user's fullname in a session
	// if ($row <> null) {
	//   $fullname = $row['firstname'] . " " . $row['lastname'];
	//   $_SESSION["fullname"] = $fullname;
	//   $_SESSION["customerid"] = 11;
	//   header("Location: index.php");
	// }
	
	// //if login not successful, redirect user to login.php
	// else {
	//   header("Location: login.php");
	// }
	
	// //close connection
	// $connection->close();

	$valid = true;
	$error = [];
	$form_data = [];

	if (!empty($_POST['email'])) { 
		$email = $_POST['email']; 
		$email_data = array("email" => $email);
		$form_data = array_merge($form_data, $email_data);
		$email_error = array("email_error" => "");
		$error = array_merge($error, $email_error);
		if (!filter_var($email, FILTER_VALIDATE_EMAIL))
		{
			$valid = false;
			$email_error = array("email_error" => "* Valid emial format is 'abc@xxxx.com'.");
			$error = array_merge($error, $email_error);
		}
	}
	else
	{
		$valid = false;
		$email = "";
		$email_data = array("email" => $email);
		$form_data = array_merge($form_data, $email_data);
		$email_error = array("email_error" => "* Email is required.");
		$error = array_merge($error, $email_error);
	}
	 
	if(!empty($_POST['password']))
	{
		$password = md5($_POST['password']);
		$password_data = array("password" => $password);
		$form_data = array_merge($form_data, $password_data);
		$password_error = array("password_error" => "");
		$error = array_merge($error, $password_error);
	}
	else
	{
		$valid = false;
		$password = "";
		$password_data = array("password" => $password);
		$form_data = array_merge($form_data, $password_data);
		$password_error = array("password_error" => "* Password is required.");
		$error = array_merge($error, $password_error);
	}
	 
	if($valid == true)
	{
		include 'config.php';
		
		mysqli_select_db($conn, $db_name);
		$sql = "SELECT * FROM test_user WHERE email ='$email' AND password='$password'";
		$query = mysqli_query($conn, $sql);
		
		if(!$query)
		{
			echo "Query does not exist.";
			die;
		}
		$row = mysqli_num_rows($query);
		
		if($row==1)
		{
			$_SESSION['email'] = $email;
			header('location:home.php');
		}
		else
		{
			$error_msg = array("error_msg" => "* Your email and password does not match.");
			$error = array_merge($error, $error_msg);
			$_SESSION['error'] = $error;
			$_SESSION['form_data'] = $form_data;
			// header('location:index.php');
		}
	}
	else
	{
		$error_msg = array("error_msg" => "* Please fill the information.");
		$error = array_merge($error, $error_msg);
		$_SESSION['error'] = $error;
		$_SESSION['form_data'] = $form_data;
		// header('Location:home.php');
	}
?>

<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	
	<title>Login | McBank</title>
	
	<link rel="manifest" href="./public/manifest.json" />
	<link href="./public/styles/style.css" rel="stylesheet" />
</head>
<body>
	<main>

		

		<center>
			<h1>Login</h1>
			<h1><center>Login form using php</center></h1>
			
			<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" class="loginform" onsubmit="return validate();" id="form_submission_ajax">
				<div class="form_row">
					<label for="username">Username</label>
					<input type="text" name="username" id="username" class="field" placeholder="johndoe">
				</div>
				<div class="form_row">
					<label for="password">Password</label>
					<input type="password" name="password" id="password" class="field" placeholder="jdoe">
				</div>
				<div class="form_row">
					<input type="submit" value="Login" class="button">
				</div>

				<table class="form-table">
					<tr>
						<td><label>Email:</label></td>
						<td><input type="email" name="email" id="email" value="<?php echo $form_data['email']; ?>"></td>
					</tr>
					<tr>
						<td></td>
						<td id="email_error" class="error"><?php echo $error['email_error']; ?></td>
					</tr>
					<tr>
						<td><label>Password:</label></td>
						<td><input type="password" name="password" id="password" value="<?php echo $form_data['email']; ?>"></td>
					</tr>
					<tr>
						<td></td>
						<td id="password_error" class="error"><?php echo $error['password_error']; ?></td>
					</tr>
					<tr>
						<td></td>
						<td><input type="submit" name="submit" value="Submit"></td>
					</tr>
					<tr>
						<td></td>
						<td class="error"><?php echo $error['error_msg']; ?></td>
					</tr>
					<tr>
						<td></td>
						<td>Test Email : test@test.com</td>
					</tr>
					<tr>
						<td></td>
						<td>Test Password : abcd</td>
					</tr>
				</table>
			</form>

		</center>

	</main>
	
	<footer class="footer">
		<span>&copy; McBank</span>
		<br/> 
		<span>A production by Joddy & Christian.</span>
	</footer>

	<script type="text/javascript" src="./public/scripts/jquery.min.js"></script>
	<script type="text/javascript" src="./public/scripts/bootstrap.bundle/min.js"></script>
	<script type="text/javascript" src="./public/scripts/script.js"></script>
</body>
</html>