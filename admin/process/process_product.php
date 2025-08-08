<?php
session_start();
require_once "../admin_guard.php";
require_once "../classes/Admin.php";

$admin = new Admin;

if(isset($_POST["btn"])){
    $productname = $_POST['productname'];
    $cost = $_POST['cost'];
     $status = $_POST['status'];
     $text=$_POST['text'];
  
    $picture = $_FILES['picture'];
    //validate 
    if(empty(trim($productname)) || empty(trim($cost))|| empty(trim($text))){
       $_SESSION['adminerror'] = "The gift name, cost price and description must be provided";
       header("location:../addproduct.php");
        exit;
    }

    if($picture["name"] == ""){
         $_SESSION['adminerror'] = "Please Select a File To Upload";
        header("location:../addproduct.php");
        exit;
    }

     if($picture["size"] > (1024*1024*32)){ //32 mb
         $_SESSION['adminerror'] = "File is too Large! Max of 32mb";
        header("location:../addproduct.php");
        exit;
    }

    $extension = pathinfo($picture['name'], PATHINFO_EXTENSION);
    $allowed = ["png","jpg","jpeg","gif"];
    if(!in_array($extension,$allowed) ){
         $_SESSION['adminerror'] = "The file type must be png,jpg,jpeg or gif"; 
        header("location:../addproduct.php");
        exit;
    }
    //give the file a name + extension
  $productname = $_POST['productname'];
$cost = $_POST['cost'];
$status = $_POST['status'];
$picture = $_FILES['picture'];
$text=$_POST['text'];

// Extract extension
$extension = pathinfo($picture['name'], PATHINFO_EXTENSION);
$newname = uniqid() . ".$extension";
$destination = "../uploads/$newname";

// Upload the file
if (move_uploaded_file($picture['tmp_name'], $destination)) {
    // Save to DB using new filename
    $response = $admin->insert_product($productname, $cost, $newname, $status,$text);

    if ($response) {
        $_SESSION['adminsuccess'] = "Product Added Successfully";
        header("Location: ../admin.php");
        exit;
    } else {
        $_SESSION['adminerror'] = "Failed to insert product";
        header("Location: ../../addproduct.php");
        exit;
    }
} else {
    $_SESSION['adminerror'] = "Failed to upload image";
    header("Location: ../../addproduct.php");
    exit;
}



}else{
    $_SESSION['adminerror'] = "Complete the form";
    header("location:../addproduct.php");
    exit;
}


?>