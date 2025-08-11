<?php include 'inc/header.php'; ?>
    <!-- BACKGROUND -->
    <div class="container-fluid p-0">
      <div class="bg-green">
        <h1>Coș de cumpărături</h1>
      </div>
    </div>
    <!-- YOUR CART -->
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="cart-title">
            <h1>Your Cart</h1>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-6 col-md-12">
          <!-- Card 1 -->
          <div class="cart-card">
            <div class="row">
              <div class="col-md-4 pe-0">
                <img src="assets/img/cart-pizza.png" alt="pizza" />
              </div>
              <div class="col-md-8 ps-0">
                <div class="card-body">
                  <h5 class="pizza-name">Pizza Parma</h5>
                  <p class="cart-text">
                    Mozzarella fior di latte 80 gr, prosciutto crudo 50 gr,
                    rosii cherry 30 gr, sos rosii 60 gr , rucola 15 gr, grana
                    padano 10 gr, crema trufe 10 gr, ulei extra virgin 5 ml
                  </p>
                  <p class="flavour">Chilli Garlic Only</p>
                  <div class="price-row">
                    <span class="item-name">Extra Topping</span>
                    <span class="item-price">2.00 Lei</span>
                  </div>
                  <!-- Second Row -->
                  <div class="actions">
                    <div class="quantity-control">
                      <button type="button" onclick="decreaseQty()">
                        <i class="fa-solid fa-minus"></i>
                      </button>
                      <span class="quantity-number" id="qty1">01</span>
                      <button type="button" onclick="increaseQty()">
                        <i class="fa-solid fa-plus"></i>
                      </button>
                    </div>
                    <div class="delete-button">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                      >
                        <path
                          d="M9 3V4H4V6H5V20C5 21.1 5.9 22 7 22H17C18.1 22 19 21.1 19 20V6H20V4H15V3H9ZM7 6H17V20H7V6ZM9 8V18H11V8H9ZM13 8V18H15V8H13Z"
                        />
                      </svg>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-md-12">
          <!-- Card 2 -->
          <div class="cart-card">
            <div class="row">
              <div class="col-md-4">
                <img src="assets/img/cart-pasta.png" alt="pizza" />
              </div>
              <div class="col-md-8 ps-0">
                <div class="card-body">
                  <h5 class="pizza-name">Tagliatelle Alfredo</h5>
                  <p class="cart-text">
                    Tagliatelle 120g, Butter 30g, Cream 50ml, Parmesan 30g,
                    Garlic 3g
                  </p>
                  <p class="flavour">Chilli Garlic Only</p>
                  <div class="price-row">
                    <span class="item-name">Extra Topping</span>
                    <span class="item-price">2.00 Lei</span>
                  </div>
                  <!-- Second Row -->
                  <div class="actions action-top">
                    <div class="quantity-control">
                      <button type="button" onclick="decreaseQty2()">
                        <i class="fa-solid fa-minus"></i>
                      </button>
                      <span class="quantity-number" id="qty2">01</span>
                      <button type="button" onclick="increaseQty2()">
                        <i class="fa-solid fa-plus"></i>
                      </button>
                    </div>
                    <div class="delete-button">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                      >
                        <path
                          d="M9 3V4H4V6H5V20C5 21.1 5.9 22 7 22H17C18.1 22 19 21.1 19 20V6H20V4H15V3H9ZM7 6H17V20H7V6ZM9 8V18H11V8H9ZM13 8V18H15V8H13Z"
                        />
                      </svg>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-12">
          <!-- Card 3 -->
          <div class="place-order">
            <div class="row">
              <div class="col-md-12">
                <div class="order-summary">
                  <div class="summary-row">
                    <span>Total</span>
                    <span>120 Lei</span>
                  </div>
                  <div class="summary-row">
                    <span>Delivery Fee</span>
                    <span>2 Lei</span>
                  </div>
                  <div class="summary-row">
                    <span>Sorridi Point</span>
                    <span>NA</span>
                  </div>
                  <div class="summary-row grand-total">
                    <span>Grand Total</span>
                    <span>122 Lei</span>
                  </div>
                  <a href="order-form.php"
                    ><button class="place-order-btn">Place Order</button></a
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- PAYOUT -->
    <!-- Footer -->
    <footer class="mt-auto footer-section">
      <div class="container text-center">
        <p>© 2025 Sorridi Pizza. Toate drepturile rezervate.</p>
      </div>
    </footer>
    <!-- Footer -->
    <script src="assets/js/script.js"></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>
    <script>
      // Cart card 1
      let qty = 1;
      const qtyElement = document.getElementById("qty1");
      function updateQty() {
        qtyElement.textContent = qty.toString().padStart(2, "0");
      }
      function increaseQty() {
        qty++;
        updateQty();
      }
      function decreaseQty() {
        if (qty > 1) {
          qty--;
          updateQty();
        }
      }
      // Cart card 2
      let qty2 = 1;
      const qtyElement2 = document.getElementById("qty2");
      function updateQty2() {
        qtyElement2.textContent = qty2.toString().padStart(2, "0");
      }
      function increaseQty2() {
        qty2++;
        updateQty2();
      }
      function decreaseQty2() {
        if (qty2 > 1) {
          qty2--;
          updateQty2();
        }
      }
    </script>
  </body>
</html>
