<?php

// connection string
$db_hostname = 'localhost:3306';         // Database hostname
$db_username = 'root';              // Database username
$db_password = '';                  // Database password
$db_name = 'mcbank_db';                  // Database name

$connection = new mysqli($db_hostname, $db_username, $db_password, $db_name);

// Check connection
if ($connection->connect_errno) {
	echo "Failed to connect to MySQL: " . $connection->connect_error;
	exit();
	// die;
}

// $sql = "SELECT Lastname, Age FROM Persons ORDER BY Lastname";
// $result = $mysqli->query($sql);

// // Fetch all
// $result->fetch_all(MYSQLI_ASSOC);


// // Numeric array
// $row = $result->fetch_array(MYSQLI_NUM);
// printf ("%s (%s)\n", $row[0], $row[1]);

// // Associative array
// $row = $result->fetch_array(MYSQLI_ASSOC);
// printf ("%s (%s)\n", $row["Lastname"], $row["Age"]);


// // Associative array
// $row = $result->fetch_assoc();
// printf ("%s (%s)\n", $row["Lastname"], $row["Age"]);


// if ($result = $mysqli->query($sql)) {
//   // Get field information for all fields
//   while ($fieldinfo = $result->fetch_field()) {
//     printf("Name: %s\n", $fieldinfo->name);
//     printf("Table: %s\n", $fieldinfo->table);
//     printf("Max. Len: %d\n", $fieldinfo->max_length);
//   }
//   $result->free_result();
// }

// // Free result set
// $result->free_result();

// $mysqli->close();
?>