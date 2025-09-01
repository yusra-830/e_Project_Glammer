<?php
include ("auth_check.php");
if (!isset($_SESSION['client_id'])) {
    echo "<script>alert('Please login first');
    window.location='login.php?redirect=appointment.php';</script>";
    exit;
}
// header("Location: appointment.php");
echo "<script>window.location.href='appointment.php';</script>";
exit;
