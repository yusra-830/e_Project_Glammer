<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['client_id'])) {
    // header("Location: login.php"); 
    echo "<script>window.location.href='login.php';</script>";
    exit;
}
?>
