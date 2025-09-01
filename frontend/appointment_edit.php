<?php
session_start();
include("db.php");

// Only logged-in clients
if (!isset($_SESSION['client_id']) || $_SESSION['role_id'] != 4) {
    header("Location: login.php");
    exit();
}

$client_id = $_SESSION['client_id'];
$appointment_id = intval($_GET['id'] ?? 0);

// Fetch appointment to edit
$res = $conn->query("SELECT * FROM appointments WHERE appointment_id=$appointment_id AND client_id=$client_id");
if ($res->num_rows == 0) {
    die("Invalid appointment.");
}
$appointment = $res->fetch_assoc();

$errors = [];
$success = "";

// On submit → update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $staff_id = $_POST['staff_id'];
    $service_id = $_POST['service_id'];
    $appointment_datetime = $_POST['appointment_datetime'];
    $notes = trim($_POST['notes'] ?? '');

    // Check clash with same staff/service
    $stmt = $conn->prepare("SELECT appointment_id FROM appointments 
        WHERE staff_id=? AND service_id=? AND appointment_datetime=? AND appointment_id<>?");
    $stmt->bind_param("iisi", $staff_id, $service_id, $appointment_datetime, $appointment_id);
    $stmt->execute();
    $res2 = $stmt->get_result();
    if ($res2->num_rows > 0) {
        $errors[] = "This time slot is already booked for the selected staff.";
    }

    if (empty($errors)) {
        // Update appointment
        $stmt = $conn->prepare("UPDATE appointments 
            SET staff_id=?, service_id=?, appointment_datetime=?, notes=? 
            WHERE appointment_id=? AND client_id=?");
        $stmt->bind_param("iissii", $staff_id, $service_id, $appointment_datetime, $notes, $appointment_id, $client_id);

        if ($stmt->execute()) {
            // Update schedule too
            $day = date('l', strtotime($appointment_datetime));
            $date = date('Y-m-d', strtotime($appointment_datetime));
            $start_time = date('H:i:s', strtotime($appointment_datetime));
            $end_time = date('H:i:s', strtotime($appointment_datetime . " +2 hours"));

            $stmt2 = $conn->prepare("UPDATE schedules 
                SET staff_id=?, service_id=?, day=?, date=?, start_time=?, end_time=? 
                WHERE appointment_id=?");
            $stmt2->bind_param("iissssi", $staff_id, $service_id, $day, $date, $start_time, $end_time, $appointment_id);
            $stmt2->execute();

            $success = "Appointment updated successfully!";
        } else {
            $errors[] = "Error updating appointment.";
        }
    }
}

// Load dropdowns
$staffs = $conn->query("SELECT staff_id, name FROM staff WHERE role_id=3");
$categories = $conn->query("SELECT category_id, category_name FROM service_categories");
?>

<?php include("nav.php"); ?>

<div class="container py-5">
    <h2 class="mb-4">Edit Appointment</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?php foreach($errors as $e) echo "<p>$e</p>"; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label>Staff</label>
            <select name="staff_id" class="form-control">
                <?php while ($s = $staffs->fetch_assoc()): ?>
                    <option value="<?= $s['staff_id']; ?>" <?= $s['staff_id']==$appointment['staff_id']?'selected':''; ?>>
                        <?= $s['name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Service Category</label>
            <select id="category" class="form-control">
                <option value="">Select Category</option>
                <?php while ($c = $categories->fetch_assoc()): ?>
                    <option value="<?= $c['category_id']; ?>"><?= $c['category_name']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Service</label>
            <select name="service_id" id="services" class="form-control">
                <option value="">Select Service</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Date & Time</label>
            <input type="datetime-local" name="appointment_datetime" class="form-control"
                   value="<?= date('Y-m-d\TH:i', strtotime($appointment['appointment_datetime'])); ?>">
        </div>

        <div class="mb-3">
            <label>Notes</label>
            <textarea name="notes" class="form-control"><?= htmlspecialchars($appointment['notes']); ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Appointment</button>
        <a href="appointment_view.php" class="btn btn-secondary">Go Back</a>
    </form>
</div>

<script>
// Preload services for selected service_id
document.getElementById("category").addEventListener("change", function() {
    let catId = this.value;
    fetch("get_services.php?category_id=" + catId)
      .then(res => res.text())
      .then(data => {
          document.getElementById("services").innerHTML = data;
          document.querySelector("#services option[value='<?= $appointment['service_id']; ?>']").selected = true;
      });
});
</script>

<?php include("footer.php"); ?>
