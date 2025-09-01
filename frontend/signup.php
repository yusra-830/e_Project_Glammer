<?php
// session_start();
include "db.php";
include "nav.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $errors[] = "All required fields must be filled.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        // Check if email already exists
        $check = $conn->prepare("SELECT client_id FROM clients WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $errors[] = "Email already registered.";
        } else {
            // Hash password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Default role_id = 4 (client)
            $role_id = 4;
            $stmt = $conn->prepare("INSERT INTO clients (role_id, name, email, password, phone, address) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssss", $role_id, $name, $email, $hashed, $phone, $address);

            if ($stmt->execute()) {
                $_SESSION['client_id'] = $stmt->insert_id;
                 $_SESSION['role_id'] = $role_id;
                $_SESSION['client_name'] = $name;
                  echo "<script>
            alert('Signup successful! Welcome, $name');
            window.location.href = 'login.php';
          </script>";
            exit;
            } else {
                $errors[] = "Error registering. Try again.";
            }
        }
    }
}
?>

<div class="container my-3">
    <p class="display-5 text-lead text-uppercase">Create a New Account</p>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach($errors as $e) echo "<p>$e</p>"; ?>
        </div>
    <?php endif; ?>
    <form method="post" class="p-4 border rounded bg-light shadow col-6">
        <div class="mb-3">
            <label>Name*</label>
            <input type="text" name="name" class="form-control" >
        </div>
        <div class="mb-3">
            <label>Email*</label>
            <input type="email" name="email" class="form-control" >
        </div>
        <div class="mb-3">
            <label>Password*</label>
            <input type="password" name="password" class="form-control" >
        </div>
        <div class="mb-3">
            <label>Confirm Password*</label>
            <input type="password" name="confirm_password" class="form-control" >
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control">
        </div>
        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Signup</button>
        <p class="mt-2">Already have an account? <a href="login.php">Login</a></p>
    </form>
</div>
<?php include "footer.php"; ?>
