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

// Handle deletion if record_id is in GET
if (isset($_GET['delete_record_id'])) {
    $record_id = $_GET['delete_record_id'];

    $sql = "DELETE FROM record WHERE record_id = ? AND user_id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ss", $record_id, $user_id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Record deleted successfully!');
                window.location.href='removeitem.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Failed to delete record!');
                window.location.href='removeitem.php';
              </script>";
        exit();
    }
}

// Fetch user's rental history
$sql = "SELECT i.item_id, i.item_name, i.image, i.meet_up_point,
               r.record_id, r.start_date, r.return_date, r.status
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
<title>Rental History</title>
<link rel="stylesheet" href="user-history1.css">

<script>
    // Confirmation before deletion
    function confirmDelete(recordId) {
        if (confirm("Are you sure you want to delete this record?")) {
            window.location.href = "removeitem.php?delete_record_id=" + recordId;
        }
        return false; // Prevent default link behavior
    }
</script>
</head>
<body>
<div class="wrapper">
    <h1>Remove Item</h1>
    <br>

    <div class="view-btn">
        <a href="removeitem.php" class="view-btn">Delete Item</a>
        <a href="user-history1.php" class="view-btn active">Return Item</a>
    </div>

    <table>
        <tr>
            <th>Image</th>
            <th>Item ID</th>
            <th>Item Name</th>
            <th>Started Date</th>
            <th>Ended Date</th>
            <th>Status</th>
            <th>Action</th>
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
                <td>
                    <a href='#' class='view-btn' onclick='return confirmDelete(\"" . $row["record_id"] . "\");'>Delete</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>