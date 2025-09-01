<?php
session_start();
include("db.php");
include("header.php");

$message = "";

// If already logged in → go to dashboard
if (isset($_SESSION['admin_id'])) {
    echo "<script>window.location.href='dashboard.php';</script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $hashed_password = md5($password);

    // Check if the user exists in the database
    $sql = "SELECT * FROM admins WHERE email='$email' AND password='$hashed_password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        // User exists, log them in
        $row = mysqli_fetch_assoc($result);

        // sessions
        $_SESSION['id']   = $row['id'];
        $_SESSION['role_name'] = $row['name'];
        $_SESSION['role_id']    = $row['role_id'];

        // add this line for role check globally
        $_SESSION['role'] = "admin";

        echo "<script>window.location.href='dashboard.php';</script>";
        exit;
    } else {
        // User not found, redirect to signup page
        $message = "<div class='alert alert-danger'>Invalid email or password! If you don't have an account, <a href='signup.php'>Sign up here</a>.</div>";
    }
}
?>

<div class="container mt-5">
    <h2>Admin Login</h2>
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
    <p class="mt-3">Don't have an account? <a href="signup.php">Sign up here</a></p>
</div>

<?php include("footer.php"); ?>