<?php
include_once "../include/db.php";

if ($_GET['accountNumber'] != null) {

	$accNumber = $_GET['accountNumber'];
	// $accName = $_GET['accName'];

	//set up the insert statement 
	$accountDetails = "SELECT * FROM `account` WHERE accountNumber LIKE " . $accNumber;

	// $db = new db($dbhost, $dbuser, $dbpass, $dbname);
	// $account = $db->query('SELECT * FROM account WHERE username = ? AND password = ?', 'test', 'test')->fetchArray();
	// echo $account['name'];

	// $accounts = $db->query('SELECT * FROM account')->fetchAll();

	// foreach ($accounts as $account) {
	// 	echo $account['name'] . '<br>';
	// }

	// // Perform a query, check for error
	// if (!$connection->query($accountDetails)) {
	//   echo("Errorcode: " . $connection->errno);
	// }
	// $connection->close();

	$result = $connection->query($accountDetails);

	// Fetch all
	$row = $result->fetch_array(MYSQLI_ASSOC);

	// Free result set
	$result->free_result();

	$connection->close();

	echo json_encode($row);
}
else {
	echo "no value";
}