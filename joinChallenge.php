<?php
session_start();
include("conn.php");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: loginpage.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $challenge_id = mysqli_real_escape_string($con, $_GET['id']);
} else {
    echo "<script>alert('Invalid challenge ID'); window.location.href='ViewChallenge.php';</script>";
    exit();
}

// Check if challenge exists
$sql = "SELECT point FROM challenge WHERE challenge_id = '$challenge_id'";
$result = mysqli_query($con, $sql);
if (mysqli_num_rows($result) === 0) {
    echo "<script>alert('Challenge not found'); window.location.href='ViewChallenge.php';</script>";
    exit();
}

$row = mysqli_fetch_assoc($result);
$points = intval($row['point']);

// Prevent duplicate joins
$check = "SELECT * FROM userchallenge WHERE user_id='$user_id' AND challenge_id='$challenge_id'";
$checkResult = mysqli_query($con, $check);
if (mysqli_num_rows($checkResult) > 0) {
    echo "<script>alert('You already joined this challenge'); window.location.href='ViewChallenge.php';</script>";
    exit();
}

// Generate new user_challenge_id
$getLastID = "SELECT user_challenge_id FROM userchallenge ORDER BY user_challenge_id DESC LIMIT 1";
$lastResult = mysqli_query($con, $getLastID);
if ($lastRow = mysqli_fetch_assoc($lastResult)) {
    $lastID = intval(substr($lastRow['user_challenge_id'], 2)); // remove 'UC'
    $newID = 'UC' . str_pad($lastID + 1, 4, '0', STR_PAD_LEFT);
} else {
    $newID = 'UC0001'; // first entry
}

// Define the insert query here
$insert = "INSERT INTO userchallenge (user_challenge_id, total_eco_point, user_id, challenge_id) 
           VALUES ('$newID', '$points', '$user_id', '$challenge_id')";

if (mysqli_query($con, $insert)) {
    // Generate new eco_point_id
    $ecoIDQuery = "SELECT eco_point_id FROM ecopoint ORDER BY eco_point_id DESC LIMIT 1";
    $ecoResult = mysqli_query($con, $ecoIDQuery);
    if ($ecoRow = mysqli_fetch_assoc($ecoResult)) {
        $lastEcoID = intval(substr($ecoRow['eco_point_id'], 2)); // remove 'EP'
        $newEcoID = 'EP' . str_pad($lastEcoID + 1, 4, '0', STR_PAD_LEFT);
    } else {
        $newEcoID = 'EP0001'; // first entry
    }

    // Insert into ecopoint table (source_type = Challenge)
    $insertEco = "INSERT INTO ecopoint (eco_point_id, point, source_type, source_id, user_id)
                  VALUES ('$newEcoID', '$points', 'Challenge', '$challenge_id', '$user_id')";
    mysqli_query($con, $insertEco);

    // Update total_eco_point in user table
    $updateUser = "UPDATE user SET total_eco_point = total_eco_point + $points WHERE user_id = '$user_id'";
    mysqli_query($con, $updateUser);

    // Success message
    echo "<script>alert('Join Successfully! Points recorded.'); window.location.href='ViewChallenge.php';</script>";
} else {
    echo "<script>alert('Failed to join challenge'); window.location.href='ViewChallenge.php';</script>";
}
?>