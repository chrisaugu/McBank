<?php
require_once "session.php";
require_once "../include/db.php";

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <link rel="stylesheet" href="../public/styles/style.css" />
  <link href="../public/styles/bootstrap.min.css" rel="stylesheet">
  <link rel="manifest" href="../public/manifest.json" />
  <title>Dashboard</title>
</head>
<body>
	<header class="header">
		<nav class="topnav">
			<a class="nav-link" href="./createAccount.php">Create account</a>
      <a class="nav-link" href="./findAccount.php">Find account</a>
      <a class="nav-link" href="./deposit.php">Deposit</a>
      <a class="nav-link" href="./widthdraw.php">Withdraw</a>
		</nav>
	</header>

	<main>
		<div class="container-fluid">
			<div class="row">
        <?= $_SESSION["email"] ?>   
      </div>
		</div>
	</main>

	<footer class="footer">
		<span>&copy; McBank</span>
		<br/>
		<span>A production by Joddy & Christian.</span>
  </footer>

	<script src="../public/scripts/bootstrap.bundle.min.js"></script>
  <script src="../public/scripts/script.js"></script>
</body>
</html>