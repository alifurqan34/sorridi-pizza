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
    <!-- fontawesome -->
    <script
      src="https://kit.fontawesome.com/8a4f8a69d2.js"
      crossorigin="anonymous"
    ></script>
    <link rel="stylesheet" href="assets/css/style.css" />
    <title>Sorridi Pizza</title>
  </head>
  <body>
         <!-- Top navbar -->
    <nav class="navbar navbar-expand-lg navbar-top">
      <div class="container">
        <div class="call-section">
          <a class="navbar-brand" href="#">
            <i class="fa-solid fa-phone"></i>
            <a href="tel:+400757656212">+40 0757 656 212</a>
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
          <img src="assets/img/Logo.png" width="100" />
        </a>

        <!-- Mobile cart icon and toggle button -->
        <div class="d-flex d-lg-none align-items-center ms-auto">
            <button class="navbar-toggler" type="button" id="openSidebar">
                <i class="fa-solid fa-bars toggle-bars"></i>
            </button>
            <a href="menu-cart.php"><i class="fa-solid fa-cart-shopping"></i></a>
        </div>

        <!-- Desktop navbar -->
        <div class="collapse navbar-collapse justify-content-center">
          <ul class="navbar-nav active-nav">
            
            <li class="nav-item">
                <a class="nav-link navbar-links-sec" href="services.php">
                <a class="nav-link active navbar-links-sec" href="index.php">Meniu</a>
            </li>
            <li class="nav-item">
                <a class="nav-link navbar-links-sec" href="about.php"
                >Despre noi</a
                >
            </li>
            <li class="nav-item">
                <a class="nav-link navbar-links-sec" href="contact.php"
                >Contact</a
                >
            </li>
            <li class="nav-item">
                <a class="nav-link navbar-links-sec" href="FAQ'S.php"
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
                >urmărirea comenzii</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link navbar-links-sec" href="contact.php"
                >Contact</a
              >
            </li>
            <li class="nav-item btn-section">
              <a href="create-account.php"
                ><button class="btn form-btns reg-btn">Register</button></a
              >
            </li>
            <li class="nav-item btn-section">
              <a href="authentication.php"
                ><button class="btn form-btns log-btn">Login</button></a
              >
            </li>
          </ul>
        </div>

        <!-- Desktop cart & buttons -->
        <div class="d-none d-lg-flex align-items-center">
          <a href="#"><i class="fa-solid fa-cart-shopping"></i></a>
          <!-- <a href="create-account.html"
            ><button class="btn form-btns reg-btn" type="button">
              Register
            </button></a
          > -->
          <a href="authentication.php">
            <button class="btn form-btns" type="button"> 
              <i class="fa-solid fa-user user-acc"></i>
              My Account
            </button></a>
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
          <a href="index.php"><li>Acasa</li></a>
          <a href="about-us.php"><li class="active">Despre noi</li></a>
          <a href="menus.php"><li>Meniu</li></a>
          <a href="location.php"><li>Locatie</li></a>
          <a href="catering.php"><li>Catering</li></a>
          <a href="track-order.php"><li>urmărirea comenzii</li></a>
          <a href="contact.php"><li>Contact</li></a>
        </ul>
      </div>
      <div class="sidebar-bottom">
        <a href="authentication.php"
          ><button class="btn login-red-btn">Login</button></a>
        <a href="create-account.php"><button class="btn reg-green-btn">Register</button></a>
      </div>
    </div>