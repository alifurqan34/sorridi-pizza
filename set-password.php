

<?php 
include 'inc/header.php'; 
include 'assets/db.php';



if (!isset($_SESSION['reset_code'])) {
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Acces interzis',
            text: 'Codul de invitație lipsește.',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = 'authentication.php';
        });
    </script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    $code = $_SESSION['reset_code'];

    if (empty($new_pass) || empty($confirm_pass)) {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Toate câmpurile sunt obligatorii'
            });
        </script>";
    } elseif ($new_pass !== $confirm_pass) {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Parolele nu se potrivesc'
            });
        </script>";
    } else {
        // $hashed = password_hash($new_pass, PASSWORD_DEFAULT);

        $sql = "UPDATE sorridi SET `password` = '$new_pass' WHERE `invitation code` = '$code'";
        if (mysqli_query($con, $sql)) {
            unset($_SESSION['reset_code']);
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'Success',
                    title: 'Password changed successfully',
                    text: 'You can now log in.',
                    timer: 2500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = '';
                });
            </script>";
        } else {
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'Error',
                    title: 'Error saving!',
                    text: 'Try again.'
                });
            </script>";
        }
    }
}
?>




    <!-- BACKGROUND -->
    <div class="container-fluid p-0">
      <div class="bg-green">
        <h1>Setează O Parolă Nouă</h1>
      </div>
    </div>

    <!-- Verification form -->
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="authantic">
            <h1>Setează o parolă nouă</h1>
            <p>Alege o parolă nouă pentru contul tău.</p>
          </div>
         <form action="" method="POST">
           <div class="inquiry-form">
            <div class="form-group">
              <label for="name" class="update-name">Parolă</label>
              <input
                class="form-control update-here"
                id="name"
                type="password"
                name="new_password"
                placeholder="Parolă"
              />
            </div>

            <div class="form-group">
              <label for="name" class="update-name">Repetă parola</label>
              <input
                class="form-control update-here"
                id="name"
                type="password"
                name="confirm_password"
                placeholder="Repetă parola"
              />
            </div>
            <div class="update-top">
              <a href="#"
                ><button type="submit" class="update-btn">Salvează parola</button></a
              >
            </div>
          </div>
          
         </form>
        </div>
      </div>
    </div>

    <?php include 'inc/footer.php'; ?>
    <script src="assets/js/script.js"></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>
  </body>
</html>




