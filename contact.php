<?php include 'inc/header.php'; ?>
    <!-- BACKGROUND -->
    <div class="container-fluid p-0">
      <div class="bg-green">
        <h1>Contact</h1>
      </div>
    </div>
    <div class="container">
      <div class="row">
        <!-- Left Column: Contact Form -->
        <div class="col-lg-7 col-md-12">
          <div class="pc-form">
            <form action="">
              <!-- Full name -->
              <div class="send-form">
                <label for="your-name" class="form-label data-name"
                  >Full Name</label
                >
                <input
                  type="text"
                  class="form-control enter-here"
                  id="your-name"
                  name="your-name"
                  placeholder="Full Name"
                  required
                />
              </div>
              <!-- MOBILE NUMBER -->
              <div class="send-form">
                <label for="mobileNumber" class="form-label data-name"
                  >Mobile Number</label
                >
                <input
                  id="phone"
                  type="tel"
                  class="enter-here"
                  placeholder="123 456 780"
                  required
                />
              </div>
              <!-- Email -->
              <div class="send-form">
                <label for="your-email" class="form-label data-name"
                  >Email Address</label
                >
                <input
                  type="email"
                  class="form-control enter-here"
                  id="your-email"
                  name="your-email"
                  placeholder="Email Address"
                  required
                />
              </div>
              <!-- Messaage -->
              <div class="send-form">
                <label for="your-message" class="form-label data-name"
                  >Message</label
                >
                <textarea
                  class="form-control your-mess"
                  id="your-message"
                  name="your-message"
                  placeholder="Message"
                  rows="4"
                  required
                ></textarea>
              </div>
              <!-- Send button -->
              <div class="send-now">
                <a href="#"><button class="data-send">Send Now</button></a>
              </div>
            </form>
          </div>
        </div>
        <!-- Right Column: Contact Info + Image -->
        <div class="col-lg-5">
          <div class="contact-dat">
            <!-- Contact 1 -->
            <div class="info-dat">
              <i class="fa-solid fa-phone"></i>
              <div class="con-name">Telefonx</div>
              <a href="tel:20849503202084950320" class="phone-no"
                >+40 0757 656 212</a
              >
            </div>
            <!-- contact 2 -->
            <div class="info-dat">
              <i class="fa-solid fa-location-dot"></i>
              <div class="con-name">Locatie</div>
              <p class="phone-no mb-0">
                Strada Vasile Lascăr 140 Bucuresti
              </p>
            </div>
            <!-- contact 3 -->
            <div class="info-dat no-dat">
              <i class="fa-solid fa-envelope"></i>
              <div class="con-name">Email</div>
              <a href="mailto:contact@sorridipizza.ro" class="phone-no"
                >contact@sorridipizza.ro</a
              >
            </div>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="pizza-img"></div>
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
