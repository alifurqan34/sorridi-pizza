  <?php
  session_start();
  include 'inc/header.php';
  include "assets/db.php";
  ?>

  <!-- BACKGROUND -->
  <div class="container-fluid p-0">
    <div class="bg-green">
      <h1>Cod De Verificare</h1>
    </div>
  </div>

  <!-- Verification form -->
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="authantic">
          <h1>Cod de verificare</h1>
          <p>Introdu codul trimis pe email pentru a continua.</p>
        </div>

        <form action="" method="POST">
          <div class="inquiry-form">
            <div class="form-group">
              <label for="verify_code" class="update-name">Introdu codul de verificare</label>
              <input
                class="form-control update-here"
                id="verify_code"
                type="text"
                name="invite_code"
                placeholder="Introdu codul de verificare" />
            </div>
            <div class="update-top">
              <button type="submit" name="verify" class="update-btn">verificare</button>
            </div>
          </div>
        </form>
  <?php
  include 'assets/db.php';


  if (isset($_POST['verify'])) {
      $code = $_POST['invite_code'];

      $sql = "SELECT * FROM sorridi WHERE `invitation code` = '$code'";
      $result = mysqli_query($con, $sql);

      if (mysqli_num_rows($result) > 0) {
          $_SESSION['reset_code'] = $code;
          echo "
          <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
          <script>
              Swal.fire({
                  icon: 'success',
                  title: 'Code Verified!',
                  text: 'Redirecting to set new password...',
                  timer: 2000,
                  showConfirmButton: false
              }).then(() => {
                  window.location.href = 'set-password.php';
              });
          </script>";
      } else {
          echo "
          <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
          <script>
              Swal.fire({
                  icon: 'error',
                  title: 'Invalid Code!',
                  text: 'Please try again.'
              });
          </script>";
      }
  }
  ?>
      </div>
    </div>
  </div>

  <?php include 'inc/footer.php'; ?>
  <script src="assets/js/script.js"></script>
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
    crossorigin="anonymous"></script>
