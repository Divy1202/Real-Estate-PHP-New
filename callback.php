Share


You said:
<?php
require 'vendor/autoload.php';
require 'config.php';
session_start();

$client = new Google\Client();
$client->setClientId('618048551181-rnu832tnb5k3gn2e4mvd80prtbrdv1ou.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/Real-Estate-php/'); // URL of callback page
$client->addScope('email');
$client->addScope('profile');

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token);

    $oauth = new Google\Service\Oauth2($client);
    $google_account_info = $oauth->userinfo->get();

    // Save user info in the session
    $google_id = $google_account_info->id;
    $_SESSION['uemail'] = $google_account_info->email;
    $_SESSION['uname'] = $google_account_info->name;
    $uimage = $google_account_info->picture;

    $_SESSION['google_id'] = $google_id;
    $_SESSION['uemail'] = $email;
    $_SESSION['uname'] = $name;
    $_SESSION['uimage'] = $uimage;

    // Redirect to the index page
    header('Location: index.php');
    exit();
}