<header class="header p-3 text-bg-dark">
	<nav class="navbar bg-body-tertiary navbar-expand-md navbar-dark bg-dark">
		<div class="container">
			<a class="navbar-brand" href="./">McBank</a>
			
			<button class="navbar-toggler" type="button" aria-label="Toggle navigation" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="navbarsExample04">
				<ul class="navbar-nav me-auto mb-2 mb-md-0">
					<li class="nav-item">
					<?php if ($logged_in) { ?>
						<a class="nav-link active" aria-current="page" href="./home.php">Dashboard</a>
					<?php } else { ?>
						<a class="nav-link active" aria-current="page" href="./">Home</a>
					<?php } ?>
					</li>
					<?php if ($logged_in) { ?>
					<li class="nav-item">
						<a class="nav-link" href="./account.php">Account</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="./transactions.php">Transactions</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="./history.php">History</a>
					</li>
					<?php }

					if (!$logged_in) { ?>
					<li class="nav-item">
						<a class="nav-link" href="./about.php">About Us</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="./contact.php">Contact Us</a>
					</li>
					<?php } ?>

				</ul>
				<div class="text-end">
					<?php if ($logged_in) { ?>
					<a href="./logout.php" type="button" class="btn btn-outline-light me-2">Logout</a>
					<?php } else { ?>
					<!-- <a href="./login.php" type="button" class="btn btn-outline-light me-2">Login</a> -->
					<div class="dropdown">
						<button class="btn btn-outline-light me-2 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
							Login
						</button>
						<ul class="dropdown-menu">
							<li><a class="dropdown-item" href="./login.php">Customer</a></li>
							<li><a class="dropdown-item" href="./admin/login.php">Admin</a></li>
						</ul>
					</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</nav>

	<div class="offcanvas offcanvas-start bg-dark" tabindex="-1" id="offcanvasExample">
		<div class="offcanvas-header">
			<h5 class="offcanvas-title">McBank</h5>
			<button type="button" class="btn-close bg-light" data-bs-dismiss="offcanvas" aria-label="Close"></button>
		</div>
		<div class="offcanvas-body">
			<ul class="navbar-nav me-auto mb-2 mb-md-0">
				<li class="nav-item">
				<?php if ($logged_in) { ?>
					<a class="nav-link active" aria-current="page" href="./home.php">Dashboard</a>
				<?php } else { ?>
					<a class="nav-link active" aria-current="page" href="./">Home</a>
				<?php } ?>
				</li>
				<?php if ($logged_in) { ?>
				<li class="nav-item">
					<a class="nav-link" href="./account.php">Account</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="./transactions.php">Transactions</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="./history.php">History</a>
				</li>
				<?php } ?>
				<li class="nav-item">
					<a class="nav-link" href="./about.php">About Us</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="./contact.php">Contact Us</a>
				</li>
			</ul>
			<div class="text-start">
				<?php if ($logged_in) { ?>
				<a href="./logout.php" type="button" class="btn btn-outline-light me-2">Logout</a>
				<?php } else { ?>
				<a href="./login.php" type="button" class="btn btn-outline-light me-2">Login</a>
				<?php } ?>
			</div>
		</div>
	</div>
</header>