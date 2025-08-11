   <?php  include 'inc/header.php'; ?>
   <!-- COMMING SOON -->
     <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 p-0">
                <div class="comming">
                    <h1>COMMING</h1>
                </div>
                <div class="soon">
                    <h3>Soon...</h3>
                </div>
                
            </div>
        </div>
     </div>
   <?php include 'inc/footer.php'; ?>
    <!-- Footer -->
    <script src="assets/js/script.js"></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>
    <script>
      // Country codes //
      const input = document.querySelector("#phone");
      const iti = window.intlTelInput(input, {
        nationalMode: false,
        onlyCountries: [], // Leave empty to show all countries
        showFlags: true,
        separateDialCode: true,
        customPlaceholder: function (
          selectedCountryPlaceholder,
          selectedCountryData
        ) {
          return selectedCountryData.dialCode;
        },
        utilsScript:
          "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js",
      });
    </script>
  </body>
</html>
