<?php

include 'inc/header.php';
?>
<!-- BACKGROUND -->
<div class="container-fluid p-0">
  <div class="bg-green">
    <h1>Autentificare</h1>
  </div>
</div>

<!-- TABS FORM HERE -->
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="authantic">
        <h1>Autentificare</h1>
        <p>Intră în contul tău pentru a continua.</p>
      </div>
      <div class="tabs-form">
        <ul class="nav nav-tabs custom-tabs" id="loginTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#phone-tab" type="button" role="tab">Phone</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#email" type="button" role="tab">Email</button>
          </li>
        </ul>

        <!-- TAB CONTENT -->
        <form method="post">
          <div class="tab-content">
            <!-- PHONE TAB -->
            <div class="tab-pane fade show active" id="phone-tab" role="tabpanel">
              <div class="send-form">
                <label for="phone" class="form-label data-name">Număr de telefon</label>
                <input type="number" class="update-here" id="phone" name="phone" placeholder="123 456 780" required />
              </div>
              <div class="form-group">
                <label for="phone-password" class="update-name">Parolă</label>
                <input type="password" class="form-control update-here" id="phone-password" name="npass" placeholder="Parolă" required />
              </div>
              <div class="tab-checkboxes">
                <label>
                  <input class="form-check-input" type="checkbox"/>
                  Salvează informațiile
                </label>
                <a href="reset-password.php">Am uitat parola</a>
              </div>
              <div class="update-top">
                <button type="submit" name="signin" class="update-btn">Login</button>
              </div>
            </div>

<?php
include 'assets/db.php';
if (isset($_POST['signin'])) {
  $number = $_POST['phone']; 
  $npass = $_POST['npass'];

  if ($number == "" || $npass == "") {
    echo '
    <script>
      var script = document.createElement("script");
      script.src = "https://cdn.jsdelivr.net/npm/sweetalert2@11";
      script.onload = function() {
        Swal.fire({
          icon: "error",
          title: "Error!",
          text: "All fields are required.",
          footer: "<a href=\'#\'>Need help?</a>"
        });
      };
      document.head.appendChild(script);
    </script>';
  } else {
    $query = "SELECT * FROM `sorridi` WHERE `phone number` = '$number'";
    $res = mysqli_query($con, $query);
    $conn = mysqli_num_rows($res);

    if ($conn == 0) {
      echo '
      <script>
        var script = document.createElement("script");
        script.src = "https://cdn.jsdelivr.net/npm/sweetalert2@11";
        script.onload = function() {
          Swal.fire({
            icon: "error",
            title: "Error!",
            text: "This phone number does not exist.",
            footer: "<a href=\'#\'>Need help?</a>"
          });
        };
        document.head.appendChild(script);
      </script>';
    } else {
      $row = mysqli_fetch_assoc($res);
      $dpass = $row['password'];
      if ($npass == $dpass) { // FIXED comparison
        echo '
        <script>
          var script = document.createElement("script");
          script.src = "https://cdn.jsdelivr.net/npm/sweetalert2@11";
          script.onload = function() {
            Swal.fire({
              icon: "success",
              title: "Success!",
              text: "User login successful through phone number."
            }).then(() => {
              window.location.href = "index.php"; // Redirect to index page
            });
          };
          document.head.appendChild(script);
        </script>';
      } else {
        echo '
        <script>
          var script = document.createElement("script");
          script.src = "https://cdn.jsdelivr.net/npm/sweetalert2@11";
          script.onload = function() {
            Swal.fire({
              icon: "error",
              title: "Error!",
              text: "Invalid Password",
              footer: "<a href=\'#\'>Need help?</a>"
            });
          };
          document.head.appendChild(script);
        </script>';
      }
    }
  }
}
?>

        </form>
       
          <!-- EMAIL TAB -->
          <div class="tab-pane fade" id="email" role="tabpanel">
            <div class="form-group">
               <form method="post">
              <label for="email" class="update-name">Email</label>
              <input type="email" class="form-control update-here" id="email" name="email" placeholder="Email" required />
            </div>
            <div class="form-group">
              <label for="email-password" class="update-name">Password</label>
              <input type="password" class="form-control update-here" id="email-password" name="epass" placeholder="Password" required />
              <div class="tab-checkboxes">
                <label>
                  <input class="form-check-input" type="checkbox" required />
                  Salvează informațiile
                </label>
                <a href="reset-password.php">Am uitat parola</a>
              </div>
            </div>
            <div class="update-top">
              <button type="submit" name="login" class="update-btn">Login</button>
            </div>
          </div>
      </div>
      <?php
// include 'db.php'; // Make sure to include your DB connection
include 'assets/db.php';
if (isset($_POST['login'])) {
  $email = $_POST['email']; // FIXED: 'phone' instead of 'number'
  $epass = $_POST['epass'];

  if ($email == "" || $epass == "") {
    echo '
    <script>
      var script = document.createElement("script");
      script.src = "https://cdn.jsdelivr.net/npm/sweetalert2@11";
      script.onload = function() {
        Swal.fire({
          icon: "error",
          title: "Error!",
          text: "All fields are required.",
          footer: "<a href=\'#\'>Need help?</a>"
        });
      };
      document.head.appendChild(script);
    </script>';
  } else {
    $query = "SELECT * FROM `sorridi` WHERE `email address` = '$email'";
    $res = mysqli_query($con, $query);
    $conn = mysqli_num_rows($res);

    if ($conn == 0) {
      echo '
      <script>
        var script = document.createElement("script");
        script.src = "https://cdn.jsdelivr.net/npm/sweetalert2@11";
        script.onload = function() {
          Swal.fire({
            icon: "error",
            title: "Error!",
            text: "This email does not exist.",
            footer: "<a href=\'#\'>Need help?</a>"
          });
        };
        document.head.appendChild(script);
      </script>';
    } else {
      $row = mysqli_fetch_assoc($res);
      $dpass = $row['password'];
      if ($epass == $dpass) {
        echo '
        <script>
          var script = document.createElement("script");
          script.src = "https://cdn.jsdelivr.net/npm/sweetalert2@11";
          script.onload = function() {
            Swal.fire({
              icon: "success",
              title: "Success!",
              text: "User login successful throug email."
            }).then(() => {
              window.location.href = "index.php"; // Redirect to index page
            });
          };
          document.head.appendChild(script);
        </script>';
      } else {
        echo '
        <script>
          var script = document.createElement("script");
          script.src = "https://cdn.jsdelivr.net/npm/sweetalert2@11";
          script.onload = function() {
            Swal.fire({
              icon: "error",
              title: "Error!",
              text: "Invalid Password",
              footer: "<a href=\'#\'>Need help?</a>"
            });
          };
          document.head.appendChild(script);
        </script>';
      }
    }
  }
}
?>
      </form>

      <!-- PHP LOGIN HANDLING -->

    </div>
  </div>
</div>
</div>

<?php include 'inc/footer.php'; ?>
<script src="assets/js/script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>