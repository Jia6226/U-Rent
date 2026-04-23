<?php
session_start();
include("conn.php");
include 'navbar.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: loginpage.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's rental history
$sql = "SELECT i.item_id, i.item_name, i.image, i.meet_up_point,
        r.start_date, r.return_date, r.status
        FROM item i
        JOIN record r ON i.item_id = r.item_id
        WHERE r.user_id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $user_id); 
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Items</title>
<link rel="stylesheet" href="user-history1.css">
</head>
<body>
<div class="wrapper">
    <h1>My Items</h1>
    <br>
    <table>
        <tr>
            <th>Image</th>
            <th>Item ID</th>
            <th>Item Name</th>
            <th>Started Date</th>
            <th>Ended Date</th>
            <th>Status</th>
        </tr>

        <?php
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td><img src='" . htmlspecialchars($row["image"]) . "' width='50'></td>
                <td>" . htmlspecialchars($row["item_id"]) . "</td>
                <td>" . htmlspecialchars($row["item_name"]) . "</td>
                <td>" . htmlspecialchars($row["start_date"]) . "</td>
                <td>" . htmlspecialchars($row["return_date"]) . "</td>
                <td>" . htmlspecialchars($row["status"]) . "</td>
            </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
