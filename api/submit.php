<?php 
session_start();

$valid = true;
$error = [];
$form_data = [];

if(!empty($_POST['f_name']))
{
    $f_name = $_POST['f_name'];
    $fname_data = array("fname" => $f_name);
    $form_data = array_merge($form_data, $fname_data);
    $f_name_error = array("f_name_error" => "");
    $error = array_merge($error, $f_name_error);
}
else
{
    $valid = false;
    $f_name = "";
    $fname_data = array("fname" => $f_name);
    $form_data = array_merge($form_data, $fname_data);
    $f_name_error = array("f_name_error" => "* Firstname is required.");
    $error = array_merge($error, $f_name_error);
}
 
if(!empty($_POST['l_name']))
{
    $l_name = $_POST['l_name'];
    $lname_data = array("lname" => $l_name);
    $form_data = array_merge($form_data, $lname_data);
    $l_name_error = array("l_name_error" => "");
    $error = array_merge($error, $l_name_error);
}
else
{
    $valid = false;
    $l_name = "";
    $lname_data = array("lname" => $l_name);
    $form_data = array_merge($form_data, $lname_data);
    $l_name_error = array("l_name_error" => "* Lastname is required.");
        $error = array_merge($error, $l_name_error);
}
 
if(!empty($_POST['email']))
{
    $email = $_POST['email'];
    $email_data = array("email" => $email);
    $form_data = array_merge($form_data, $email_data);
    $email_error = array("email_error" => "");
    $error = array_merge($error, $email_error);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
    {
        $email_error = array("email_error" => "* Valid emial format is 'abc@xxxx.com'.");
        $error = array_merge($error, $email_error);
    }
}
else
{
    $valid = false;
    $email = "";
    $email_data = array("email" => $email);
    $form_data = array_merge($form_data, $email_data);
    $email_error = array("email_error" => "* Email is required.");
    $error = array_merge($error, $email_error);
}
 
if(!empty($_POST['password']))
{
    $password = $_POST['password'];
    $password_data = array("password" => $password);
    $form_data = array_merge($form_data, $password_data);
    $password_error = array("password_error" => "");
    $error = array_merge($error, $password_error);
}
else
{
    $valid = false;
    $password = "";
    $password_data = array("password" => $password);
    $form_data = array_merge($form_data, $password_data);
    $password_error = array("password_error" => "* Password is required.");
    $error = array_merge($error, $password_error);
}
 
if(!empty($_POST['re_password']))
{
    $re_password = $_POST['re_password'];
    $re_password_data = array("re_password" => $re_password);
    $form_data = array_merge($form_data, $re_password_data);
    $re_password_error = array("re_password_error" => "");
    $error = array_merge($error, $re_password_error);
}
else
{
    $valid = false;
    $re_password = "";
    $re_password_data = array("re_password" => $re_password);
    $form_data = array_merge($form_data, $re_password_data);
    $re_password_error = array("re_password_error" => "* Re-Password is required.");
    $error = array_merge($error, $re_password_error);
}
 
if($password != $re_password)
{
 
}
 
if(!empty($_POST['gender']))
{
    $gender = $_POST['gender'];
    $gender_data = array("gender" => $gender);
    $form_data = array_merge($form_data, $gender_data);
    $gender_error = array("gender_error" => "");
    $error = array_merge($error, $gender_error);
}
else
{
    $valid = false;
    $gender = "";
    $gender_data = array("gender" => $gender);
    $form_data = array_merge($form_data, $gender_data);
    $gender_error = array("gender_error" => "* Gender is required.");
    $error = array_merge($error, $gender_error);
}
 
if(!empty($_POST['language']))
{
    $language = $_POST['language'];
    $language_data = array("language" => $language);
    $form_data = array_merge($form_data, $language_data);
    $language_error = array("language_error" => "");
    $error = array_merge($error, $language_error);
}
else
{
    $valid = false;
    $language = "";
    $language_data = array("language" => $language);
    $form_data = array_merge($form_data, $language_data);
    $language_error = array("language_error" => "* Language is required.");
    $error = array_merge($error, $language_error);
}
 
if(!empty($_POST['country']))
{
    $country = $_POST['country'];
    $country_data = array("country" => $country);
    $form_data = array_merge($form_data, $country_data);
    $country_error = array("country_error" => "");
    $error = array_merge($error, $country_error);
}
else
{
    $valid = false;
    $country = "";
    $country_data = array("country" => $country);
    $form_data = array_merge($form_data, $country_data);
    $country_error = array("country_error" => "* Country is required.");
    $error = array_merge($error, $country_error);
}
  
if(!empty($_POST['phone']))
{
    $phone = $_POST['phone'];
    $phone_data = array("phone" => $phone);
    $form_data = array_merge($form_data, $phone_data);
    $phone_error = array("phone_error" => "");
    $error = array_merge($error, $phone_error);
    if(!preg_match('/^\d{10}$/',$phone))
    {
        $phone_error = array("phone_error" => "* Valid phone number format is 0987654321.");
        $error = array_merge($error, $phone_error);
    }
}
else
{
    $valid = false;
    $phone = "";
    $phone_data = array("phone" => $phone);
    $form_data = array_merge($form_data, $phone_data);
    $phone_error = array("phone_error" => "* Phone number is required.");
    $error = array_merge($error, $phone_error);
}
 




 
// if(!empty($_POST['email']))
// {
//     $email = $_POST['email'];
//     $email_data = array("email" => $email);
//     $form_data = array_merge($form_data, $email_data);
//     $email_error = array("email_error" => "");
//     $error = array_merge($error, $email_error);
//     if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
//     {
//         $email_error = array("email_error" => "* Valid emial format is 'abc@xxxx.com'.");
//         $error = array_merge($error, $email_error);
//     }
// }
// else
// {
//     $valid = false;
//     $email = "";
//     $email_data = array("email" => $email);
//     $form_data = array_merge($form_data, $email_data);
//     $email_error = array("email_error" => "* Email is required.");
//     $error = array_merge($error, $email_error);
// }
 
// if(!empty($_POST['password']))
// {
//     $password = $_POST['password'];
//     $password_data = array("password" => $password);
//     $form_data = array_merge($form_data, $password_data);
//     $password_error = array("password_error" => "");
//     $error = array_merge($error, $password_error);
// }
// else
// {
//     $valid = false;
//     $password = "";
//     $password_data = array("password" => $password);
//     $form_data = array_merge($form_data, $password_data);
//     $password_error = array("password_error" => "* Password is required.");
//     $error = array_merge($error, $password_error);
// }
 
// if(!empty($_POST['confirm_pass']))
// {
//     $confirm_pass = $_POST['confirm_pass'];
//     $confirm_pass_data = array("confirm_pass" => $confirm_pass);
//     $form_data = array_merge($form_data, $confirm_pass_data);
//     $confirm_pass_error = array("confirm_pass_error" => "");
//     $error = array_merge($error, $confirm_pass_error);
// }
// else
// {
//     $valid = false;
//     $confirm_pass = "";
//     $confirm_pass_data = array("confirm_pass" => $confirm_pass);
//     $form_data = array_merge($form_data, $confirm_pass_data);
//     $confirm_pass_error = array("confirm_pass_error" => "* Confirm password is required.");
//     $error = array_merge($error, $confirm_pass_error);
// }
 
// if(!empty($password) && !empty($confirm_pass))
// {
//     if($password != $confirm_pass)
//     {
//         $valid = false;
//         $confirm_pass = "";
//         $confirm_pass_data = array("confirm_pass" => $confirm_pass);
//         $form_data = array_merge($form_data, $confirm_pass_data);
//         $confirm_pass_error = array("confirm_pass_error" => "* Confirm password must be same as password field.");
//         $error = array_merge($error, $confirm_pass_error);
//     }
//     else
//     {
//         $valid = true;
//         $confirm_pass = "";
//         $confirm_pass_data = array("confirm_pass" => $confirm_pass);
//         $form_data = array_merge($form_data, $confirm_pass_data);
//         $confirm_pass_error = array("confirm_pass_error" => "");
//         $error = array_merge($error, $confirm_pass_error);
//     }
// }
 
// if($valid == true)
// {
//     include 'include/db.php';

//     mysqli_select_db($conn, $db_name);
    
//     $password = md5($password);
//     $user_activation_key = md5(rand().time());
//     $message = "Please active your account using this link <a href='http://127.0.0.1/mcbank/server/user_activation.php?key=".$user_activation_key."'>http://127.0.0.1/mcbank/server/user_activation.php?key=".$user_activation_key."</a>";
//     $sql = "INSERT INTO user (user_id,user_email,user_password,is_active,activation_key) VALUES (NULL,'$email','$password','0','$user_activation_key')";
//     $query = mysqli_query($conn,$sql);
//     if($query)
//     {
//         require_once 'swiftmailer/lib/swift_required.php';
 
//         // Create the Transport the call setUsername() and setPassword()
//         $transport = Swift_SmtpTransport::newInstance('smtp.gmail.com', 465, 'ssl')
//         ->setUsername('your-email@gmail.com')
//         ->setPassword('your-password')
//         ;
 
//         $mailer = Swift_Mailer::newInstance($transport);
//         // Create the message
//         $message = Swift_Message::newInstance()
//         // Give the message a subject
//         ->setSubject('Verify your email address')
//         // Set the From address with an associative array
//         ->setFrom(array('your-email@your-mail.com' => 'Your Name'))
//         // Set the To addresses with an associative array
//         ->setTo(array($email))
//         // Give it a body
//         ->setBody('Body Message')
//         // And optionally an alternative body
//         ->addPart($message, 'text/html');
//         // Optionally add any attachments
//         $result = $mailer->send($message);
 
//         if(!$result)
//         {
//             echo "Mail successfully not sent.";
//         }
//         else
//         {
//             echo "Mail sent successfully.";
//         }       
//     }
//     else
//     {
 
//     }
// }
// else
// {
    // echo "<pre>";
    // print_r($error);

    $_SESSION['error'] = $error;
    $_SESSION['form_data'] = $form_data;
    header('Location:index.php');
// }
?>