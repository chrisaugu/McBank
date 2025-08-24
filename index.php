<?php
require_once "include/db.php";

session_start();
$logged_in = false;

// $_SESSION['visit'] += 1; //set session variable

// //Check if session is set
// if(isset($_SESSION['visit'])){
// 	echo "You visited this page ".$_SESSION['visit']. " times";
// }

// if the session is not set, direct the user to login.php.
// if(isset($_SESSION['email']) && !empty($_SESSION['email'])) {
// 	header("Location:login.php");
// }
if (!isset($_SESSION["email"])){
	$logged_in = false;
// 	header("Location: login.php");
}
else {
	$logged_in = true;
// 	header('Location:home.php');
}

$error = [
	"email_error" => '',
	"password_error" => '',
	"error_msg" => ''
];

$form_data = [
	"email" => '',
	"password" => ''
];
 
if(!empty($_SESSION['error']))
{
	$error = $_SESSION['error'];
}
 
if(!empty($_SESSION['form_data']))
{
	$form_data = $_SESSION['form_data'];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
	<title>Welcome to McBank</title>
	
	<link rel="manifest" href="./public/manifest.json">

	<meta name="mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="application-name" content="McBank">
	<meta name="apple-mobile-web-app-title" content="McBank">
	<meta name="theme-color" content="#5f9ea0">
	<meta name="msapplication-navbutton-color" content="#5f9ea0">
	<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
	<meta name="msapplication-starturl" content="/?source=pwa">

	<link rel="icon" type="image/png" sizes="512x512" href="./public/icon-512.png">
	<link rel="icon" type="image/png" sizes="192x192" href="./public/icon-192.png">
	<link rel="icon" type="image/png" sizes="32x32" href="./public/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="./public/favicon-16x16.png">
	<link rel="apple-touch-icon" type="image/png" sizes="192x192" href="./public/apple-touch-icon.png">
	<link rel="apple-touch-icon" sizes="180x180" href="./public/apple-touch-icon.png">
	
	<link href="./public/styles/bootstrap.min.css" rel="stylesheet" type="text/css">
	<link href="./public/styles/style.css" rel="stylesheet" type="text/css"/>
	<link href="./public/styles/docs.css" rel="stylesheet" type="text/css"/>
</head>
<body>
	<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
      <symbol id="check2" viewBox="0 0 16 16">
        <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
      </symbol>
      <symbol id="circle-half" viewBox="0 0 16 16">
        <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
      </symbol>
      <symbol id="moon-stars-fill" viewBox="0 0 16 16">
        <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"/>
        <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"/>
      </symbol>
      <symbol id="sun-fill" viewBox="0 0 16 16">
        <path d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
      </symbol>
    </svg>
	
	<?php include "templates/nav.php"; ?>

	<main>
		<?php /*<div class="container-fluid">
			<div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 mb-4 border-bottom">
				<div class="col-md-3 mb-2 mb-md-0">
					<a href="./" class="d-inline-flex link-body-emphasis text-decoration-none">
						<svg class="bi" width="40" height="32" role="img" aria-label="Bootstrap"><use xlink:href="#bootstrap"/></svg>
					</a>
				</div>

				<ul class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0">
					<li><a href="#" class="nav-link px-2 link-secondary">Home</a></li>
					<li><a href="#" class="nav-link px-2">Features</a></li>
					<li><a href="#" class="nav-link px-2">About</a></li>
				</ul>

				<div class="col-md-3 text-end">
					<a href="./login.php" class="btn btn-outline-primary me-2">Login</a>
					<a href="./signup.php" class="btn btn-primary">Signup</a>
				</div>
			</div>
		</div>*/?>

		<div class="container my-5">
			<div class="row p-4 pb-0 pe-lg-0 pt-lg-5 align-items-center rounded-3 border shadow-lg">
				<div class="col-lg-7 p-3 p-lg-5 pt-lg-3">
					<h1 class="display-4 fw-bold lh-1 text-body-emphasis">Welcome to McBank Online Banking</h1>
					<p class="lead">Quickly do money transfers to family and friends at your fingertips.</p>
					<!-- <div class="d-grid gap-2 d-md-flex justify-content-md-start mb-4 mb-lg-3">
						<button type="button" class="btn btn-primary btn-lg px-4 me-md-2 fw-bold">Login</button>
						<button type="button" class="btn btn-outline-secondary btn-lg px-4">Default</button>
					</div> -->
				</div>
				<div class="col-lg-4 offset-lg-1 p-0 overflow-hidden shadow-lg">
					<img class="rounded-lg-3" src="./public/images/pay_online.svg" alt="" width="400">
				</div>
			</div>
		</div>

		<?php /*
		<div class="container my-5">
			<div class="position-relative p-5 text-center text-muted bg-body border border-dashed rounded-5">
				<h1 class="display-5 fw-bold text-body-emphasis">Welcome to </h1>
				<div class="col-lg-6 mx-auto">
					<p class="lead mb-4">Quickly design and customize responsive mobile-first sites with Bootstrap, the world’s most popular front-end open source toolkit, featuring Sass variables and mixins, responsive grid system, extensive prebuilt components, and powerful JavaScript plugins.</p>
					<div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
						<button type="button" class="btn btn-primary btn-lg px-4 gap-3">Primary button</button>
						<button type="button" class="btn btn-outline-secondary btn-lg px-4">Secondary</button>
					</div>
				</div>

				<a href="./page1.php" class="link-secondary">Page 1</a>
				<br/>
				<br/>
				<a href="./page2.php" class="link-body-emphasis">Page 2</a>
				<br/>
				<br/>

				<div>
					<p>Before you enable the PWA, check out how slow this website is.</p>
					<button id="enable" class="btn btn-secondary">Enable the PWA</button>
				</div>

				<button id="install" class="btn btn-outline-primary">Install this app</button>
			</div>
		</div>

		<div class="container my-5">
			<div class="position-relative p-5 text-center text-muted bg-body border border-dashed rounded-5">
				<h1 class="text-body-emphasis">Placeholder jumbotron</h1>
				<p class="col-lg-6 mx-auto mb-4">
					This faded back jumbotron is useful for placeholder content. It's also a great way to add a bit of context to a page or section when no content is available and to encourage visitors to take a specific action.
				</p>
				<button class="btn btn-primary px-5 mb-5" type="button">
					Call to action
				</button>
			</div>
		</div>

		<div class="container my-5">
			<div class="position-relative p-5 text-center text-muted bg-body border border-dashed rounded-5">
				<h1 class="text-body-emphasis">Welcome to </h1>
				<p class="col-lg-6 mx-auto mb-4">
					This faded back jumbotron is useful for placeholder content. It's also a great way to add a bit of context to a page or section when no content is available and to encourage visitors to take a specific action.
				</p>
				<button class="btn btn-primary px-5 mb-5" type="button">
					Call to action
				</button>
			</div>
		</div>*/?>

		<!-- <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
			<div class="carousel-indicators">
				<button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
				<button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
				<button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
			</div>
			<div class="carousel-inner">
				<div class="carousel-item active">
					<svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="var(--bs-secondary-color)"/></svg>
					<div class="container">
						<div class="carousel-caption text-start">
							<h1>Example headline.</h1>
							<p>Some representative placeholder content for the first slide of the carousel.</p>
							<p><a class="btn btn-lg btn-primary" href="#">Sign up today</a></p>
						</div>
					</div>
				</div>
				<div class="carousel-item">
					<svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="var(--bs-secondary-color)"/></svg>
					<div class="container">
						<div class="carousel-caption">
							<h1>Another example headline.</h1>
							<p>Some representative placeholder content for the second slide of the carousel.</p>
							<p><a class="btn btn-lg btn-primary" href="#">Learn more</a></p>
						</div>
					</div>
				</div>
				<div class="carousel-item">
					<svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="var(--bs-secondary-color)"/></svg>
					<div class="container">
						<div class="carousel-caption text-end">
							<h1>One more for good measure.</h1>
							<p>Some representative placeholder content for the third slide of this carousel.</p>
							<p><a class="btn btn-lg btn-primary" href="#">Browse gallery</a></p>
						</div>
					</div>
				</div>
			</div>
			<button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
				<span class="carousel-control-prev-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Previous</span>
			</button>
			<button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
				<span class="carousel-control-next-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Next</span>
			</button>
		</div>

	  <div class="container marketing">

		<div class="row">
			<div class="col-lg-4">
				<svg class="bd-placeholder-img rounded-circle" width="140" height="140" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="var(--bs-secondary-color)"/></svg>
				<h2 class="fw-normal">Heading</h2>
				<p>Some representative placeholder content for the three columns of text below the carousel. This is the first column.</p>
				<p><a class="btn btn-secondary" href="#">View details &raquo;</a></p>
			</div>
			<div class="col-lg-4">
				<svg class="bd-placeholder-img rounded-circle" width="140" height="140" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="var(--bs-secondary-color)"/></svg>
				<h2 class="fw-normal">Heading</h2>
				<p>Another exciting bit of representative placeholder content. This time, we've moved on to the second column.</p>
				<p><a class="btn btn-secondary" href="#">View details &raquo;</a></p>
			</div>
			<div class="col-lg-4">
				<svg class="bd-placeholder-img rounded-circle" width="140" height="140" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="var(--bs-secondary-color)"/></svg>
				<h2 class="fw-normal">Heading</h2>
				<p>And lastly this, the third column of representative placeholder content.</p>
				<p><a class="btn btn-secondary" href="#">View details &raquo;</a></p>
			</div>
		</div>

		<hr class="featurette-divider">

		<div class="row featurette">
			<div class="col-md-7">
				<h2 class="featurette-heading fw-normal lh-1">First featurette heading. <span class="text-body-secondary">It’ll blow your mind.</span></h2>
				<p class="lead">Some great placeholder content for the first featurette here. Imagine some exciting prose here.</p>
			</div>
			<div class="col-md-5">
				<svg class="bd-placeholder-img bd-placeholder-img-lg featurette-image img-fluid mx-auto" width="500" height="500" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 500x500" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="var(--bs-secondary-bg)"/><text x="50%" y="50%" fill="var(--bs-secondary-color)" dy=".3em">500x500</text></svg>
			</div>
		</div>

		<hr class="featurette-divider">

		<div class="row featurette">
			<div class="col-md-7 order-md-2">
				<h2 class="featurette-heading fw-normal lh-1">Oh yeah, it’s that good. <span class="text-body-secondary">See for yourself.</span></h2>
				<p class="lead">Another featurette? Of course. More placeholder content here to give you an idea of how this layout would work with some actual real-world content in place.</p>
			</div>
			<div class="col-md-5 order-md-1">
				<svg class="bd-placeholder-img bd-placeholder-img-lg featurette-image img-fluid mx-auto" width="500" height="500" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 500x500" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="var(--bs-secondary-bg)"/><text x="50%" y="50%" fill="var(--bs-secondary-color)" dy=".3em">500x500</text></svg>
			</div>
		</div>

		<hr class="featurette-divider">

		<div class="row featurette">
			<div class="col-md-7">
				<h2 class="featurette-heading fw-normal lh-1">And lastly, this one. <span class="text-body-secondary">Checkmate.</span></h2>
				<p class="lead">And yes, this is the last block of representative placeholder content. Again, not really intended to be actually read, simply here to give you a better view of what this would look like with some actual content. Your content.</p>
			</div>
			<div class="col-md-5">
				<svg class="bd-placeholder-img bd-placeholder-img-lg featurette-image img-fluid mx-auto" width="500" height="500" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 500x500" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="var(--bs-secondary-bg)"/><text x="50%" y="50%" fill="var(--bs-secondary-color)" dy=".3em">500x500</text></svg>
			</div>
		</div>

		<hr class="featurette-divider">

	  </div> -->
	</main>

	<?php include "templates/footer.php"; ?>

	<script type="text/javascript" src="./public/scripts/jquery.min.js"></script>
	<script type="text/javascript" src="./public/scripts/bootstrap.bundle.min.js"></script>
	<script type="text/javascript" src="./public/scripts/script.js"></script>
	<script type="text/javascript">
	function validate()
	{
		var valid = true;
		var email = $('#email').val();
		var password = $('#password').val();
	 
		if(email=='' || email==null)
		{
			valid=false;
			$('#email_error').html("* Please enter email.");
		}
		else
		{
			$('#email_error').html("");
		}
	 
		if(password=='' || password==null)
		{
			valid=false;
			$('#password_error').html("* Please enter password.");
		}
		else
		{
			$('#password_error').html("");
		}
	 
		if(valid==false)
		{
			return false;
		}
		else
		{
			return true;
		}
	}
	</script>
</body>
</html>   
 
<?php $_SESSION['error'] = ""; $_SESSION['form_data'] = ""; ?>