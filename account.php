<?php
require_once "include/session.php";
require_once "include/db.php";

$email = $_SESSION['email'];

$sqlCusAcc = "
	SELECT 
		* 
	FROM 
		`customer` T
	JOIN 
		`account` A ON A.customerID = T.customerID
	WHERE T.email='".$email."';
";

$resultCusAcc = $connection->query($sqlCusAcc);
$rowCusAcc = $resultCusAcc->fetch_array();
$resultCusAcc->free_result();

$customerID = $rowCusAcc['customerID'];

// $sqlAccType = "SELECT `accountType` FROM `account` WHERE `customerID`='$customerID'";
// $resultAccType = $connection->query($sqlAccType);
// $rowAccType = $resultAccType->fetch_array();
// $resultAccType->free_result();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>My Account | McBank</title>
	
	<link rel="apple-touch-icon" sizes="180x180" href="./public/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="./public/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="./public/favicon-16x16.png">
	<link rel="manifest" href="./public/site.webmanifest">

	<link href="./public/styles/bootstrap.min.css" rel="stylesheet">
	<link href="./public/styles/style.css" rel="stylesheet" />
</head>

<body>
	
	<?php include "templates/nav.php"; ?>

	<main>
		<div class="container">
			<div class="row mt-4 mb-5">
				<div class="col-8">
					<h4>Account</h4>
				</div>
			</div>
			<?php
				$sql = "SELECT accountNumber, accountName, accountType FROM `account` WHERE `customerID`='$customerID';";
				$result = $connection->query($sql);
				while ($row = $result->fetch_array()) { 
			?>
			<div class="row">
				<div class="col mb-3">
					<label for="formGroupExampleInput" class="form-label">Account Number</label>
					<input type="text" class="form-control" id="formGroupExampleInput" value="<?= $row['accountNumber'] ?>" disabled>
				</div>
				<div class="col mb-3">
					<label for="formGroupExampleInput" class="form-label">Account Type</label>
					<input type="text" class="form-control" id="formGroupExampleInput" value="<?= $row['accountType'] ?>" disabled>
				</div>
				<div class="col mb-3">
					<label for="formGroupExampleInput" class="form-label">Account Name</label>
					<input type="text" class="form-control" id="formGroupExampleInput" value="<?= $row['accountName'] ?>" disabled>
				</div>
			</div>
			<?php 
				}
				$result->free_result();
			?>

			<div class="row mt-4 mb-2">
				<div class="col">
					<h4>Customer Info</h4>
				</div>
			</div>
			<div class="row">
				<div class="col mb-3">
					<label for="formGroupExampleInput2" class="form-label">First Name</label>
					<input type="text" class="form-control" id="formGroupExampleInput2" value="<?= $rowCusAcc['firstName'] ?>" disabled>
				</div>
				<div class="col mb-3">
					<label for="formGroupExampleInput2" class="form-label">Last Name</label>
					<input type="text" class="form-control" id="formGroupExampleInput2" value="<?= $rowCusAcc['lastName'] ?>" disabled>
				</div>
			</div>
			<div class="row">
				<div class="col mb-3">
					<label for="formGroupExampleInput2" class="form-label">Email</label>
					<input type="text" class="form-control" id="formGroupExampleInput2" value="<?= $rowCusAcc['email'] ?>" disabled>
				</div>
				<div class="col mb-3">
					<label for="formGroupExampleInput2" class="form-label">Phone</label>
					<input type="text" class="form-control" id="formGroupExampleInput2" value="<?= $rowCusAcc['phone'] ?>" disabled>
				</div>
			</div>
			<div class="row">
				<div class="col mb-3">
					<label for="formGroupExampleInput2" class="form-label">Address</label>
					<input type="text" class="form-control" id="formGroupExampleInput2" value="<?= $rowCusAcc['address']; ?>" disabled>
				</div>
			</div>
			<!-- <div class="row">
				<div class="col mb-3">
					<a href="./editAccount.php" class="btn btn-primary">Edit Account</a>
				</div>
			</div> -->
		</div>
	</main>
	
	<?php include "templates/footer.php"; ?>

	<script src="./public/scripts/bootstrap.bundle.min.js"></script>
	<script src="./public/scripts/jquery.min.js"></script>
	<script src="./public/scripts/script.js"></script>
</body>
</html>
<?php
$connection->close();
?>