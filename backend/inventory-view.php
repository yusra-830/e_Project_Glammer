<?php
include("auth_check.php");
include("db.php");
include("header.php");
?>

<div class="container mt-4">
    <h2>Inventory List</h2>
    <a href="inventory.php" class="btn btn-primary mb-3">Back to Manage Inventory</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Description</th>
                <th>Created At</th>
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
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No items found in inventory.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
