<?php
session_start();
include("conn.php");
include 'navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: loginpage.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM user WHERE user_id='$user_id'";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Profile</title>

    <style>
        body {
            margin: 0;
            background-color: #f4f4f4;    
        }

        /* Container for the form card */
        .profile-card {
        max-width: 85%;
        background-color: #fff;
        margin: 20px auto 40px;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        /* Title */
        .profile-card h2 {
        text-align: center;
        font-size: 1.8rem;
        color: #2f4F2F;
        margin-top: 0;
        margin-bottom: 24px;
        }

        /* Labels */
        .profile-card label {
        display: block;
        margin-top: 16px;
        font-weight: 600;
        color: #518f3f;
        font-size: 1rem;
        }

        /* Inputs */
        .profile-card input[type="text"],
        .profile-card input[type="email"],
        .profile-card input[type="password"],
        .profile-card input[type="tel"] {
        width: 100%;
        padding: 12px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 1rem;
        background-color: #F8FAF6;
        }

        /* Mobile adjustments */
        @media screen and (max-width: 640px) {
        .profile-card {
            margin: 20px auto 20px; 
            padding: 20px;
        }

        .profile-card h2 {
            margin-top: 0;
            font-size: 1.4rem;
        }

        .profile-card label {
            font-size: 0.95rem;
        }
        }
    </style>
</head>

<body>
    <div class="profile-card">
        <h2>Profile Details</h2>

        <label>Username</label>
        <p><?php echo $row['username']; ?></p>

        <label>Email</label>
        <p><?php echo $row['email']; ?></p>

        <label>Phone</label>
        <p><?php echo $row['phone_number']; ?></p>

        <label>Address</label>
        <p><?php echo $row['address']; ?></p>

        <label>Password</label>
        <p>********</p> 
    </div>
</body>
</html>