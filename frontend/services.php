<?php 
include("nav.php"); 
include("db.php");   // DB connection include
$is_logged_in = isset($_SESSION['client_id']);
?>



<!-- Header Start -->
<div class="container-fluid bg-breadcrumb py-5" style="background: url('img/team.jpg') no-repeat center center/cover;">
  <div class="container text-center py-5">
    <h3 class="text-white display-3 mb-4">Our Services</h3>
    <ol class="breadcrumb justify-content-center mb-0">
      <li class="breadcrumb-item"><a href="index.php">Home</a></li>
      <li class="breadcrumb-item"><a href="#">Pages</a></li>
      <li class="breadcrumb-item active text-white">Service Page</li>
    </ol>    
  </div>
</div>
<!-- Header End -->

<!-- Custom CSS -->
<style>
  .services-item img {
    width: 100%;
    height: 300px;
    object-fit: cover;
  }
  .service-item { display: none; } /* default hide */
</style>

<!-- Services Start -->
<div class="container-fluid services py-5">
  <div class="container py-5">
    <div class="mx-auto text-center mb-5" style="max-width: 800px;">
      <p class="fs-4 text-uppercase text-center text-primary">Our Services</p>
      <h1 class="display-3">Glammer Hub Services</h1>
    </div>
    
    <div class="row g-4" id="services-list">
      <?php
      // Fetch services from DB
      $sql = "SELECT * FROM services ORDER BY created_at DESC";
      $result = mysqli_query($conn, $sql);

      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              ?>
              <div class="col-lg-6 service-item">
                <div class="services-item bg-light border-4 border-primary rounded p-4 text-center h-100">
                  <img src="<?= $row['image'] ?>" class="img-fluid rounded mb-3" alt="<?= $row['service_name'] ?>">
                  <h3><?= $row['service_name'] ?></h3>
                  <p><?= $row['description'] ?></p>
                  <p><strong>Price: </strong> PKR <?= number_format($row['price'], 0) ?></p>
                  <a href="<?= $is_logged_in ? 'appointment.php?service_id=' . $row['service_id'] : 'login.php' ?>" 
                     class="btn btn-primary rounded-pill px-4">Book Now</a>
                </div>
              </div>
              <?php
          }
      } else {
          echo "<p class='text-center'>No services added yet.</p>";
      }
      ?>
    </div>

    <!-- See More / See Less Button -->
    <div class="text-center mt-4">
      <button id="toggle-btn" class="btn btn-primary rounded-pill px-5">See More</button>
    </div>
  </div>
</div>
<!-- Services End -->

<script>
  document.addEventListener("DOMContentLoaded", function () {
    let services = document.querySelectorAll(".service-item");
    let toggleBtn = document.getElementById("toggle-btn");
    let visibleCount = 4; // pehle 4 show hongi

    function updateServices() {
      services.forEach((service, index) => {
        if (index < visibleCount) {
          service.style.display = "block";
        } else {
          service.style.display = "none";
        }
      });
      toggleBtn.textContent = visibleCount >= services.length ? "See Less" : "See More";
    }

    toggleBtn.addEventListener("click", function () {
      if (visibleCount >= services.length) {
        visibleCount = 4;
      } else {
        visibleCount = services.length;
      }
      updateServices();
    });

    updateServices();
  });
</script>

<?php include("footer.php"); ?>  
