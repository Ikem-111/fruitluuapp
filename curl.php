<?php
$fields = [
    'email' => "test@example.com",
    'amount' => 5000,
    'reference' => uniqid("WAP"),
    'callback_url' => 'http://localhost/fruitluu!!!!!/paylanding.php'
];

$headers = [
    'Content-Type: application/json',
    "Authorization: Bearer sk_test_590785df949a5fbee14bbca51261e811b03e3d1d" // Use your secret key here
];

$ch = curl_init("https://api.paystack.co/transaction/initialize");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);

if ($response === false) {
    echo "cURL Error: " . curl_error($ch);
} else {
    echo "Paystack Response: <pre>";
    print_r(json_decode($response, true));
    echo "</pre>";
}

curl_close($ch);
?>
