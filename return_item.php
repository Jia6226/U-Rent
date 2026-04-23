<?php
session_start();
include("conn.php");
include 'navbar.php';   

if (!isset($_SESSION['user_id'])) {
    header("Location: loginpage.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['item_id'])) {
    echo "No item selected.";
    exit();
}
$item_id = $_GET['item_id'];

$sql = "SELECT r.record_id, r.start_date, r.return_date, r.status,
               i.item_id, i.item_name, i.category_id, i.price, i.image, i.meet_up_point,
               owner.username AS owner_name, owner.email AS owner_email, owner.phone_number AS owner_phone,
               (SELECT AVG(rating_stars) FROM review WHERE item_id = i.item_id) AS avg_rating,
               (SELECT COUNT(*) FROM review WHERE item_id = i.item_id) AS review_count
        FROM record r
        JOIN item i ON r.item_id = i.item_id
        JOIN user renter ON r.user_id = renter.user_id   -- renter info 
        JOIN user owner ON i.user_id = owner.user_id     -- owner info
        WHERE r.user_id = ? AND i.item_id = ?";

$stmt = $con->prepare($sql);
$stmt->bind_param("ss", $user_id, $item_id);  // bind both user_id and item_id
$stmt->execute();           
$result = $stmt->get_result();             
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Item</title>

    <style>
    .wrapper {
    max-width: 1100px;
    margin: auto;
    padding: 2rem;
    font-family: 'Segoe UI', sans-serif;
    }

    .card-row {
    display: grid;
    grid-template-columns: 2fr 1fr; /* left column bigger */
    gap: 1.5rem;
    margin-top: 2rem;
    }

    .card-row .card:first-child {
    grid-row: span 2; /* Item Details spans both rows */
    }

    .card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    padding: 1.5rem;
    margin-bottom: 2rem;
    }

    .card h2 {
    margin-bottom: 1rem;
    font-size: 1.2rem;
    border-bottom: 2px solid #4CAF50;
    padding-bottom: 0.5rem;
    }

    .card img {
    width: 100%;
    max-width: 200px;
    border-radius: 8px;
    object-fit: cover;
    }

    .review-stars {
    color: #FFD700;
    font-size: 1.2rem;
    margin: 0.5rem 0;
    }

    .actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
    }

    .btn {
    background-color: #4CAF50;
    color: white;
    padding: 0.6rem 1.2rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
    text-decoration: none;
    }

    .btn.cancel {
    background-color: #f44336;
    }

    .view-btn{
        position:relative;
        overflow: hidden;
        min-height: 20px;
        font-family: "Montserrat", sans-serif;
        background-color: transparent;
        border: 3px solid var(--cream-color);
        padding: 10px 10px;
        outline: none;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;

        font-size: var(--s);
        font-weight: var(--weight-bold);
        text-transform: uppercase;
        text-decoration: none;
        color: var(--dark-green-color);

        transition: 0.4s background-color;
    }

    .view-btn::after{
        content:'';
        position: absolute;
        left: -200px;
        width: 80px;
        height: 300px;
        background: linear-gradient(rgba(255,255,255,0), rgba(255,255,255,1) 50%, rgba(255,255,255,0), 100%); 
        opacity: 0.4;
        transform: rotate(30deg);
        transition: 0.4s all;
    }

    .view-btn:hover{
        background-color: var(--cream-color);
        color: var(--light-green-color);
        transition: 0.4s;
    }

    .view-btn:hover:after{
        left: calc(100% + 20px);
    }

    .center-actions {
    text-align: center;
    margin-top: 2rem;
    }

    .center-actions .btn {
    display: inline-block;
    padding: 0.6rem 1.2rem;
    font-weight: bold;
    border-radius: 4px;
    text-decoration: none;
    margin: 0 0.5rem;
    }    

    /* Mobile view: max width 640px */
    @media (max-width: 640px) {
    .card-row {
        display: block; /* stack cards vertically */
    }

    .card {
        margin-bottom: 1.5rem;
    }

    .center-actions {
        text-align: center;
        margin-top: 1.5rem;
    }

    .center-actions .btn {
        display: block;       /* buttons full width on mobile */
        width: 100%;
        margin: 0.5rem 0;
    }
    }


    </style>
</head>

<body>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <div class="wrapper">
        <!-- Tabs -->
        <div class="view-btn">
            <a href="removeitem.php" class="view-btn">Delete Item</a>
            <a href="user-history1.php" class="view-btn active">Return Item</a>
        </div>

        <!-- Cards Row -->
        <div class="card-row">
            <!-- Card 1: Item Details -->
            <div class="card">
            <h2>Item Details</h2>
            <img src="<?= htmlspecialchars($row['image']) ?>" alt="Item Image"><br>
            <p><strong>Item ID:</strong> <?= htmlspecialchars($row['item_id']) ?></p><br>
            <p><strong>Item Name:</strong> <?= htmlspecialchars($row['item_name']) ?></p><br>
            <p><strong>Category:</strong> <?= htmlspecialchars($row['category_id']) ?></p><br>
            <p><strong>Price:</strong> RM <?= htmlspecialchars($row['price']) ?></p><br>
            <p><strong>Status:</strong> <?= htmlspecialchars($row['status']) ?></p><br>
            <p><strong>Started Date:</strong> <?= htmlspecialchars($row['start_date']) ?></p><br>
            <p><strong>Ended Date:</strong> <?= htmlspecialchars($row['return_date']) ?></p><br>
            <p><strong>Meet-up Point:</strong> <?= htmlspecialchars($row['meet_up_point']) ?></p><br>
            </div>

            <!-- Card 2: Owner Info -->
            <div class="card">
                <h2>Owner Information</h2>
                <p><strong>Owner:</strong> <?= htmlspecialchars($row['owner_name']) ?></p><br>
                <p><strong>Email:</strong> <?= htmlspecialchars($row['owner_email']) ?></p><br>
                <p><strong>Phone Number:</strong> <?= htmlspecialchars($row['owner_phone']) ?></p><br>
            </div>

            <!-- Card 3: Review & Actions -->
            <div class="card">
            <h2>Review & Actions</h2>
            <p><strong>Review:</strong> <?= htmlspecialchars($row['review_count']) ?> review(s)</p>
            <p class="review-stars">
                <?php
                    $stars = is_null($row['avg_rating']) ? 0 : round($row['avg_rating']);
                    if ($stars === 0) {
                        echo "<em>No reviews yet</em>";
                    } else {
                        echo str_repeat("★", $stars) . str_repeat("☆", 5 - $stars);
                    }
                ?>
            </p><br><br>
            <a href="LeaveReview.php?item_id=<?= urlencode($row['item_id']) ?>" class="btn">Leave your Review</a>
            </div>
            </div>
            
            <div class="center-actions">
                <?php if ($row['status'] === 'Complete') { ?>
                    <p style="color: red; font-weight: bold;">You already returned this item.</p>
                <?php } else { ?>
                    <form method="post" action="return.php" style="display: inline;" onsubmit="disableButton(this)">
                        <input type="hidden" name="record_id" value="<?= htmlspecialchars($row['record_id']) ?>">
                        <button type="submit" class="btn" id="returnBtn">Return Item</button>
                    </form>
                <?php } ?>
                <a href="javascript:history.back()" class="btn cancel">Cancel</a>
            </div>
    </div>
    <?php } ?>
</body>
</html>