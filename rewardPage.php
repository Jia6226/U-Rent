<?php
session_start();
include("conn.php");
include("id.php");

$user_id = $_SESSION['user_id'];

// 处理兑换逻辑
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reward_id'])) {
    $reward_id = $_POST['reward_id'];
    $badge = $_POST['badge']; // 用 badge 字段

    // 查询 reward 表获取所需积分
    $query = "SELECT eco_point_required FROM reward WHERE reward_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $reward_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $points_required = $row['eco_point_required'];

    // 查询用户当前积分
    $query_points = "SELECT SUM(point) AS total_points FROM ecopoint WHERE user_id = ?";
    $stmt = $con->prepare($query_points);
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $user_points = $row['total_points'] ?? 0;
    
    if ($user_points >= $points_required) {
        // 扣除积分（插入负数记录）
        // 生成新的 eco_point_id
$ecoPointId = generateId($con, "EP", "ecopoint", "eco_point_id");

$insert_point = "INSERT INTO ecopoint (eco_point_id, point, source_type, source_id, user_id) 
                 VALUES (?, ?, 'Reward', ?, ?)";
$stmt = $con->prepare($insert_point);
$negative_points = -intval($points_required);
$stmt->bind_param("siss", $ecoPointId, $negative_points, $reward_id, $user_id);
$stmt->execute();
        echo "<script>alert('Badge redeemed successfully!'); window.location.href='rewardPage.php';</script>";
        exit;
    } else {
        echo "<script>alert('Not enough points to redeem this badge.'); window.location.href='rewardPage.php';</script>";
        exit;
    }
}

// 1️⃣ 查询积分总数
$query_points = "SELECT SUM(point) AS total_points FROM ecopoint WHERE user_id = ?";
$stmt = $con->prepare($query_points);
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$user_points = $row['total_points'] ?? 0;

// 2️⃣ 查询所有奖励（badge）
$query_rewards = "SELECT * FROM reward";
$result = $con->query($query_rewards);
$available_rewards = [];
while ($row = $result->fetch_assoc()) {
    $available_rewards[] = $row;
}

// 3️⃣ 查询兑换历史（直接从 ecopoint 表里找 source_type = 'Reward'）
$query_history = "SELECT eco_point_id, point, source_id 
                  FROM ecopoint 
                  WHERE user_id = ? 
                  ORDER BY eco_point_id DESC";

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="UTF-8">
  <title>Reward Page</title>
  <style>
  body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  padding-top: 80px; 
  background-color: #f2f0f0ff;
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
.reward-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  justify-content: center;
  padding: 10px 20px;
}

.reward-card {
  background-color: #ffffff;
  border-radius: 12px;
  padding: 20px;
  width: 220px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
  text-align: center;
}

.reward-card:hover {
  transform: translateY(-5px);
}

.reward-card.inactive {
  opacity: 0.6;
  background-color: #f0f0f0;
}

.reward-card p {
  font-size: 18px;
  font-weight: bold;
  margin-bottom: 8px;
}

.reward-card small {
  display: block;
  margin-bottom: 12px;
  font-size: 14px;
}

.btn {
  padding: 10px 16px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 14px;
  transition:background-color 0.3s ease;
}

.btn-success {
  background-color: #28a745;
  color: white;
}

.btn-success:hover {
  background-color: #218838;
}

.btn-secondary {
  background-color: #ff0000ff;
  color: white;
}

.history-card {
  background-color: #ffffffff;
  border-radius: 10px;
  padding: 15px;
  margin: 10px auto;
  max-width: 500px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  text-align: center;
}
section h3 {
  font-size: 22px;
}
.modal {
  display: none; /* 默认隐藏 */
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(255, 255, 255, 0.5);
  justify-content: center;
  align-items: center;
}

.modal-content {
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  text-align: center;
  width: 300px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.modal-actions {
  margin-top: 20px;
  display: flex;
  justify-content: space-around;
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
}
table tr:hover {
  background-color: #eafbe7;
}
.history{
  max-width: flex;
  margin-left: 12px;
  margin-right: 12px;
  padding: 20px;
  background: #ffffffff;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
@media (max-width: 600px) {
            .container {
                flex-direction: column;
            }
        }
</style>
</head>
<body>
  <?php include("navbar.php"); ?>

  <!-- 积分显示 -->
  <div class="points-box">
    <h2>Reward</h2>
    <p>You have <?php echo $user_points; ?> points!</p>
  </div>

  <!-- 先显示兑换历史 -->
   <section class="history">
  <h3>Point History</h3>
  <table>
    <tr>
      <th>ID</th>
      <th>Charges</th>
      <th>Details</th>
    </tr>
    <?php
    
    // 查询语句保持不变
    $query_history = "SELECT eco_point_id, point, source_id 
                      FROM ecopoint 
                      WHERE user_id = ? 
                      ORDER BY eco_point_id DESC";
    $stmt = $con->prepare($query_history);
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // 循环部分替换成新的逻辑
    while ($row = $result->fetch_assoc()) {
        $amount    = $row['point'];
        $id        = $row['eco_point_id'];
        $source_id = $row['source_id'];
        $detail    = "";

        // 根据前缀判断
if (strpos($source_id, "RW") === 0) {
    $q = $con->prepare("SELECT badge FROM reward WHERE reward_id=?");
    $q->bind_param("s", $source_id);
    $q->execute();
    $res = $q->get_result()->fetch_assoc();
    $detail = "Badge: " . ($res['badge'] ?? "Reward");

} elseif (strpos($source_id, "TR") === 0) {
    $q = $con->prepare("SELECT tree_type, location FROM tree WHERE tree_id=?");
    $q->bind_param("s", $source_id);
    $q->execute();
    $res = $q->get_result()->fetch_assoc();
    $type = $res['tree_type'] ?? "Tree";
    $loc  = $res['location'] ?? null;

    if ($loc) {
        $detail = "Tree: {$type} <br><small>Location: {$loc}</small>";
    } else {
        $detail = "Tree: {$type} ";
    }

} elseif (strpos($source_id, "CH") === 0) {
    $detail = "Challenge";

} elseif (strpos($source_id, "D") === 0) {
    $detail = "Donation";

} elseif (strpos($source_id, "RE") === 0) {
    $detail = "Rental";

} else {
    $detail = "Unknown";
}

        // 输出行
        if ($amount > 0) {
            echo "<tr>
                    <td>{$id}</td>
                    <td style='color:teal;'>+{$amount}</td>
                    <td>{$detail}</td>
                  </tr>";
        } else {
            $absAmount = abs($amount);
            echo "<tr>
                    <td>{$id}</td>
                    <td style='color:red;'>-{$absAmount}</td>
                    <td>{$detail}</td>
                  </tr>";
        }
    }
    ?>
  </table>
</section>
<br>

  <!-- 再显示可兑换奖励 -->
  <section class="history">
    <h3>Rewards</h3>
    <div class="reward-grid">
      <?php foreach ($available_rewards as $reward): 
        $required = $reward['eco_point_required'];
        $can_redeem = $user_points >= $required;
      ?>
        <div class="reward-card <?php echo $can_redeem ? 'active' : 'inactive'; ?>">
          <p><strong><?php echo $reward['badge']; ?></strong></p>
          <small style="color: <?php echo $can_redeem ? '#28a745' : '#dc3545'; ?>">
            Required: <?php echo $required; ?> points
          </small>
          <?php if ($can_redeem): ?>
            <form method="POST" action="rewardPage.php">
              <input type="hidden" name="reward_id" value="<?php echo $reward['reward_id']; ?>">
              <input type="hidden" name="badge" value="<?php echo $reward['badge']; ?>">
              <button type="submit" class="btn btn-success">Redeem</button>
            </form>
          <?php else: ?>
            <button class="btn btn-secondary" disabled>Not enough points</button>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
<!-- Plant a Tree button -->
<div style="text-align:center; margin:30px; max-width: flex;
  margin-left: 12px;
  margin-right: 12px;
  padding: 20px;
  border-radius: 10px;
  background: #ffffffff;">
  <button id="plantTreeBtn" class="btn btn-success">Plant a Tree</button>
</div>

<!-- 模态框 -->
<div id="plantTreeModal" class="modal">
  <div class="modal-content">
    <img src="tree-icon.png" alt="Tree Icon" class="tree-icon">
    <p class="modal-title">Would you like to plant a tree?</p>
    <div class="modal-actions">
      <button id="yesBtn" class="btn btn-success">Yes</button>
      <button id="noBtn" class="btn btn-secondary">No</button>
    </div>
  </div>
</div>

<!-- 样式 -->
 <style>
.modal {
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(255, 255, 255, 0.5);
  justify-content: center;
  align-items: center;
  z-index: 999;
}

.modal-content {
  background: linear-gradient(to bottom right, #e6f9e7, #c8f0c9);
  padding: 30px;
  border-radius: 16px;
  text-align: center;
  width: 320px;
  box-shadow: 0 6px 16px rgba(0,0,0,0.2);
  border: 2px solid #b1e4b2;
  position: relative;
}

.tree-icon {
  width: 60px;
  margin-bottom: 15px;
}

.modal-title {
  font-size: 20px;
  font-weight: bold;
  color: #2f7d32;
  margin-bottom: 20px;
}

.modal-actions {
  display: flex;
  justify-content: space-around;
}
</style>

<script>
window.onload = function() {
  const modal = document.getElementById("plantTreeModal");
  const openBtn = document.getElementById("plantTreeBtn");
  const yesBtn = document.getElementById("yesBtn");
  const noBtn = document.getElementById("noBtn");

  openBtn.addEventListener("click", function() {
    modal.style.display = "flex";
  });

  yesBtn.addEventListener("click", function() {
    alert("Great! Redirecting to Plant a Tree page...");
    window.location.href = "redeemTree.php";
  });

  noBtn.addEventListener("click", function() {
    alert("Maybe next time!");
    window.location.href = "rewardPage.php";
  });
};
</script>
</body>
</html>