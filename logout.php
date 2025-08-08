<?php
    session_start();
    require_once "classes/Customer.php";

    $cust = new Customer;
    $cust->logout();
    header("location:login.php");
    exit;

?>