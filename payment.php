<?php
session_start();
require_once "userguard.php";
require_once "classes/Customer.php";
require_once "classes/Payment.php";
$cust = new Customer;
$pay = new Payment;

$orderid = $cust->create_my_order($_SESSION['custonline']);
if (!$orderid) {
    die("Order Creation Failed");
}

$_SESSION['orderid'] = $orderid;
$payref = uniqid("WAP");
$_SESSION['ref'] = $payref;

$deets = $cust->get_customer($_SESSION['custonline']);
$order_deets = $cust->get_order($orderid);

$email = $deets['cust_email'];
$amount = $order_deets['order_totalamt'];

$rsp = $cust->insert_payment($orderid, $_SESSION['custonline'], $payref);

$payresponse = $pay->paystack_initialize_step1($email, $amount, $payref);

if ($payresponse && $payresponse->status == true) {
    $auth_url = $payresponse->data->authorization_url;
    header("Location: $auth_url");
    exit;
} else {
    echo "<pre>";
    print_r($payresponse);
    echo "</pre>";
    die("Paystack Initialization Failed.");
}
