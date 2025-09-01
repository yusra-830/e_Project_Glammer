<?php
include("auth_check.php");
include("db.php");
include("header.php");
?>

<div class="container mt-4">
    <h2>Client Feedback (View Only)</h2>
    <a href="feedback.php" class="btn btn-primary mb-3">Back to Manage Feedback</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php
           $result = mysqli_query($conn, "SELECT * FROM feedback ORDER BY feedback_id ASC");


            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>".($row['id'] ?? "-")."</td>
                            <td>".htmlspecialchars($row['name'] ?? "-")."</td>
                            <td>".htmlspecialchars($row['email'] ?? "-")."</td>
                            <td>".htmlspecialchars($row['subject'] ?? "-")."</td>
                            <td>".nl2br(htmlspecialchars($row['message'] ?? "-"))."</td>
                            <td>".($row['created_at'] ?? "-")."</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No feedback available.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
