<?php
session_start();
include("conn.php");

$sql = "SELECT * FROM admin WHERE admin_id='" . mysqli_real_escape_string($con, $_SESSION['admin_id']) . "'";
$result = mysqli_query($con, $sql);
$admin = mysqli_fetch_assoc($result);

$admin_name = $admin['name'];
$admin_id = $admin['admin_id'];
$admin_email = $admin['email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="UTF-8">
  <title>URent - Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="navbar.css">
  <style>
    body {
      font-family: "Playfair Display", serif;
      margin: 0;
      padding: 0;
      background: url('background.jpg?v=2') no-repeat center center fixed;
      background-size: cover;
    }

    /* Dashboard-specific styles */
    .container {
      max-width: 1200px;
      margin: 160px auto 40px; /* space below fixed navbar */
      padding: 40px;
      background-color: var(--cream-color);
      border-radius: 15px;
      border: 3px solid var(--dark-green-color);
      box-shadow: 0 15px 35px rgba(0,0,0,0.3);
    }

    .welcome-box {
      background-color: var(--green-color);
      color: var(--cream-color);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      margin-bottom: 40px;
      text-align: center;
    }

    .welcome-box h2 {
      margin: 0;
      font-size: 2.8rem;
      font-weight: 700;
    }

    .profile-box {
      background-color: var(--mint-green-color);
      padding: 45px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      margin-bottom: 60px;
    }

    .profile-info h3 {
      margin: 0;
      font-size: 2rem;
      color: var(--dark-green-color);
    }

    .profile-info p {
      margin: 10px 0 0;
      font-size: 1.3rem;
      color: #555;
    }

    .quick-access-wrapper {
      background-color: var(--mint-green-color);
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      margin-bottom: 60px;
    }

    .quick-access-wrapper h3 {
      font-size: 2rem;
      color: var(--dark-green-color);
      margin-bottom: 30px;
      text-align: left;
      font-weight: bold;
    }

    .quick-access {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 35px;
      justify-content: center;
    }

    .card {
      background: var(--cream-color);
      padding: 40px;
      border-radius: 8px;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
      justify-content: center;
      height: 340px;
    }

    .card h3 {
      font-size: 1.8rem;
      margin-bottom: 10px;
      color: var(--dark-green-color);
      text-align: center;
    }

    .card p {
      font-size: 1.2rem;
      margin-bottom: 20px;
      text-align: center;
      color: #333;
    }

    .card a {
      font-size: 1rem;
      padding: 12px 18px;
      background: var(--green-color);
      color: white;
      text-decoration: none;
      border-radius: 4px;
      margin: 0 auto;
      transition: 0.3s ease;
    }

    @media screen and (max-width: 640px) {
      body {
        padding: 0;
        margin: 0;
      }

      .container {
        margin: 120px 10px 30px;
        padding: 20px;
        grid-template-columns: 1fr;
        grid-gap: 15px;
      }

      .welcome-box h2 {
        font-size: 2rem;
      }

      .profile-box {
        padding: 30px;
      }

      .profile-info h3 {
        font-size: 1.6rem;
      }

      .profile-info p {
        font-size: 1.1rem;
      }

      .quick-access-wrapper {
        padding: 20px;
      }

      .quick-access-wrapper h3 {
        font-size: 1.6rem;
        text-align: center;
      }

      .quick-access {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .card {
        height: auto;
        padding: 30px 20px;
      }

      .card h3 {
        font-size: 1.5rem;
      }

      .card p {
        font-size: 1rem;
      }

      .card a {
        font-size: 0.9rem;
        padding: 10px 14px;
      }
    }
  </style>
</head>
<body>
  <!-- Shared Navigation Bar -->
  <?php include("navbar.php"); ?>


  <!-- Admin Dashboard -->
  <div class="container">
    <div class="welcome-box">
      <h2>Welcome to URent Admin Dashboard!</h2>
    </div>

    <div class="profile-box">
      <div class="profile-info">
        <h3><?php echo $admin_name; ?></h3>
        <p>ID: <?php echo $admin_id; ?></p>
        <p>Email: <?php echo $admin_email; ?></p>
      </div>
    </div>

    <div class="quick-access-wrapper">
      <h3>Quick Access:</h3>
      <div class="quick-access">
        <div class="card">
          <h3>Manage Users</h3>
          <p>View, Edit, and Manage User Accounts!</p>
          <a href="ManageUsers.php">Go to Users</a>
        </div>
        <div class="card">
          <h3>Manage Items</h3>
          <p>Track and Update Rental Items!</p>
          <a href="manage_items.php">Go to Items</a>
        </div>
        <div class="card">
          <h3>Create Challenges</h3>
          <p>Design New Challenges for Users!</p>
          <a href="create_challenge.php">Go to Challenges</a>
        </div>
        
      </div>
    </div>
  </div>

  <script src="navbar.js"></script>
</body>
</html>
