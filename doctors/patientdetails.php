<?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);

  session_start();
  include("../dbconnection.php");

  if (!isset($_SESSION["ID"])) {
    header("location:pages-login.php");
    exit;
  }

  if($_GET['patient_id']){
    $patient_ID = $_GET['patient_id'];
    $sql1 = "SELECT * FROM patient WHERE Patient_ID = '$patient_ID'";
    $stmt1 = mysqli_query($con, $sql1);
    if($stmt1){
      while($row1 = mysqli_fetch_array($stmt1)){
        $fn = $row1['firstname'];
        $ln = $row1['lastname'];
        $age = $row1['age'];
        $gender = $row1['gender'];
      }
    }

    $sql2 = "SELECT i.Invoice_ID, a.Doctor_ID, d.name as doctor_name, a.Patient_ID, t.Treatment_ID, t.Diagnosis, t.treatmentdetail, t.followup_date, t.followup_instruction, i.Invoice_Date
            FROM appointment a
            JOIN patient p ON a.Patient_ID = p.Patient_ID
            JOIN treatment t ON t.Appo_ID = a.Appo_ID
            JOIN invoice i ON i.Appo_ID = i.Appo_ID
            JOIN doctor d ON d.Doctor_ID = a.Doctor_ID
            WHERE a.Patient_ID = ?
            ORDER BY i.Invoice_Date DESC";
    $stmt2 = $con->prepare($sql2);
    $stmt2->bind_param("d", $patient_ID);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    $treatments = [];
    if($result2->num_rows>0){
    while($row2 = $result2->fetch_assoc()){
        $medsStmt = $con->prepare("
            SELECT im.*, m.name, m.price 
            FROM invoice_medicine im
            JOIN medicine m ON im.Medicine_ID = m.Medicine_ID
            WHERE im.Invoice_ID = ?
        ");
        $medsStmt->bind_param("i", $row2['Invoice_ID']);
        $medsStmt->execute();
        $medsResult = $medsStmt->get_result();
        $mediList = [];
        while ($row5 = $medsResult->fetch_assoc()) {
            $mediList[] = $row5;
        }
        $row2['medications'] = $mediList;
        $treatments[] = $row2;
      }
    }
  }

  

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Patient Details - MRIC Clinic</title>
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

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/patientdetails.css" rel="stylesheet">
  
  <script src="https://kit.fontawesome.com/4dd5e87a71.js" crossorigin="anonymous"></script>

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
        <a class="nav-link collapsed" href="index.php">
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
      <h1>Patient Info and Details</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">Appointment</li>
          <li class="breadcrumb-item active">Patient Info</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <!-- left panel -->
        <div class="col-lg-4">
          <div class="card">
            <div class="card-body">
                <div class="patient-avatar">
                  <i class="fas fa-user-circle"></i>
                </div>
                <h2 style="text-align: center; margin-bottom: 5px;"><?php echo $fn . " " . $ln ;?></h2>
                
                <!-- <div class="patient-basic">
                    <div class="info-item">
                        <div class="info-label">Age</div>
                        <div class="info-value">39 years</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Gender</div>
                        <div class="info-value">Male</div>
                    </div>
                </div> -->
                
                <div class="quick-stats">
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $age; ?></div>
                        <div class="stat-label">Age</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $gender; ?></div>
                        <div class="stat-label">Gender</div>
                    </div>
                </div>
                
            </div>
          </div>

        </div>

        <!-- right panel -->
        <div class="col-lg-8 patient-treatment">
          <div class="card">
              <div class="card-body">
                <div class="card-title">
                    <h4>Treatment History</h4>
                </div>
                
                <?php if (!empty($treatments)): ?>
                    <?php foreach ($treatments as $treatment): ?>
                        <div class="treatment-card">
                            <div class="treatment-header">
                                <div class="treatment-diagnosis"><?php echo $treatment['Diagnosis']; ?></div>
                                <div class="treatment-date">
                                    <?= date('d/m/Y', strtotime($treatment['Invoice_Date'])) ?>
                                    <?php if (!empty($treatment['Doctor_ID'])): ?>
                                        - Dr. <?php echo $treatment['doctor_name'] ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="treatment-details">
                                <!-- Assuming treatmentdetail contains the subjective/objective/assessment text -->
                                <?php if (!empty($treatment['treatmentdetail'])): ?>
                                    <?php echo $treatment['treatmentdetail']; ?>
                                <?php endif; ?>
                                
                                <?php if (!empty($treatment['medications'])): ?>
                                    <p><strong>Plan:</strong></p>
                                    <?php foreach ($treatment['medications'] as $medication): ?>
                                        <div class="medication-item">
                                            <span class="medication-name"><?php echo $medication['name']; ?></span>
                                            <span>
                                                <?php if ($medication['frequency'] == 'OD'){ echo '(Once daily)';}
                                                      else if ($medication['frequency'] == 'BD'){ echo '(Twice daily)';}
                                                      else if ($medication['frequency'] == 'TDS'){ echo '(Three times daily)';}
                                                      else if ($medication['frequency'] == 'QID'){ echo '(Four times daily)';}
                                                      else if ($medication['frequency'] == 'PRN'){ echo '(As needed)';}
                                                  ?>
                                                  
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                <?php if (!empty($treatment['followup_date'])): ?>
                                    <p><strong>Follow-up Date:</strong> <?php echo date('F j, Y', strtotime($treatment['followup_date'])); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($treatment['followup_instruction'])): ?>
                                    <p><strong>Follow-up:</strong> <?= htmlspecialchars($treatment['followup_instruction']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No treatment history found.</p>
                <?php endif; ?>
            </div>
          </div>
        </div>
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

</body>

</html>