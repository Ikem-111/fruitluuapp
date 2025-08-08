<?php
session_start();
// require_once "userguard.php";
require_once "classes/Customer.php";
require_once "classes/Payment.php";

$cust = new Customer;
$pay = new Payment;

// Get reference from Paystack callback URL
if (!isset($_GET['reference'])) {
    echo "Payment reference not found!";
    exit;
}

$ref = $_GET['reference'];

// Verify payment with Paystack API
$response = $pay->paystack_verify_step2($ref);

// Debug the API response
// echo "<pre>";
// print_r($response);
// echo "</pre>";

if ($response && $response->status == true) {
    $trx_status = $response->data->status;
    $trx_ref = $response->data->reference;

    // Fetch the payment details from DB using the reference
    $sql = "SELECT * FROM payment WHERE pay_ref = ?";
    $stmt = $pay->getConn()->prepare($sql);
    $stmt->execute([$trx_ref]);
    $payment = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($payment) {
        $orderid = $payment['pay_orderid'];

        // Fetch order details to get the customer ID
        $sql2 = "SELECT * FROM orders WHERE order_id = ?";
        $stmt2 = $pay->conn->prepare($sql2);
        $stmt2->execute([$orderid]);
        $order = $stmt2->fetch(PDO::FETCH_ASSOC);

        $custid = $order['order_custid'];

        if ($trx_status == "success") {
            $pay->update_payment($trx_ref, "paid", json_encode($response));
            
            // Empty the user's cart
            $cust->empty_cart($custid);

            $_SESSION['custmessage'] = "Payment Successful. Ref: $trx_ref";
            header("location:profile.php");
            exit;
        } else {
            $pay->update_payment($trx_ref, "failed", json_encode($response));
            $_SESSION['custerror'] = "Payment Failed. Please try again.";
            header("location:showcart.php");
            exit;
        }
    } else {
        echo "Payment record not found.";
    }
} else {
    echo "Failed to verify transaction with Paystack.";
}
?>
