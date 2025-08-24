<?php
session_start();

require_once "../include/db.php";

// $email = $_SESSION['email'];

// $firstName = $_POST['firstName'];
// $lastName = $_POST['lastName'];
// $email = $_POST['email'];
// $phone = $_POST['phone'];
// $dob = $_POST['dob'];
// $gender = $_POST['gender'];
// $address = $_POST['address'];
// $account_number = $_POST['account_number'];
// $branch = $_POST['branch'];

// // print_r($_POST);


// $sqlFindCus = "SELECT * FROM `customer` WHERE email = '".$account_number."' AND phone = '".$phone."';";
// $resultFindCus = $connection->query($sqlFindCus);
// $rowFindCus = $resultFindCus->fetch_field();
// print_r($rowFindCus);

// $sqlFindAcc = "SELECT * FROM `account` WHERE accountNumber = ".$account_number;
// $resultFindAcc = $connection->query($sqlFindAcc);
// $rowFindAcc = $resultFindAcc->fetch_field();
// print_r($rowFindAcc);

// $sql = "INSERT INTO `account`(`accountNumber`, `accountName`, `accountBalance`, `accountType`, `customerID`, `branchID`, `dateCreated`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]','[value-7]')";

// $sql = "INSERT INTO `customer`(`customerID`, `firstName`, `lastName`, `username`, `password`, `phone`, `email`, `address`, `dateCreated`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]','[value-7]','[value-8]','[value-9]')";

// // prepare and bind
// $stmt = $connection->prepare("INSERT INTO MyGuests (firstname, lastname, email) VALUES (?, ?, ?)");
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

$resultBranch = $connection->query("SELECT branchID, branchName FROM `branch` ORDER BY branchName;");
$bankBranch = $resultBranch->fetch_array();

$connection->close();
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="public/styles/signup.css" />
  </head>
  <body>
    <section class="container">
      <header>McBank</header>
      
      <header>Sign Up Form</header>
      
      <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" class="form">
        <div class="input-box">
          <label>First Name</label>
          <input type="text" name="firstName" placeholder="Enter full name" required />
        </div>
        <div class="input-box">
          <label>Last Name</label>
          <input type="text" name="lastName" placeholder="Enter full name" required />
        </div>

        <div class="input-box">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="Enter email address" required />
        </div>

        <div class="column">
          <div class="input-box">
            <label>Phone Number</label>
            <input type="phone" name="phone" placeholder="Enter phone number" required />
          </div>
          <div class="input-box">
            <label>Birth Date</label>
            <input type="date" name="dob" placeholder="Enter birth date" required />
          </div>
        </div>

        <div class="gender-box">
          <h3>Gender</h3>
          <div class="gender-option">
            <div class="gender">
              <input type="radio" id="check-male" name="gender[male]" />
              <label for="check-male">male</label>
            </div>
            <div class="gender">
              <input type="radio" id="check-female" name="gender[female]" />
              <label for="check-female">Female</label>
            </div>
          </div>
        </div>

        <div class="input-box address">
          <label>Address</label>
          <input type="text" name="address[address1]" placeholder="Enter street address" required />
          <input type="text" name="address[address2]" placeholder="Enter street address line 2" />
          <div class="column">
            <div class="select-box">
              <select name="address[country]" >
                <option hidden>Country</option>
                <option>Papua New Guinea</option>
                <option>Japan</option>
                <option>Austrailia</option>
                <option>American</option>
              </select>
            </div>
            <input type="text" name="address[city]" placeholder="Enter your city" required />
          </div>
          <div class="column">
            <input type="text" name="address[region]" placeholder="Enter your region" required />
            <input type="number" name="address[postal_code]" placeholder="Enter postal code" required />
          </div>
        </div>
        
        <br/>
        <div class="input-box account">
          <label>Account Details</label> 
          <input type="number" name="account_number" placeholder="Enter account number" required />
          <input type="text" name="branch" placeholder="Enter branch bank" required list="datalistOptions"/>
          <datalist id="datalistOptions">
          <?php /*while ($bankBranch) { ?>
            <option value="<?# $bankBranch['branchID']; ?>"><?# $bankBranch['branchName']; ?></option>
          <?php /*}*/ ?>
          </datalist>
        </div>

        <div class="bottom">
          <button type="submit">Submit</button>
          <a href="login.php" class="back" role="button">Cancel</a>
        </div>

      </form>

      <br/>
      <div class="sign-up-link">
        <p>Already have account? 
          <a href="login.php">Login</a>
        </p>
      </div>

      <br>
      <span>&copy; McBank</span>
      <br/> 
      <span>A production by Joddy & Christian.</span>

    </section>
  </body>
</html>