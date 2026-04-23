<?php
session_start();
include 'conn.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: loginpage.php");
    exit();
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $item_id = $_POST['item_id'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $return_date = $_POST['return_date'] ?? '';

    // Simple validation
    if (empty($item_id) || empty($start_date) || empty($return_date)) {
        echo "<script>alert('Please select both start and end date.'); window.history.back();</script>";
        exit();
    }

    // Ensure start_date <= return_date
    if ($start_date > $return_date) {
        echo "<script>alert('Start date cannot be later than end date.'); window.history.back();</script>";
        exit();
    }
    
    // Check if user is trying to rent their own item
    $checkOwnerSql = "SELECT user_id FROM item WHERE item_id = ?";
    $checkStmt = $con->prepare($checkOwnerSql);

    if (!$checkStmt) {
        echo "SQL Prepare Error: " . $con->error;
        exit();
    }

    $checkStmt->bind_param("s", $item_id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows === 1) {
        $item = $result->fetch_assoc();

        // If item owner is the same as current user
        if ($item['user_id'] === $user_id) {
            echo "<script>
                alert('You cannot rent your own item.');
                window.history.back();
            </script>";
            exit();
        }
    } else {
        echo "<script>
            alert('Item not found.');
            window.history.back();
        </script>";
        exit();
    }

    // Generate new record_id manually
    $result = $con->query("SELECT record_id FROM record ORDER BY CAST(SUBSTRING(record_id, 3) AS UNSIGNED) DESC LIMIT 1");

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $num = (int)substr($row['record_id'], 2);
        $num++;
        $record_id = 'RC000' . $num;
    } else {
        $record_id = 'RC0001'; 
    }

    // Set initial status as "Pending"
    $status = "Pending";

    // Insert into record table
    $sql = "INSERT INTO record (record_id, start_date, return_date, status, item_id, user_id) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $con->prepare($sql);
    if (!$stmt) {
        echo "SQL Prepare Error: " . $con->error;
        exit();
    }

    $stmt->bind_param("ssssss", $record_id, $start_date, $return_date, $status, $item_id, $user_id);

    if ($stmt->execute()) {
        header("Location: viewdetailsitem.php?item_id=" . $item_id . "&success=1");
        exit();
    } else {
        echo "<script>alert('Failed to book item. Please try again.'); window.history.back();</script>";
        exit();
    }

} else {
    header("Location: index.php");
    exit();
}
?>
