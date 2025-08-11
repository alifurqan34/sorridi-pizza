<?php include 'inc/header.php'; ?>
    <!-- BACKGROUND -->
    <div class="container-fluid p-0">
      <div class="bg-green">
        <h1>Mulțumesc</h1>
      </div>
    </div>
    <!-- TRACK YOUR ORDER -->
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="order-contact">
            <h1>Urmărește Comanda</h1>
            <p>
              Vă mulțumim pentru comanda dumneavoastră! Pizza dumneavoastră
              delicioasă este pregătită cu dragoste și
              <br class="hide-on-small" />ingrediente proaspete.
            </p>
            <div class="order-check">
              <input
                type="text"
                class="form-control order-input"
                placeholder="Introdu ID-ul Comenzii"
              />
            </div>
            <div class="order-contact-btn">
              <button class="now-check"><a href="#">Urmărește Acum</a></button>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12">
          <!-- YOUR ORDER -->
          <div class="track-your-order">
            <h1>Your Order</h1>
          </div>
          <div>
            <div class="table-responsive">
              <table class="table custom-table tracking">
                <thead>
                  <tr class="track-table">
                    <th>ID-ul Comenzii</th>
                    <th>Order Detail</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="track-details">#65620392310</td>
                    <td class="track-details">
                      1 Pizza, 2 Burgers, 3 Salads, and 4 Drinks
                    </td>
                    <td class="track-details">Ready to Delivery</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <!-- YOUR ORDER -->
        </div>
      </div>
    </div>
    <!-- TRACK YOUR ORDER -->
   <?php include 'inc/footer.php'; ?>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>
    <script src="assets/js/script.js"></script>
  </body>
</html>
