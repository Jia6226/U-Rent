<?php
session_start();
include 'conn.php';
include 'navbar.php';

// Handle search and filter
$search_query = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';
$category_filter = isset($_GET['category']) ? mysqli_real_escape_string($con, $_GET['category']) : '';

$category_sql = "SELECT category_name FROM category";
$category_result = mysqli_query($con, $category_sql);

// Build item query with filters
$item_sql = "SELECT item_id, user_id, image, item_name, price, deposit 
             FROM item 
             WHERE status = 'Available'";

// Add search filter if provided
if (!empty($search_query)) {
    $item_sql .= " AND item_name LIKE '%$search_query%'";
}

// Add category filter if provided
if (!empty($category_filter)) {
    $item_sql .= " AND category_id IN (SELECT category_id FROM category WHERE category_name = '$category_filter')";
}

$item_result = mysqli_query($con, $item_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>URent - Item Page</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #ffffffff;
    }

    .bold-text {
      font-weight: bold;  
    }

    .light-text {
      font-weight: 300;
    }

    .container {
      padding: 20px;
    }

    h2 {
      margin-bottom: 10px;
    }

    .categories {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 15px;
      margin-bottom: 30px;
    }

    .category-card {
      border: none;
      background-color: #ebfaecff;
      height: 120px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      border-radius: 8px;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
      cursor: pointer;
      font-size: 16px;
    }

    .category-card:hover {
      background-color: #d9f3dd;
    }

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

    .item-info p {
      margin: 4px 0;
      font-size: 14px;
    }

    .view-btn {
      margin-top: 10px;
      width: 100%;
      padding: 10px;
      border: none;
      background-color: #8ceaa0e4;
      color: black;
      border-radius: 4px;
      cursor: pointer;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      .categories {
        grid-template-columns: repeat(2, 1fr);
      }

      .items {
        grid-template-columns: 1fr;
      }
    }

    .search-section {
      display: flex;
      gap: 10px;
      padding: 20px;
      justify-content: center;
      background-color: #f5f5f5;
    }

    .search-form {
      display: flex;
      flex: 1;
      gap: 10px;
      max-width: 600px;
    }

    .search-input {
      flex: 1;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 14px;
    }

    .search-btn {
      padding: 10px 16px;
      background-color: #8ceaa0e4;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-weight: bold;
    }

    .clear-search {
      color: #666;
      text-decoration: none;
      margin-left: 10px;
      padding: 5px 10px;
      background-color: #e0e0e0;
      border-radius: 4px;
      font-size: 14px;
    }

    .clear-search:hover {
      color: #333;
      background-color: #d0d0d0;
    }

        /* ===== RESPONSIVE ===== */
    @media (max-width: 640px) {
    .categories {
        grid-template-columns: repeat(2, 1fr);
      }

    .items {
        grid-template-columns: 1fr;
      }
    }
  /* ===== In Mobile ===== */
    @media (max-width: 640px) {
      .search-section {
        flex-direction: column;
        align-items: stretch;
        padding: 15px;
      }

      .search-form {
        width: 100%;
        flex-direction: column;
      }

      .search-input, .search-btn {
        width: 100%;
        font-size: 16px;
        padding: 14px;
      }

      .action-buttons {
        width: 100%;
        gap: 10px;
        flex-wrap: wrap;
      }

      .action-buttons .search-btn {
        flex: 1;
      }
    }
  /* ===== In Desktop ===== */
    @media (min-width: 640px) {
    .search-input {
      width: 400px;       
      padding: 14px 18px; 
      font-size: 16px;    
    }

    .search-btn {
      padding: 14px 22px; 
      font-size: 16px;
    }

    .action-buttons .search-btn {
      padding: 14px 22px; 
      font-size: 16px;
    }

    .search-section {
      gap: 15px; 
    }

    .search-form {
      gap: 15px; 
    }
  }
  </style>
</head>
<body>

  <!-- SEARCH BAR WITH BUTTONS -->
  <div class="search-section">
    <form method="GET" action="" class="search-form">
      <input 
        type="text" 
        name="search" 
        class="search-input" 
        placeholder="Search for an item by name" 
        value="<?php echo htmlspecialchars($search_query); ?>"
      />
      <button type="submit" class="search-btn">Search</button>
    </form>
    <button class="search-btn" onclick="window.location.href='myitem.php'">My Item</button>
    <button class="search-btn" onclick="window.location.href='uploadItemForm.php'">Upload Item</button>
  </div>

  <!-- CONTENT -->
  <div class="container">

    <!-- Only show Explore URent and categories when NOT searching -->
    <?php if (empty($search_query)): ?>
      <h2 class="bold-text">Explore URent</h2>
      <h4 class="light-text">Choose from categories</h4>
      <div class="categories">
      <?php
        if (mysqli_num_rows($category_result) > 0) {
          mysqli_data_seek($category_result, 0); // Reset pointer
          while ($row = mysqli_fetch_assoc($category_result)) {
            $is_active = ($category_filter == $row['category_name']) ? ' style="background-color: #8ceaa0e4;"' : '';
        ?>
            <button class="category-card"
                    onclick="window.location.href='category.php?category=<?php echo urlencode($row['category_name']); ?>'"
                    <?php echo $is_active; ?>>
              <?php echo $row['category_name']; ?>
            </button>
        <?php
          }
        } else {
          echo "<p>No categories found</p>";
        }
        ?>
      </div>
    <?php endif; ?>

    <h2>
      <?php 
      if (!empty($search_query)) {
        echo 'Search Results';
      } else {
        echo 'Fresh Finds';
      }
      ?>
    </h2>

    <!-- Item count info - Removed as requested -->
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

            <button class="view-btn"onclick="window.location.href='viewdetailsitem.php?item_id=<?php echo $item['item_id']; ?>'"> View details
            </button>
          </div>
      <?php
        }
      } else {
        echo "<p>No items found</p>";
      }
      ?>
    </div>
  </div>
</body>
</html>