<?php
session_start();
$logged_in = false;

if (!isset($_SESSION["email"])) {
	$logged_in = false;
}
else {
	$logged_in = true;
}
  // /**
  // * Requires the "PHP Email Form" library
  // * The "PHP Email Form" library is available only in the pro version of the template
  // * The library should be uploaded to: vendor/php-email-form/php-email-form.php
  // * For more info and help: https://bootstrapmade.com/php-email-form/
  // */

  // // Replace contact@example.com with your real receiving email address
  // $receiving_email_address = 'contact@example.com';

  // if( file_exists($php_email_form = '../assets/vendor/php-email-form/php-email-form.php' )) {
  //   include( $php_email_form );
  // } else {
  //   die( 'Unable to load the "PHP Email Form" Library!');
  // }

  // $contact = new PHP_Email_Form;
  // $contact->ajax = true;
  
  // $contact->to = $receiving_email_address;
  // $contact->from_name = $_POST['name'];
  // $contact->from_email = $_POST['email'];
  // $contact->subject = $_POST['subject'];

  // // Uncomment below code if you want to use SMTP to send emails. You need to enter your correct SMTP credentials
  // /*
  // $contact->smtp = array(
  //   'host' => 'example.com',
  //   'username' => 'example',
  //   'password' => 'pass',
  //   'port' => '587'
  // );
  // */

  // $contact->add_message( $_POST['name'], 'From');
  // $contact->add_message( $_POST['email'], 'Email');
  // $contact->add_message( $_POST['message'], 'Message', 10);

  // echo $contact->send();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Contact Us | McBank</title>
	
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
					<h4>Contact Us</h4>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-6 mx-auto">
					<form class="contact-form php-email-form mb-4" role="form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
						<div class="row my-2">
							<div class="form-group col-md-6 my-2">
								<input type="name" name="name" class="form-control" id="contact-name" placeholder="Your Name" required="">
							</div>
							<div class="form-group col-md-6 my-2">
								<input type="email" name="email" class="form-control" id="contact-email" placeholder="Your Email" required="">
							</div>
						</div>
						<div class="row my-2">
							<div class="form-group col-md-12 my-2">
								<input type="text" name="subject" class="form-control" id="contact-subject" placeholder="Subject" required="">
							</div>
							<div class="form-group col-md-12 my-2">
								<textarea class="form-control" name="message" id="contact-message" placeholder="Your Message" rows="10" required=""></textarea>
							</div>
							<!-- <div class="col-md-12 my-2">
								<div class="loading"></div>
								<div class="error-message"></div>
								<div class="sent-message">Your message has been sent. Thank you!</div>
							</div> -->
							<div class="form-send col-md-12 my-2">
								<button type="submit" class="btn btn-primary btn-lg">Send Message</button>
							</div>
						</div>
					</form>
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