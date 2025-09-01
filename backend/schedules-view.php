<?php
include("auth_check.php");
include("db.php");
include("header.php");

// Fetch schedules
$query = "
    SELECT s.schedule_id, s.day, s.date, s.start_time, s.end_time,
           st.name AS stylist_name,
           c.name AS client_name,
           sv.service_name,
           a.appointment_id
    FROM schedules s
    LEFT JOIN staff st ON s.staff_id = st.staff_id AND st.role_id = 3
    LEFT JOIN appointments a ON s.appointment_id = a.appointment_id
    LEFT JOIN clients c ON a.client_id = c.client_id
    LEFT JOIN services sv ON s.service_id = sv.service_id
    ORDER BY s.schedule_id ASC
";
$result = mysqli_query($conn, $query);
?>

<div class="container mt-4">
    <h2>All Schedules</h2>
    <a href="schedules.php" class="btn btn-primary mb-3">Back to Manage Schedules</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Stylist</th>
                <th>Client</th>
                <th>Service</th>
                <th>Day</th>
                <th>Date</th>
                <th>Start Time</th>
                <th>End Time</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['schedule_id']; ?></td>
                    <td><?= $row['stylist_name'] ?? 'N/A'; ?></td>
                    <td><?= $row['client_name'] ?? 'N/A'; ?></td>
                    <td><?= $row['service_name'] ?? 'N/A'; ?></td>
                    <td><?= $row['day']; ?></td>
                    <td><?= $row['date']; ?></td>
                    <td><?= $row['start_time']; ?></td>
                    <td><?= $row['end_time']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("footer.php"); ?>
