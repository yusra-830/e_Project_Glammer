<?php
include("auth_check.php");
include("db.php");
include("header.php");
?>

<div class="container mt-4">
    <h2>Payments List</h2>
    <a href="payment.php" class="btn btn-primary mb-3">Back to Manage Payments</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Payment ID</th>
                <th>Appointment ID</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM payment ORDER BY payment_id ASC");

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>".($row['payment_id'] ?? "-")."</td>
                            <td>".($row['appointment_id'] ?? "-")."</td>
                            <td>".($row['amount'] ?? "-")."</td>
                            <td>".htmlspecialchars($row['payment_method'] ?? "-")."</td>
                            <td>".htmlspecialchars($row['payment_status'] ?? "-")."</td>
                            <td>".($row['payment_date'] ?? "-")."</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No payment records found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
