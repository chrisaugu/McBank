<?php
	$dbhost = 'localhost:3036';
	$dbuser = 'root';
	$dbpass = '';
	
	$conn = mysqli_connect($dbhost, $dbuser, $dbpass);
	
	if (!$conn) {
		die('Could not connect: ' . mysqli_error());
	}
	
	$table_name = "employee";
	$backup_file = "/employee.sql";
	$sql = "LOAD DATA INFILE '$backup_file' INTO TABLE $table_name";
	
	mysqli_select_db('test');
	
	$retval = mysqli_query( $conn, $sql );
	
	if (!$retval) {
		die('Could not load data : ' . mysqli_error());
	}

	echo "Loaded data successfully\n";
	mysqli_close($conn);
?>