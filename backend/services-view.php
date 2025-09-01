<?php
include("auth_check.php");
include("db.php");
include("header.php");

// Fetch all services
$query = "SELECT * FROM services ORDER BY service_id ASC";
$result = mysqli_query($conn, $query);
?>

<div class="container mt-4">
    <h2>All Services</h2>
    <a href="services.php" class="btn btn-primary mb-3">Back to Manage Services</a>

    <div class="row">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <?php if (!empty($row['image'])) { ?>
                        <img src="<?= $row['image']; ?>" class="card-img-top" style="height:300px;object-fit:cover;">
                    <?php } else { ?>
                        <img src="assets/no-image.png" class="card-img-top" style="height:300px;object-fit:cover;">
                    <?php } ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= $row['service_name']; ?></h5>
                        <p class="card-text"><strong>Price:</strong> <?= $row['price']; ?></p>
                        <p class="card-text"><?= !empty($row['description']) ? $row['description'] : 'No description'; ?></p>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php include("footer.php"); ?>
