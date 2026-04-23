<?php
session_start();
include("conn.php");
include("id.php");

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['project_title'])) {
    $repair_id = generateId($con, "RE", "repair", "repair_id");
    $title = $_POST['project_title'];
    $desc = $_POST['description'];

    
    $image_name = $_FILES['image']['name'] ?? 'default.jpg';
    $image_tmp = $_FILES['image']['tmp_name'] ?? '';
    $image_size = $_FILES['image']['size'] ?? 0;
    $image_type = $_FILES['image']['type'] ?? '';

    $allowed_types = ['image/jpeg', 'image/png'];
    $max_size = 2 * 1024 * 1024; // 2MB

    if (!empty($image_tmp)) {
        if (!in_array($image_type, $allowed_types)) {
            echo "<script>alert('Only JPG and PNG files are allowed.'); window.history.back();</script>";
            exit;
        }
        if ($image_size > $max_size) {
            echo "<script>alert('File size must be less than 2MB.'); window.history.back();</script>";
            exit;
        }
        $target_path = "repair/" . basename($image_name);
        move_uploaded_file($image_tmp, $target_path);
    }

    $insert = "INSERT INTO repair (repair_id, project_title, description, status, image, user_id, gv_id)
               VALUES (?, ?, ?, 'Pending', ?, ?, NULL)";
    $stmt = $con->prepare($insert);
    $stmt->bind_param("sssss", $repair_id, $title, $desc, $image_name, $user_id);
    $stmt->execute();

    echo "<script>alert('Repair project submitted!'); window.location.href='repairZone.php';</script>";
    exit;
}


$view = $_GET['view'] ?? 'mine';
$search = $_GET['search'] ?? '';

if ($view === 'others') {
    if (!empty($search)) {
        $query = "SELECT r.project_title, r.description, r.image, u.username
                  FROM repair r
                  JOIN user u ON r.user_id = u.user_id
                  WHERE r.status = 'Approved' AND r.user_id != ?
                  AND r.project_title LIKE ?
                  ORDER BY r.repair_id DESC";
        $stmt = $con->prepare($query);
        $like = "%$search%";
        $stmt->bind_param("ss", $user_id, $like);
    } else {
        $query = "SELECT r.project_title, r.description, r.image, u.username
                  FROM repair r
                  JOIN user u ON r.user_id = u.user_id
                  WHERE r.status = 'Approved' AND r.user_id != ?
                  ORDER BY r.repair_id DESC";
        $stmt = $con->prepare($query);
        $stmt->bind_param("s", $user_id);
    }
} else {
    if (!empty($search)) {
        $query = "SELECT r.*, u.username
                  FROM repair r
                  JOIN user u ON r.user_id = u.user_id
                  WHERE r.user_id = ? AND r.project_title LIKE ?
                  ORDER BY r.repair_id DESC";
        $stmt = $con->prepare($query);
        $like = "%$search%";
        $stmt->bind_param("ss", $user_id, $like);
    } else {
        $query = "SELECT r.*, u.username
                  FROM repair r
                  JOIN user u ON r.user_id = u.user_id
                  WHERE r.user_id = ?
                  ORDER BY r.repair_id DESC";
        $stmt = $con->prepare($query);
        $stmt->bind_param("s", $user_id);
    }
}

$stmt->execute();
$result = $stmt->get_result();
$repair_list = [];
while ($row = $result->fetch_assoc()) {
    $repair_list[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="UTF-8">
  <title>Repair Zone</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-image: url("tree.jpg");
      background-size: cover;
      padding-top: 130px;
      font-size: 17px;
      line-height: 1.6;
    }
    .section {
      max-width: 900px;
      margin: 0 auto 40px;
      padding: 20px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2, h3 {
      color: #2f7d32;
      font-size: 22px;
    }
    .btn {
      padding: 10px 20px;
      font-size: 15px;
      font-weight: 600;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 3px 8px rgba(0,0,0,0.08);
      margin-right: 10px;
    }
    .btn-success {
      background: linear-gradient(to right, #6fdc6f, #4cbf4c);
      color: white;
    }
    .project-form input, .project-form textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      font-size: 16px;
    }
    th, td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: left;
      font-size: 16px;
    }
    img.project-img {
      width: 80px;
      height: auto;
      border-radius: 6px;
    }
    .status-pending { color: #ffc107; }
    .status-approved { color: #28a745; }
    .status-rejected { color: #dc3545; }
    table tr { transition: all 0.3s ease; }
    table tr:hover { background-color: #eafbe7; box-shadow: 0 2px 6px rgba(0,128,0,0.1); }
    table td, table th { border-left: 4px solid transparent; }
    table tr:hover td { border-left: 4px solid #6fdc6f; }

    .project-toggle {
  display: flex;
  gap: 12px;              
  flex-wrap: wrap;        
  margin: 10px 0;
}

.project-toggle .btn {
  min-width: 140px;
  text-align: center;
}

@media (max-width: 600px) {
  .project-toggle {
    flex-direction: column;
    align-items: center;
  }

  .project-toggle .btn {
    width: 80%;           
  }
}

    .project-card {
  border: 1px solid #8d8989ff;
  border-radius: 8px;
  padding: 15px;
  margin-bottom: 20px;
  background: #fdfdfd;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
.project-card p {
  margin: 8px 0;
}
.project-img {
  max-width: 120px;
  border-radius: 6px;
}
  </style>
</head>
<body>
  <?php include("navbar.php"); ?>
      
  <div class="section">
  <h2>Project View Options</h2>
  <br>
  <div class="project-toggle">
    <a href="repairZone.php?view=mine" class="btn btn-success">My Projects</a>
    <a href="repairZone.php?view=others" class="btn btn-success">Other Projects</a>
  </div>

  <?php if ($view === 'others'): ?>
    <form method="GET" class="search-form">
      <input type="hidden" name="view" value="others">
      <input type="text" name="search" placeholder="Search project name">
      <button type="submit" class="btn btn-success">Search</button>
    </form>
  <?php elseif ($view === 'mine'): ?>
    <form method="GET" class="search-form">
      <input type="hidden" name="view" value="mine">
      <input type="text" name="search" placeholder="Search my project name">
      <button type="submit" class="btn btn-success">Search</button>
    </form>
  <?php endif; ?>
</div>

  
<div class="section">
  <?php if ($view === 'others'): ?>
    <h3>Other Projects</h3>
    <?php if (!empty($repair_list)): ?>
      <?php foreach ($repair_list as $row): ?>
        <div class="project-card">
          <p><strong>Project Name:</strong> <?php echo $row['project_title']; ?></p>
          <p><strong>Description:</strong> <?php echo $row['description']; ?></p>
          <p><strong>Image:</strong><br>
            <img src="repair/<?php echo $row['image']; ?>" class="project-img">
          </p>
          <p><strong>Username:</strong> <?php echo $row['username']; ?></p>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>No approved projects from other users yet.</p>
    <?php endif; ?>
  <?php else: ?>
    <h3>My Projects</h3>
    <?php if (!empty($repair_list)): ?>
      <?php foreach ($repair_list as $row): ?>
        <div class="project-card">
          <p><strong>Repair ID:</strong> <?php echo $row['repair_id']; ?></p>
          <p><strong>Title:</strong> <?php echo $row['project_title']; ?></p>
          <p><strong>Description:</strong> <?php echo $row['description']; ?></p>
          <p><strong>Status:</strong> 
            <span class="status-<?php echo strtolower($row['status']); ?>">
              <?php echo $row['status']; ?>
            </span>
          </p>
          <p><strong>Image:</strong><br>
            <img src="repair/<?php echo $row['image']; ?>" class="project-img"><br>
            <?php if ($row['user_id'] === $user_id): ?>
              <a href="deleteImage.php?id=<?php echo $row['repair_id']; ?>" 
                 onclick="return confirm('Delete this image?');">Delete</a> |
              <a href="replaceImage.php?id=<?php echo $row['repair_id']; ?>">Replace</a>
            <?php endif; ?>
          </p>
          <p><strong>User:</strong> <?php echo $row['username']; ?></p>
          <p><strong>Verifier:</strong> <?php echo $row['gv_id'] ?? '—'; ?></p>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>No repair projects submitted yet.</p>
    <?php endif; ?>
  <?php endif; ?>
</div>


  <?php if ($view === 'mine'): ?>
  <div class="section">
    <h2>Submit a Repair Project</h2>
    <form method="POST" enctype="multipart/form-data" class="project-form">
      <input type="text" name="project_title" placeholder="Project Title" required>
      <textarea name="description" placeholder="Project Description" rows="4" required></textarea>
      <label for="image">Image</label>
      <input type="file" name="image" id="image" accept="image/png, image/jpeg" onchange="previewImage(event)" required>
      <div id="preview-container" style="margin-top:10px;">
        <img id="preview" src="#" alt="Image Preview"
     style="max-width:200px; display:none; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1);">
      </div>
      
      <button type="submit" class="btn btn-success">Submit Project</button>
    </form>
  </div>
  <?php endif; ?>


</body>
</html>