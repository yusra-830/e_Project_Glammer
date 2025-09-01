<?php
include("auth_check.php");
include("db.php");
include("header.php");

$message = "";

// Add Client
if (isset($_POST['add_client'])) {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if (!empty($name) && !empty($email)) {
        $sql = "INSERT INTO clients (role_id, name, email, password, phone, address) 
                VALUES (4, '$name', '$email', '$password', '$phone', '$address')";
        if (mysqli_query($conn, $sql)) {
            $message = "<div class='alert alert-success'>Client added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Name & Email are required.</div>";
    }
}

// Delete Client
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM clients WHERE client_id = $id";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Client deleted successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// Update Client
if (isset($_POST['update_client'])) {
    $id      = intval($_POST['client_id']);
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "UPDATE clients 
            SET name='$name', email='$email', phone='$phone', address='$address', password='$password'
            WHERE client_id=$id";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Client updated successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="container mt-4">
    <h2>Manage Clients</h2>
    <?php echo $message; ?>

    <!-- Add Client Form -->
    <form method="POST" class="mb-3">
        <div class="row g-2">
            <div class="col-md-2">
                <input type="text" name="name" class="form-control" placeholder="Name">
            </div>
            <div class="col-md-2">
                <input type="email" name="email" class="form-control" placeholder="Email">
            </div>
            <div class="col-md-2">
                <input type="text" name="phone" class="form-control" placeholder="Phone">
            </div>
            <div class="col-md-3">
                <input type="text" name="address" class="form-control" placeholder="Address">
            </div>
            <div class="col-md-2">
                <input type="text" name="password" class="form-control" placeholder="Password">
            </div>
            <div class="col-md-1 d-grid">
                <button type="submit" name="add_client" class="btn btn-primary">Add</button>
            </div>
        </div>
    </form>

    <a href="clients-view.php" class="btn btn-success mb-3">View All Clients</a>

    <hr>
    <h4>Existing Clients</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Password</th>
                    <th>Created At</th>
                    <th style="min-width:160px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM clients ORDER BY client_id ASC");
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?= $row['client_id'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['phone'] ?></td>
                        <td><?= $row['address'] ?></td>
                        <td><?= $row['password'] ?></td>
                        <td><?= $row['created_at'] ?></td>
                        <td>
                            <div class="d-flex flex-column">
                                <a href="clients.php?delete=<?= $row['client_id'] ?>" 
                                   class="btn btn-danger btn-sm mb-1" 
                                   onclick="return confirm('Delete this client?')">Delete</a>
                                <button class="btn btn-warning btn-sm" type="button" data-bs-toggle="collapse" 
                                        data-bs-target="#editClient<?= $row['client_id'] ?>" 
                                        aria-expanded="false">Edit</button>
                                <div class="collapse mt-1" id="editClient<?= $row['client_id'] ?>">
                                    <form method="POST">
                                        <input type="hidden" name="client_id" value="<?= $row['client_id'] ?>">
                                        <input type="text" name="name" value="<?= $row['name'] ?>" class="form-control mb-1" placeholder="Name">
                                        <input type="email" name="email" value="<?= $row['email'] ?>" class="form-control mb-1" placeholder="Email">
                                        <input type="text" name="phone" value="<?= $row['phone'] ?>" class="form-control mb-1" placeholder="Phone">
                                        <input type="text" name="address" value="<?= $row['address'] ?>" class="form-control mb-1" placeholder="Address">
                                        <input type="text" name="password" value="<?= $row['password'] ?>" class="form-control mb-1" placeholder="Password">
                                        <button type="submit" name="update_client" class="btn btn-success btn-sm w-100">Save</button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>


<?php include("footer.php"); ?>
