<?php 
// include("nav.php"); 
include("db.php");


if (isset($_POST['submit'])) {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // ✅ Insert query according to your DB
    $sql = "INSERT INTO feedback (name, email, message, created_at) 
            VALUES ('$name', '$email', '$message', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Thank you! Your feedback has been submitted.'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error: Could not submit feedback.');</script>";
    }
}
?>



