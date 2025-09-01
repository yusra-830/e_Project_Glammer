<?php
include("auth_check.php");
include("db.php");
include("header.php");

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete = mysqli_query($conn, "DELETE FROM payment WHERE payment_id = $id");
    if ($delete) {
        echo "<script>alert('Payment record deleted successfully!'); window.location.href='payment.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error deleting record.');</script>";
    }
}
?>

<div class="container mt-4">
    <h2>Manage Payments</h2>
    <a href="dashboard.php" class="btn btn-primary mb-3">Back to Dashboard</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Payment ID</th>
                <th>Appointment ID</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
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
                            <td>
                                <a href='payment.php?delete={$row['payment_id']}' class='btn btn-danger btn-sm'
                                   onclick=\"return confirm('Are you sure you want to delete this payment record?');\">Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>No payment records found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
