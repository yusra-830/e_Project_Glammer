<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Glammer Hub</title>
    <link rel="icon" href="img/logo.png">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=PT+Serif:wght@400;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

    <!-- Spinner Start -->
    <!-- <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center" style="background-color:black;">
        <div class="spinner-grow text-primary" role="status"></div>
    </div> -->
    <!-- Spinner End -->


    <!-- Navbar start -->
    <!-- <?php session_start(); ?> -->
    <div class="container-fluid sticky-top px-0">
        <div class="container-fluid bg-light" style="z-index: 9;">
            <div class="container px-0">
                <nav class="navbar navbar-light navbar-expand-xl">
                    <!-- Logo -->
                    <a href="index.php" class="navbar-brand">
                        <img src="img/logo.png" style="width:180px; height:50px; object-fit:cover;" alt="Logo">
                    </a>

                    <!-- Toggle (mobile) -->
                    <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars text-primary"></span>
                    </button>

                    <!-- Links + Actions -->
                    <div class="collapse navbar-collapse bg-light py-3" id="navbarCollapse">
                        <!-- Centered Nav Links -->
                        <div class="navbar-nav mx-auto text-center">
                            <a href="index.php" class="nav-item nav-link active"
                                style="font-weight:600; font-size:18px; color:#333;"
                                onmouseover="this.style.color='#d63384'"
                                onmouseout="this.style.color='#333'">Home</a>

                            <a href="about.php" class="nav-item nav-link"
                                style="font-weight:600; font-size:18px; color:#333;"
                                onmouseover="this.style.color='#d63384'"
                                onmouseout="this.style.color='#333'">About</a>

                            <a href="services.php" class="nav-item nav-link"
                                style="font-weight:600; font-size:18px; color:#333;"
                                onmouseover="this.style.color='#d63384'"
                                onmouseout="this.style.color='#333'">Services</a>

                            <a href="#deals" class="nav-item nav-link"
                                style="font-weight:600; font-size:18px; color:#333;"
                                onmouseover="this.style.color='#d63384'"
                                onmouseout="this.style.color='#333'">Deals</a>

                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
                                    style="font-weight:600; font-size:18px; color:#333;"
                                    onmouseover="this.style.color='#d63384'"
                                    onmouseout="this.style.color='#333'">More</a>
                                <div class="dropdown-menu m-0 rounded-0"
                                    style="background-color:#d63384; border:none;">

                                    <a href="#teams" class="dropdown-item"
                                        style="font-weight:600; font-size:16px; color:#fff;"
                                        onmouseover="this.style.color='#000'"
                                        onmouseout="this.style.color='#c8418bff'">Team</a>

                                    <a href="#testimonials" class="dropdown-item"
                                        style="font-weight:600; font-size:16px; color:#fff;"
                                        onmouseover="this.style.color='#000'"
                                        onmouseout="this.style.color='#c8418bff'">Testimonial</a>

                                    <a href="#gallery" class="dropdown-item"
                                        style="font-weight:600; font-size:16px; color:#fff;"
                                        onmouseover="this.style.color='#000'"
                                        onmouseout="this.style.color='#c8418bff'">Gallery</a>
                                </div>
                            </div>

                            <a href="#feedback" class="nav-item nav-link"
                                style="font-weight:600; font-size:18px; color:#333;"
                                onmouseover="this.style.color='#d63384'"
                                onmouseout="this.style.color='#333'">Feedback</a>
                        </div>

                        <!-- Right Side: User Section -->
                        <div class="d-flex align-items-center">
                            <?php if (!empty($_SESSION['client_id'])): ?>
                                <span class="me-2 fw-semibold">Hi, <?= htmlspecialchars($_SESSION['client_name']); ?></span>

                                <?php if (!empty($_SESSION['role_id']) && $_SESSION['role_id'] == 4): ?>
                                    <a href="appointment.php" class="btn btn-sm btn-primary rounded-pill px-3 me-2">Book Now</a>
                                    <a href="appointment_view.php" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-2">My Bookings</a>
                                <?php endif; ?>

                                <a href="logout.php" class="btn btn-sm btn-outline-danger rounded-pill px-3">Logout</a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-sm btn-primary rounded-pill px-3 me-2">Login</a>
                                <a href="signup.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Signup</a>
                            <?php endif; ?>

                        </div>

                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar End -->