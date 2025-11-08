<?php
require 'vendor/autoload.php';

use PayPal\Api\Payment;
use PayPal\Api\PaymentExecution;
use PayPal\Rest\ApiContext;
use PayPal\Auth\OAuthTokenCredential;

session_start(); // Start session to get stored values

// ✅ Database Connection
$conn = new mysqli("localhost", "root", "", "realestate_db");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// ✅ PayPal API credentials
$apiContext = new ApiContext(
    new OAuthTokenCredential(
        'Abo8aBB1VL73BvWsRsX3RaRyQ3dbZVlyl4z-rTNyICpihDACviSAKBmHkYCYG00ZFSolAfCcz7-XfiKb',  // Replace with Live or Sandbox Client ID
        'ELKx6Fh6B0Ls313Ywz2wpBD58O6F7WEy-9VwAwAwoyH5mNDqtOwqmueWsE8GZpfo7S_gTnQbkU4bCbmK' // Replace with Live or Sandbox Secret
    )
);

// ✅ Check if PayPal returned payment ID & Payer ID
if (!isset($_GET['paymentId'], $_GET['PayerID'])) {
    die("Payment failed. Missing data.");
}

$paymentId = $_GET['paymentId'];
$payerId = $_GET['PayerID'];

try {
    // ✅ Execute the PayPal Payment
    $payment = Payment::get($paymentId, $apiContext);
    $execution = new PaymentExecution();
    $execution->setPayerId($payerId);
    
    $result = $payment->execute($execution, $apiContext);

    // ✅ Get Payment Details
    $payerName = $result->getPayer()->getPayerInfo()->getFirstName() . " " . $result->getPayer()->getPayerInfo()->getLastName();
    $payerEmail = $result->getPayer()->getPayerInfo()->getEmail();
    $paymentStatus = $result->getState();
    $paymentAmount = $_SESSION['price'] ?? '0';
    $propertyId = $_SESSION['pid'] ?? 'Unknown';

    // ✅ Fetch Property Name
    $query = $conn->prepare("SELECT name FROM property WHERE id = ?");
    $query->bind_param("i", $propertyId);
    $query->execute();
    $result = $query->get_result();
    $row = $result->fetch_assoc();
    $propertyName = $row['name'] ?? 'Unknown Property';

    // ✅ Save Payment in Database
    $stmt = $conn->prepare("INSERT INTO payments (payment_id, payer_id, payer_name, payer_email, item_id, item_name, currency, amount, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssssssss", $paymentId, $payerId, $payerName, $payerEmail, $propertyId, $propertyName, "USD", $paymentAmount, $paymentStatus);
    
    if ($stmt->execute()) {
        echo "✅ Payment successful! Thank you for purchasing <b>$propertyName</b>.";
    } else {
        echo "⚠️ Error saving payment.";
    }

    $stmt->close();
    $conn->close();

} catch (Exception $ex) {
    die("Payment failed: " . $ex->getMessage());
}
?>
