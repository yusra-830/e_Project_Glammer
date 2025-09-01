<?php
session_start(); // Start session

// Check if logged in
if (!isset($_SESSION['role_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}

// Allow only Admin (role_id=1) and Receptionist (role_id=2)
if ($_SESSION['role_id'] != 1 && $_SESSION['role_id'] != 2) {
    echo "<script>alert('Access Denied!'); window.location.href='login.php';</script>";
    exit();
}
?>
