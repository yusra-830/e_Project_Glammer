<?php
session_start();
include("db.php");

// Auth check: only logged in clients (role_id = 4)
if (!isset($_SESSION['client_id']) || $_SESSION['role_id'] != 4) {
    header("Location: login.php");
    exit();
}

$client_id = $_SESSION['client_id'];

// Cancel Appointment Request
if (isset($_POST['cancel_id'])) {
    $cancel_id = intval($_POST['cancel_id']);

    // Delete from schedules first (foreign key constraint)
    $sql1 = "DELETE FROM schedules WHERE appointment_id = $cancel_id";
    mysqli_query($conn, $sql1);

    // Delete from appointments
    $sql2 = "DELETE FROM appointments WHERE appointment_id = $cancel_id AND client_id = $client_id";
    mysqli_query($conn, $sql2);

    header("Location: my_booking.php");
    exit();
}

// Fetch client appointments with details
$sql = "SELECT a.appointment_id, a.appointment_datetime, a.status,
               c.name AS client_name,
               s.service_name, sc.category_name,
               st.name AS staff_name
        FROM appointments a
        JOIN clients c ON a.client_id = c.client_id
        JOIN services s ON a.service_id = s.service_id
        JOIN service_categories sc ON s.category_id = sc.category_id
        LEFT JOIN staff st ON a.staff_id = st.staff_id
        WHERE a.client_id = '$client_id'
        ORDER BY a.appointment_datetime DESC";
$result = mysqli_query($conn, $sql);
?>

<?php include("nav.php"); ?>

<div class="container py-5">
    <h2 class="mb-4 text-center">My Appointments</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Category</th>
                    <th>Service</th>
                    <th>Staff</th>
                    <th>Status</th>
                    <th>Appointment Date/Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php $i = 1;
                    while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= htmlspecialchars($row['client_name']); ?></td>
                            <td><?= htmlspecialchars($row['category_name']); ?></td>
                            <td><?= htmlspecialchars($row['service_name']); ?></td>
                            <td><?= htmlspecialchars($row['staff_name'] ?? "Not Assigned"); ?></td>
                            <td>
                                <?php if ($row['status'] == 'Pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php elseif ($row['status'] == 'Confirmed'): ?>
                                    <span class="badge bg-success">Confirmed</span>
                                <?php elseif ($row['status'] == 'Cancelled'): ?>
                                    <span class="badge bg-danger">Cancelled</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($row['status']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= date("d M Y h:i A", strtotime($row['appointment_datetime'])); ?></td>
                            <td>
                                <a href="appointment_edit.php?id=<?= $row['appointment_id']; ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                                    <input type="hidden" name="cancel_id" value="<?= $row['appointment_id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Cancel</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8">No appointments found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("footer.php"); ?>