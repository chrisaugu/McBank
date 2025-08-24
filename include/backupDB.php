<?php
	$dbhost = 'localhost:3036';
	$dbuser = 'root';
	$dbpass = '';
	
	$conn = mysqli_connect($dbhost, $dbuser, $dbpass);
	
    include '../include/db.php';
	
	if (!$conn) {
		die('Could not connect: ' . mysqli_error());
	}
	
	$table_name = "employee";
	$backup_file = "./employee.sql";
	$sql = "SELECT * INTO OUTFILE '$backup_file' FROM $table_name";
	
	mysqli_select_db('test');
	$retval = mysqli_query( $conn, $sql );
	
	if (!$retval) {
		die('Could not take data backup: ' . mysqli_error());
	}

	echo "Backedup data successfully\n";
	mysqli_close($conn);
?>