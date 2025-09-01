<?php
include("auth_check.php");
include("db.php");
include("header.php");

// Handle Add New Service
if (isset($_POST['add_service'])) {
    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']); // new field

    // Handle Image Upload
    $image_path = "";
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/" . $category . "/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $target_file; // save full relative path in DB
        }
    }

    $insert = mysqli_query($conn, "INSERT INTO services (service_name, price, description, category, image) 
                                   VALUES ('$service_name', '$price', '$description', '$category', '$image_path')");

    if ($insert) {
        echo "<script>alert('Service added successfully!'); window.location.href='services.php';</script>";
    } else {
        echo "<script>alert('Error adding service!');</script>";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // delete image file also
    $img = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM services WHERE service_id = $id"));
    if ($img && $img['image'] && file_exists($img['image'])) {
        unlink($img['image']);
    }
    $delete = mysqli_query($conn, "DELETE FROM services WHERE service_id = $id");
    if ($delete) {
        echo "<script>alert('Service deleted successfully!'); window.location.href='services.php';</script>";
    } else {
        echo "<script>alert('Error deleting service!');</script>";
    }
}

// Fetch all services
$query = "SELECT * FROM services ORDER BY service_id ASC";
$result = mysqli_query($conn, $query);
?>

<div class="container mt-4">
    <h2>Manage Services</h2>
    <a href="services-view.php" class="btn btn-success mb-3">View All Services</a>

    <!-- Add Service Form -->
    <div class="card mb-4">
        <div class="card-header">Add New Service</div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Service Name</label>
                    <input type="text" name="service_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Price</label>
                    <input type="number" name="price" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label>Category</label>
                    <select name="category" class="form-control" required>
                        <option value="facial">Facial</option>
                        <option value="hair">Hair</option>
                        <option value="mp">Manicure & Pedicure</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Service Image</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <button type="submit" name="add_service" class="btn btn-primary">Add Service</button>
            </form>
        </div>
    </div>

    <!-- Services Table -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Service Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['service_id']; ?></td>
                    <td>
                        <?php if (!empty($row['image'])) { ?>
                            <img src="<?= $row['image']; ?>" alt="Service Image" width="80">
                        <?php } else { echo "N/A"; } ?>
                    </td>
                    <td><?= $row['service_name']; ?></td>
                    <td><?= isset($row['category']) ? $row['category'] : 'N/A'; ?></td>
                    <td><?= $row['price']; ?></td>
                    <td><?= !empty($row['description']) ? $row['description'] : 'N/A'; ?></td>
                    <td>
                        <a href="services.php?delete=<?= $row['service_id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this service?');">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
