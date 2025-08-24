<?php
require_once "include/session.php";
require_once "include/db.php";

$email = $_SESSION['email'];

$sql = "SELECT 
		* 
	FROM 
		`customer` C
	JOIN 
		`account` A ON A.customerID = C.customerID
	WHERE C.email = '".$email."';";
$result = $connection->query($sql);
$data = array();
$dataTrans = array();
$dataSav = array();
$dataTerm = array();

while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
	array_push($data, $row);

	if ($row['accountType'] == "transactional") {
		array_push($dataTrans, $row);
	}

	if ($row['accountType'] == "savings") {
		array_push($dataSav, $row);
	}

	if ($row['accountType'] == "term-deposit") {
		array_push($dataTerm, $row);
	}
}

// $result->free_result();

?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Dashboard</title>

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
		<div class="d-flex align-items-center p-3 my-3 text-white bg-info rounded shadow-sm">
			<div class="display-6 lh-1">
				Welcome <strong><?= $data[0]['firstName'] . " " . $data[0]['lastName']; ?></strong>
			</div>
		</div>

		<div class="row mt-4">
			<?php if (!empty($dataTrans)) { ?>
			<div class="col">
				<div class="card my-3 p-3 bg-body rounded shadow-sm">
					<div class="card-body">
						<h4 class="card-title">Transactional</h4>
						<h5 class="card-title">Current Balance</h5>
						<p class="card-text display-4">
							K<?= $dataTrans[0]['accountBalance'] ?>
						</p>
					</div>
				</div>
			</div>
			<?php } 
				if (!empty($dataSav)) { ?>
			<div class="col">
				<div class="card my-3 p-3 bg-body rounded shadow-sm">
					<div class="card-body">
						<h4 class="card-title">Savings</h4>
						<h5 class="card-title">Current Balance</h5>
						<p class="card-text display-4">
							K<?= $dataSav[0]['accountBalance'] ?>
						</p>
					</div>
				</div>
			</div>
			<?php } 
				if (!empty($dataTerm)) { ?>
			<div class="col">
				<div class="card my-3 p-3 bg-body rounded shadow-sm">
					<div class="card-body">
						<h4 class="card-title">Term Deposit</h4>
						<h5 class="card-title">Current Balance</h5>
						<p class="card-text display-4">
							K<?= $dataTerm[0]['accountBalance'] ?>
						</p>
					</div>
				</div>
			</div>
			<?php } ?>
		</div>

		<div class="row mt-3">
			<div class="col-md-12 my-3 p-3 bg-body rounded shadow-sm">
				<h2>Recent Transactions</h2>
				<div class="table-responsive">
					<table class="table table-striped table-sm">
						<thead>
							<tr>
								<th scope="col" class="small">Sender Account Number</th>
								<th scope="col" class="small">Receiver Account Number</th>
								<th scope="col" class="small">Transfer Amount</th>
								<th scope="col" class="small">Description</th>
							</tr>
						</thead>
						<tbody>
						<?php
							$accountNumber = $data[0]['accountNumber'];

							$sql = "SELECT * FROM `transaction` WHERE senderAccountNumber = ". $accountNumber ." OR receiverAccountNumber = ". $accountNumber ." ORDER BY dateCreated LIMIT 5;";
							$result = $connection->query($sql);
							while ($fieldinfo = $result->fetch_array()) {
							?>
							<tr>
								<td scope="row"><?= $fieldinfo['senderAccountNumber'] ?></td>
								<td><?= $fieldinfo['receiverAccountNumber'] ?></td>
								<td>K<?= $fieldinfo['transferAmount'] ?></td>
								<td><?= $fieldinfo['description']; ?></td>
							</tr>
						<?php } ?>

						</tbody>
					</table>
				</div>

			</div>
		</div> 
	</main>
	
	<?php include "templates/footer.php"; ?>

	<script src="./public/scripts/bootstrap.bundle.min.js"></script>
	<script src="./public/scripts/jquery.min.js"></script>
	<script src="./public/scripts/script.js"></script>
</body>
</html>