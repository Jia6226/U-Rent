<?php
include("conn.php");

if (isset($_GET['id'])) {
    $repair_id = $_GET['id'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['new_image'])) {
        $image_name = $_FILES['new_image']['name'];
        $image_tmp = $_FILES['new_image']['tmp_name'];
        $image_size = $_FILES['new_image']['size'];
        $image_type = $_FILES['new_image']['type'];

        $allowed_types = ['image/jpeg', 'image/png'];
        $max_size = 2 * 1024 * 1024; // 2MB

        if (!in_array($image_type, $allowed_types)) {
            echo "<script>alert('❌ Only JPG and PNG allowed'); window.history.back();</script>";
            exit;
        }
        if ($image_size > $max_size) {
            echo "<script>alert('❌ File must be < 2MB'); window.history.back();</script>";
            exit;
        }

        // 查找旧图片
        $query = "SELECT image FROM repair WHERE repair_id = ?";
        $stmt = $con->prepare($query);
        $stmt->bind_param("s", $repair_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row && $row['image'] != 'default.jpg') {
            $old_path = "repair/" . $row['image'];
            if (file_exists($old_path)) {
                unlink($old_path);
            }
        }

        // 保存新图片
        $target_path = "repair/" . basename($image_name);
        move_uploaded_file($image_tmp, $target_path);

        // 更新数据库
        $update = "UPDATE repair SET image = ? WHERE repair_id = ?";
        $stmt = $con->prepare($update);
        $stmt->bind_param("ss", $image_name, $repair_id);
        $stmt->execute();

        echo "<script>alert('Image replaced successfully!'); window.location.href='repairZone.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Replace Image</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-image: url("tree.jpg");
      background-size: cover;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 500px;
      margin: 60px auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      text-align: center;
    }

    h2 {
      color: #333;
      margin-bottom: 20px;
    }

    input[type="file"] {
      display: block;
      margin: 20px auto;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      width: 80%;
      cursor: pointer;
    }

    button {
      background: #28a745;
      color: #fff;
      border: none;
      padding: 12px 20px;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .btn-return {
      background-color: #dc3545; /* Bootstrap 的红色 */
      color: #fff;
      border: none;
      padding: 12px 20px;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .btn-return:hover {
      background-color: #c82333; /* hover 时更深的红色 */
    }

    button:hover {
      background: #218838;
    }

    .note {
      margin-top: 15px;
      font-size: 14px;
      color: #666;
    }

    @media (max-width: 600px) {
      #container {
        padding: 20px;
      }
      .button-container {
        flex-direction: column;
      }
      .button-container button {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Replace Image for Repair ID: <?php echo htmlspecialchars($_GET['id']); ?></h2>
    <form method="POST" enctype="multipart/form-data">
      <input type="file" name="new_image" accept="image/png, image/jpeg" required>
      <button type="button" class="btn-return" onclick="window.location.href='repairZone.php'">Return</button>
      <button type="submit">Replace</button>
    </form>
    <p class="note">Allowed formats: JPG, PNG • Max size: 2MB</p>
  </div>
</body>
</html>