<?php
session_start();
require_once "../classes/utility.php";
require_once "../classes/Customer.php";
if (isset($_POST["btn"])) {
   // retrive all form values and sanitize
   $fname = sanitize($_POST["fullname"]);
    $email = sanitize($_POST["email"]);
   
     $cust_id = $_SESSION["custonline"];

     
   //retrieve the file details
   $filename =  $_FILES["dp"]["name"];
   $filetmp = $_FILES["dp"]["tmp_name"];
   $filesize = $_FILES["dp"]["size"];
   $fileerror = $_FILES["dp"]["error"];
   if ($fileerror > 0) {
            $_SESSION['custerror'] = "Please provide an image";
            header("location:../settings.php");
            exit;
   }
   if ($filesize > 1020 * 1024 * 5) {
            $_SESSION['custerror'] = "Picture file is too large";
            header("location:../settings.php");
            exit;
   }

   // to do : validate image type 

   //give the image unique name 
   $cust_dp = "fruitluu". "_" . time(). "_" . $filename;
   //upload the file to the server 
   $res = move_uploaded_file($filetmp, "../admin/uploads/$cust_dp");
   //call amethod that accepts all the details and update in db
   if($res){
        $c = new Customer;
        $respone = $c->update_customer_detail($cust_id, $fname, $email, $cust_dp);
        if ($respone) {
            $_SESSION['custmessage'] = "Profile Update successfully";
            header("location:../settings.php");
            exit;
        } else {
            $_SESSION['custerror'] = "Unable to update your profile. Try again later";
            header("location:../settings.php");
            exit;
        }
        
   }else {
            $_SESSION['custerror'] = "Unable to upload picture now";
            header("location:../settings.php");
            exit;
   }
}


?>