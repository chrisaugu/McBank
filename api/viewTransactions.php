<?php
include_once "include/db.php";

$sql = "SELECT * FROM Transaction;";
$result = $connection->query($sql);

// Fetch all
$transactions = $result->fetch_all(MYSQLI_ASSOC);
// $row = $result->fetch_array();

// Free result set
$result->free_result();

$connection->close();

echo json_encode($transactions);