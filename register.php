<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>

    <style>
      body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background-image: url("https://d2908q01vomqb2.cloudfront.net/77de68daecd823babbb58edb1c8e14d7106e83bb/2024/02/16/Sustainability-Adobe-2024-2-1260x630.png");
        background-size:cover;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100vh;
        position: relative;
      }

      body::before{
        content: "";
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-color: white;
        opacity: 0.35;
        z-index: -1;
      }

      .header {
        position: absolute;
        top: 20px;
        left: 20px;
        font-size: 25px;
        font-weight: bold;
        color: #333;
        display: flex;
        align-items: center;
        gap: 10px;
      }

      .header img{
        height: 40px;
      }

      .box {
        width: 90%;
        max-width: 360px;
        padding: 40px 30px;
        background-color: #d4f7dc;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
        border-radius: 10px;
        text-align: center;
        margin: auto;
      }

      .box h3 {
        margin-bottom: 10px;
        font-size: 22px;
        color: #333;
      }

      .box input[type="text"],
      .box input[type="email"],
      .box input[type="password"] {
        width: 85%;
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
      }

      .box button {
        width: 100%;
        padding: 12px;
        background-color: #28a745; /* Green */
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        margin-top: 10px;
      }

      .box button:hover {
        background-color: #218838;
      }

      .box button:first-of-type {
        margin-right: 10px;
    }
    </style>
</head>

<body>
    <div class="header">
        <img src="urent logo.png" alt="Urent logo">
        Urent
    </div>

    <form class="box" method="post">
        <h3>User Registration</h3>
        <label>Name</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email Address</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit" name="regBtn">Register</button>
        <button type="reset">Reset</button>
    </form>

     <?php
        if (isset($_POST['regBtn'])){
            include("conn.php");

            // Check if email already exists
            $sql = "SELECT * FROM user WHERE email = '$_POST[email]'";
            $result = mysqli_query($con, $sql);
            $rowcount = mysqli_num_rows($result);

            if ($rowcount > 0){
                echo "<script>alert('Email already registered. Please use another email')</script>";
            } else {
                // Generate new user_id
                $sql = "SELECT MAX(user_id) AS max_id FROM user";
                $result = mysqli_query($con, $sql);
                $row = mysqli_fetch_assoc($result);

                if ($row['max_id']){
                    // Extract number part (e.g., TP0005 → 5)
                    $num = intval(substr($row['max_id'], 2));
                    $num++;
                    $new_id = "TP" . str_pad($num, 4, "0", STR_PAD_LEFT);
                } else {
                    // First user
                    $new_id = "TP0001";
                }

                // Insert new user
                $sql = "INSERT INTO user (user_id, username, email, password) 
                        VALUES ('$new_id', '$_POST[name]', '$_POST[email]', '$_POST[password]')";

                if (mysqli_query($con,$sql)){
                    echo "<script>alert('Successfully registered'); window.location.href = 'loginpage.php';</script>";
                } else {
                    die(mysqli_error($con));
                }
            }
        }
    ?>

</body>
</html>