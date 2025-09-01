<?php
include("db.php");
include("nav.php");

$message = "";

// If already logged in, redirect to receptionist dashboard
if (isset($_SESSION['admin_id']) && $_SESSION['role_id'] == 2) {
    echo "<script>window.location.href='dashboard.php';</script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $hashed_password = md5($password); // match your DB

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "<div class='alert alert-danger'>Email already registered! <a href='login.php'>Login here</a></div>";
    } else {
        // Only role_id 2 for receptionist
        $sql = "INSERT INTO admins (name, email, password, role_id) VALUES ('$name', '$email', '$hashed_password', 2)";
        if (mysqli_query($conn, $sql)) {
            $message = "<div class='alert alert-success'>Receptionist account created! <a href='login.php'>Login here</a></div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receptionist Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Receptionist Signup</h2>
    <?= $message; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Signup</button>
    </form>
    <p class="mt-3">Already have a receptionist account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
<?php include("footer.php"); ?>