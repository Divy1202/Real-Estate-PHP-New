<?php
session_start();
include 'config.php'; // Database connection file

// Check if agent ID is set
if (!isset($_GET['id']) || empty($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Agent ID not provided or invalid.');
}
$agent_id = intval($_GET['id']);

// Fetch agent details
$query = $conn->prepare("SELECT * FROM user WHERE id = ? AND utype = 'agent'");
$query->bind_param("i", $agent_id);
$query->execute();
$result = $query->get_result();
$agent = $result->fetch_assoc();

if (!$agent) {
    die('Agent not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
    .profile-container {
    width: 50%;
    margin: auto;
    text-align: center;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 10px;
    box-shadow: 2px 2px 12px rgba(0, 0, 0, 0.2);
}

.profile-pic {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 10px;
}

h1 {
    font-size: 24px;
    margin: 10px 0;
}

p {
    font-size: 18px;
    color: #555;
}

    </style>
<body>
    <div class="profile-container">
        <img src="uploads/<?php echo htmlspecialchars($agent['profile_picture']); ?>" alt="Profile Picture" class="profile-pic">
        <h1><?php echo htmlspecialchars($agent['name']); ?></h1>
        <p>Email: <?php echo htmlspecialchars($agent['email']); ?></p>
        <p>Phone: <?php echo htmlspecialchars($agent['phone']); ?></p>
        <p>Experience: <?php echo htmlspecialchars($agent['experience']); ?> years</p>
        <p>Specialties: <?php echo htmlspecialchars($agent['specialties']); ?></p>
    </div>
</body>
</html>
