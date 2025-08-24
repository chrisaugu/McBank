<?php
//start the session
session_start();

//when the user logs out, remove all session variables
session_unset();

$_SESSION['email'] = '';
unset($_SESSION['email']);

// destroy the session
session_destroy();

$logged_in = false;

//redirect the user to login.php
header("location: login.php");

?>