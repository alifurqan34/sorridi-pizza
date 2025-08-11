
 
 <?php include 'inc/header.php';?>
    <!-- BACKGROUND -->
    <div class="container-fluid p-0">
      <div class="bg-green">
        <h1>Creează un cont</h1>
      </div>
    </div>

    <!-- Verification form -->
    <div class="container">

    <form action="" method="post">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="authantic">
        <h1>Creează Un Cont</h1>
        <p>
          Înregistrează-te pentru a începe experiența ta
          <br />personalizată.
        </p>
      </div>
      <div class="create-acc">
        <div class="row">
          <div class="col-md-6">
            <label for="state" class="form-label update-name">Prenume</label>
            <input type="text" class="form-control update-here" id="state" placeholder="Prenume" name="name" />
          </div>
          <div class="col-md-6">
            <label for="city" class="form-label update-name">Nume de familie</label>
            <input type="text" class="form-control update-here" id="city" placeholder="Nume de familie" name="family" />
          </div>

          <div class="col-md-6">
            <label for="state" class="form-label update-name">Adresă de email</label>
            <input type="text" class="form-control update-here" id="state" placeholder="Adresă de email" name="email" />
          </div>
          <div class="col-md-6 flag-bg">
            <label for="city" class="form-label update-name">Număr de telefon</label>
            <div class="send-form">
              <input id="phone" type="tel" class="update-here" placeholder="123 456 780" name="phone" required />
            </div>
          </div>
          <div class="form-group">
            <label for="name" class="update-name">Data nașterii</label>
            <input class="form-control update-here" id="name" type="date" name="birthdate" placeholder="Data nașterii" />
          </div>
          <div class="col-md-6">
            <label for="state" class="form-label update-name">Parolă</label>
            <input type="text" class="form-control update-here" id="state" placeholder="Parolă" name="password" />
          </div>
          <div class="col-md-6">
            <label for="city" class="form-label update-name">Confirmă parola</label>
            <input type="text" class="form-control update-here" id="city" placeholder="Confirmă parola" name="confirm-password" />
          </div>
          <div class="form-group">
            <label for="invite-code" class="update-name">Cod de invitație</label>
            <input class="form-control update-here" id="invite-code" type="text" name="invite-code" placeholder="Cod de invitație" />
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="tick-it">
                <p>
                  Sunt de acord să primesc informații despre oferte speciale,
                  promoții și campanii de la Sorridi Pizza:
                </p>
                <div class="custom-checkboxes">
                  <label>
                    <input class="form-check-input" type="checkbox" value="option1" name="options[]" />
                    Prin email
                  </label>
                  <br />
                  <label>
                    <input class="form-check-input" type="checkbox" value="option2" name="options[]" />
                    Prin SMS
                  </label>
                  <label>
                    <input class="form-check-input" type="checkbox" value="option3" name="options[]" />
                    Sunt de acord cu
                    <a href="terms-condition.php">termenii și condițiile</a>,
                    respectiv cu politica de confidențialitate și cu
                    prelucrarea datelor mele în scopul procesării comenzilor
                    plasate de mine.
                  </label>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="update-top">
          <button class="update-btn" type="submit" name="submit">Creează un cont</button>
        </div>
      </div>
    </div>
  </div>
</form>

<?php
if (isset($_POST['submit'])) {
    include 'assets/db.php'; // your database connection file

    // Collecting form inputs
    $name = $_POST['name'];
    $family = $_POST['family'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $birthdate = $_POST['birthdate'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];
    // $invite_code = $_POST['invite-code'];

    // Optional fields
    $email_offers = isset($_POST['email-offers']) ? $_POST['email-offers'] : '';
    $sms_offers = isset($_POST['sms-offers']) ? $_POST['sms-offers'] : '';
    $terms_conditions = isset($_POST['terms-conditions']) ? $_POST['terms-conditions'] : '';

    // Validation check
    if (
        empty($name) || empty($family) || empty($email) || empty($phone) || empty($birthdate) ||
        empty($password) || empty($confirm_password) 
    ) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
          Swal.fire('Error', 'Please fill all the required fields.', 'error');
        </script>";
    } elseif ($password !== $confirm_password) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
          Swal.fire('Error', 'Passwords do not match.', 'error');
        </script>";
    } else {
        // Check if email already exists
        $checkQuery = "SELECT * FROM `sorridi` WHERE `email address` = '$email'";
        $checkResult = mysqli_query($conn, $checkQuery);
        $conn = mysqli_num_rows($checkResult);

        if ($conn > 0) {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
              Swal.fire('Oops!', 'Email already exists.', 'warning');
            </script>";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
     $query = "INSERT INTO `sorridi`( `first name`, `family name`, `email address`, `phone number`, `date of birth`, `password`, `confirm password`) VALUES ('$name','$family','$email','$phone','$birthdate','$password','$confirm_password')";

            if (mysqli_query($con, $query)) {
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                  Swal.fire({
                    icon: 'success',
                    title: 'Account created!',
                    text: 'Redirecting to login...',
                    timer: 2000,
                    showConfirmButton: false
                  }).then(() => {
                    window.location.href = 'authentication.php';
                  });
                </script>";
            } else {
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                  Swal.fire('Error', 'Something went wrong while creating the account.', 'error');
                </script>";
            }
        }
    }
}
?>


 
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
