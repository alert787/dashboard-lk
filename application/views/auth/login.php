<!DOCTYPE html>
<html
lang="en"
class="light-style customizer-hide"
dir="ltr"
data-theme="theme-default"
data-assets-path="<?php echo base_url('assets/')?>"
data-template="vertical-menu-template-free"
>
<head>
  <meta charset="utf-8" />
  <meta
  name="viewport"
  content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
  />

  <title><?php echo $title ?></title>

  <meta name="description" content="" />

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/logo.png')?>" />

  <!-- Fonts -->
  <link
  href="<?php echo base_url('assets/css/fontsgoogleapis.css'); ?>"
  rel="stylesheet"
  />

  <!-- Icons. Uncomment required icon fonts -->
  <link rel="stylesheet" href="<?php echo base_url('assets/vendor/fonts/boxicons.css')?>" />

  <!-- Core CSS -->
  <link rel="stylesheet" href="<?php echo base_url('assets/vendor/css/core.css')?>" class="template-customizer-core-css" />
  <link rel="stylesheet" href="<?php echo base_url('assets/vendor/css/theme-default.css')?>" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="<?php echo base_url('assets/css/demo.css')?>" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="<?php echo base_url('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')?>" />

  <!-- Page CSS -->
  <!-- Page -->
  <link rel="stylesheet" href="<?php echo base_url('assets/vendor/css/pages/page-auth.css')?>" />
  <!-- Helpers -->
  <script src="<?php echo base_url('assets/vendor/js/helpers.js')?>"></script>

  <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="<?php echo base_url('assets/js/config.js')?>"></script>
  </head>

  <body>
    <!-- Content -->

    <div class="container">
      <?php echo $this->session->flashdata('message_login_error'); ?>
      
      <div class="authentication-wrapper authentication-basic container-p-y gap-4">

        <div class="authentication-inner">
          <!-- Verify Email -->
          <div class="card">
            <div class="card-body">
              <!-- Logo -->
              <div class="app-brand justify-content-center">
                <a href="index.html" class="app-brand-link gap-2" align="Center">

                  <img src="<?php echo base_url('assets/img/logo.png')?>" width="30%">
                  <h4 class="app-brand-text fw-bolder" align="left" style="margin-bottom: -2rem">Dashboard<br/>Kemahasiswaan</h4>
                </a>
              </div>
              <!-- /Logo -->
              <h4 class="mb-2">Pemilik ITB Network Account (INA)</h4>
              <p class="text-start">
                untuk staff direktorat kemahasiswaan ITB yang terdaftar.
              </p>
              <hr/>
              <a class="btn btn-primary w-100 my-3" href="<?php echo site_url('Auth/login_sso') ?>"> Pemilik ITB Network Account (INA) </a>
              <p class="text-center">
                Daftar untuk memiliki akun INA
                <a href="https://dti.itb.ac.id/registrasi-akun-ina/" target="_blank"> Daftar </a>
              </p>
            </div>
          </div>
          <!-- /Verify Email -->
        </div>
        <div class="authentication-inner">
          <!-- Register -->
          <div class="card">
            <div class="card-body">
              <h4 class="mb-2">Welcome to Data Center! 👋</h4> 
              <p class="mb-4">Please sign-in to your account and start the adventure</p>

              <div class="mb-1">
                <form id="formAuthentication" class="mb-3" action="<?php echo base_url('Auth/Login'); ?>" method="POST">
                  <div class="mb-3">
                    <label for="email" class="form-label">Email or Username</label>
                    <input
                    type="text"
                    class="form-control"
                    id="email"
                    name="username"
                    placeholder="Enter your email or username"
                    autofocus
                    />
                  </div>
                  <div class="mb-3 form-password-toggle">
                    <div class="d-flex justify-content-between">
                      <label class="form-label" for="password">Password</label>
                    </div>
                    <div class="input-group input-group-merge">
                      <input
                      type="password"
                      id="password"
                      class="form-control"
                      name="password"
                      placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                      aria-describedby="password"
                      />
                      <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                    </div>
                  </div>
                  <div class="mb-3">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="remember-me" />
                      <label class="form-check-label" for="remember-me"> Remember Me </label>
                    </div>
                  </div>
                  <div class="mb-3">
                    <button class="btn btn-primary d-grid w-100" type="submit">Sign in</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <!-- /Register -->
        </div>
      </div>
      
    </div>
    <!-- / Content -->
    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="<?php echo base_url('assets/vendor/libs/jquery/jquery.js')?>"></script>
    <script src="<?php echo base_url('assets/vendor/libs/popper/popper.js')?>"></script>
    <script src="<?php echo base_url('assets/vendor/js/bootstrap.js')?>"></script>
    <script src="<?php echo base_url('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')?>"></script>

    <script src="<?php echo base_url('assets/vendor/js/menu.js')?>"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->
    <script src="<?php echo base_url('assets/js/main.js')?>"></script>

    <!-- Page JS -->

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="<?php echo base_url('assets/js/button.js') ?>"></script>
  </body>
  </html>
