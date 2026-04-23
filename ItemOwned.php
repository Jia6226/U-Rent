<?php
session_start();
include 'conn.php';
include 'navbar.php';

// Check if item_id is provided
if (!isset($_GET['item_id'])) {
    echo "<p style='padding:20px;'>Invalid item.</p>";
    exit;
}

// Use raw string in case item_id is alphanumeric
$item_id = $_GET['item_id'];

// Fetch item details and owner details
$sql = "SELECT i.*, c.category_name, u.username, u.email, u.phone_number, u.status AS user_status
        FROM item i
        JOIN category c ON i.category_id = c.category_id
        JOIN user u ON i.user_id = u.user_id
        WHERE i.item_id = ?";

$stmt = $con->prepare($sql);
if (!$stmt) { echo "SQL Prepare Error: " . $con->error; exit; }

$stmt->bind_param("s", $item_id);
if (!$stmt->execute()) { echo "SQL Execute Error: " . $stmt->error; exit; }

$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo "<p style='padding:20px;'>Item not found.</p>";
    exit;
}
$item = $result->fetch_assoc();

// Fetch reviews for this item
$review_sql = "SELECT r.*, u.username AS reviewer_name
               FROM review r
               JOIN user u ON r.user_id = u.user_id
               WHERE r.item_id = ?
               ORDER BY r.review_id DESC";

$review_stmt = $con->prepare($review_sql);
if (!$review_stmt) { echo "Review SQL Prepare Error: " . $con->error; exit; }

$review_stmt->bind_param("s", $item_id);
$review_stmt->execute();
$review_result = $review_stmt->get_result();

$reviews = [];
if ($review_result->num_rows > 0) {
    while ($row = $review_result->fetch_assoc()) {
        $reviews[] = $row;
    }
}

// Fetch eco-points earned by the user
$eco_sql = "SELECT point FROM ecopoint WHERE user_id = ?";
$eco_stmt = $con->prepare($eco_sql);
$eco_points = 0;

if ($eco_stmt) {
    $eco_stmt->bind_param("s", $item['user_id']);
    if ($eco_stmt->execute()) {
        $eco_result = $eco_stmt->get_result();
        if ($eco_result->num_rows > 0) {
            $eco_row = $eco_result->fetch_assoc();
            $eco_points = $eco_row['point'];
        }
    }
}

?>

<?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
  <script>
    alert("Booking successful! Please wait for owner approval.");
  </script>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>URent - Item Details</title>
  <style>
    body { 
      font-family: Arial, sans-serif; 
      margin: 0; 
      background-color: #f9f9f9; 
    }
    .container { 
      display: flex; 
      flex-wrap: wrap; 
      gap: 40px; 
      padding: 30px; 
    }
    .left-panel, .right-panel { 
      flex: 1 1 45%; 
      background-color: #ebfaec; 
      padding: 25px; 
      border-radius: 10px; 
      box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
    }
    .item-image { 
      height: 250px; 
      margin-bottom: 20px; 
      border-radius: 8px; 
      overflow: hidden; 
      background-color: #fff; 
    }
    .item-image img { 
      width: 100%; 
      height: 100%; 
      object-fit: contain; 
    }
    .item-info p { 
      margin: 10px 0; 
      font-size: 16px; 
    }
    h2 { 
      margin-bottom: 15px; 
      font-size: 20px; 
      color: #333; 
    }
    .right-panel { 
      display: flex; 
      flex-direction: column; 
      gap: 20px; 
    }
    .owner-info, .review-section, .bottom-section { 
      background-color: #ffffff; 
      padding: 15px; border-radius: 8px; 
      box-shadow: 0 0 5px rgba(0,0,0,0.05); 
    }
    .owner-info p, .review-section p, .review-item p { 
      font-size: 16px; 
      margin: 6px 0; 
    }
    .review-section { 
      text-align: left; 
    }
    .review-section h2 { 
      font-size: 18px; 
      margin-bottom: 10px; 
    }
    .review-item { 
      border-top: 1px solid #ddd; 
      padding: 10px 0; 
    }
    .bottom-section > div { 
      margin-bottom: 15px; 
    }
    .eco-points {
        background-color: #ffffff;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 0 5px rgba(0,0,0,0.05);
        text-align: left;
    }

    .eco-points h2 {
        font-size: 18px;
        margin-bottom: 10px;
    }

    .eco-info p {
        font-size: 16px;
        margin: 6px 0;
    }
    .date-fields h3 { 
      margin-bottom: 10px; 
      font-size: 18px; 
      color: #333; 
    }
    .date-fields label { 
      font-size: 16px; 
      margin-top: 10px; 
      display: block; 
    }
    .date-fields input { 
      margin-top: 5px; 
      padding: 6px; 
      border-radius: 4px; 
      border: 1px solid #ccc; 
      width: 100%; 
    }
    .rent-btn { 
      padding: 12px; 
      width: 100%; 
      background-color: #8ceaa0; 
      border: none; 
      border-radius: 6px; 
      font-weight: bold; 
      cursor: pointer; 
    }
    @media (max-width: 768px) { 
      .container { 
        flex-direction: column; 
      } 
    }
  </style>
</head>
<body>

<div class="container">

  <!-- LEFT PANEL -->
  <div class="left-panel">
    <h2>Item Details</h2>
    <div class="item-image">
      <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Item Image">
    </div>
    <div class="item-info">
      <p><strong>Item Name:</strong> <?php echo htmlspecialchars($item['item_name']); ?></p>
      <p><strong>Price:</strong> RM <?php echo htmlspecialchars($item['price']); ?></p>
      <p><strong>Deposit:</strong> RM <?php echo htmlspecialchars($item['deposit']); ?></p>
      <p><strong>Status:</strong> <?php echo htmlspecialchars($item['status']); ?></p>
      <p><strong>Category:</strong> <?php echo htmlspecialchars($item['category_name']); ?></p>
      <p><strong>Meet-up Point:</strong> <?php echo htmlspecialchars($item['meet_up_point']); ?></p>
      <p><strong>Description:</strong> <?php echo htmlspecialchars($item['details']); ?></p>
    </div>
  </div>

  <!-- RIGHT PANEL -->
  <div class="right-panel">
    <!-- Owner Info -->
    <div class="owner-info">
      <h2>Owner Information</h2>
      <p><strong>Username:</strong> <?php echo htmlspecialchars($item['username']); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($item['email']); ?></p>
      <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($item['phone_number']); ?></p>
      <p><strong>Status:</strong> <?php echo htmlspecialchars($item['user_status']); ?></p>
    </div>

    <!-- Reviews -->
    <div class="review-section">
      <h2>Reviews</h2>
      <?php if (!empty($reviews)): ?>
        <?php foreach ($reviews as $review): ?>
          <div class="review-item">
            <p><strong><?php echo htmlspecialchars($review['reviewer_name']); ?></strong> - <?php echo str_repeat('★', intval($review['rating_stars'])); ?><?php echo str_repeat('☆', 5 - intval($review['rating_stars'])); ?></p>
            <p><?php echo htmlspecialchars($review['description']); ?></p>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No reviews yet for this item.</p>
      <?php endif; ?>
    </div>

    <!-- Eco-Points Panel -->
    <div class="eco-points">
      <h2>Eco-Points Earned</h2>
      <div class="eco-info">
        <p><strong>Points:</strong> <?php echo htmlspecialchars($eco_points); ?> points</p>
      </div>
    </div>

    <!-- Bottom Section: Eco-points + Rental -->
    <div class="bottom-section">
      <form id="rentForm">
          <input type="hidden" name="item_id" value="<?php echo htmlspecialchars($item['item_id']); ?>">

          <div class="date-fields">
              <h3>Select Rental Period</h3>
              <label for="start-date">Start Date:</label>
              <input type="date" id="start-date" name="start_date" required />
              <label for="end-date">End Date:</label>
              <input type="date" id="end-date" name="return_date" required />
          </div>

          <button type="submit" class="rent-btn">Rent</button>
      </form>
  </div>

  <script>
  document.getElementById('rentForm').addEventListener('submit', function(event) {
      event.preventDefault(); // Stop normal form submission

      const startDate = document.getElementById('start-date').value;
      const endDate = document.getElementById('end-date').value;

      if (!startDate || !endDate) {
          alert('Please select both start and end date.');
          return;
      }
      if (startDate > endDate) {
          alert('Start date cannot be later than end date.');
          return;
      }

      const formData = new FormData(this);

      fetch('rent.php', {
          method: 'POST',
          body: formData
      })
      .then(response => response.text()) 
      .then(data => {
          alert('Booking successful! Please wait for owner approval.');
      })
      .catch(error => {
          console.error('Error:', error);
          alert('Something went wrong. Please try again.');
      });
  });
  </script>
</div>
</body>
</html>
