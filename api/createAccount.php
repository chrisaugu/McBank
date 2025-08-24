<?php

include_once "include/db.php";

$custFirstName = $_POST['firstName'];
$custLastName = $_POST['lastName'];
$custUsername = $_POST['username'];
$custPassword = $_POST['password'];
$custEmail = $_POST['email'];
$custPhone = $_POST['phone'];
$custAddress = $_POST['address'];
$custAccountType = $_POST['accountType'];
$custDob = $_POST['dob'];

//set up the insert statement 
// $addNewCustomerSQL = "INSERT INTO AUTHOR VALUES (null, '$custFirstName', '$custLastName', '$custAddress')";

// // Perform a query, check for error
// if (!$connection->query("INSERT INTO Persons (FirstName) VALUES ('Glenn')")) {
//   echo("Errorcode: " . $connection->errno);
// }
// $connection->close();

// $sql = "SELECT Lastname, Age FROM Account ORDER BY Lastname";
// $result = $connection->query($sql);

// // Fetch all
// $result->fetch_all(MYSQLI_ASSOC);

// // Free result set
// $result->free_result();

// $connection->close();

// print($custLastName);

$sql = "INSERT INTO MyGuests (firstname, lastname, email)
VALUES ('John', 'Doe', 'john@example.com')";

if ($connection->query($sql) === TRUE) {
  $last_id = $connection->insert_id;
  echo "New record created successfully. Last inserted ID is: " . $last_id;
} else {
  echo "Error: " . $sql . "<br>" . $connection->error;
}

$connection->close();
?>