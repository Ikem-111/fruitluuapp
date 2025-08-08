

<?php
session_start();
require_once "../classes/sanitize.php";
require_once "../classes/Customer.php";


if (isset($_POST['btnlogin'])) {
    $em = $_POST['email'];
    $pass = $_POST['password'];

    $login = new Customer; 
    $user = $login->login_customer($em, $pass);

    if ($user) {
        $_SESSION['custonline'] = $user['cust_id'];
        $_SESSION['cust_name'] = $user['cust_fname'];
        header("Location: ../shop.php");
        exit;
    } else {
        $_SESSION['custerror'] = "Invalid email or password.";
        header("Location: ../login.php");
        exit;
    }
}
?>
