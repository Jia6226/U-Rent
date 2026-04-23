<?php
session_start();
include 'conn.php';
include 'navbar.php';   

if (!isset($_SESSION['user_id'])) {
    header("Location: loginpage.php");
    exit();
}

$item_id = $_GET['item_id']; // passed from rental history
$user_id = $_SESSION['user_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

// Prevent duplicate reviews
$check = "SELECT review_id FROM review WHERE item_id = ? AND user_id = ?";
$stmtCheck = $con->prepare($check);
$stmtCheck->bind_param("ss", $item_id, $user_id);
$stmtCheck->execute();
$resultCheck = $stmtCheck->get_result();

if ($resultCheck->num_rows > 0) {
    echo "<script>alert('You have already submitted a review for this item.'); window.location.href='user-history1.php';</script>";
    exit();
}

//Generate new review_id
$getLast = "SELECT review_id FROM review ORDER BY review_id DESC LIMIT 1";
$resLast = $con->query($getLast);
$lastId = $resLast->fetch_assoc()['review_id'] ?? 'RV0000';
$num = (int)substr($lastId, 2) + 1;
$newId = 'RV' . str_pad($num, 4, '0', STR_PAD_LEFT);

$sql = "INSERT INTO review (review_id, item_id, user_id, rating_stars, description)
        VALUES (?, ?, ?, ?, ?)";
$stmt = $con->prepare($sql);
$stmt->bind_param("sssis", $newId, $item_id, $user_id, $rating, $comment);

    if ($stmt->execute()) {
        echo "<script>alert('Review submitted successfully!'); window.location.href='user-history1.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error submitting review: " . $stmt->error . "'); window.location.href='user-history1.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave a Review</title>
    <style>
        body {
        margin: 0;
        background-color: #f4f4f4;
        }

        /* Review card container */
        .review-card {
        max-width: 85%;
        background-color: #fff;
        margin: 120px auto 40px; /* clears fixed navbar */
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        /* Title */
        .review-card h2 {
        text-align: center;
        font-size: 1.8rem;
        color: #2f4F2F;
        margin-top: 0;
        margin-bottom: 24px;
        }

        /* Labels */
        .review-card label {
        display: block;
        margin-top: 16px;
        font-weight: 600;
        color: #518f3f;
        font-size: 1rem;
        }

        /* Select and textarea */
        .review-card select,
        .review-card textarea {
        width: 100%;
        padding: 12px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 1rem;
        background-color: #F8FAF6;
        resize: vertical;
        }

        /* Submit button */
        .review-card button {
        margin-top: 24px;
        width: 100%;
        padding: 12px;
        background-color: #518f3f;
        color: white;
        font-size: 1rem;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.3s ease;
        }

        .review-card button:hover {
        background-color: #3d6f2d;
        }

        /* Mobile adjustments */
        @media screen and (max-width: 640px) {
        .review-card {
            margin: 90px auto 20px;
            padding: 20px;
        }

        .review-card h2 {
            font-size: 1.4rem;
        }

        .review-card label {
            font-size: 0.95rem;
        }

        .review-card select,
        .review-card textarea,
        .review-card button {
            font-size: 0.95rem;
            padding: 10px;
        }
        }
    </style>
    
</head>
<body>
    <div class="review-card">
    <h2>Leave Your Review</h2>
    <form method="post" class="form-grid">
      <div>
        <label for="rating">Rating (1–5 stars):</label>
        <select name="rating" id="rating" required>
          <option value="">Select rating</option>
          <option value="1">★☆☆☆☆</option>
          <option value="2">★★☆☆☆</option>
          <option value="3">★★★☆☆</option>
          <option value="4">★★★★☆</option>
          <option value="5">★★★★★</option>
        </select>
      </div>
      <div>
        <label for="comment">Your Comment:</label>
        <textarea name="comment" id="comment" rows="4" required></textarea>
      </div>
      <div class="actions">
        <button type="submit">Submit Review</button>
      </div>
    </form>
  </div>    
</body>
</html>