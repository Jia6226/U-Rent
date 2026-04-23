<?php
session_start();
include("conn.php");
include("id.php");

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: login.php");
    exit;
}

// Predefined tree catalog
$treeCatalog = [
    'Evergreen' => ['eco_point_cost' => 1000, 'image' => 'evergreen.jpg'],
    'Rose' => ['eco_point_cost' => 1000, 'image' => 'rose.png'],
    'Lavender' => ['eco_point_cost' => 1000, 'image' => 'lavender.jpg'],
    'Bonsai Tree' => ['eco_point_cost' => 1000, 'image' => 'bonsaitree.jpg']
];

// Handle tree planting request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tree_type'])) {

    $tree_type = $_POST['tree_type'];

    if (!isset($treeCatalog[$tree_type])) {
        die("Invalid tree type");
    }

    $points_required = $treeCatalog[$tree_type]['eco_point_cost'];
    $image_path = $treeCatalog[$tree_type]['image'];
    $negative_points = -$points_required;

    // Get user points
    $stmt = $con->prepare("SELECT SUM(point) AS total FROM ecopoint WHERE user_id = ?");
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $user_points = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

    if ($user_points < $points_required) {
        echo "<script>alert('Not enough points'); location.href='redeemTree.php';</script>";
        exit;
    }

    // Generate IDs
    $tree_id = generateId($con, "TR", "tree", "tree_id");
    $eco_point_id = generateId($con, "EP", "ecopoint", "eco_point_id");

    // Deduct eco points
    $stmt = $con->prepare("
        INSERT INTO ecopoint (eco_point_id, point, source_type, source_id, user_id)
        VALUES (?, ?, 'Tree', ?, ?)
    ");
    $stmt->bind_param("siss", $eco_point_id, $negative_points, $tree_id, $user_id);
    $stmt->execute();

    // Insert tree request (Pending)
    $stmt = $con->prepare("
        INSERT INTO tree
        (tree_id, tree_type, eco_point_cost, status, image, requested_date, user_id)
        VALUES (?, ?, ?, 'Pending', ?, CURDATE(), ?)
    ");
    $stmt->bind_param("ssiss", $tree_id, $tree_type, $points_required, $image_path, $user_id);
    $stmt->execute();

    echo "<script>alert('Tree request submitted successfully'); location.href='redeemTree.php';</script>";
    exit;
}

// Fetch user points for display
$stmt = $con->prepare("SELECT SUM(point) AS total FROM ecopoint WHERE user_id = ?");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$user_points = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

// Prepare tree gallery
$tree_list = [];
foreach ($treeCatalog as $type => $data) {
    $required = $data['eco_point_cost'];
    $tree_list[] = [
        'tree_type' => $type,
        'eco_point_cost' => $required,
        'image' => $data['image'],
        'can_plant' => $user_points >= $required,
        'points_needed' => max(0, $required - $user_points)
    ];
}

// Fetch user's planted tree history
$query_history = "SELECT tree_type, date, location, status, image, remarks, requested_date FROM tree WHERE user_id = ?";
$stmt = $con->prepare($query_history);
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$tree_history = [];
while ($row = $result->fetch_assoc()) {
    $tree_history[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Plant a Tree</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      margin: 0px;
      font-family: 'Segoe UI', sans-serif;
      padding-top: 130px;
      background-color: #f4f4f4;
    }
    .tree-img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 10px;
    }
    .tree-card {
      background: #fff;
      border-radius: 12px rgba(100, 100, 100, 0.1);
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 15px;
      text-align: center;
      width: 300px;
    }
    .tree-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }
    .points-box {
      background: linear-gradient(to right, #b1e4b2, #d2f8d2);
      padding: 25px;
      border-radius: 12px;
      text-align: center;
      margin: 30px auto;
      max-width: 500px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .points-box h2 {
      margin: 0;
      font-size: 28px;
    }
    .points-box p {
      font-size: 18px;
      font-weight: bold;
      color: #2f7d32;
    }
    section h3 {
      padding-left: 20px;
      font-size: 22px;
      margin-bottom: 10px;
    }
    .btn {
    display: inline-block;
    padding: 12px 24px;         /* 统一大小 */
    font-size: 16px;            /* 字体统一 */
    font-weight: 600;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 3px 8px rgba(0,0,0,0.08);
  }

  .btn-success {
    background: linear-gradient(to right, #6fdc6f, #4cbf4c);
    color: white;
  }

  .btn-success:hover {
    background: linear-gradient(to right, #5ac85a, #3cae3c);
  }

  .btn-secondary {
    background-color: #f0f0f0;
    color: #f31818ff;
  }

  .btn-secondary:disabled {
    opacity: 1;
    cursor: not-allowed;
    border: 1px solid #ccc;
  }

  .points-warning {
    margin-top: 6px;
    font-size: 14px;
    color: #d9534f;
  }
  .info-section{
    max-width: flex;
    margin-left: 12px;
    margin-right: 12px;
    padding: 20px;
    background: #ffffffff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }
  .gallery{
    max-width: flex;
    margin-left: 12px;
    margin-right: 12px;
    padding: 20px;
    background: #ffffffff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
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
    }}
  </style>
</head>
<body>
  <?php include("navbar.php"); ?>

  <div class="points-box">
    <h2>Plant a Tree</h2>
    <p>You have <?php echo $user_points; ?> points!</p>
  </div>

  <section class="info-section">
    <h3>Your Trees</h3>
    <?php if (!empty($tree_history)): ?>
      <div class="tree-grid">
        <?php foreach ($tree_history as $tree): ?>
          <div class="tree-card">
            <img src="tree/<?php echo $tree['image']; ?>" alt="Tree" class="tree-img">
            <p><strong><?php echo htmlspecialchars($tree['tree_type']); ?></strong></p>

            <?php if ($tree['status'] === 'Pending'): ?>
              <small>Requested on: <?php echo $tree['requested_date']; ?></small><br>
            <small>Status: <?php echo $tree['status']; ?></small>
            <?php else: ?>
              <small>Planted on: <?php echo $tree['date']; ?></small><br>
            <small>Location: <?php echo $tree['location']; ?></small><br>
            <small>Remarks:<br><?php echo nl2br(htmlspecialchars($tree['remarks'])); ?></small><br>
            <small>Status: <?php echo $tree['status']; ?></small>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p>You haven't planted any trees yet.</p>
    <?php endif; ?>
</section>
<br><br>
  <section class="gallery">
    <h3>Trees Gallery</h3>
    <div class="tree-grid">
      <?php foreach ($tree_list as $tree): ?>
  <div class="tree-card">
    <img src="tree/<?php echo $tree['image']; ?>" alt="Tree Image" class="tree-img">
    <p><strong><?php echo $tree['tree_type']; ?></strong></p>
    <small>Required: <?php echo $tree['eco_point_cost']; ?> points</small><br>

    <?php if ($tree['can_plant']): ?>
  <form method="POST" action="redeemTree.php">
    <input type="hidden" name="tree_type" value="<?php echo $tree['tree_type']; ?>">
    <button type="submit" class="btn btn-success">Plant</button>
  </form>

<?php else: ?>
  <button class="btn btn-secondary" disabled>Not enough points</button>
  <div class="points-warning">Need <?php echo $tree['points_needed']; ?> more points</div>
<?php endif; ?>
  </div>
<?php endforeach; ?>
    </div>
  </section>
</body>
</html>