<?php
  include '../config/session.php';
  include '../config/auth.php'; 
  include '../config/db.php';

  $imams = select('imams'); 
  $children = select('children');
  $marriages = select('marriages');
  $villages = select('villages');
  $roles = select('role');
  $positions = select('position');
  $statuses = select('status');

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <?php if(!isset($_SESSION['allow'])){?>
      <title>Dashboard - <?=$_SESSION['surnameAdm']?> </title>
    <?php }?>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="../assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Vendor CSS Files -->
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/vendor/simple-datatables/style.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="../assets/css/style1.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/toastr.min.css">
    <link rel="stylesheet" href="../assets/css/jquery-confirm.min.css">
    <link rel="stylesheet" href="../assets/css/daterangepicker.css">
    <!-- multidate picker -->
    <link rel="stylesheet" href="../assets/css/jquery-ui.css">
    <style>
      body {
          font-family: Arial Unicode MS, Tahoma, sans-serif;
      }
    </style>
  </head>
  <body>
    <!--  ======= Header ======= -->
      <header id="header" class="header fixed-top d-flex align-items-center">

        <div class="d-flex align-items-center justify-content-between">
          <a href="./" class="logo d-flex align-items-center">
            <span class="d-none d-lg-block"><?= $companyName?></span>
          </a>
          <i class="bi bi-list toggle-sidebar-btn"></i>
        </div>

        <nav class="header-nav ms-auto">
          <ul class="d-flex align-items-center">

            <li class="nav-item dropdown pe-3">

              <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                <?php if(!isset($_SESSION['allow'])){?>
                  <img src="../assets/staffImg/<?= $_SESSION['imgAdm']?>" class="rounded-circle">
                  <span class="d-none d-md-block dropdown-toggle ps-2"><?= strtoupper(getRoleName($_SESSION['roleAdm']))?></span>
                <?php }?>
              </a>

              <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                <li class="dropdown-header">
                  <?php if(!isset($_SESSION['allow'])){?>
                    <h6><?=$_SESSION['surnameAdm']?></h6>
                    <span><?= strtoupper(getRoleName($_SESSION['roleAdm']))?></span>
                  <?php }?>
                </li>
                <li>
                  <hr class="dropdown-divider">
                </li>

                <li>
                  <a class="dropdown-item d-flex align-items-center" href="./?change_password">
                    <i class="bi bi-brush"></i>
                    <span>Change Password</span>
                  </a>
                </li>
                <li>
                  <a class="dropdown-item d-flex align-items-center" href="#" id="signOut">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Sign Out</span>
                  </a>
                </li>

              </ul>
            </li>

          </ul>
        </nav>

      </header>
    <!-- End Header -->
    <!-- ======= Sidebar ======= -->
    <?php if(!isset($_SESSION['allow'])){?>
      <aside id="sidebar" class="sidebar">
        <ul class="sidebar-nav" id="sidebar-nav">
          <li class="nav-item">
            <a class="nav-link <?php if(isset($_GET['imam_reg']) || isset($_GET['child_reg']) || isset($_GET['setup_student']) 
              || isset($_GET['close']) || isset($_GET['marriage_reg']))  { echo "collapsed"; }?>" href="./">
              <i class="bi bi-grid"></i>
              <span>Dashboard</span>
            </a>
          </li>

        <li class="nav-item">
          <a class="nav-link <?php if(!isset($_GET['imam_reg']) && !isset($_GET['child_reg'])){ echo "collapsed"; }?>" data-bs-target="#upload-nav" data-bs-toggle="collapse" href="#">
            <i class="bi bi-menu-button-wide"></i><span>Registration</span><i class="bi bi-chevron-down ms-auto"></i>
          </a>
          <ul id="upload-nav" class="nav-content collapse <?php if(isset($_GET['imam_reg']) || isset($_GET['child_reg'])){ echo "show"; }?>" data-bs-parent="#sidebar-nav">
            <li id="imam_reg">
              <a href="./?imam_reg" class="<?= (isset($_GET['imam_reg'])) ? "active" : "collapsed" ?>">
                <i class="bi bi-person-plus"></i><span>Imam</span>
              </a>
            </li>
            <li id="child_reg">
              <a href="./?child_reg" class="<?= (isset($_GET['child_reg'])) ? "active" : "collapsed" ?>">
                <i class="bi bi-person-plus"></i><span>Children</span>
              </a>
            </li>
            <li id="marriage_reg">
              <a href="./?marriage_reg" class="<?= (isset($_GET['marriage_reg'])) ? "active" : "collapsed" ?>">
                <i class="bi bi-person-plus"></i><span>Marriage</span>
              </a>
            </li>
          </ul>
        </li>

          <li class="nav-heading">Others</li>

          <li id="setup_student" class="nav-item">
            <a href="./?setup_student" class="nav-link collapsed <?= (isset($_GET['setup_student'])) ? "" : "collapsed" ?>">
              <i class="bi bi-tools"></i><span>Settings</span>
            </a>
          </li>
          <li id="expenses" class="nav-item">
            <a href="./?expenses" class="nav-link collapsed <?= (isset($_GET['expenses'])) ? "" : "collapsed" ?>">
              <i class="bi bi-book"></i><span>Expenses</span>
            </a>
          </li>
          <li id="income" class="nav-item">
            <a href="./?income" class="nav-link collapsed <?= (isset($_GET['income'])) ? "" : "collapsed" ?>">
              <i class="bi bi-card-list"></i><span>Income</span>
            </a>
          </li>


          <li class="nav-item">
            <a class="nav-link collapsed" href="./?logout">
              <i class="bi bi-file-earmark"></i>
              <span>Logout</span>
            </a>
          </li>

        </ul>

      </aside>
    <?php }?>
    <!-- ======= Sidebar ======= -->
    <main id="main" class="main">
    <?php 
      if(isset($_GET['imam_reg'])) {
        require_once 'registration/imam_reg.php';
      } 
      else if(isset($_GET['child_reg'])) {
        require_once 'registration/child_reg.php';
      } 
      else if(isset($_GET['marriage_reg'])) {
        require_once 'registration/marriage_reg.php';
      } 
      else if(isset($_GET['setup_student'])) {
        require_once 'setup/setup_student.php';
      } 
      else if(isset($_GET['expenses'])) {
        require_once 'expenses.php';
      }
      else if(isset($_GET['income'])) {
        require_once 'income.php';
      }
      else if(isset($_GET['logout'])){
        require_once 'logout.php'; 
      } 
      
    else {?>

      <div class="pagetitle">
        <h1>Welcome <?= strtoupper(getRoleName($_SESSION['roleAdm']))?></h1>
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </nav>
      </div>
      <!-- End Page Title -->

      <section class="section dashboard">
        <div class="row">
          <div class="col-lg-6 col-sm-12">
            <div class="card info-card sales-card">

              <div class="card-body">
                <h5 class="card-title fw-bold">Total Number Of Imams & Ulama</h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-person-check"></i>
                  </div>
                  <div class="ps-3">
                    <h6><?=  countTableData('imams')?></h6>
                  </div>
                </div>
              </div>

            </div>
          </div>

          <div class="col-lg-6 col-sm-12">
            <div class="card info-card revenue-card">

              <div class="card-body">
                <h5 class="card-title fw-bold">Total Number Of Children</h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-people"></i>
                  </div>
                  <div class="ps-3">
                    <h6><?= countTableData('children')?></h6>
                  </div>
                </div>
              </div>

            </div>
          </div>,

          <div class="col-lg-6 col-sm-12">
            <div class="card info-card revenue-card">

              <div class="card-body">
                <h5 class="card-title fw-bold">Total Number Of Marriages</h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-people"></i>
                  </div>
                  <div class="ps-3">
                    <h6><?= countTableData('marriages')?></h6>
                  </div>
                </div>
              </div>

            </div>
          </div>

          <!-- School population Pie Chart secondary WORK ON THE GENERAL SHOWINGS AS AN OVERALL ADMIN-->
          <?php //$statistics = pieChart() ?>

          <!-- <div class="col-lg-12">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title text-center text-uppercase">Camp Statistics</h5>
                <canvas id="barChart" style="max-height: 400px;"></canvas>
                <script>
                  document.addEventListener("DOMContentLoaded", () => {
                    const stats = <?= $statistics ?>;
                    new Chart(document.querySelector('#barChart'), {
                      type: 'bar',
                      data: {
                        labels: stats.labels,
                        datasets: [{
                          label: 'Population',
                          data: stats.data,
                          backgroundColor: stats.bgColors,
                          
                          borderWidth: 1
                        }]
                      },
                      options: {
                        scales: {
                          y: {
                            beginAtZero: true
                          }
                        }
                      }
                    });
                  });
                </script>

              </div>
            </div>
          </div> -->

        </div>
      </section>
    <?php }?>

    </main>
    <!-- ======= Footer ======= -->
      <footer id="footer" class="footer">
        <div class="copyright">
          &copy; Copyright <strong><span><?= $companyName?></span></strong>. All Rights Reserved
        </div>
        <div class="credits">
          Designed by <a href="#">Jisnaay Tech</a>
        </div>
      </footer>
    <!-- ======= Footer ======= -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
    <!-- Vendor JS Files -->

    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/vendor/chart.js/chart.umd.js"></script>
    <script src="../assets/vendor/simple-datatables/simple-datatables.js"></script>
    <script src="../assets/vendor/php-email-form/validate.js"></script>
    <script src="../assets/vendor/tinymce/tinymce.min.js"></script>
    <script src="../assets/js/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/toastr.min.js"></script>
    <script src="../assets/js/jquery-confirm.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/jquery-ui.min.js"></script>
    <script src="../assets/js/daterangepicker.js"></script>
    <script type="text/javascript">
      $(document).ready(function(){

      })
    </script>
  </body>
</html>