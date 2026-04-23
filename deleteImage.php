<?php
include("conn.php");

if (isset($_GET['id'])) {
    $repair_id = $_GET['id'];

    // search for old image
    $query = "SELECT image FROM repair WHERE repair_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $repair_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row && $row['image'] != 'default.jpg') {
        $file_path = "repair/" . $row['image'];
        if (file_exists($file_path)) {
            unlink($file_path); // delete the file
        }
    }

    // update database to default image
    $update = "UPDATE repair SET image = 'default.jpg' WHERE repair_id = ?";
    $stmt = $con->prepare($update);
    $stmt->bind_param("s", $repair_id);
    $stmt->execute();

    echo "<script>alert('✅ Image deleted successfully!'); window.location.href='repairZone.php';</script>";
}
?>