<!DOCTYPE html>
<html
lang="en"
class="light-style layout-menu-fixed"
dir="ltr"
data-theme="theme-default"
data-assets-path="<?php echo base_url('assets/') ?>"
data-template="vertical-menu-template-free"
>
<?php $this->load->view("partials/head.php") ?>

<body>
  <!-- Layout wrapper -->
  <div class="layout-wrapper layout-content-navbar layout-without-menu">
    <div class="layout-container">
      <!-- Layout container -->
      <div class="layout-page">
        <!-- Navbar -->
        <?php $this->load->view("partials/navbar.php") ?>
        <!-- / Navbar -->

        <!-- Content wrapper -->
        <?php $this->load->view('body/content.php') ?>
        <!-- / Content Wrapper -->
       
    <?php $this->load->view("partials/footer.php") ?>
    <!-- / Layout page -->
  </div>
</div>
</div>
<!-- / Layout wrapper -->
<!-- Footer -->

<!-- /Footer -->
<!-- Core JS -->
<!-- build:js assets/vendor/js/core.js -->
<?php $this->load->view("partials/script.php") ?>

</body>
</html>
