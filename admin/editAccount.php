<?php
require_once "../include/db.php";
require_once "./session.php";

$customerid = 1;

$sqlAcc = "SELECT * FROM `account` WHERE accountNumber = ".$customerid;
$resultAcc = $connection->query($sqlAcc);
$rowAcc = $resultAcc->fetch_array();
$resultAcc->free_result();

$sqlCus = "SELECT * FROM `customer` WHERE customerid = ".$customerid;
$resultCus = $connection->query($sqlCus);
$rowCus = $resultCus->fetch_array();
$resultCus->free_result();

// $custAccountType = $_POST['accountType'];
// $custFirstName = $_POST['firstName'];
// $custLastName = $_POST['lastName'];
// $custUsername = $_POST['username'];
// $custPassword = $_POST['password'];
// $custEmail = $_POST['email'];
// $custPhone = $_POST['phone'];
// $custAddress = $_POST['address'];


$sqlUpdate = "UPDATE `customer` SET address = 91111 WHERE name =ashu;";

// prepare and bind
// $stmt = $mysqli->prepare("INSERT INTO MyGuests (firstname, lastname, email) VALUES (?, ?, ?)");
// $stmt->bind_param("sss", $firstname, $lastname, $email);

// // set parameters and execute
// $firstname = "John";
// $lastname = "Doe";
// $email = "john@example.com";
// $stmt->execute();

// $firstname = "Mary";
// $lastname = "Moe";
// $email = "mary@example.com";
// $stmt->execute();

// echo "New records created successfully";

// $stmt->close();
// $mysqli->close();


$connection->close();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>My Account | McBank</title>
	<link rel="manifest" href="./public/manifest.json" />

	<link href="./public/styles/bootstrap.min.css" rel="stylesheet">
	<link href="./public/styles/style.css" rel="stylesheet" />
</head>

<body>
	<header class="header">
		<nav class="nav">
			<a class="nav-link" href="./home.php">Dashboard</a>
			<a class="nav-link" href="./account.php">Account</a>
			<a class="nav-link" href="./transactions.php">Transactions</a>
			<a class="nav-link" href="./history.php">History</a>
		</nav>

		<span class="actions">
			<?php if ($logged_in) { ?>
			<b>You're logged in.</b> <a class="link" href="./logout.php">Logout</a>
			<?php } else { ?>
			<b>You're logged out.</b> <a class="link" href="./login.php">Login</a>
			<?php } ?>
		</span>
	</header>

	<main>
		<div class="container">
			<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" class="form g-3 needs-validation" novalidate>
				<div class="row">
					<div class="col mb-3">
						<label for="formGroupExampleInput" class="form-label">Account Number</label>
						<input type="text" class="form-control" value="<?= $rowAcc['accountNumber'] ?>" disabled>
					</div>
					<div class="col mb-3">
						<label for="formGroupExampleInput" class="form-label">Account Type</label>
						<select class="form-select" id="validationCustom04" required>
							<option <?php $rowAcc['accountType'] == "savings" ? "selected" : "" ?> value="savings">Savings</option>
							<option <?php $rowAcc['accountType'] == "transactions" ? "selected" : "" ?> value="transactions">Transaction</option>
							<option <?php $rowAcc['accountType'] == "term_deposit" ? "selected" : "" ?> value="term_deposit">Term Deposit</option>
						</select>
					</div>
				</div>

				<div class="row g-3 mb-3">
					<div class="col mb-3">
						<label class="form-label">First Name</label>
						<input type="text" class="form-control"value="<?= $rowCus['firstName'] ?>" disabled>
					</div>
					<div class="col mb-3">
						<label class="form-label">Last Name</label>
						<input type="text" class="form-control" value="<?= $rowCus['lastName'] ?>" disabled>
					</div>
				</div>

				<div class="row g-3 mb-3">
					<div class="col mb-3">
						<label for="formGroupExampleInput2" class="form-label">Email</label>
						<input type="text" class="form-control" id="formGroupExampleInput2" placeholder="Another input placeholder" value="<?= $rowCus['email'] ?>" required>
					</div>
					<div class="col mb-3">
						<label for="formGroupExampleInput2" class="form-label">Phone</label>
						<input type="text" class="form-control" id="formGroupExampleInput2" placeholder="Another input placeholder" value="<?= $rowCus['phone'] ?>" required>
					</div>
				</div>

				<div class="row g-3">
					<div class="col mb-3">
						<label for="addressField" class="form-label">Address</label>
						<textarea type="text" class="form-control" id="addressField" placeholder="Address" value="<?= $rowCus['address'] ?>" required></textarea>
					</div>
					<!-- <div class="col-md-6">
						<label for="validationCustom03" class="form-label">City</label>
						<input type="text" class="form-control" id="validationCustom03" required>
						<div class="invalid-feedback">
							Please provide a valid city.
						</div>
					</div>
					<div class="col-md-3">
						<label for="validationCustom04" class="form-label">State</label>
						<select class="form-select" id="validationCustom04" required>
							<option selected disabled value="">Choose...</option>
							<option>...</option>
						</select>
						<div class="invalid-feedback">
							Please select a valid state.
						</div>
					</div>
					<div class="col-md-3">
						<label for="validationCustom05" class="form-label">Zip</label>
						<input type="text" class="form-control" id="validationCustom05" required>
						<div class="invalid-feedback">
							Please provide a valid zip.
						</div>
					</div> -->
					<!-- <div class="col-sm-7">
						<label for="formGroupExampleInput2" class="form-label">City</label>
						<input type="text" class="form-control" placeholder="City" aria-label="City">
					</div>
					<div class="col-sm">
						<label for="formGroupExampleInput2" class="form-label">State</label>
						<input type="text" class="form-control" placeholder="State" aria-label="State">
					</div>
					<div class="col-sm">
						<label for="formGroupExampleInput2" class="form-label">Zip</label>
						<input type="text" class="form-control" placeholder="Zip" aria-label="Zip">
					</div> -->
				</div>

				<div class="row">
					<div class="col mb-3">
						<button type="submit" class="btn btn-primary">Save</button>
						<button type="reset" class="btn btn-secondary">Clear</button>
					</div>
				</div>
			</form>
		</div>
	</main>
	
	<footer class="footer">
		<span>&copy; McBank</span>
		<br/> 
		<span>A production by Joddy & Christian.</span>
	</footer>

	<script src="./public/scripts/bootstrap.bundle.min.js"></script>
	<script src="./public/scripts/script.js"></script>
</body>
</html>