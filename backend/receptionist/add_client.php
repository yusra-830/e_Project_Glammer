<?php
include("auth_check.php");
include("db.php");
include("nav.php");

$success = $error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if (!empty($name) && !empty($email)) {
        // If password is empty, set default
        if (empty($password)) {
            $password = password_hash("client123", PASSWORD_DEFAULT);
        } else {
            $password = password_hash($password, PASSWORD_DEFAULT);
        }

        $sql = "INSERT INTO clients (role_id, name, email, password, phone, address) 
                VALUES (4, '$name', '$email', '$password', '$phone', '$address')";

        if (mysqli_query($conn, $sql)) {
            $success = "Client added successfully.";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    } else {
        $error = "Name and Email are required.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Add New Client</h2>
    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST" class="row g-3">
        <div class="col-md-6">
            <label>Name *</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label>Email *</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control">
        </div>
        <div class="col-md-6">
            <label>Address</label>
            <input type="text" name="address" class="form-control">
        </div>
        <div class="col-md-6">
            <label>Password</label>
            <input type="text" name="password" class="form-control" placeholder="Leave blank for default">
        </div>
        <div class="col-12">
            <button class="btn btn-success">Add Client</button>
        </div>
    </form>
</div>

<br><br><br>
<?php include ("footer.php"); ?>
</body>
</html>
