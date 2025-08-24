<?php
session_start();
$logged_in = false;

if (!isset($_SESSION["email"])){
	$logged_in = false;
}
else {
	$logged_in = true;
}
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
			<div class="row mt-4 mb-2">
				<div class="col">
					<h4>About Us</h4>
				</div>
			</div>
			<div class="row">
				<div class="col">
					<h1 class="display-6">Welcome to McBank!</h1>

					<p>We are a newly established bank catering specifically to the students of the Mathematics and Computer Science (MCS). We are headquartered in Madang, Papua New Guinea and are dedicated to providing unparalleled service and financial products to the students in our college.</p>

					<p>At McBank, we strive to ensure that our customers have access to the best banking experience. We offer a wide range of products and services tailored to the needs of the student body, including savings and checking accounts, low-interest student loans, and amenities such as wire transfers and phone topups. Through our network of branches and ATMs, you can access your funds wherever you go.</p>

					<p>Additionally, we have set up a loyalty program so that you can get rewarded for your loyalty: our McBank app will track and reward you for deposits and transactions you make. In addition, special deals and promotions are available for our members.</p>

					<p>Our goal is to be the trusted financial partner in the lives of MCS students. We are proud to offer the best customer service and commitment to transparency and accountability, as well as convenient banking options for our customers. We look forward to helping you discover the potential of your finances today.</p>

					<p>Thank you</p>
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