<?php include ("nav.php"); ?>

        <!-- Modal Search Start -->
        <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content rounded-0">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex align-items-center">
                        <div class="input-group w-75 mx-auto d-flex">
                            <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                            <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Search End -->



        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb py-5" style="background: url('img/team.jpg') no-repeat center center/cover;">
            <div class="container text-center py-5">
                <h3 class="text-white display-3 mb-4">Our Gallery</h3>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-white">Gallery</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        
  
          <!-- Gallery Start -->
<div class="container-fluid gallery py-5 bg-light">
  <div class="container-fluid py-5">   <!-- container ki jagah container-fluid -->
    <div class="text-center mx-auto mb-5" style="max-width: 800px;">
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
      
         <?php include ("footer.php"); ?>