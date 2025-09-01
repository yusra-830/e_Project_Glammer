<?php
include("auth_check.php");
include("db.php");
include("header.php");
?>

<div class="container mt-4">
    <h2>All Clients</h2>
    <a href="clients.php" class="btn btn-primary mb-3">Back to Manage Clients</a>

    <!-- Search Form -->
    <form method="GET" class="row mb-3">
        <div class="col-md-4">
            <input type="text" name="search" 
                   value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" 
                   class="form-control" placeholder="Search by name, email or phone">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-success">Search</button>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Notes</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Search filter
            $where = "";
            if (isset($_GET['search']) && !empty($_GET['search'])) {
                $search = mysqli_real_escape_string($conn, $_GET['search']);
                $where = "WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%'";
            }

            // ASC order as you said
            $query = "SELECT * FROM clients $where ORDER BY client_id ASC";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>".(isset($row['client_id']) ? $row['client_id'] : "-")."</td>
                            <td>".(isset($row['name']) ? htmlspecialchars($row['name']) : "-")."</td>
                            <td>".(isset($row['email']) ? htmlspecialchars($row['email']) : "-")."</td>
                            <td>".(isset($row['phone']) ? htmlspecialchars($row['phone']) : "-")."</td>
                            <td>".(isset($row['notes']) && $row['notes'] !== '' ? htmlspecialchars($row['notes']) : "-")."</td>
                            <td>".(isset($row['created_at']) ? $row['created_at'] : "-")."</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No clients found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
