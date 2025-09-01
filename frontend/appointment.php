<?php include("nav.php");
include("auth_check.php"); // yahan session check karne ke liye auth_check include karo 
?>

<?php include("db.php"); // yahan apni db connection file include karo 
?>


<?php
// Check login
if (!isset($_SESSION['client_id'])) {
    header("Location: login.php");
    exit();
}

$client_id = $_SESSION['client_id'];
$errors = [];
$success = "";

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $email = trim($_POST['email']);
    $staff_id = $_POST['staff_id'];
    $service_id = $_POST['service_id'];
    $appointment_datetime = $_POST['appointment_datetime'];
    $notes = trim($_POST['notes'] ?? '');

    // Basic validation
    if (!preg_match("/^[a-zA-Z ]+$/", $first_name)) {
        $errors[] = "First name must contain only alphabets.";
    }

    // Check client email
    $res = $conn->query("SELECT email FROM clients WHERE client_id=$client_id");
    $client = $res->fetch_assoc();
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $email !== $client['email']) {
        $errors[] = "Invalid email or email does not match your account.";
    }

    // Opening hours check (example: 9am–9pm)
    $dayname = date('l', strtotime($appointment_datetime));
    $time = date('H:i:s', strtotime($appointment_datetime));

    // Example: store salon hours in DB, here we hardcode for demo
    $open = "09:00:00";
    $close = "21:00:00";

    if ($time < $open || $time > $close) {
        $errors[] = "Appointment must be within opening hours ($open - $close).";
    }

    // Check clash with same staff/service
    $stmt = $conn->prepare("SELECT staff_id FROM appointments 
        WHERE staff_id=? AND service_id=? AND appointment_datetime=?");
    $stmt->bind_param("iis", $staff_id, $service_id, $appointment_datetime);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $errors[] = "This time slot is already booked for the selected staff.";
    }

    // If no errors → Insert
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO appointments (client_id, staff_id, service_id, appointment_datetime, notes)
  VALUES (?, ?, ?, ?, ?)
");
        $stmt->bind_param("iiiss", $client_id, $staff_id, $service_id, $appointment_datetime, $notes);

        if ($stmt->execute()) {
            $appointment_id = $stmt->insert_id;

            // Insert into schedules
            $day = date('l', strtotime($appointment_datetime));
            $date = date('Y-m-d', strtotime($appointment_datetime));
            $start_time = date('H:i:s', strtotime($appointment_datetime));
            $end_time = date('H:i:s', strtotime($appointment_datetime . " +2 hours"));

            // insert into schedules
            $stmt2 = $conn->prepare("
      INSERT INTO schedules (appointment_id, staff_id, service_id, day, date, start_time, end_time)
      VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
            $stmt2->bind_param("iiissss", $appointment_id, $staff_id, $service_id, $day, $date, $start_time, $end_time);
            $stmt2->execute();


            // success - show bootstrap alert
            $success = "Appointment booked successfully!";
        } else {
            $errors[] = "Error saving appointment.";
        }
    }
}

// Load dropdowns
$staffs = $conn->query("SELECT staff_id, name FROM staff WHERE role_id=3");
$categories = $conn->query("SELECT category_id, category_name FROM service_categories");
?>






<!-- Header Start -->
<div class="container-fluid bg-breadcrumb py-5" style="background: url('img/team.jpg') no-repeat center center/cover;">
    <div class="container text-center py-5">
        <h3 class="text-white display-3 mb-4">Appointment</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Appointment</li>
        </ol>    
    </div>
</div>
<!-- Header End -->


<!-- Appointment Start -->
<div class="container-fluid appointment py-5 bg-white" style="background-color: white;">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?= $success ?>
                </div>
            <?php endif; ?>
            <div class="col-lg-6">
                <div class="appointment-form p-5">
                    <p class="fs-4 text-uppercase text-primary">Get In Touch</p>
                    <h1 class="display-4 mb-4 text-white">Book Your Appointment</h1>

                    <!-- Form action same page par rakha -->
                    <form method="post">
                        <div class="mb-3">
                            <label>First Name</label>
                            <input type="text" name="first_name" class="form-control" >
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" >
                        </div>

                        <div class="mb-3">
                            <label>Staff</label>
                            <select name="staff_id" class="form-control" >
                                <option value="">Select Staff</option>
                                <?php while ($row = $staffs->fetch_assoc()): ?>
                                    <option value="<?= $row['staff_id'] ?>"><?= $row['name'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Service Category</label>
                            <select id="category" class="form-control" >
                                <option value="">Select Category</option>
                                <?php while ($row = $categories->fetch_assoc()): ?>
                                    <option value="<?= $row['category_id'] ?>"><?= $row['category_name'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Service</label>
                            <select name="service_id" id="services" class="form-control" >
                                <option value="">Select Service</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Date & Time</label>
                            <input type="datetime-local" name="appointment_datetime" class="form-control" >
                        </div>

                        <!-- notes textarea (already in your form) -->
                        <div class="mb-3">
                            <textarea class="form-control border-white" name="notes" cols="30" rows="5" placeholder="Write Comments"></textarea>
                        </div>


                        <button type="submit" class="btn btn-primary">Book Appointment</button>
                    </form>

                </div>
            </div>

            <!-- Opening Hours -->
            <div class="col-lg-6">
                <div class="appointment-time p-5">
                    <h1 class="display-5 mb-4">Opening Hours</h1>
                    <div class="d-flex justify-content-between fs-5 text-white">
                        <p>Saturday:</p>
                        <p>09:00 am – 09:00 pm</p>
                    </div>
                    <div class="d-flex justify-content-between fs-5 text-white">
                        <p>Sunday:</p>
                        <p>09:00 am – 09:00 pm</p>
                    </div>
                    <div class="d-flex justify-content-between fs-5 text-white">
                        <p>Monday:</p>
                        <p>09:00 am – 09:00 pm</p>
                    </div>
                    <div class="d-flex justify-content-between fs-5 text-white">
                        <p>Tuesday:</p>
                        <p>09:00 am – 09:00 pm</p>
                    </div>
                    <div class="d-flex justify-content-between fs-5 text-white">
                        <p>Wednesday:</p>
                        <p>09:00 am – 09:00 pm</p>
                    </div>
                    <div class="d-flex justify-content-between fs-5 text-white ">
                        <p>Thursday:</p>
                        <p>09:00 am – 09:00 pm</p>
                    </div>
                    <div class="d-flex justify-content-between fs-5 text-white ">
                        <p>Friday:</p>
                        <p>09:00 am – 09:00 pm</p>
                    </div>
                    <p class="text-dark">Check out seasonal discounts for best offers.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Appointment End -->


<script>
document.getElementById("category").addEventListener("change", function() {
    let catId = this.value;
    if(catId){
        fetch("get_services.php?category_id=" + catId)
          .then(res => res.text())
          .then(data => document.getElementById("services").innerHTML = data);
    } else {
        document.getElementById("services").innerHTML = "<option value=''>Select Service</option>";
    }
});
</script>

<?php include("footer.php"); ?>