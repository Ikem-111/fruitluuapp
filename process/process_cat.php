<?php
session_start();
require_once "../userguard.php";
require_once "../classes/Customer.php";

$cust = new Customer;

if (isset($_POST['btn'])) {
    $product_id = $_POST['product_id'];
    $cust_id = $_SESSION['custonline'];
    $productname = $_POST['productname'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1; // <- Fix Here

    $check = $cust->check_item($product_id, $cust_id);

    if ($check) {
        $_SESSION['custmessage'] = "$productname is already in cart. Quantity Updated.";
    } else {
        $_SESSION['custmessage'] = "$productname added to cart.";
    }

    $rsp = $cust->add_to_cart($cust_id, $product_id, $quantity);  // Pass quantity here

    header("location:../shop.php
    ");
    exit;
} else {
    $_SESSION['custerror'] = "Select an item to add to cart.";
    header("location:../showcart.php");
    exit;
}
?>
