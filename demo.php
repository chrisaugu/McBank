<!DOCTYPE html>
<html>
<head>
    <title>Demo Form validation PHP</title>
    <link rel="stylesheet" type="text/css" href="./public/styles/style.css">
</head>
<body>
 
<?php 
session_start();
 
$error = [
"f_name_error" => '',
"l_name_error" => '',
"email_error" => '',
"password_error" => '',
"re_password_error" => '',
"gender_error" => '',
"country_error" => '',
"language_error" => '',
"phone_error" => ''
];
 
$form_data = [
"fname" => '',
"lname" => '',
"email" => '',
"password" => '',
"re_password" => '',
"gender" => '',
"language" => '',
"country" => '',
"phone" => ''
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
 
<h1><center>Server Side form validation using PHP</center></h1>
<form action="submit.php" method="post" id="form_submission_ajax">
    <table class="form-table">
        <tr>
            <td><label>Firstname:</label></td>
            <td><input type="text" name="f_name" id="f_name" value="<?php echo $form_data['fname']; ?>">
            </td>
        </tr>
        <tr>
            <td></td>
            <td id="f_name_error" class="error"><?php echo $error['f_name_error']; ?></td>
        </tr>
        <tr>
            <td><label>Lastname:</label></td>
            <td><input type="text" name="l_name" id="l_name" value="<?php echo $form_data['lname']; ?>"></td>
        </tr>
        <tr>
            <td></td>
            <td id="l_name_error" class="error"><?php echo $error['l_name_error']; ?></td>
        </tr>
        <tr>
            <td><label>Email:</label></td>
            <td><input type="email" name="email" id="email" value="<?php echo $form_data['email']; ?>"></td>
        </tr>
        <tr>
            <td></td>
            <td id="email_error" class="error"><?php echo $error['email_error']; ?></td>
        </tr>
        <tr>
            <td><label>Password:</label></td>
            <td><input type="password" name="password" id="password" value="<?php echo $form_data['password']; ?>"></td>
        </tr>
        <tr>
            <td></td>
            <td id="password_error" class="error"><?php echo $error['password_error']; ?></td>
        </tr>
        <tr>
            <td><label>Retype Password:</label></td>
            <td><input type="password" name="re_password" id="re_password" value="<?php echo $form_data['re_password']; ?>"></td>
        </tr>
        <tr>
            <td></td>
            <td id="re_password_error" class="error"><?php echo $error['re_password_error']; ?></td>
        </tr>
        <tr>
            <td><label>Gender:</label></td>
            <td>
                <input type="radio" name="gender" id="gender" class="gender" value="male" >Male
                <input type="radio" name="gender" id="gender" class="gender" value="female" >Female
            </td>
        </tr>
        <tr>
            <td></td>
            <td id="gender_error" class="error"><?php echo $error['gender_error']; ?></td>
        </tr>
        <tr>
            <td><label>Known Language:</label></td>
            <td>
                <input type="checkbox" name="language[]"  class="language" value="hindi">Hindi
                <input type="checkbox" name="language[]"  class="language" value="english">English
                <input type="checkbox" name="language[]"  class="language" value="gujarati">Gujarati
            </td>
        </tr>
        <tr>
            <td></td>
            <td id="language_error" class="error"><?php echo $error['language_error']; ?></td>
        </tr>
        <tr>
            <td><label>Country:</label></td>
            <td>
                <select name="country" id="country">
                    <option value="">Select Country</option>
                    <option value="IN">India</option>
                    <option value="UK">United Kingdom</option>
                    <option value="US">United State</option>
                </select>
            </td>
        </tr>
        <tr>
            <td></td>
            <td id="country_error" class="error"><?php echo $error['country_error']; ?></td>
        </tr>
        <tr>
            <td><label>Phone No:</label></td>
            <td><input type="telephone" name="phone" id="phone" value="<?php echo $form_data['phone']; ?>"></td>
        </tr>
        <tr>
            <td></td>
            <td id="phone_error" class="error"><?php echo $error['phone_error']; ?></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="submit" value="Submit"></td>
        </tr>
    </form>

<script type="text/javascript" src="./public/scripts/jquery.js"></script>
<script type="text/javascript">
$(document).ready(function(){
     
    /*code for gender*/
    var form_gender = '';
    form_gender = "<?php echo $form_data['gender']; ?>";
    $('.gender').each(function(i){
        if($(this).val()==form_gender)
        {
            $( this ).attr( 'checked', true )
        }
    });
     
    /*code for language*/
    var form_language = <?php echo json_encode($form_data['language']); ?>;
    for(i=0;i<=form_language.length;i++)
    {
        $(".language").each(function(n){
            if(form_language[i] == $(this).val())
            {
                $(this).attr( 'checked', true );        
            }
        })
    }
     
    /*code for country*/
    var form_country = "<?php echo $form_data['country']; ?>";
    $('#country').val(form_country);
     
});
</script>
 
<?php 
$_SESSION['error'] = "";
$_SESSION['form_data'] = "";
?>
</body>
</html>