<?php
session_start();
include("conn.php");
include 'navbar.php'; 

if (!isset($_SESSION['gv_id'])) {
    header("Location: loginpage.php");
    exit();
}

$gv_id = $_SESSION['gv_id'];

$sql = "SELECT * FROM greenverifier WHERE gv_id='$gv_id'";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['saveBtn'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $update = "UPDATE greenverifier SET 
        name='$name', 
        email='$email', 
        password='$password' 
        WHERE gv_id='$gv_id'";

    if (mysqli_query($con, $update)) {

        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

        echo "<script>alert('Profile updated successfully'); window.location.href='gv-home.php';</script>";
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
    <title>View Profile</title>

    <style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background-color: #f4f4f4;
    }

    .container {
        max-width: 900px;
        width: calc(100% - 40px);
        margin: 40px auto;
        background-color: #fff;
        padding: 24px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.08);
        box-sizing: border-box;
    }

    h2 {
        text-align: center;
        margin-bottom: 24px;
        color: #333;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 14px;
    }

    label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        color: #555;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box;
        background: #fff;
    }

    .actions {
        margin-top: 18px;
        display: flex;
        justify-content: center;
    }

    .actions button {
        padding: 12px 20px;
        background-color: #8ceaa0e4;
        color: black;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        min-width: 120px;
    }

    .actions button:hover {
        background-color: #518f3f;
        color: white;
    }

    @media screen and (max-width: 640px) {
        .container {
            width: calc(100% - 20px); 
            margin: 20px auto;       
            padding: 16px;        
        }

        h2 {
            font-size: 20px;          
        }

        .form-grid {
            gap: 10px;                
        }

        label {
            font-size: 14px;     
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            padding: 8px;   
            font-size: 14px;
        }

        .actions button {
            width: 100%;   
            font-size: 14px;
            padding: 10px;
        }
    }

    </style>
</head>

<body>
    <div class="container">
        <h2>View Profile</h2>
        <form method="post">
            <div class="form-grid">
                <div>
                    <label>Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                </div>

                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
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
</body>
</html>