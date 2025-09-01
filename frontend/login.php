<?php
session_start();
include "nav.php"; 
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // First check in admins table (for admin & receptionist)
    $stmt = $conn->prepare("SELECT id, name, password, role_id FROM admins WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $name, $hashed, $role_id);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();

        // if passwords stored with md5
        if ($hashed === md5($password)) {
            $_SESSION['id'] = $id;
            $_SESSION['role_name'] = $name;
            $_SESSION['role_id'] = $role_id;

            // Redirect based on role
            if ($role_id == 1) {
                echo "<script>window.location='../backend/dashboard.php';</script>";
            } elseif ($role_id == 2) {
                echo "<script>window.location='../backend/receptionist/dashboard.php';</script>";
            } else {
                echo "<script>window.location='index.php';</script>";
            }
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        // If not in admins, check in clients table (role_id=4 typically)
        $stmt = $conn->prepare("SELECT client_id, name, password, role_id FROM clients WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $name, $hashed, $role_id);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();
        if (password_verify($password, $hashed)) {
            // Store session data
            $_SESSION['client_id'] = $id;
            $_SESSION['client_name'] = $name;
            $_SESSION['role_id'] = $role_id; // 1=admin, 2=receptionist, 3=stylist, 4=client

            // Redirect to home
            echo "<script>window.location='index.php';</script>";
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Email not found.";
    }
    }
}
?>

<div class="container my-5">
    <p class="display-5 text-lead text-uppercase">Login to Book Appointments</p>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="post" class="p-4 border rounded bg-light shadow col-6">
        <div class="mb-3">
            <label>Email*</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password*</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Login</button>
        <p class="mt-2">Don't have an account? <a href="signup.php">Sign up</a></p>
    </form>
</div>

<?php include "footer.php"; ?>
