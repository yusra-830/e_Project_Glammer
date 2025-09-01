<?php
include("auth_check.php");
include("db.php");
include("header.php");

// Handle Deletec inventory
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete = mysqli_query($conn, "DELETE FROM inventory WHERE inventory_id = $id");
    if ($delete) {
        echo "<script>alert('Item deleted successfully!'); window.location.href='inventory.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error deleting item.');</script>";
    }
}
?>

<div class="container mt-4">
    <h2>Manage Inventory</h2>
    <a href="dashboard.php" class="btn btn-primary mb-3">Back to Dashboard</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Description</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM inventory ORDER BY inventory_id ASC");

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>".($row['inventory_id'] ?? "-")."</td>
                            <td>".htmlspecialchars($row['name'] ?? "-")."</td>
                            <td>".($row['quantity'] ?? "-")."</td>
                            <td>".($row['price'] ?? "-")."</td>
                            <td>".htmlspecialchars($row['description'] ?? "-")."</td>
                            <td>".($row['created_at'] ?? "-")."</td>
                            <td>
                                <a href='inventory.php?delete={$row['inventory_id']}' class='btn btn-danger btn-sm'
                                   onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>No items found in inventory.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
