<?php
session_start();
include 'conn.php';
include 'navbar.php';

$category_filter = isset($_GET['category']) ? mysqli_real_escape_string($con, $_GET['category']) : '';

$item_sql = "SELECT item_id, user_id, image, item_name, price, deposit 
             FROM item 
             WHERE status = 'Available'";

if (!empty($category_filter)) {
    $item_sql .= " AND category_id = (
        SELECT category_id FROM category WHERE category_name = '$category_filter'
    )";
}

$item_result = mysqli_query($con, $item_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($category_filter); ?> - URent</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #ffffffff;
    }

    .container { padding: 20px; }
    h2 { margin-bottom: 10px; }

    .items {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }

    .item-card {
      background: #ebfaecff;
      border-radius: 8px;
      padding: 15px;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }

    .item-header {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 10px;
      font-size: 13px;
    }

    .item-image {
      width: 100%;
      height: 200px;
      background: #f0f0f0;
      margin-bottom: 10px;
      border-radius: 6px;
      overflow: hidden; 
      position: relative; 
    }
    
    .item-image img {
      width: 100%;
      height: 100%;
      object-fit: scale-down;
      object-position: center;
      display: block;
      background-color: white;
    }

    .item-info p { margin: 4px 0; font-size: 14px; }

    .view-btn {
      margin-top: 10px;
      width: 100%;
      padding: 10px;
      border: none;
      background-color: #8ceaa0e4;
      color: black;
      border-radius: 4px;
      cursor: pointer;
      font-weight: bold;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      .items { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2><?php echo htmlspecialchars($category_filter) . ' Items'; ?></h2>

    <div class="items">
      <?php
      if (mysqli_num_rows($item_result) > 0) {
        while ($item = mysqli_fetch_assoc($item_result)) {
      ?>
          <div class="item-card">
            <!-- USER -->
            <div class="item-header">
              <div class="avatar"></div>
              <div>
                <strong><?php echo $item['user_id']; ?></strong><br>
                <small>Available</small>
              </div>
            </div>

            <!-- IMAGE -->
            <div class="item-image">
              <img src="<?php echo $item['image']; ?>" 
                   alt="<?php echo $item['item_name']; ?>">
            </div>

            <!-- INFO -->
            <div class="item-info">
              <p><strong><?php echo $item['item_name']; ?></strong></p>
              <p>Price: RM <?php echo $item['price']; ?></p>
              <p>Deposit: RM <?php echo $item['deposit']; ?></p>
            </div>

            <button class="view-btn" 
                    onclick="window.location.href='viewdetailsitem.php?item_id=<?php echo $item['item_id']; ?>'">
              View details
            </button>
          </div>
      <?php
        }
      } else {
        echo "<p>No items found in this category</p>";
      }
      ?>
    </div>
  </div>
</body>
</html>