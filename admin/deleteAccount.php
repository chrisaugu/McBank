<?php
require_once "../include/db.php";
require_once "./session.php";

if ($_SERVER["REQUEST_METHOD"] == "GET") {
	$accountNumber = $_GET['accountNumber'];
	// $accountNumber = mysqli_real_escape_string($connection, $accountNumber);
	$accountNumber = $connection->real_escape_string($accountNumber);

	$sqlAcc = "DELETE FROM `account` WHERE accountNumber = '$accountNumber';";
	print($sqlAcc);
	$resultAcc = $connection->query($sqlAcc);

	header("Location: findAccount.php");

	$connection->close();
}
?>