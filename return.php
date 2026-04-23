<?php
session_start();
include("conn.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $record_id = $_POST['record_id'];

    // Get item_id and current record status
    $sql = "SELECT item_id, status FROM record WHERE record_id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $record_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $item_id = $row['item_id'];

        // If already returned, stop here
        if ($row['status'] === 'Complete' || $row['status'] === 'Returned') {
            echo "<script>alert('You already returned this item.'); window.location.href='user-history1.php';</script>";
            exit();
        }

        // Update item status back to Available
        $updateItem = "UPDATE item SET status = 'Available' WHERE item_id = ?";
        $stmt2 = $con->prepare($updateItem);
        $stmt2->bind_param("s", $item_id);
        if (!$stmt2->execute()) {
            die("Item update failed: " . $stmt2->error);
        }

        // Update record status to Complete and set return_date
        $updateRecord = "UPDATE record SET status = 'Complete', return_date = NOW() WHERE record_id = ?";
        $stmt3 = $con->prepare($updateRecord);
        $stmt3->bind_param("s", $record_id);
        if (!$stmt3->execute()) {
            die("Record update failed: " . $stmt3->error);
        }

        echo "<script>alert('Return Successfully!'); window.location.href='user-history1.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error: Record not found.'); window.location.href='user-history1.php';</script>";
        exit();
    }
}
?>

