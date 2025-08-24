<?php
include_once "../include/db.php";

$accNumber = $_GET['accountNumber'];

$sql = "SELECT accountBalance FROM `account` WHERE accountNumber LIKE " . $accNumber;

$result = $connection->query($sql);

// Fetch all
$row = $result->fetch_array(MYSQLI_ASSOC);

// Free result set
$result->free_result();

$connection->close();

echo json_encode($row);