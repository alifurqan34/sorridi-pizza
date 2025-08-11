<?php include 'inc/header.php'; ?>
<!-- BACKGROUND -->
<div class="container-fluid p-0">
  <div class="bg-green">
    <h1>Resetează parola</h1>
  </div>
</div>

<!-- TABS FORM HERE -->
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="authantic">
        <h1>Resetează parola</h1>
        <p>Introdu adresa ta de email pentru a reseta parola.</p>
      </div>
      <div class="tabs-form">
        <ul class="nav nav-tabs custom-tabs" id="loginTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button
              class="nav-link active"
              data-bs-toggle="tab"
              data-bs-target="#phone-tab"
              type="button"
              role="tab">
              Phone
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button
              class="nav-link"
              data-bs-toggle="tab"
              data-bs-target="#email"
              type="button"
              role="tab">
              Email
            </button>
          </li>
        </ul>

        <!-- TAB CONTENT GOES HERE -->
        <div class="tab-content">
          <div
            class="tab-pane fade show active"
            id="phone-tab"
            role="tabpanel">
            <!-- Replace with your phone form -->
            <form action="" method="post">
              <div class="send-form">
                <label for="mobileNumber" class="form-label data-name">Număr de telefon</label>
                <input
                  id="phone"
                  type="tel"
                  class="update-here"
                  name="Phone"
                  placeholder="123 456 780"
                  required />
              </div>


              <div class="update-top">
                <button type="submit" name="nsubmit" class="update-btn">Solicită resetarea</button></a>
              </div>
            </form>
            <?php

            include 'assets/db.php';
            if (isset($_POST['nsubmit'])) {
              $phone = $_POST['Phone'];
              if ($phone == "") {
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
                $query = "SELECT * FROM `sorridi` WHERE `phone number` = '$phone'";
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
          text: "Phone number not found.",
          footer: "<a href=\'#\'>Need help?</a>"
        });
      };
      document.head.appendChild(script);
    </script>';
                } else {
                  $row = mysqli_fetch_assoc($res);
                  $invite_phone = $row['invitation code'];
   
                  $_SESSION['reset_phone'] = $invite_phone;
                  echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                  Swal.fire({
                    icon: 'success',
                    title: 'correct phonenumber!',
                    text: 'Redirecting to verification page to enter invitation code... ',
                    timer: 2000,
                    showConfirmButton: false
                  }).then(() => {
                    window.location.href = 'verification-form.php';
                  });
                </script>";
                  exit();
                }
              }
              mysqli_close($con);
            }
            ?>
          </div>
          <div class="tab-pane fade" id="email" role="tabpanel">
            <!-- Replace with your email form -->
            <form action="" method="post">
              <div class="form-group">
                <label for="name" class="update-name">Email</label>
                <input
                  class="form-control update-here"
                  id="name"
                  type="email"
                  name="Name"
                  placeholder="Email" />
              </div>
              <div class="update-top">
                <a href="verification-form.php"><button type="submit" name="submit" class="update-btn">Solicită resetarea</button></a>
            </form>
            <?php

            include 'assets/db.php';
            if (isset($_POST['submit'])) {
              $email = $_POST['Name'];
              if ($email == "") {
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
          text: "Email not found.",
          footer: "<a href=\'#\'>Need help?</a>"
        });
      };
      document.head.appendChild(script);
    </script>';
                } else {
                  $row = mysqli_fetch_assoc($res);
                  $invite_code = $row['invitation code'];
                  session_start();
                  $_SESSION['reset_user'] = $invite_code;
                  echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                  Swal.fire({
                    icon: 'success',
                    title: 'correct email!',
                    text: 'Redirecting to verification page to enter invitation code... ',
                    timer: 2000,
                    showConfirmButton: false
                  }).then(() => {
                    window.location.href = 'verification-form.php';
                  });
                </script>";
                  exit();
                }
              }
              mysqli_close($con);
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<?php include 'inc/footer.php'; ?>
<script src="assets/js/script.js"></script>
<script
  src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
  crossorigin="anonymous"></script>
</body>

</html>