<?php
session_start();
require_once "userguard.php";
require_once "classes/Customer.php";

$cust = new Customer;
$deets = $cust->get_customer($_SESSION['custonline']);
$locations = $cust->get_locations(); // Fetch all Lagos locations from DB

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    if (!empty($address) && !empty($phone)) {
        $updated = $cust->update_contact($_SESSION['custonline'], $address, $phone);
        if ($updated) {
            header("location: payment.php"); // Proceed to payment page
            exit;
        } else {
            $error = "Failed to update address and phone.";
        }
    } else {
        $error = "Please enter both address and phone number.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Enter Address & Phone</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
</head>
<body>
    <div class="container mt-5">
        <h3>Hello, <?php echo $deets['cust_fname']; ?>. Please enter your details before payment.</h3>

        <?php if (isset($error)) { echo "<p class='alert alert-danger'>$error</p>"; } ?>

        <form method="post">
            <div class="mb-3">
                <label for="address">Select Shipping Address</label>
                <select name="address" id="address" class="form-control" required>
                    <option value="">-- Select a location in Lagos --</option>
                    <?php foreach ($locations as $loc): ?>
                        <option value="<?php echo $loc['location_id']; ?>"
                            <?php if ($deets['cust_address'] == $loc['location_id']) echo 'selected'; ?>>
                            <?php echo $loc['location_name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="phone">Phone Number</label>
                <input type="text" name="phone" id="phone" class="form-control" value="<?php echo $deets['cust_phone'] ?? ''; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Proceed to Payment</button>
        </form>
    </div>
</body>
</html>
<!-- 
If cust_phone in your database is showing a single digit (like an ID), it's likely that in your update_contact method, you're saving the location_id (address) into the phone field by mistake. 
Check your update_contact method in Customer.php to ensure the parameters are being saved to the correct columns.
-->