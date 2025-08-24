<?php
require "../include/db.php";
session_start();

$email = $_SESSION['email'];
$transactionID = $_GET['id'];

$sql = "SELECT * FROM `transaction` WHERE transactionID = '".$transactionID."';";
$result = $connection->query($sql);
$row = $result->fetch_array(MYSQLI_ASSOC);
$result->free_result();

echo json_encode($row);

?>