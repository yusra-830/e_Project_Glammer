<?php
session_start();

// Allow only Admin (role_id = 1)
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: login.php");
    exit();
}

// If we reach here, admin is logged in
// No redirect needed – let the page continue
?>
