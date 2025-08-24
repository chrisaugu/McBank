<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="../public/styles/style.css" />
  </head>
  <body>
    <section class="container">
      <header class="header">
        <nav class="topnav">
          <a class="nav-link" href="./index.php">Dashboard</a>
          <a class="nav-link" href="./findAccount.php">Find account</a>
          <a class="nav-link" href="./deposit.php">Deposit</a>
          <a class="nav-link" href="./widthdraw.php">Withdraw</a>
        </nav>
      </header>
      <header>McBank</header>
      <header>Create Customer Account</header>
      <form action="#" class="form">
        <div class="input-box">
          <label>Full Name</label>
          <input type="text" placeholder="Enter full name" required />
        </div>

        <div class="input-box">
          <label>Email Address</label>
          <input type="text" placeholder="Enter email address" required />
        </div>

        <div class="column">
          <div class="input-box">
            <label>Phone Number</label>
            <input type="number" placeholder="Enter phone number" required />
          </div>
          <div class="input-box">
            <label>Birth Date</label>
            <input type="date" placeholder="Enter birth date" required />
          </div>
        </div>
        <div class="gender-box">
          <label>Gender</label>
          <div class="gender-option">
            <div class="gender">
              <input type="radio" id="check-male" name="gender" checked />
              <label for="check-male">male</label>
            </div>
            <div class="gender">
              <input type="radio" id="check-female" name="gender" />
              <label for="check-female">Female</label>
            </div>
          </div>
        </div>
        <div class="input-box address">
          <label>Address</label>
          <br>
          <input type="text" placeholder="Enter street address" required />
          <input type="text" placeholder="Enter street address line 2" required />
          <div class="column">
            <div class="select-box">
              <select>
                <option hidden>Country</option>
                <option>Papua New Guinea</option>
                <option>Japan</option>
                <option>Austrailia</option>
                <option>American</option>
              </select>
            </div>
            <input type="text" placeholder="Enter your city" required />
          </div>
          <div class="column">
            <input type="text" placeholder="Enter your region" required />
            <input type="number" placeholder="Enter postal code" required />
          </div>
        </div>

        <div class="input-box account">
          <br>
          <label>Account Details</label> 
          <br>
          <input type="number" placeholder="Enter account number" required />
          <input type="text" placeholder="Enter branch bank" required />
          <br>
        </div>
        
        <button>Create Account</button>
        <br>
        <button href="./index.php" class="back" role="button">Cancel</button>
        <br>
        <span>&copy; McBank</span>
        <br/> 
        <span>A production by Joddy & Christian.</span>
      </form>
    </section>
  </body>
 
</html>