<?php
include("auth_check.php");
include "db.php";
include ("nav.php");

$client_id = intval($_GET['client_id'] ?? 0);
if (!$client_id) die("Client not found.");

// Fetch client info
$clientResult = $conn->query("SELECT name, email, phone, address FROM clients WHERE client_id = $client_id");
if ($clientResult->num_rows == 0) die("Client not found.");
$client = $clientResult->fetch_assoc();

// Fetch appointments
$appointments = $conn->query("
  SELECT a.appointment_datetime, s.service_name, st.name AS stylist, a.status, a.notes
  FROM appointments a
  JOIN services s ON a.service_id = s.service_id
  LEFT JOIN staff st ON a.staff_id = st.staff_id
  WHERE a.client_id = $client_id
  ORDER BY a.appointment_datetime ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?= htmlspecialchars($client['name']) ?>'s Appointment History</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-5">
  <h2>Appointment History: <?= htmlspecialchars($client['name']) ?></h2>
  <p><strong>Email:</strong> <?= htmlspecialchars($client['email']) ?> | 
     <strong>Phone:</strong> <?= htmlspecialchars($client['phone']) ?> | 
     <strong>Address:</strong> <?= htmlspecialchars($client['address']) ?></p>
  <a href="clients.php" class="btn btn-secondary mb-3">← Back to Clients</a>
  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead class="table-light">
        <tr>
          <th>Date & Time</th>
          <th>Service</th>
          <th>Stylist</th>
          <th>Status</th>
          <th>Notes</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($r = $appointments->fetch_assoc()): 
            // Set badge color based on status
            $statusColor = match(strtolower($r['status'])) {
                'completed' => 'success',
                'cancelled' => 'danger',
                default => 'secondary'
            };
        ?>
        <tr>
          <td><?= date("d M Y, h:i A", strtotime($r['appointment_datetime'])) ?></td>
          <td><?= htmlspecialchars($r['service_name']) ?></td>
          <td><?= htmlspecialchars($r['stylist'] ?? 'Unassigned') ?></td>
          <td><span class="badge bg-<?= $statusColor ?>"><?= htmlspecialchars($r['status']) ?></span></td>
          <td><?= htmlspecialchars($r['notes'] ?? '-') ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include ("footer.php"); ?>
</body>
</html>
