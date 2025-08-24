<?php
session_start();
$logged_in = true;
$is_admin = true;

// if the session is not set, direct the user to index.html.
if (!isset($_SESSION["email"]) && !isset($_SESSION["is_admin"])) {
	global $logged_in;
	$logged_in = false;

	global $is_admin;
	$is_admin = false;
	header("Location: login.php");
}
?>