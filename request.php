<?php 
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])) {
    die("You must be logged in to send a request.");
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $property_type = mysqli_real_escape_string($con, $_POST['property_type']);
    $budget = mysqli_real_escape_string($con, $_POST['budget']);
    $message = mysqli_real_escape_string($con, $_POST['message']);

    $query = "INSERT INTO requests (user_id, name, email, phone, property_type, budget, message) 
              VALUES ('$user_id', '$name', '$email', '$phone', '$property_type', '$budget', '$message')";

    if(mysqli_query($con, $query)) {
        echo "<script>alert('Request sent successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error sending request. Try again later.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Real Estate</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<?php include("include/header.php"); ?>

<div class="container mt-5">
    <h2 class="text-center">Submit Your Request</h2>
    <form action="request.php" method="POST">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Property Type</label>
            <select name="property_type" class="form-control" required>
                <option value="Apartment">Apartment</option>
                <option value="House">House</option>
                <option value="Land">Land</option>
            </select>
        </div>
        <div class="form-group">
            <label>Budget</label>
            <input type="text" name="budget" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Additional Message</label>
            <textarea name="message" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send Request</button>
    </form>
</div>

<?php include("include/footer.php"); ?>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
