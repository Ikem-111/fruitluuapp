<?php
session_start();
require_once "admin_guard.php";
require_once "classes/Admin.php";

$a = new Admin;
$id = isset($_GET['id'])?$_GET['id']:0;


if($id==0){
    $_SESSION['adminerror'] = "Missing Parameter";
    header("location:admin.php");
    exit;
}
$response = $a->delete_product($id);
header("location:admin.php");
exit;

?>