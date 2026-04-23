<?php
    session_start();
    if (!isset($_SESSION['mySession'])){
        echo "<script>alert('Please Login!'); window.location.href='loginpage.php';</script>";
        exit();
    }
?>