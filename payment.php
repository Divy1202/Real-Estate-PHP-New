<?php
session_start();
require 'vendor/autoload.php';
require 'config.php'; 

if (!empty($_POST['pid']) && is_numeric($_POST['pid'])) {
    $pid = $_POST['pid'];

    $query = $conn->prepare("SELECT price FROM property WHERE pid = ?");
    $query->bind_param("i", $pid);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $price = (float) $row['price']; 

        $_SESSION['price'] = $price;
        $_SESSION['pid'] = $pid;

        // Generate a unique order ID (example)
        $_SESSION['order_id'] = uniqid('order_', true); 

    } else {
        die("Error: Property not found."); // User-friendly message
    }
} else {
    die("Error: Invalid Property ID."); 
}

use PayPal\Api\Payer;
use PayPal\Api\Amount;
use PayPal\Api\Transaction;
use PayPal\Api\Payment;
use PayPal\Api\RedirectUrls;
use PayPal\Rest\ApiContext;
use PayPal\Auth\OAuthTokenCredential;

// Replace with your actual credentials
$apiContext = new ApiContext(
    new OAuthTokenCredential(
        'Abo8aBB1VL73BvWsRsX3RaRyQ3dbZVlyl4z-rTNyICpihDACviSAKBmHkYCYG00ZFSolAfCcz7-XfiKb', 
        'ELKx6Fh6B0Ls313Ywz2wpBD58O6F7WEy-9VwAwAwoyH5mNDqtOwqmueWsE8GZpfo7S_gTnQbkU4bCbmK'
    )
);

$payer = new Payer();
$payer->setPaymentMethod('paypal');

$amount = new Amount();
$amount->setTotal($price); 
$amount->setCurrency('USD'); 

$transaction = new Transaction();
$transaction->setAmount($amount)
            ->setDescription("Payment for Property ID: " . $pid . ", Order ID: " . $_SESSION['order_id']); // Include order ID

$redirectUrls = new RedirectUrls();
$redirectUrls->setReturnUrl("http://localhost/Real-Estate-Php/success.php")
            ->setCancelUrl("http://localhost/Real-Estate-Php/cancel.php"); 

$payment = new Payment();
$payment->setIntent('sale')
        ->setPayer($payer)
        ->setTransactions([$transaction])
        ->setRedirectUrls($redirectUrls);

try {
    $payment->create($apiContext);
    header("Location: " . $payment->getApprovalLink());
    exit();
} catch (Exception $ex) {
    error_log("PayPal Error: " . $ex->getMessage()); // Log the error
    die("Payment failed. Please try again later."); // User-friendly message
}
?>
