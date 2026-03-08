<!DOCTYPE html>

<html
lang="en"
class="light-style"
dir="ltr"
data-theme="theme-default"
data-assets-path="<?php echo base_url('assets/'); ?>"
data-template="horizontal-menu-template"
>
<?php $this->load->view('partials/head.php') ?>
<body>
  <!-- Layout wrapper -->
  <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
    <div class="layout-container">
      <!-- Navbar -->
      <?php $this->load->view('partials/navbar.php') ?>
      <!-- / Navbar -->

      <!-- Layout container -->
      <div class="layout-page">
        <!-- Content wrapper -->
        <div class="content-wrapper">
          <!-- Menu -->
          <?php $this->load->view('partials/menu.php') ?>
          <!-- / Menu -->

          <!-- Content -->
          <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
              <?php echo $body; ?>
            </div>
          </div>
          <!--/ Content -->
          
          <!-- Footer -->
          <?php $this->load->view('partials/footer.php') ?>

          <!-- / Footer -->

          <div class="content-backdrop fade"></div>
        </div>
        <!--/ Content wrapper -->
      </div>
    </div>
    
    <!--/ Layout container -->

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>

    <!-- Drag Target Area To SlideIn Menu On Small Screens -->
    <div class="drag-target"></div>
  </div>

  <!--/ Layout wrapper -->

  <!-- Core JS -->
  <!-- build:js assets/vendor/js/core.js -->
  <?php $this->load->view('partials/js-script-footer.php') ?>

</body>
</html>
