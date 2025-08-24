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
$resultCusAcc = $connection->query($sql);
$rowCusAcc = $resultCusAcc->fetch_array();
$resultCusAcc->free_result();

function trimString($string, $repl, $limit) 
{
  if(strlen($string) > $limit) 
  {
    return substr($string, 12, $limit) . $repl; 
  }
  else 
  {
    return $string;
  }
}

?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Transactions history</title>
	
	<link rel="apple-touch-icon" sizes="180x180" href="./public/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="./public/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="./public/favicon-16x16.png">
	<link rel="manifest" href="./public/site.webmanifest">

	<link href="./public/styles/bootstrap.min.css" rel="stylesheet">
	<link href="./public/styles/style.css" rel="stylesheet" />
</head>
<body>
	
	<?php include "templates/nav.php"; ?>

	<main class="py-5">
		<div class="container">
			<div class="row">
				
				<div class="col-md-12">
					<h2>Recent Transactions</h2>
					<div class="table-responsive">
						<table id="transactionsHistory" class="table table-striped table-sm">
							<thead>
								<tr>
									<th scope="col" class="small">Transaction ID</th>
									<th scope="col" class="small">Sender Account Number</th>
									<th scope="col" class="small">Receiver Account Number</th>
									<th scope="col" class="small">Transfer Amount</th>
									<th scope="col" class="small">Transfer Type</th>
									<th scope="col" class="small">Description</th>
									<th scope="col" class="small">Date</th>
								</tr>
							</thead>
							<tbody>
							<?php
								$customerID = $rowCusAcc['accountNumber'];

								$sql = "SELECT * FROM `transaction` WHERE senderAccountNumber = ". $customerID ." OR receiverAccountNumber = ". $customerID ." ORDER BY dateCreated;";
								$result = $connection->query($sql);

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

								// if ($result = $connection->query($sql)) {
								//   // Get field information for all fields
								//   while ($fieldinfo = $result->fetch_field()) {
								//     printf("Name: %s\n", $fieldinfo->name);
								//     printf("Table: %s\n", $fieldinfo->table);
								//     printf("Max. Len: %d\n", $fieldinfo->max_length);
								//   }
								//   $result->free_result();
								// }

								// Free result set
								// $result->free_result();

								// $mysqli->close();

								while ($fieldinfo = $result->fetch_array()) {
								?>
								<tr>
									<td scope="row"><?= $fieldinfo['transactionID'] ?></td>
									<td><?= $fieldinfo['senderAccountNumber'] ?></td>
									<td><?= $fieldinfo['receiverAccountNumber'] ?></td>
									<td>K<?= $fieldinfo['transferAmount'] ?></td>
									<td><?= $fieldinfo['transferType']; ?></td>
									<td><?= $fieldinfo['description']; ?></td>
									<td><?= $fieldinfo['dateCreated'] ?></td>
								</tr>
							<?php } ?>

							</tbody>
						</table>
					</div>

				</div>

			</div>
		</div>
	</main>
	
	<?php include "templates/footer.php"; ?>

	<div class="modal fade" id="printReceipt" tabindex="-1" aria-labelledby="label" aria-hidden="true">
	  <div class="modal-dialog">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h1 class="modal-title fs-5" id="label">Receipt #<span id="r_number">1234</span></h1>
	        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
	      </div>
	      <div class="modal-body">
				  <div class="container">

						<table>
							<tr>
								<td class="text-muted">Receipt No:</td>
								<td></td>
							</tr>
							<tr>
								<td class="text-muted">Sender:</td>
								<td></td>
							</tr>
							<tr>
								<td class="text-muted">Receiver:</td>
								<td></td>
							</tr>
							<tr>
								<td class="text-muted">Amount:</td>
								<td></td>
							</tr>
							<tr>
								<td class="text-muted">Description:</td>
								<td></td>
							</tr>
							<tr>
								<td class="text-muted">Date:</td>
								<td></td>
							</tr>
						</table>

				  </div>
				</div>
	      <div class="modal-footer">
	        <button type="button" class="btn btn-primary" onclick="print();">Print</button>
	      </div>
	    </div>
	  </div>
	</div>

	<script src="./public/scripts/bootstrap.bundle.min.js"></script>
	<script src="./public/scripts/jquery.min.js"></script>
	<script src="./public/scripts/script.js"></script>

</body>
</html>