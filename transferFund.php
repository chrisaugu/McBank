<?php
require_once "include/session.php";
require_once "include/db.php";

$alert = $message = null;
	
// if the session is not set, direct the user to index.html.
// if (!isset($_SESSION["cuser"])){
// 	$logged_in = true;
// 	header("Location: login.php");
// }
// $result->close();

$resultAcc = $connection->query("SELECT accountNumber, accountName FROM `account` ORDER BY dateCreated;");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$email = $_SESSION['email'];

	$sql = "SELECT 
		* 
	FROM
		`customer` C
	JOIN 
		`account` A ON A.customerID = C.customerID
	WHERE C.email = '".$email."';";
	$resultCusAcc = $connection->query($sql);
	$rowCusAcc = $resultCusAcc->fetch_array();
	$resultCusAcc->free_result();

	$senderAccountNumber = $rowCusAcc['accountNumber'];
	$receiverAccountNumber = $_POST['account_number'];
	$transferAmount = $_POST['amount'];
	$description = $_POST['description'];

	// prepare and bind
	// $stmt = $connection->prepare("INSERT INTO `transaction`(`receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) VALUES (?, ?, ?, ?, ?, ?)");
	
	// $stmt->bind_param("ssssss", $receiverAccountNumber, $senderAccountNumber, $transferAmount, "a", $description, 'NOW()');
	// $stmt->execute();
	
	// echo "New records created successfully";

	// first get current customers balance
	// then do calculations
	// check if the result is negative throw an error
	// otherwise carry on to make the transactions and record the transactions

	// $cu = Customer->getCustomerID();
	// $an = Account->getAccountByCustomerID();
	// $a = $an->transfer();

	// $stmt->close();

	// sender account balance
	$updatedBalance = $rowCusAcc['accountBalance'] - $transferAmount;

	// if sender's balance after deducting the amount is still positive number then carry on the transaction
	if ($updatedBalance > 0) {
		$result1 = $connection->query("UPDATE `account` SET `accountBalance`=".$updatedBalance." WHERE `accountNumber`=".$senderAccountNumber);
		
		// receiver account balance
		$resultRecAcc = $connection->query("SELECT * FROM `account` WHERE accountNumber=".$receiverAccountNumber.";");
		$rowRecAcc = $resultRecAcc->fetch_array();
		$resultRecAcc->free_result();

		$updatedBalance = $rowRecAcc['accountBalance'] + $transferAmount;
		$result2 = $connection->query("UPDATE `account` SET `accountBalance`=".$updatedBalance." WHERE `accountNumber`=".$receiverAccountNumber);

		$sql = "INSERT INTO 
			`transaction`(`receiverAccountNumber`, `senderAccountNumber`, `transferAmount`, `transferType`, `description`, `dateCreated`) 
			VALUES 
				('".$receiverAccountNumber."','".$senderAccountNumber."','".$transferAmount."','transfer','".$description."', NOW())";
		$resultTran = $connection->query($sql);


		if ($resultTran && $result1 && $result2) {
			global $alert;
			$alert = "successful";
		}
		else {
			global $alert;
			$alert = "error";
		}
	}
	else {
		global $message;
		$message = "Transfer cannot be done because you have an insufficient account balance. Plese make deposit and try again.";		
	}
}

$connection->close();
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Transfer Fund | McBank</title>
	
	<link rel="apple-touch-icon" sizes="180x180" href="./public/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="./public/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="./public/favicon-16x16.png">
	<link rel="manifest" href="./public/site.webmanifest">

	<link href="./public/styles/bootstrap.min.css" rel="stylesheet">
	<link href="./public/styles/style.css" rel="stylesheet" />
</head>

<body>
	
	<?php include "templates/nav.php"; ?>

	<main class="container">
		<?php if ($alert != null && $alert == "successful") { ?>
		<div class="alert alert-success alert-dismissible fade show" role="alert">
			Your transfer is successful.
			<a href="#">See receipt</a>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
		<?php } 
		if ($alert != null && $alert == "error") { ?>
		<div class="alert alert-danger alert-dismissible fade show" role="alert" role="alert">
			Your transfer is unsuccessful.
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
		<?php }
		if ($message) { ?>
		<div class="alert alert-warning alert-dismissible fade show" role="alert" role="alert">
			<?= $message ?>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
		<?php } ?>

		<div class="row">
			<div class="col-12 col-md-8 my-3 p-3 bg-body rounded shadow-sm m-auto">
				<h2>Transfer Money</h2>
				<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" class="form">

					<div class="mb-3">
						<label for="receiverAccountNumber" class="form-label">Account Number</label>
						<input class="form-control" list="datalistOptions" id="receiverAccountNumber" placeholder="Type to search..." name="account_number">
						<datalist id="datalistOptions">
						<?php while ($fieldinfo = $resultAcc->fetch_array()) { ?>
							<option value="<?= $fieldinfo['accountNumber']; ?>"><?= $fieldinfo['accountName']; ?></option>
						<?php } ?>
						</datalist>
					</div>
					<div class="mb-3">
						<label for="amount" class="form-label">Amount</label>
						<input type="number" class="form-control" id="amount" name="amount" placeholder="Amount">
					</div>
					<div class="mb-3">
						<label for="description" class="form-label">Description</label>
						<textarea class="form-control" id="description" name="description" rows="3"></textarea>
					</div>

					<div class="mb-3">
						<button type="submit" class="btn btn-primary">Transfer</button>
					</div>

				</form>
			</div>
		</div> 
	</main>
	
	<?php include "templates/footer.php"; ?>

	<script src="./public/scripts/bootstrap.bundle.min.js"></script>
	<script src="./public/scripts/jquery.min.js"></script>
	<script src="./public/scripts/script.js"></script>
</body>
</html>