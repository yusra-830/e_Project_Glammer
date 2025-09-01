<?php
include("auth_check.php");
include("db.php");
include("header.php");

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete = mysqli_query($conn, "DELETE FROM feedback WHERE feedback_id = $id");
    if ($delete) {
        echo "<script>alert('Feedback deleted successfully!'); window.location.href='feedback.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error deleting feedback.');</script>";
    }
}
?>

<div class="container mt-4">
    <h2>Manage Feedback</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM feedback ORDER BY feedback_id ASC");

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>".($row['feedback_id'] ?? "-")."</td>
                            <td>".htmlspecialchars($row['name'] ?? "-")."</td>
                            <td>".htmlspecialchars($row['email'] ?? "-")."</td>
                            <td>".nl2br(htmlspecialchars($row['message'] ?? "-"))."</td>
                            <td>".($row['created_at'] ?? "-")."</td>
                            <td>
                                <a href='feedback.php?delete={$row['feedback_id']}' class='btn btn-danger btn-sm'
                                   onclick=\"return confirm('Are you sure you want to delete this feedback?');\">Delete</a>
                            </td>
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
