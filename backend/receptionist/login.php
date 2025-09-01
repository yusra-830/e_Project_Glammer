<?php
session_start();
include("db.php");
include("nav.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $hashed_password = md5($password); // match your admins table

    // Check receptionist in admins table
    $sql = "SELECT * FROM admins WHERE email='$email' AND password='$hashed_password' AND role_id=2 LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['id'] = $user['id'];
        $_SESSION['role_name'] = $user['name'];
        $_SESSION['role_id'] = $user['role_id'];

        // Redirect to receptionist dashboard
        echo "<script>window.location.href='dashboard.php';</script>";
        exit;
    } else {
        $message = "<div class='alert alert-danger'>Invalid credentials or not a receptionist.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receptionist Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Receptionist Login</h2>
    <?= $message; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
    <p class="mt-3">Don't have a receptionist account? <a href="signup.php">Signup here</a></p>
</div>
</body>
</html>

<?php include("footer.php"); ?>