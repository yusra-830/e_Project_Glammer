<?php
include("auth_check.php");
include("db.php");
include("header.php");

// Fetch all products
$query = "SELECT * FROM products ORDER BY product_id DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container mt-4">
    <h2>All Products</h2>
    <a href="products.php" class="btn btn-primary mb-3">Add New Product</a>

    <div class="row">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <?php if (!empty($row['image']) && file_exists($row['image'])) { ?>
                        <img src="<?= $row['image']; ?>" class="card-img-top" style="height:250px;object-fit:cover;">
                    <?php } else { ?>
                        <img src="assets/no-image.png" class="card-img-top" style="height:250px;object-fit:cover;">
                    <?php } ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= $row['product_name']; ?></h5>
                        <p class="card-text"><strong>Price:</strong> PKR <?= number_format($row['price'], 0); ?></p>
                        <p class="card-text"><strong>Stock:</strong> <?= $row['stock_quantity']; ?></p>
                        <p class="card-text"><?= !empty($row['description']) ? $row['description'] : 'No description'; ?></p>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php include("footer.php"); ?>
