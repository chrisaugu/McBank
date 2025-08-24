<?php
session_start();

$logged_in = true;
	
// if (isset($_SESSION['email']) && !empty($_SESSION['email'])) {
// 	$logged_in = true;
// }
// // if the session is not set, direct the user to login.php.
// if(isset($_SESSION['email']) && !empty($_SESSION['email'])) {
// 	header("Location:login.php");
// }
// else {
// 	header('Location:home.php');
// }

// setcookie("name", "John Watkin", time()+3600, "/","", 0);
// setcookie("age", "36", time()+3600, "/", "", 0);

// echo $_COOKIE["name"]. "<br />";
// /* is equivalent to */
// echo $HTTP_COOKIE_VARS["name"]. "<br />";
// echo $_COOKIE["age"] . "<br />";
// /* is equivalent to */
// echo $HTTP_COOKIE_VARS["name"] . "<br />";

// setcookie( "name", "", time()- 60, "/","", 0);
// setcookie( "age", "", time()- 60, "/","", 0);

// if the session is not set, direct the user to index.html.
if (!isset($_SESSION["email"])){
	global $logged_in;
	$logged_in = false;
	header("Location: login.php");
}