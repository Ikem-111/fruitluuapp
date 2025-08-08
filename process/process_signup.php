<?php
session_start();
require_once"../classes/sanitize.php";
require_once"../classes/Customer.php";
$signup=new Customer;


if(isset($_POST['btnsignup'])){
    $fn=sanitize(($_POST['fullname']));
    $em=sanitize(($_POST['email']));
    $pass=sanitize(($_POST['password']));
    
    if(empty($fn)||empty($em)||empty($pass)){
        $_SESSION['custerror']="All fields are required ";
        header('location:../signup.php');
        exit;
    }elseif($signup->fetch_email($em)==true){

            $_SESSION['custerror']='Email Already Exist , Login to Continue';
            header('location:../signup.php');
            exit;

        }else{ 
       
$done = $signup->insert_customer($fn, $em, $pass);

if ($done) {
    $_SESSION['custmsg'] = 'Your account has been created. You can now log in.';
    header('Location: ../login.php');
    exit;
} else {
    // Show the actual DB error if set
    if (isset($_SESSION['adminerror'])) {
        echo "<p style='color:red'>" . $_SESSION['adminerror'] . "</p>";
    }

    $_SESSION['custerror'] = 'Something went wrong. Registration failed!!';
    header('Location: ../signup.php');
    exit;
}
        }
    }



?>