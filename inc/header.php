<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous"
    />
    <script
      src="https://kit.fontawesome.com/8a4f8a69d2.js"
      crossorigin="anonymous"
    ></script>
    <!-- Owl Carousel CSS -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"
    />
    <!-- Swiper CSS -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    />
    <!-- custom css -->
    <link rel="stylesheet" href="assets/css/style.css" />
    <title>Sorridi Pizza</title>
  </head>
  <body>
      <div class="main-content">
    <!-- Top navbar -->
    <nav class="navbar navbar-expand-lg navbar-top">
      <div class="container">
        <div class="call-section">
          <a class="navbar-brand" href="#">
            <i class="fa-solid fa-phone"></i>
            <a href="tel:+400757656212">+40 757 656 212  &nbsp;|</a>&nbsp;<a href="tel:+40751012886">+40 751 012 886</a>
          </a>
        </div>
        <span class="navbar-text">
           <a href="#"><i class="fa-brands fa-tiktok"></i></a>
          <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="https://www.instagram.com/sorridipizza.ro/"><i class="fa-brands fa-square-instagram"></i></a>
        </span>
      </div>
    </nav>

    <!-- MAIN NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-main">
      <div class="container">
        <!-- Logo -->
        <a class="navbar-brand logo-img" href="index.php">
          <img src="assets/img/logo.png" width="100" />
        </a>

        <!-- Mobile cart icon and toggle button -->
        <div class="d-flex d-lg-none align-items-center ms-auto">
          <a href="menu-cart.php"><i class="fa-solid fa-cart-shopping"></i></a>
          <button class="navbar-toggler" type="button" id="openSidebar">
            <i class="fa-solid fa-bars toggle-bars"></i>
          </button>
        </div>

        <!-- Desktop navbar -->
        <div class="collapse navbar-collapse justify-content-center">
          <ul class="navbar-nav active-nav">
            <li class="nav-item">
              <a class="nav-link active navbar-links-sec" href="index.php"
                >Acasa</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link navbar-links-sec" href="about-us.php">Despre noi</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link navbar-links-sec" href="menus.php">Meniu</a>
            </li>
            <li class="nav-item">
              <a class="nav-link navbar-links-sec" href="location.php"
                >Locatie</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link navbar-links-sec" href="catering.php"
                >Catering</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link navbar-links-sec" href="track-order.php"
                >Urmărirea comenzii</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link navbar-links-sec" href="contact.php"
                >Contact</a
              >
            </li>
            <li class="nav-item btn-section">
             <?php if (isset($_SESSION['user_id'])): ?>
    <a href="my-account.php">
        <button class="btn form-btns log-btn">
            <i class="fa-solid fa-user user-acc"></i> My Account
        </button>
    </a>
<?php else: ?>
    <a href="create-account.php">
        <button class="btn form-btns reg-btn">Register</button>
    </a>
    <a href="authentication.php">
        <button class="btn form-btns log-btn">Login</button>
    </a>
<?php endif; ?>
            </li>
          </ul>
        </div>

        <!-- Desktop cart & buttons -->
        <div class="d-none d-lg-flex align-items-center">
          <a href="menu-cart.php"><i class="fa-solid fa-cart-shopping"></i></a>
          <a href="create-account.php"
            ><button class="btn form-btns reg-btn" type="button">
              Register
            </button></a
          >
          <a href="authentication.php"
            ><button class="btn form-btns" type="button">Login</button></a
          >
        </div>
      </div>
    </nav>

    <!-- SIDEBAR OVERLAY -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Mobile Sidebar -->
    <div class="mobile-sidebar" id="mobileSidebar">
      <div>
          <div class="sidebar-header">
          <img src="assets/img/logo.png" alt="Logo" />
        </div>
       <ul class="sidebar-menu">
          <a href="index.php"><li class="active">Acasa</li></a>
          <a href="about-us.php"><li >Despre noi</li></a>
          <a href="menus.php"><li>Meniu</li></a>
          <a href="location.php"><li>Locatie</li></a>
          <a href="catering.php"><li>Catering</li></a>
          <a href="track-order.php"><li>urmărirea comenzii</li></a>
          <a href="contact.php"><li>Contact</li></a>
        </ul>
      </div>
      <div class="sidebar-bottom">
        <a href="authentication.php"
          ><button class="btn login-red-btn">Login</button></a
        >
        <a href="create-account.php"
          ><button class="btn reg-green-btn">Register</button></a
        >
      </div>
    </div>