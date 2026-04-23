<?php
session_start();
include 'conn.php';
include 'navbar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Please login first');</script>";
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $selected_reason = mysqli_real_escape_string($con, $_POST['reason']);
    $other_reason = mysqli_real_escape_string($con, $_POST['other_reason']);

    if ($selected_reason === "None" && !empty($other_reason)) {
        $reason = $other_reason;   
    } else {
        $reason = $selected_reason;
    }
    $status = "Pending Review";

    /* ===== GENERATE REPORT ID (RP0001) ===== */
    $result = mysqli_query(
        $con,
        "SELECT report_id FROM report ORDER BY report_id DESC LIMIT 1"
    );

    if ($row = mysqli_fetch_assoc($result)) {
        $last_id = $row['report_id'];        
        $num = intval(substr($last_id, 2)); 
        $new_num = $num + 1;
        $report_id = "RP" . str_pad($new_num, 4, "0", STR_PAD_LEFT);
    } else {
        $report_id = "RP0001";
    }

    /* ===== HANDLE IMAGE UPLOAD ===== */
    $uploaded_images = [];

    if (!empty($_FILES['evidence']['name'][0])) {
        $upload_dir = "report_images/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        foreach ($_FILES['evidence']['name'] as $key => $image_name) {
            $tmp_name = $_FILES['evidence']['tmp_name'][$key];
            $new_name = time() . "_" . basename($image_name);
            $target_path = $upload_dir . $new_name;

            if (move_uploaded_file($tmp_name, $target_path)) {
                $uploaded_images[] = $new_name;
            }
        }
    }

    $evidence_image = implode(",", $uploaded_images);

    /* ===== INSERT INTO DATABASE ===== */
    $sql = "INSERT INTO report 
            (report_id, title, description, evidence_image, reason, status, user_id)
            VALUES 
            ('$report_id', '$title', '$description', '$evidence_image', '$reason', '$status', '$user_id')";

    if (mysqli_query($con, $sql)) {
        echo "<script>
                alert('Report $report_id submitted successfully!');
                window.location.href = 'submitreport.php';
              </script>";
        exit;
    } else {
        echo "<script>alert('Failed to submit report');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>URent - Submit Report</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #ffffff;
    }

    .report-header {
        background-color: #f5f5f5;
        padding: 30px;
        text-align: center;
    }

    .report-header h2 {
        margin-bottom: 5px;
    }

    .report-header p {
        color: #666;
        font-size: 14px;
    }

    .report-container {
        width: 80%;
        max-width: 1000px;
        margin: 30px auto;
        background-color: #ebfaecff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }

    .report-container h3 {
        margin-bottom: 5px;
    }

    .report-container p {
        font-size: 14px;
        color: #555;
        margin-bottom: 25px;
    }

    .form-row {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-group {
        flex: 1;
    }

    label {
        font-weight: bold;
        font-size: 14px;
        display: block;
        margin-bottom: 8px;
    }

    input[type="text"],
    select,
    textarea {
        width: 100%;
        padding: 10px;
        font-size: 14px;
        border-radius: 4px;
        border: 1px solid #ccc;
        box-sizing: border-box;
    }

    textarea {
        resize: none;
        height: 120px;
    }

    input[type="file"] {
        background-color: #fff;
        padding: 10px;
        border-radius: 4px;
        border: 1px solid #ccc;
        width: 100%;
    }

    /* ===== BUTTON ===== */
    .submit-btn {
        margin-top: 30px;
        width: 100%;
        padding: 12px;
        background-color: #8ceaa0e4;
        border: none;
        border-radius: 4px;
        font-weight: bold;
        cursor: pointer;
        font-size: 15px;
    }

    .submit-btn:hover {
        background-color: #7ddf94;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .form-row {
            flex-direction: column;
        }

        .report-container {
            width: 90%;
        }
    }
</style>
</head>

<body>

<!-- HEADER -->
<div class="report-header">
    <h2>Submit Your Report</h2>
    <p>Please fill out the form below to submit your report.</p>
</div>

<!-- FORM CARD -->
<div class="report-container">
    <h3>Report Submission Form</h3>
    <p>Fill in the fields below with the relevant information.</p>

    <form method="POST" action="" enctype="multipart/form-data">

        <div class="form-row">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" required>
            </div>

            <div class="form-group">
                <label>Choose report reasons</label>
                <select name="reason" required>
                    <option value="">Select Report Reason</option>
                    <option value="Prohibited Content / Abusive Language">
                        Prohibited Content / Abusive Language
                    </option>
                    <option value="Item returned late">
                        The item was returned late without informing
                    </option>
                    <option value="Scam / Fraud">Scam / Fraud</option>
                    <option value="None">None Above</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" required></textarea>
            </div>

            <div class="form-group">
                <label>Other reasons (if choose none above)</label>
                <textarea name="other_reason"></textarea>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Evidence Images (optional)</label>
                <input type="file" name="evidence[]" multiple>
            </div>
        </div>

        <button type="submit" class="submit-btn">Submit Report</button>
    </form>
</div>

</body>
</html>
