<?php
// start the session
session_start();

// when the user logs out, remove all session variables
session_unset();

$_SESSION['email'] = '';
unset($_SESSION['email']);
$_SESSION['is_admin'] = '';
unset($_SESSION['is_admin']);

// destroy the session
session_destroy();

$logged_in = false;
$is_admin = false;

//redirect the user to login.php
header("location: login.php");

?>