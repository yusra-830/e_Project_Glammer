<?php 
include "db.php";
include ("nav.php"); 
?>
   
        <!-- Carousel Start -->
        <div class="container-fluid carousel-header px-0">
            <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active"></li>
                    <li data-bs-target="#carouselId" data-bs-slide-to="1"></li>
                    <li data-bs-target="#carouselId" data-bs-slide-to="2"></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active">
                        <img src="img/image6.jpg" class="img-fluid" alt="Manicure and Pedicure">
                        <div class="carousel-caption">
                            <div class="p-3" style="max-width: 900px;">
                                <h4 class="text-primary text-uppercase mb-3"><b>GLAMMER HUB</b></h4>
                                <h1 class="display-1 text-capitalize text-dark mb-3">Manicure & Pedicure</h1>
                                <p class="mx-md-5 fs-4 px-4 mb-5 text-dark">
                                 Pamper your hands and feet with our relaxing manicure & pedicure treatments, designed to refresh, beautify, and give you a flawless finish.
                                </p>
                                <div class="d-flex align-items-center justify-content-center">
                                     <a class="btn btn-light btn-light-outline-0 rounded-pill py-3 px-5 me-4" href="#">Get Started</a>
                                     <a class="btn btn-primary btn-primary-outline-0 rounded-pill py-3 px-5" href="appointment.php">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="img/image1.jpg" class="img-fluid" alt="Facial Treatment">
                        <div class="carousel-caption">
                            <div class="p-3" style="max-width: 900px;">
                                <h4 class="text-primary text-uppercase mb-3" style="letter-spacing: 3px;"><b>GLAMMER HUB</b></h4>
                                <h1 class="display-1 text-capitalize text-dark mb-3">Hair Care</h1>
                                <p class="mx-md-5 fs-4 px-5 mb-5 text-dark">  Transform your look with our expert hair treatments — from nourishing therapies to stylish makeovers that bring out your confidence.</p>
                                <div class="d-flex align-items-center justify-content-center">
                                    <a class="btn btn-light btn-light-outline-0 rounded-pill py-3 px-5 me-4" href="#">Get Started</a>
                                    <a class="btn btn-primary btn-primary-outline-0 rounded-pill py-3 px-5" href="book_check.php">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="img/image2.jpg" class="img-fluid" alt="Facial Treatment">
                        <div class="carousel-caption">
                            <div class="p-3" style="max-width: 900px;">
                                <h4 class="text-primary text-uppercase mb-3" style="letter-spacing: 3px;"><b>GLAMMER HUB</b></h4>
                                <h1 class="display-1 text-capitalize text-dark">Luxury Facials</h1>
                                <p class="mx-md-5 fs-4 px-5 mb-5 text-dark">               Rejuvenate your skin with our premium facial treatments designed to refresh, hydrate, and bring out your natural glow.</p>
                                <div class="d-flex align-items-center justify-content-center">
                                    <a class="btn btn-light btn-light-outline-0 rounded-pill py-3 px-5 me-4" href="#">Get Started</a>
                                    <a class="btn btn-primary btn-primary-outline-0 rounded-pill py-3 px-5" href="#">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        <!-- Carousel End -->


<!-- Services Start -->
<div class="container-fluid services py-5">
  <div class="container py-5">
    <div class="mx-auto text-center mb-5" style="max-width: 800px;">
      <p class="fs-4 text-uppercase text-center text-primary">Our Services</p>
      <h1 class="display-3">Spa & Beauty Treatments</h1>
    </div>
    <div class="row g-4">

      <!-- Hair Services -->
      <div class="col-lg-4">
        <div class="services-item bg-light border-4 border-primary rounded p-4 h-100">
          <div class="text-center">
            <img src="img/hair_rebonding.jpg" class="img-fluid rounded mb-3" alt="Hair Services">
            <h3>Hair Services</h3>
            <ul class="mb-3 text-muted text-start">
              <li>Haircut - Ladies</li>
              <li>Hair Coloring - Balayage</li>
              <li>Keratin Treatment</li>
              <li>Blow-dry Styling</li>
            </ul>
            <a href="services.php#hair" class="btn btn-primary rounded-pill py-2 px-4">View All</a>
          </div>
        </div>
      </div>

      <!-- Facial Services -->
      <div class="col-lg-4">
        <div class="services-item bg-light border-4 border-primary rounded p-4 h-100">
          <div class="text-center">
            <img src="img/hydrating_facial.jpg" class="img-fluid rounded mb-3" alt="Facial Services">
            <h3>Facial Services</h3>
            <ul class="mb-3 text-muted text-start">
              <li>Whitening Facial</li>
              <li>Gold Facial</li>
              <li>Acne Treatment</li>
              <li>LED Light Therapy</li>
            </ul>
            <a href="services.php#facial" class="btn btn-primary rounded-pill py-2 px-4">View All</a>
          </div>
        </div>
      </div>

      <!-- Manicure & Pedicure Services -->
      <div class="col-lg-4">
        <div class="services-item bg-light border-4 border-primary rounded p-4 h-100">
          <div class="text-center">
            <img src="img/close-up-manicurist-painting-nails.jpg" class="img-fluid rounded mb-3" alt="Nail Services">
            <h3>Manicure & Pedicure</h3>
            <ul class="mb-3 text-muted text-start">
              <li>Luxury Pedicure</li>
              <li>Gel Nail Polish</li>
              <li>Nail Art</li>
              <li>Acrylic Nails</li>
            </ul>
            <a href="services.php#manicure" class="btn btn-primary rounded-pill py-2 px-4">View All</a>
          </div>
        </div>
      </div>

      <!-- Explore More Button -->
      <div class="col-12 mt-4">
        <div class="services-btn text-center">
          <a href="services.php" class="btn btn-primary rounded-pill py-3 px-5">Explore More</a>
        </div>
      </div>

    </div>
  </div>
</div>
<!-- Services End -->

        
     <!-- About Start -->
<div class="container-fluid about py-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            
            <!-- About Image -->
            <div class="col-lg-5">
                <div class="about-img position-relative">
                    <img src="img/about.png" class="img-fluid rounded shadow" alt="About Glammer Hub">
                </div>
            </div>

            <!-- About Content -->
            <div class="col-lg-7">
                <p class="fs-4 text-uppercase text-primary">About Us</p>
                <h1 class="display-4 mb-4">Welcome to Glammer Hub</h1>
                <p class="mb-4">
                    At <b>Glammer Hub</b>, we believe beauty is more than just appearance – it’s confidence, relaxation, and self-care. 
                    We are dedicated to offering the best in spa, hair, and skin care services tailored to your unique needs.
                </p>
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-spa fa-3x text-primary"></i>
                            <div class="ms-4">
                                <h5 class="mb-2">Luxury Treatments</h5>
                                <p class="mb-0">From relaxing massages to advanced facials, enjoy services designed to rejuvenate your mind and body.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-gift fa-3x text-primary"></i>
                            <div class="ms-4">
                                <h5 class="mb-2">Special Offers</h5>
                                <p class="mb-0">Exclusive packages and seasonal offers to give you the best beauty experience at Glammer Hub.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <p class="my-4">
                    Whether you are looking for a fresh new haircut, glowing skin, or simply a moment of relaxation, 
                    our expert team ensures every visit leaves you feeling confident and refreshed.
                </p>
                
                <a href="about.php" class="btn btn-primary btn-primary-outline-0 rounded-pill py-3 px-5">Explore More</a>
            </div> 
        </div>
    </div>
</div>
<!-- About End -->




<!-- Appointment Section in index.php -->
<div class="container-fluid appointment py-5" style="background-color:#6c757d;">
  <div class="container text-center py-5">
    <h3 class="text-white display-3 mb-4">Appointment</h3>
  </div>
  <div class="container py-5">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <div class="appointment-form p-5">
          <p class="fs-4 text-uppercase text-white">Get In Touch</p>
          <h1 class="display-4 mb-4 text-white">Book Your Appointment</h1>

          <!-- Book Now Button -->
          <form method="post">
            <button type="submit" name="book_now" class="btn btn-light">Book Appointment</button>
          </form>

          <?php
          if (isset($_POST['book_now'])) {
              if (isset($_SESSION['client_id'])) {
                  // Agar login hai
                  echo "<script>window.location.href='appointment.php';</script>";
              } else {
                  // Agar login nahi hai
                  echo "<script>window.location.href='login.php';</script>";
              }
          }
          ?>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="appointment-time p-5 text-white">
          <h1 class="display-5 mb-4">Opening Hours</h1>
          <div class="d-flex justify-content-between fs-5"><p>Saturday:</p><p>09:00 am – 09:00 pm</p></div>
          <div class="d-flex justify-content-between fs-5"><p>Sunday:</p><p>09:00 am – 09:00 pm</p></div>
          <div class="d-flex justify-content-between fs-5"><p>Monday:</p><p>09:00 am – 09:00 pm</p></div>
          <div class="d-flex justify-content-between fs-5"><p>Tuesday:</p><p>09:00 am – 09:00 pm</p></div>
          <div class="d-flex justify-content-between fs-5"><p>Wednesday:</p><p>09:00 am – 09:00 pm</p></div>
          <div class="d-flex justify-content-between fs-5"><p>Thursday:</p><p>09:00 am – 09:00 pm</p></div>
          <div class="d-flex justify-content-between fs-5 mb-4"><p>Friday:</p><p>09:00 am – 09:00 pm</p></div>
          <p class="bg-light text-dark p-2 rounded">Check out seasonal discounts for best offers.</p>
        </div>
      </div>
    </div>
  </div>
   <!-- Counter Start -->
    <div class="container-fluid counter-section">
        <div class="container py-5">
            <div class="row g-5 justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="counter-item p-5">
                        <div class="counter-content bg-white p-4">
                            <i class="fas fa-globe fa-5x text-primary mb-3"></i>
                            <h5 class="text-primary">Worldwide Clients</h5>
                        </div>
                        <div class="counter-quantity">
                            <span class="text-white fs-2 fw-bold" data-toggle="counter-up">379</span><span class="h1 fw-bold text-white">+</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="counter-item p-5">
                        <div class="counter-content bg-white p-4">
                            <i class="fas fa-spa fa-5x text-primary mb-3"></i>
                            <h5 class="text-primary">Wellness & Spa</h5>
                        </div>
                        <div class="counter-quantity">
                            <span class="text-white fs-2 fw-bold" data-toggle="counter-up">829</span><span class="h1 fw-bold text-white">+</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="counter-item p-5">
                        <div class="counter-content bg-white p-4">
                            <i class="fas fa-users fa-5x text-primary mb-3"></i>
                            <h5 class="text-primary">Happy Customers</h5>
                        </div>
                        <div class="counter-quantity">
                            <span class="text-white fs-2 fw-bold" data-toggle="counter-up">713</span><span class="h1 fw-bold text-white">+</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Counter End -->

</div>
<!-- appointment end -->




     <!-- Gallery Start -->
<div class="container-fluid gallery py-5 bg-light" id="gallery">
  <div class="container-fluid py-5">   <!-- container ki jagah container-fluid -->
    <div class="text-center mx-auto mb-5" style="max-width: 600px;">
      <p class="fs-4 text-uppercase text-primary fw-bold">Our Gallery</p>
      <h1 class="display-4 mb-4 text-dark">Glammer Hub Services</h1>
      <p class="text-muted">Explore our professional beauty & spa services in the gallery below.</p>
    </div>

    <!-- Tabs -->
    <div class="tab-class text-center">
      <ul class="nav nav-pills d-inline-flex justify-content-center mb-5">
        <li class="nav-item">
          <a class="d-flex mx-2 py-2 px-4 border border-primary bg-light rounded-pill active"
             data-bs-toggle="pill" href="#tab-1"><span class="text-dark">All</span></a>
        </li>
        <li class="nav-item">
          <a class="d-flex mx-2 py-2 px-4 border border-primary bg-light rounded-pill"
             data-bs-toggle="pill" href="#tab-2"><span class="text-dark">Hair Care</span></a>
        </li>
        <li class="nav-item">
          <a class="d-flex mx-2 py-2 px-4 border border-primary bg-light rounded-pill"
             data-bs-toggle="pill" href="#tab-3"><span class="text-dark">Nail Care</span></a>
        </li>
        <li class="nav-item">
          <a class="d-flex mx-2 py-2 px-4 border border-primary bg-light rounded-pill"
             data-bs-toggle="pill" href="#tab-4"><span class="text-dark">Facials</span></a>
        </li>
        <li class="nav-item">
          <a class="d-flex mx-2 py-2 px-4 border border-primary bg-light rounded-pill"
             data-bs-toggle="pill" href="#tab-5"><span class="text-dark">Waxing</span></a>
        </li>
      </ul>
      
      <!-- Tab Content -->
       
      <div class="tab-content">
        <div id="tab-1" class="tab-pane fade show p-0 active">
          <div class="row g-4" style="margin-bottom: 50px;">
            <!-- Example Hair Item -->
            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/hair/haircut_ladies.jpg" alt="Haircut - Ladies" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Haircut - Ladies</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/hair/haircut_ladies.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <!-- Example Nail Item -->
            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="img/Nail Art.jpg" alt="Luxury Manicure" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Luxury Manicure</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="img/Nail Art.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <!-- Example Facial Item -->
            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="img/gold_facial.jpg" alt="Gold Facial" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Gold Facial</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="img/gold_facial.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <!-- Example Waxing Item -->
            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/mp/face_wax.jpg" alt="Face Wax" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Face Wax</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/mp/face_wax.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Hair Care -->
        <div id="tab-2" class="tab-pane fade p-0">
          <div class="row g-4" style="margin-bottom: 50px;">
            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/hair/keratin_treatment.jpg" alt="Keratin Treatment" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Keratin Treatment</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/hair/keratin_treatment.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/hair/step_cut.jpg" alt="Step Cut" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Step Cut</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/hair/step_cut.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/hair/hair_coloring_streaks.jpg" alt="Hair Coloring Streaks" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Hair Coloring Streaks</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/hair/hair_coloring_streaks.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/hair/deep_wave.jpg" alt="Deep Wave" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Deep Wave</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/hair/deep_wave.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
      </div>

        
        <!-- Nail Care -->
        <div id="tab-3" class="tab-pane fade p-0">
          <div class="row g-4" style="margin-bottom: 50px;">
             <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/mp/gel_polish.jpg" alt="Gel Polish" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Gel Polish</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/mp/gel_polish.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/mp/Nail Polish.jpg" alt="Nail Polish" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Nail Polish</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/mp/Nail Polish.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/mp/Acrylic Nails.jpg" alt="Acrylic Nails" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Acrylic Nails</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/mp/Acrylic Nails.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/mp/Nail Extensions.jpg" alt="Nail Extensions" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Nail Extensions</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/mp/Nail Extensions.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Facials -->
        <div id="tab-4" class="tab-pane fade p-0">
          <div class="row g-4" style="margin-bottom: 50px;">
             <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/facial/LED Light Therapy Facial.jpg" alt="LED Light Facial" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">LED Light Facial</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/facial/LED Light Therapy Facial.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/facial/Detox Facial.jpg" alt="Detox Facial" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Detox Facial</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/facial/Detox Facial.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/facial/hydrating_facial.jpg" alt="Hydrating Facial" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Hydrating Facial</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/facial/hydrating_facial.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/facial/Brightening Facial.jpg" alt="Brightening Facial" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Brightening Facial</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/facial/Brightening Facial.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Waxing -->
        <div id="tab-5" class="tab-pane fade p-0">
          <div class="row g-4" style="margin-bottom: 50px;">
               <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/mp/full_body_wax.jpg" alt="Full Body Wax" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Full Body Wax</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/mp/full_body_wax.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/mp/face_wax.jpg" alt="Face Wax" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Face Wax</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/mp/face_wax.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/mp/legs_wax.jpg" alt="Legs Wax" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Legs Wax</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/mp/legs_wax.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="gallery-img position-relative overflow-hidden rounded shadow" style="height:350px; overflow:hidden; border-radius:10px;">
                <img class="img-fluid w-100" src="uploads/mp/arms_wax.jpg" alt="Arms Wax" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;">
                <div class="gallery-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                  <h5 class="text-white">Arms Wax</h5>
                </div>
                <div class="search-icon position-absolute top-50 start-50 translate-middle">
                  <a href="uploads/mp/arms_wax.jpg" data-lightbox="gallery" 
                     class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle p-3">
                     <i class="fas fa-search-plus text-white"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>  
  </div>
</div>  
</div>
</div>        
<!-- Gallery End -->

<!-- Pricing Start -->
<div class="container-fluid pricing py-5" id="deals">
    <div class="container py-5">
        <div class="owl-carousel pricing-carousel">

            <!-- Hair Services -->
            <div class="pricing-item">
                <div class="rounded pricing-content">
                    <div class="d-flex align-items-center justify-content-between bg-light rounded-top border-3 border-bottom border-primary p-4">
                        <h1 class="display-4 mb-0">
                            <small class="align-top text-muted" style="font-size: 22px; line-height: 45px;">₨</small>4,999
                        </h1>
                        <h5 class="text-primary text-uppercase m-0">Hair Package</h5>
                    </div>
                    <div class="p-4">
                        <p><i class="fa fa-check text-primary me-2"></i>Haircut - Ladies</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Hair Coloring - Roots</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Keratin Treatment</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Blow-dry Styling</p>
                        <?php if(isset($_SESSION['client_id'])) { ?>
                            <a href="appointment.php?package=Hair Package&client_id=<?= $_SESSION['client_id'] ?>" class="btn btn-primary btn-primary-outline-0 rounded-pill my-2 px-4">Book Now</a>
                        <?php } else { ?>
                            <a href="login.php" class="btn btn-primary btn-primary-outline-0 rounded-pill my-2 px-4">Book Now</a>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <!-- Nail Services -->
            <div class="pricing-item">
                <div class="pricing-content rounded">
                    <div class="d-flex align-items-center justify-content-between bg-light rounded-top border-3 border-bottom border-primary p-4">
                        <h1 class="display-4 mb-0">
                            <small class="align-top text-muted" style="font-size: 22px; line-height: 45px;">₨</small>2,499
                        </h1>
                        <h5 class="text-primary text-uppercase m-0">Nail Package</h5>
                    </div>
                    <div class="p-4">
                        <p><i class="fa fa-check text-primary me-2"></i>Luxury Manicure</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Luxury Pedicure</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Gel Nail Polish</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Nail Art</p>
                        <?php if(isset($_SESSION['client_id'])) { ?>
                            <a href="appointment.php?package=Nail Package&client_id=<?= $_SESSION['client_id'] ?>" class="btn btn-primary btn-primary-outline-0 rounded-pill my-2 px-4">Book Now</a>
                        <?php } else { ?>
                            <a href="login.php" class="btn btn-primary btn-primary-outline-0 rounded-pill my-2 px-4">Book Now</a>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <!-- Facial Services -->
            <div class="pricing-item">
                <div class="pricing-content rounded">
                    <div class="d-flex align-items-center justify-content-between bg-light rounded-top border-3 border-bottom border-primary p-4">
                        <h1 class="display-4 mb-0">
                            <small class="align-top text-muted" style="font-size: 22px; line-height: 45px;">₨</small>3,999
                        </h1>
                        <h5 class="text-primary text-uppercase m-0">Facial Package</h5>
                    </div>
                    <div class="p-4">
                        <p><i class="fa fa-check text-primary me-2"></i>Whitening Facial</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Gold Facial</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Hydrating Facial</p>
                        <p><i class="fa fa-check text-primary me-2"></i>LED Light Therapy</p>
                        <?php if(isset($_SESSION['client_id'])) { ?>
                            <a href="appointment.php?package=Facial Package&client_id=<?= $_SESSION['client_id'] ?>" class="btn btn-primary btn-primary-outline-0 rounded-pill my-2 px-4">Book Now</a>
                        <?php } else { ?>
                            <a href="login.php" class="btn btn-primary btn-primary-outline-0 rounded-pill my-2 px-4">Book Now</a>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <!-- Waxing Services -->
            <div class="pricing-item">
                <div class="pricing-content rounded">
                    <div class="d-flex align-items-center justify-content-between bg-light rounded-top border-3 border-bottom border-primary p-4">
                        <h1 class="display-4 mb-0">
                            <small class="align-top text-muted" style="font-size: 22px; line-height: 45px;">₨</small>1,999
                        </h1>
                        <h5 class="text-primary text-uppercase m-0">Waxing Package</h5>
                    </div>
                    <div class="p-4">
                        <p><i class="fa fa-check text-primary me-2"></i>Full Body Wax</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Arms Wax</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Legs Wax</p>
                        <p><i class="fa fa-check text-primary me-2"></i>Face Wax</p>
                        <?php if(isset($_SESSION['client_id'])) { ?>
                            <a href="appointment.php?package=Waxing Package&client_id=<?= $_SESSION['client_id'] ?>" class="btn btn-primary btn-primary-outline-0 rounded-pill my-2 px-4">Book Now</a>
                        <?php } else { ?>
                            <a href="login.php" class="btn btn-primary btn-primary-outline-0 rounded-pill my-2 px-4">Book Now</a>
                        <?php } ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Pricing End -->



<?php


// Fetch first 4 staff members (stylist role_id=3 for example)
$sql = "SELECT name, email FROM staff WHERE role_id = 3 ORDER BY staff_id ASC LIMIT 4";
$result = mysqli_query($conn, $sql);
$staff = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!-- Team Start -->
<div class="container-fluid team py-5" id="teams">
  <div class="container py-5">
    <div class="text-center mx-auto mb-5" style="max-width: 800px;">
      <p class="fs-4 text-uppercase text-primary">Our Team</p>
      <h1 class="display-4 mb-4">Glammer Hub Specialists</h1>
    </div>
    <div class="row g-4">

      <?php 
      $images = ["img/styler1.jpg","img/styler2.jpg","img/styler3.jpg","img/styler4.jpg"];
      foreach ($staff as $index => $member): ?>
        <div class="col-md-6 col-lg-6 col-xl-3">
          <div class="team-item">
            <div class="team-img rounded-top">
              <img src="<?= $images[$index] ?>" 
                   class="img-fluid w-100 rounded-top bg-light" 
                   alt="<?= $member['name'] ?>">
            </div>
            <div class="team-text rounded-bottom text-center p-4">
              <h3 class="text-white"><?= $member['name'] ?></h3>
              <p class="mb-0 text-white">Glammer Hub Expert</p>
              <small class="d-block text-light">📧 <?= $member['email'] ?></small>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

    </div>
  </div>
</div>
<!-- Team End -->



    <!-- Testimonial Start -->
<div class="container-fluid testimonial py-5" id="testimonials">
    <div class="container py-5">
        <div class="text-center mx-auto mb-5" style="max-width: 800px;">
            <p class="fs-4 text-uppercase text-primary">Testimonials</p>
            <h1 class="display-4 mb-4 text-white">What Our Clients Say!</h1>
        </div>
        <div class="owl-carousel testimonial-carousel">
            
            <!-- Review 1 -->
            <div class="testimonial-item rounded p-4">
                <div class="row">
                    <div class="col-4">
                        <div class="d-flex flex-column mx-auto">
                            <div class="rounded-circle mb-4" style="border: dashed; border-color: var(--bs-white);">
                                <img src="img/testimonial-1.jpg" class="img-fluid rounded-circle" alt="">
                            </div>
                            <div class="text-center">
                                <h4 class="mb-2 text-primary">Ayesha Khan</h4>
                                <p class="m-0 text-white">Hair Treatment</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="position-absolute" style="top: 20px; right: 25px;">
                            <i class="fa fa-quote-right fa-2x text-secondary"></i>
                        </div>
                        <div class="testimonial-content">
                            <div class="d-flex mb-4">
                                <i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                            </div>
                            <p class="fs-5 mb-0 text-white">I had a keratin hair treatment at Glammer Hub. The staff was very professional and friendly. My hair feels silky and smooth. Highly recommended!</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="testimonial-item rounded p-4">
                <div class="row">
                    <div class="col-4">
                        <div class="d-flex flex-column mx-auto">
                            <div class="rounded-circle mb-4" style="border: dashed; border-color: var(--bs-white);">
                                <img src="img/testimonial-2.jpg" class="img-fluid rounded-circle" alt="">
                            </div>
                            <div class="text-center">
                                <h4 class="mb-2 text-primary">Fatima Ali</h4>
                                <p class="m-0 text-white">Manicure</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="position-absolute" style="top: 20px; right: 25px;">
                            <i class="fa fa-quote-right fa-2x text-secondary"></i>
                        </div>
                        <div class="testimonial-content">
                            <div class="d-flex mb-4">
                                <i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="fs-5 mb-0 text-white">My manicure experience was wonderful. The staff was very gentle and careful. The environment is relaxing and clean. Will come again!</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="testimonial-item rounded p-4">
                <div class="row">
                    <div class="col-4">
                        <div class="d-flex flex-column mx-auto">
                            <div class="rounded-circle mb-4" style="border: dashed; border-color: var(--bs-white);">
                                <img src="img/testimonial-3.jpg" class="img-fluid rounded-circle" alt="">
                            </div>
                            <div class="text-center">
                                <h4 class="mb-2 text-primary">Sana Malik</h4>
                                <p class="m-0 text-white">Pedicure</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="position-absolute" style="top: 20px; right: 25px;">
                            <i class="fa fa-quote-right fa-2x text-secondary"></i>
                        </div>
                        <div class="testimonial-content">
                            <div class="d-flex mb-4">
                                <i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                            </div>
                            <p class="fs-5 mb-0 text-white">The pedicure service was amazing! My feet feel so soft and refreshed. The staff was kind and made sure I was comfortable throughout.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 4 -->
            <div class="testimonial-item rounded p-4">
                <div class="row">
                    <div class="col-4">
                        <div class="d-flex flex-column mx-auto">
                            <div class="rounded-circle mb-4" style="border: dashed; border-color: var(--bs-white);">
                                <img src="img/testimonial-4.jpg" class="img-fluid rounded-circle" alt="">
                            </div>
                            <div class="text-center">
                                <h4 class="mb-2 text-primary">Zainab Hussain</h4>
                                <p class="m-0 text-white">Facial</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="position-absolute" style="top: 20px; right: 25px;">
                            <i class="fa fa-quote-right fa-2x text-secondary"></i>
                        </div>
                        <div class="testimonial-content">
                            <div class="d-flex mb-4">
                                <i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="fs-5 mb-0 text-white">I tried their gold facial and it was a great experience. The staff was polite and explained everything. My skin feels glowing and fresh!</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 5 -->
            <div class="testimonial-item rounded p-4">
                <div class="row">
                    <div class="col-4">
                        <div class="d-flex flex-column mx-auto">
                            <div class="rounded-circle mb-4" style="border: dashed; border-color: var(--bs-white);">
                                <img src="img/testimonial-5.jpg" class="img-fluid rounded-circle" alt="">
                            </div>
                            <div class="text-center">
                                <h4 class="mb-2 text-primary">Maryam Sheikh</h4>
                                <p class="m-0 text-white">Hair Styling</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="position-absolute" style="top: 20px; right: 25px;">
                            <i class="fa fa-quote-right fa-2x text-secondary"></i>
                        </div>
                        <div class="testimonial-content">
                            <div class="d-flex mb-4">
                                <i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                            </div>
                            <p class="fs-5 mb-0 text-white">Loved the hair styling for my party! The stylist was very talented and the whole team was so friendly. Got so many compliments!</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 6 -->
            <div class="testimonial-item rounded p-4">
                <div class="row">
                    <div class="col-4">
                        <div class="d-flex flex-column mx-auto">
                            <div class="rounded-circle mb-4" style="border: dashed; border-color: var(--bs-white);">
                                <img src="img/testimonial-6.jpg" class="img-fluid rounded-circle" alt="">
                            </div>
                            <div class="text-center">
                                <h4 class="mb-2 text-primary">Hina Raza</h4>
                                <p class="m-0 text-white">Facial & Pedicure</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="position-absolute" style="top: 20px; right: 25px;">
                            <i class="fa fa-quote-right fa-2x text-secondary"></i>
                        </div>
                        <div class="testimonial-content">
                            <div class="d-flex mb-4">
                                <i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="fs-5 mb-0 text-white">Had a combo facial and pedicure session. The staff was kind and welcoming, service was excellent. Glammer Hub always makes me feel special!</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Testimonial End -->



<!-- Feedback Start -->
<div class="container-fluid contact py-5" id="feedback" style="background: var(--bs-primary);">
    <div class="container pt-5">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="text-center">
                    <h1 class="display-3 text-white mb-4">We Value Your Feedback</h1>
                    <p class="text-white fs-4">Please share your thoughts, suggestions, or concerns below.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="contact-form rounded p-5 bg-white">
                    <h1 class="display-6 mb-4">Submit Your Feedback</h1>
                    
                    <!-- ✅ Feedback Form Start -->
                    <form method="POST" action="feedback.php">
                        <div class="row gx-4 gy-3">
                            <div class="col-xl-6">
                                <input type="text" name="name" class="form-control border-0 py-3 px-4" placeholder="Your Name" required>
                            </div>
                            <div class="col-xl-6">
                                <input type="email" name="email" class="form-control border-0 py-3 px-4" placeholder="Your Email" required>
                            </div>
                            <div class="col-12">
                                <textarea name="message" class="form-control border-0 py-3 px-4" rows="4" placeholder="Your Feedback" required></textarea>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3 px-5" type="submit" name="submit">Send Feedback</button>
                            </div>
                        </div>
                    </form>
                    <!-- ✅ Feedback Form End -->

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Feedback End -->


<div class="container-fluid pb-5">
    <div class="container py-5">
        <div class="row g-4 align-items-center">
            <div class="col-12">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="d-inline-flex bg-light w-100 border border-primary p-4 rounded">
                            <i class="fas fa-map-marker-alt fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Address</h4>
                                <p class="mb-0">Aptech North Nazimabad, Karachi</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="d-inline-flex bg-light w-100 border border-primary p-4 rounded">
                            <i class="fas fa-envelope fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Email Us</h4>
                                <p class="mb-0">glammerhub@gmail.com</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="d-inline-flex bg-light w-100 border border-primary p-4 rounded">
                            <i class="fa fa-phone-alt fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Telephone</h4>
                                <p class="mb-0">(+012) 3456 7890 123</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="rounded">
                    <iframe class="rounded-top w-100" 
                            style="height: 450px; margin-bottom: -6px;" src="https://www.google.com/maps/embed?pb=!1m12!1m8!1m3!1d44091.91282328135!2d67.044948!3d24.9389513!3m2!1i1024!2i768!4f13.1!2m1!1saptech%20north%20nazimabad!5e1!3m2!1sen!2s!4v1756394431115!5m2!1sen!2s" 
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class=" text-center p-4 rounded-bottom bg-primary">
                    <h4 class="text-white fw-bold">Follow Us</h4>
                    <div class="d-flex align-items-center justify-content-center">
                        <a target="_blank" href="#" class="btn btn-light btn-light-outline-0 btn-square rounded-circle me-3"><i class="fab fa-facebook-f"></i></a>
                        <a target="_blank" href="#" class="btn btn-light btn-light-outline-0 btn-square rounded-circle me-3"><i class="fab fa-twitter"></i></a>
                        <a target="_blank" href="#" class="btn btn-light btn-light-outline-0 btn-square rounded-circle me-3"><i class="fab fa-instagram"></i></a>
                        <a target="_blank" href="#" class="btn btn-light btn-light-outline-0 btn-square rounded-circle"><i class="fab fa-linkedin-in"></i></a>
                    </div>   
                </div>
            </div>
        </div>
    </div>
</div>



        <?php include ("footer.php"); ?>


    