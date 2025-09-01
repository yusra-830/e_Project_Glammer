<?php
include "db.php";
include("auth_check.php"); // session check

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Fetch counts
$totalClients = $conn->query("SELECT COUNT(*) as c FROM clients")->fetch_assoc()['c'];
$totalAppointments = $conn->query("SELECT COUNT(*) as c FROM appointments")->fetch_assoc()['c'];
$totalStaff = $conn->query("SELECT COUNT(*) as c FROM staff WHERE role_id IN (2,3)")->fetch_assoc()['c'];
$totalCategories = $conn->query("SELECT COUNT(*) as c FROM service_categories")->fetch_assoc()['c'];
$totalServices = $conn->query("SELECT COUNT(*) as c FROM services")->fetch_assoc()['c'];
$totalProducts = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$totalInventory = $conn->query("SELECT COUNT(*) as c FROM inventory")->fetch_assoc()['c'];

// Appointment trend (last 7 days)
$trendData = [];
$trendQuery = $conn->query("
    SELECT DATE(appointment_datetime) as d, COUNT(*) as total 
    FROM appointments 
    WHERE appointment_datetime >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(appointment_datetime)
");
while ($row = $trendQuery->fetch_assoc()) {
    $trendData[] = $row;
}
?>
<?php include "header.php"; ?>

<div class="container mt-4">
    <h1 class="mb-4">Welcome, <?php echo $_SESSION['role_name']; ?> 👋</h1>

    <!-- Stats Cards -->
    <div class="row g-4">
        <div class="col-md-3 mt-3">
            <div class="card text-white bg-primary shadow-lg">
                <div class="card-body">
                    <i class="fas fa-users fa-2x"></i>
                    <h5 class="mt-2">Clients</h5>
                    <h3><?= $totalClients ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card text-white bg-success shadow-lg">
                <div class="card-body">
                    <i class="fas fa-calendar-check fa-2x"></i>
                    <h5 class="mt-2">Appointments</h5>
                    <h3><?= $totalAppointments ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card text-white bg-warning shadow-lg">
                <div class="card-body">
                    <i class="fas fa-user-tie fa-2x"></i>
                    <h5 class="mt-2">Staff</h5>
                    <h3><?= $totalStaff ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card text-white bg-danger shadow-lg">
                <div class="card-body">
                    <i class="fas fa-th-list fa-2x"></i>
                    <h5 class="mt-2">Categories</h5>
                    <h3><?= $totalCategories ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mt-3">
            <div class="card text-white bg-info shadow-lg">
                <div class="card-body">
                    <i class="fas fa-cut fa-2x"></i>
                    <h5 class="mt-2">Services</h5>
                    <h3><?= $totalServices ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card text-white bg-secondary shadow-lg">
                <div class="card-body">
                    <i class="fas fa-box fa-2x"></i>
                    <h5 class="mt-2">Products</h5>
                    <h3><?= $totalProducts ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card text-white bg-dark shadow-lg">
                <div class="card-body">
                    <i class="fas fa-warehouse fa-2x"></i>
                    <h5 class="mt-2">Inventory</h5>
                    <h3><?= $totalInventory ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Graph Section -->
    <div class="card my-5 shadow-lg">
        <div class="card-body">
            <h5 class="card-title">Appointments (Last 7 Days)</h5>
            <canvas id="appointmentsChart"></canvas>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('appointmentsChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode(array_column($trendData, 'd')) ?>,
            datasets: [{
                label: 'Appointments',
                data: <?= json_encode(array_column($trendData, 'total')) ?>,
                backgroundColor: 'rgba(54,162,235,0.2)',
                borderColor: 'rgba(54,162,235,1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

<?php include "footer.php"; ?>
