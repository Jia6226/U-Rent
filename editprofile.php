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

if (isset($_POST['saveBtn'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $password = $_POST['password'];

    $update = "UPDATE user SET 
        username='$username', 
        email='$email', 
        phone_number='$phone_number', 
        address='$address', 
        password='$password' 
        WHERE user_id='$user_id'";

    if (mysqli_query($con, $update)) {
        echo "<script>alert('Profile updated successfully'); window.location.href='userdashboard.php';</script>";
    } else {
        echo "<script>alert('Update failed');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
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

        /* Save button */
        .profile-card button {
        margin-top: 24px;
        width: 100%;
        padding: 12px;
        background-color: #518f3f;
        color: white;
        font-size: 1rem;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.3s ease;
        }

        .profile-card button:hover {
        background-color: #3d6f2d;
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

        .profile-card input,
        .profile-card button {
            font-size: 0.95rem;
            padding: 10px;
        }
        }
    </style>
</head>

<body>
    <div class="profile-card">
        <h2>Edit Profile</h2>
        <form method="post">
            <div class="form-grid">
                <div>
                    <label>Username</label>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($row['username']); ?>" required>
                </div>

                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
                </div>

                <div>
                    <label>Phone</label>
                    <input type="text" name="phone_number" value="<?php echo htmlspecialchars($row['phone_number'] ?? ''); ?>">
                </div>

                <div>
                    <label>Address</label>
                    <input type="text" name="address" value="<?php echo htmlspecialchars($row['address'] ?? ''); ?>">
                </div>

                <div class="full">
                    <label>Password</label>
                    <input type="password" name="password" value="<?php echo htmlspecialchars($row['password']); ?>" required>
                </div>
            </div>

            <div class="actions">
                <button type="submit" name="saveBtn">Save</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>

