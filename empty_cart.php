<?php
session_start();
require_once "userguard.php";
require_once "classes/Customer.php";

$guest = new Customer;

$guest->empty_cart($_SESSION['custonline']);
$_SESSION['custmessage'] = "Your cart is now empty";
header("location: showcart.php");
exit;





?>