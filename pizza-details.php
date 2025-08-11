<?php include 'inc/header.php'; ?>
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
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
      // navbar sidebar js
      const sidebar = document.getElementById("mobileSidebar");
      const overlay = document.getElementById("sidebarOverlay");
      const toggleBtn = document.getElementById("openSidebar");

      toggleBtn.addEventListener("click", () => {
        sidebar.classList.add("active");
        overlay.style.display = "block";
      });

      overlay.addEventListener("click", () => {
        sidebar.classList.remove("active");
        overlay.style.display = "none";
      });
    </script>
    <script>
      let count = 2;
      function updateDisplay() {
        document.getElementById("count").textContent = count
          .toString()
          .padStart(2, "0");
      }

      function increase() {
        count++;
        updateDisplay();
      }

      function decrease() {
        if (count > 0) {
          count--;
          updateDisplay();
        }
      }

      // Initialize display
      updateDisplay();
    </script>
  </body>
</html>
