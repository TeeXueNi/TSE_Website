<?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);

  session_start();
  include("../dbconnection.php");

  if (!isset($_SESSION["ID"])) {
      header("location:pages-login.php");
      exit;
  }

  $patient_ID = $_GET['patient_id'];
  $appt_ID = $_GET['appt_id'];
  $Inv_ID = 0;
  $existtreatment = 0;

  $sql_fetch_invoice_id = "SELECT Invoice_ID FROM invoice WHERE Appo_ID = '$appt_ID'";
  $stmt = $con->prepare($sql_fetch_invoice_id);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $Inv_ID = $row['Invoice_ID'];
  } else if($result->num_rows == 0){
    $sql_create_id = "INSERT INTO invoice (Appo_ID) VALUES (?)";
    $stmt2 = $con->prepare($sql_create_id);
    $stmt2->bind_param("i", $appt_ID);
    $stmt2->execute();
    $Inv_ID = $con->insert_id;
  }

  // add new treatment
  if(isset($_GET['appt_id']) && isset($_GET['patient_id'])){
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
  }

 
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Consultation - MRIC Clinic</title>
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
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
              <a class="dropdown-item d-flex align-items-center" href="#">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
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
        <a class="nav-link " href="treatment.php">
          <i class="bi bi-bag-plus"></i>
          <span>Treatment</span>
        </a>
      </li><!-- End Treatment Page Nav -->


      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-login.php">
          <i class="bi bi-box-arrow-in-right"></i>
          <span>Login</span>
        </a>
      </li><!-- End Login Page Nav -->

    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Patient's Treatment</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">Treatment</li>
          <li class="breadcrumb-item active">Patient's Treatment</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <!-- patient information -->
        <div class="col-lg-4">

          <div class="card">
            <div class="card-body">
              <div class="patient-avatar">
                  <i class="fas fa-user-circle"></i>
                </div>
                <h2 style="text-align: center; margin-bottom: 5px;"><?php echo $fn . " " . $ln ?></h2>
                
                <!-- <div class="patient-basic">
                    <div class="info-item ">
                        <div class="info-label">Age</div>
                        <div class="info-value"> years</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Gender</div>
                        <div class="info-value">Male</div>
                    </div>
                </div> -->
                
                <div class="quick-stats">
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $age ?></div>
                        <div class="stat-label">Age</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $gender ?></div>
                        <div class="stat-label">Gender</div>
                    </div>
                </div>
                <div class="text-center" style="padding: 10px 0;">
                  <button class="btn btn-primary" id="viewpatient" data-user-id="<?php echo $patient_ID; ?>">Patient Details</button>
                </div>
            </div>
          </div>

        </div>

        <!-- Add Treatment Places -->
        <div class="col-lg-8">

          <div class="card">
            <div class="card-body">
                <!-- date and time header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title mb-0">Patient Treatment Record</h5>
                    <div class="text-muted">
                    <i class="bi bi-calendar me-1"></i>
                    <span id="currentDateTime"></span>
                    </div>
                </div>

                <!-- Treatment Form -->
                <form id="treatmentForm" method="POST">
                    <!-- Diagnosis Section (unchanged) -->
                    <div class="mb-4">
                        <h6 class="mb-3 border-bottom pb-2">Diagnosis</h6>
                        <div class="mb-3">
                            <label for="diagnosis" class="form-label">Primary Diagnosis*</label>
                            <input type="text" class="form-control" id="diagnosis" name="diagnosis" required>
                        </div>
                        <div class="mb-3">
                            <label for="diagnosisDetails" class="form-label">Details*</label>
                            <textarea class="form-control" id="diagnosisDetails" name="diagnosisDetails" rows="3" required></textarea>
                        </div>
                    </div>

                    <input type="hidden" id="appointment_id" name="appointment_id" value="<?php echo $appt_ID; ?>">
                    <input type="hidden" id= "invoice_id" name= "invoice_id" value="<?php echo $Inv_ID; ?>">
                    <input type="hidden" id= "patient_id" name= "patient_id" value="<?php echo $patient_ID; ?>">

                    <!-- Enhanced Medication Section -->
                    <div class="mb-4">
                        <h6 class="mb-3 border-bottom pb-2">Medication</h6>
                        
                        <!-- Medicine Search and Selection -->
                        <div class="mb-3">
                            <label class="form-label">Search and Add Medications*</label>
                            
                            <!-- Search Box -->
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" id="medicineSearch" placeholder="Search medicines...">
                                <button class="btn btn-outline-secondary" type="button" id="searchMedicineBtn">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                            
                            <!-- Selected Medicines Preview -->
                            <div class="alert alert-info py-2" id="selectedPreview" style="display: none;">
                                <small>Selected: <span id="selectedCount">0</span> medications</small>
                                <button type="button" class="btn btn-sm btn-outline-info ms-2" id="showSelectedBtn">
                                    View/Edit
                                </button>
                            </div>
                            
                            <!-- Medicine Selection Table (initially hidden) -->
                            <div class="border rounded p-2 mb-3" style="max-height: 300px; overflow-y: auto; display: none;" id="medicineTableContainer">
                                <table class="table table-sm table-hover" id="medicineTable">
                                    <thead>
                                    <tr>
                                        <th width="50px"></th>
                                        <th>Medicine Name</th>
                                        <th>Price</th>
                                    </tr>
                                    </thead>
                                    <tbody id="medicineTableBody">
                                    <!-- Will be populated by JavaScript -->
                                    </tbody>
                                </table>
                                <div class="text-center py-2" id="medicineLoading">
                                    <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Medication Details Section -->
                        <div id="medicationDetailsContainer" style="display: none;">
                            <h6 class="mb-3">Prescription Details</h6>
                            <div id="selectedMedications">
                            <!-- Will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>

                    <!-- Follow-up Section -->
                    <div class="mb-4">
                        <h6 class="mb-3 border-bottom pb-2">Follow-up</h6>
                        <div class="mb-3">
                            <label for="followUpInstructions" class="form-label">Instructions</label>
                            <textarea class="form-control" id="followUpInstructions" name="followUpInstructions" rows="2"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                            <label for="followUpDate" class="form-label">Follow-up Date</label>
                            <input type="date" class="form-control" id="followUpDate" name="followUpDate">
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 p-3 bg-light rounded" id="totalPriceContainer">
                      <div class="mb-2">
                        <div class="d-flex justify-content-between">
                            <span>Medicines Total:</span>
                            <span id="medicinesTotal">RM0.00</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Consultation Fee:</span>
                            <span id="consultationFee">RM35.00</span>
                        </div>
                      </div>
                      <div class="d-flex justify-content-between align-items-center border-top pt-2">
                        <h5 class="mb-0">Total Treatment Cost:</h5>
                        <h4 class="mb-0 text-secondary" id="totalPrice">RM35.00</h4>
                      </div>
                      <input type="hidden" id="treatmentTotal" name="total_price" value="35">
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-secondary">Clear</button>
                    <button type="submit" class="btn btn-primary" id="savePrescriptionBtn">Save Treatment</button>
                    </div>
                </form>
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
  <script src="assets/js/doctor.js"></script>

</body>

</html>