<?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);

  session_start();
  include ("../dbconnection.php");

  if (!isset($_SESSION["ID"])) {
    header("location:pages-login.php");
    exit;
  }

  date_default_timezone_set('Asia/Kuala_Lumpur');
  $today = new DateTime('now', new DateTimeZone('Asia/Kuala_Lumpur'));
  $today = $today->format('Y-m-d');
  $count = 0;
  $counttreatment = 0;
  $now = date('H:i:s');

  $stmt2 = $con->prepare("SELECT a.Appo_ID, a.Patient_ID, a.Doctor_ID, a.Schedule_ID, a.Appo_Date, a.queue_number, a.status, 
                        s.starttime, s.endtime, p.firstname, p.lastname
        FROM 
            appointment a
        JOIN
            patient p ON a.Patient_ID = p.Patient_ID
        JOIN
            schedule s ON a.Schedule_ID = s.Schedule_ID
        WHERE 
            a.Appo_Date = ? AND a.Doctor_ID = ?
        ORDER BY 
            s.starttime ASC
    ");
  $stmt2->bind_param("ss", $today, $_SESSION['ID']);
  $stmt2->execute();
  $result2 = $stmt2->get_result();
  $appointments = [];

  if($result2->num_rows > 0) {
      while($row2 = $result2->fetch_assoc()) {
          if ($row2['status'] == 'pending' && $row2['endtime'] < $now) {
              $updateStmt = $con->prepare("UPDATE appointment SET status = 'cancelled' WHERE Appo_ID = ?");
              $updateStmt->bind_param("i", $row2['Appo_ID']);
              $updateStmt->execute();
              $updateStmt->close();
              
              $row2['status'] = 'cancelled';
          }
          if($row2['status'] != 'cancelled'){
            $count++;
            $appointments[] = $row2;
          }
      }
  }

  $sql3 = "SELECT a.Appo_ID, a.Doctor_ID, a.Patient_ID, t.Diagnosis, p.firstname, p.lastname, a.Appo_date, i.Invoice_Date
          FROM appointment a
          JOIN patient p ON a.Patient_ID = p.Patient_ID
          JOIN treatment t ON t.Appo_ID = a.Appo_ID
          JOIN invoice i ON i.Appo_ID = a.Appo_ID
          WHERE a.Doctor_ID = ?
          ORDER BY i.Invoice_Date DESC";
  $stmt3 = $con->prepare($sql3);
  $stmt3->bind_param("s", $_SESSION['ID']);
  $stmt3->execute();
  $result3 = $stmt3->get_result();
  $treatments = [];
  if($result3->num_rows>0){
    while($row3 = $result3->fetch_assoc()){
      $treatments[] = $row3;
    }
  }

  $sql4 = "SELECT DISTINCT Patient_ID FROM appointment WHERE Doctor_ID = ?";
  $stmt4 = $con->prepare($sql4);
  $stmt4->bind_param("s", $_SESSION['ID']);
  $stmt4->execute();
  $result4 = $stmt4->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Dashboard - MRIC Clinic</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="https://mrichealthcare.com/wp-content/uploads/2025/03/cropped-Icon-MRIC-Healhcare-32x32.png" rel="icon">
  <!-- <link href="../static/image/apple-touch-icon.png" rel="apple-touch-icon"> -->

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/doctor.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Updated: Jan 29 2024 with Bootstrap v5.3.2
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <i class="bi bi-list toggle-sidebar-btn"></i>

      <a href="index.php" class="logo d-flex align-items-center">
        <img src="https://mrichealthcare.com/wp-content/uploads/2025/03/MRIC-Healthcare-Logo.svg" alt="">
        <!-- <span class="d-none d-lg-block">NiceAdmin</span> -->
      </a>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="../static/image/<?php echo $_SESSION['photo']; ?>" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $_SESSION['name']; ?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6><?php echo $_SESSION['name']; ?></h6>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.php">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="pages-login.php">
                <i class="bi bi-box-arrow-right"></i>
                <span>Log Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="index.php">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="users-profile.php">
          <i class="bi bi-person"></i>
          <span>Profile</span>
        </a>
      </li><!-- End Profile Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="appointment.php">
          <i class="bi bi-calendar-week"></i>
          <span>Appointment</span>
        </a>
      </li><!-- End Appointment Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="treatment.php">
          <i class="bi bi-bag-plus"></i>
          <span>Treatment</span>
        </a>
      </li><!-- End Treatment Page Nav -->


      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-login.php">
          <i class="bi bi-box-arrow-right"></i>
          <span>Log Out</span>
        </a>
      </li><!-- End Login Page Nav -->

    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="row">

        <!-- Left side columns -->
        <div class="col-lg-12">
          <div class="row">

            <!-- Total Patients Card -->
            <div class="col-xxl-6 col-md-6">
              <div class="card info-card sales-card">

                <div class="card-body">
                    <div class="stat-title">Total Patient</div>
                    <div class="stat-value"><?php echo $result4->num_rows; ?></div>
                    <div class="stat-date">Till Today</div>
                </div>

              </div>
            </div><!-- End Sales Card -->

            <!-- Today's Appointments Card -->
            <div class="col-xxl-6 col-md-6">

              <div class="card info-card customers-card">

                <div class="card-body">
                  <div class="stat-title">Today Appointments</div>
                  <div class="stat-value"><?php echo $count; ?></div>
                  <div class="stat-date" id="todayDate2"></div>
                </div>
              </div>

            </div><!-- End Customers Card -->

            <!-- Appointment List -->
            <div class="col-lg-6">
              <div class="card appointment">
                <div class="filter">
                  <a href="appointment.php">View All</a>
                </div>

                <div class="card-body">
                  <h5 class="card-title">
                    <i class="fas fa-calendar-check"></i>
                    Today's Appointments
                  </h5>
                  <div class="cardlist appointments-list">
                    <?php if($count == 0){ ?>
                      <div class="alert alert-info">No appointments today</div>
                    <?php }else{ ?>
                        <?php foreach($appointments as $appointment){ ?>
                        <div class="appointment-item">
                          <div class="patient-info">
                            <div>
                                <h4><?php echo $appointment['firstname'] . " " . $appointment['lastname']; ?></h4>
                                <p> <?= date('g:i A', strtotime($appointment['starttime'])) ?> - 
                                    <?= date('g:i A', strtotime($appointment['endtime'])) ?>
                                </p>
                                <small class="text-muted">Queue #<?= $appointment['queue_number'] ?></small>
                            </div>
                            <button class='btn-viewdetail' data-user-id='<?php echo $appointment['Patient_ID']; ?>'>View Patient Details</button>
                          </div>
                        </div>
                      <?php } ?>
                    <?php } ?>
                  </div>
                </div>
              </div>

            </div>

            <!-- Treatment History -->
            <div class="col-lg-6">

              <div class="card treatment">
                <div class="filter">
                  <a href="#">View All</a>
                </div>

                <div class="card-body">
                  <h5 class="card-title">
                    <i class="fas fa-file-medical"></i>
                    Recent Treatments
                  </h5>
                  <div class="cardlist treatments-list">
                    <?php if(empty($treatments)){ ?>
                      <div class="alert alert-info">No treatment before.
                      </div>
                    <?php }else{ ?>
                      <?php foreach($treatments as $treatment){ ?>
                        <div class="treatment-item">
                          <div class="patient-info">
                            <h4><?php echo $treatment['firstname'] . " " . $treatment['lastname'] ; ?></h4>
                            <div>
                              <p class="treatment-desc"><?php echo $treatment['Diagnosis']; ?></p>
                              <p class="treatment-date"><?php echo date('F j, Y', strtotime($treatment['Invoice_Date'])); ?></p>
                            </div>
                            <div class="view-treatment" data-appointment-id='<?php echo $treatment['Patient_ID']; ?>'>View Detail</div>
                          </div>
                        </div>
                      <?php }?>
                    <?php } ?>
                  </div>
                </div>
              </div>

            </div>

          </div>
        </div><!-- End Left side columns -->
        
      </div>
    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <!-- <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>NiceAdmin</span></strong>. All Rights Reserved
    </div>
    <div class="credits"> -->
      <!-- All the links in the footer should remain intact. -->
      <!-- You can delete the links only if you purchased the pro version. -->
      <!-- Licensing information: https://bootstrapmade.com/license/ -->
      <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
      <!-- Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
    </div>
  </footer> -->
  <!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>
  <script>
    function displayTodayDate() {
      const today = new Date();
      const day = today.getDate();
      const month = today.toLocaleString('default', { month: 'short' });
      const year = today.getFullYear();
      document.getElementById('todayDate2').textContent = `${day} ${month}-${year}`;
    }
    window.onload = displayTodayDate();

    document.querySelectorAll('.btn-viewdetail').forEach(btn => {
      btn.addEventListener('click', function() {
        const patId = this.getAttribute('data-user-id');
        window.location.href = `patientdetails.php?patient_id=${patId}`;
      });
    });

    document.querySelectorAll('.view-treatment').forEach(btn => {
        btn.addEventListener('click', function() {
            const apptId = this.getAttribute('data-appointment-id');
            window.location.href = `viewmodifyTreatment.php?appointment_id=${apptId}`;
        });
    });
  </script>

</body>

</html>