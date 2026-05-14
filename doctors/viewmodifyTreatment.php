<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../dbconnection.php");

// Check if appointment_id is provided
if (!isset($_GET['appointment_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Appointment ID required']);
    exit();
}

$appointmentId = $_GET['appointment_id'];

try {
    
    // fetch patient information
    $stmt1 = $con->prepare("SELECT Patient_ID FROM appointment WHERE Appo_ID = ?");
    $stmt1->bind_param("i", $appointmentId);
    $stmt1->execute();
    $patientResult = $stmt1->get_result();
    
    if ($patientResult->num_rows > 0) {
        $patientData = $patientResult->fetch_assoc();
        $patient_ID = $patientData['Patient_ID'];
        
        $stmt2 = $con->prepare("SELECT firstname, lastname, age, gender FROM patient WHERE Patient_ID = ?");
        $stmt2->bind_param("i", $patient_ID);
        $stmt2->execute();
        $patientInfoResult = $stmt2->get_result();
        
        if ($patientInfoResult->num_rows > 0) {
            while($row1 = $patientInfoResult->fetch_assoc()){
                $fn = $row1['firstname'];
                $ln = $row1['lastname'];
                $age = $row1['age'];
                $gender = $row1['gender'];
            }
        }
    }

    // fetch invoice id
    $stmt3 = $con->prepare("SELECT Invoice_ID, Invoice_Date, Total_Amount FROM invoice WHERE Appo_ID = ?");
    $stmt3->bind_param("i", $appointmentId);
    $stmt3->execute();
    $invoiceResult = $stmt3->get_result();
    
    $Inv_ID = null;
    if ($invoiceResult->num_rows > 0) {
        $invoiceData = $invoiceResult->fetch_assoc();
        $Inv_ID = $invoiceData['Invoice_ID'];
        $price = $invoiceData['Total_Amount'];
        $invoicedate = $invoiceData['Invoice_Date'];
    }

    // get treatment detail
    $stmt4 = $con->prepare("SELECT * FROM treatment WHERE Appo_ID = ?");
    $stmt4->bind_param("i", $appointmentId);
    $stmt4->execute();
    $treatmentResult = $stmt4->get_result();
    if ($invoiceResult->num_rows > 0) {
        while($row4 = $treatmentResult->fetch_assoc()){
            $treatmentid = $row4['Treatment_ID'];
            $diagnosis = $row4['Diagnosis'];
            $treatmentdetail = $row4['treatmentdetail'];
            $followupdate = $row4['followup_date'];
            $followupdetail = $row4['followup_instruction'];
        }
    }


    // fetch medicine after get invoice id
    if ($Inv_ID) {
        $medsStmt = $con->prepare("
            SELECT im.*, m.name, m.price 
            FROM invoice_medicine im
            JOIN medicine m ON im.Medicine_ID = m.Medicine_ID
            WHERE im.Invoice_ID = ?
        ");
        $medsStmt->bind_param("i", $Inv_ID);
        $medsStmt->execute();
        $medsResult = $medsStmt->get_result();
        $mediList = [];
        while ($row5 = $medsResult->fetch_assoc()) {
            $mediList[] = $row5;
        }
        
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}


if($_SERVER['REQUEST_METHOD'] == "POST"){
  $sql5 = "UPDATE treatment SET treatmentdetail = ?, followup_date = ?, followup_instruction =? WHERE Appo_ID = ?";
  $stmt5 = $con->prepare($sql5);
  $stmt5->bind_param("sssi", $_POST['diagnosisDetails'], $_POST['followUpDate'], $_POST['followUpInstructions'], $appointmentId);
  $result5 = $stmt5->execute();
  if($result5){
    echo "<script> 
            alert('Information has successfully updated');
            window.location.href = window.location.href;
          </script>";
  }else {
    echo "<script> 
            alert('Failed to update information. Please try again.');
          </script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Treatment Details - MRIC Clinic</title>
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
        <a class="nav-link " href="treatment.php">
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
                    <span id="currentDateTime"><?php echo $invoicedate; ?></span>
                    </div>
                </div>

                <!-- Treatment Form -->
                <form id="treatmentForm" method="POST">
                    <!-- Diagnosis Section (unchanged) -->
                    <div class="mb-4">
                        <h6 class="mb-3 border-bottom pb-2">Diagnosis</h6>
                        <div class="mb-3">
                            <label for="diagnosis" class="form-label">Primary Diagnosis*</label>
                            <input type="text" class="form-control" id="diagnosis" name="diagnosis" value="<?php echo $diagnosis; ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="diagnosisDetails" class="form-label">Details*</label>
                            <textarea class="form-control" id="diagnosisDetails" name="diagnosisDetails" rows="3" required><?php echo $treatmentdetail; ?></textarea>
                        </div>
                    </div>

                    <!-- Enhanced Medication Section -->
                    <div class="mb-4">
                        <h6 class="mb-3 border-bottom pb-2">Medication</h6>

                        <!-- Medication Details Section -->
                        <div id="medicationDetailsContainer">
                            <h6 class="mb-3">Prescription Details</h6>
                            <div id="selectedMedications">
                             <?php 
                                $medicine_price = 0;
                                if(!empty($mediList)){
                                foreach($mediList as $medi) {
                                    $medicine_price += $medi['price']; 
                                    ?>
                                    <div class="mb-3 p-3 border rounded">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1"><?php echo htmlspecialchars($medi['name']); ?></h6>
                                                <small class="text-muted">Price: RM <?php echo number_format($medi['price'], 2); ?> (each)</small>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                        <div class="row g-2 mt-2">
                                            <div class="col-md-3">
                                                <label class="form-label">Frequency*</label>
                                                <select class="form-select" disabled>
                                                    <option value="">Select</option>
                                                    <option value="OD" <?php echo ($medi['frequency'] === 'OD') ? 'selected' : ''; ?>>Once daily (OD)</option>
                                                    <option value="BD" <?php echo ($medi['frequency'] === 'BD') ? 'selected' : ''; ?>>Twice daily (BD)</option>
                                                    <option value="TDS" <?php echo ($medi['frequency'] === 'TDS') ? 'selected' : ''; ?>>Three times daily (TDS)</option>
                                                    <option value="QID" <?php echo ($medi['frequency'] === 'QID') ? 'selected' : ''; ?>>Four times daily (QID)</option>
                                                    <option value="PRN" <?php echo ($medi['frequency'] === 'PRN') ? 'selected' : ''; ?>>As needed (PRN)</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Quantity*</label>
                                                <input type="number" class="form-control quantity-input" 
                                                    min="1" max="100" 
                                                    value="<?php echo $medi['quantity']; ?>" disabled>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Subtotal</label>
                                                <div class="form-control-plaintext">RM <?php echo number_format($medi['price'] * $medi['quantity'], 2); ?></div>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Special Instructions</label>
                                                <input type="text" class="form-control" value="<?php echo $medi['instruction'] ?? ''; ?>" disabled>
                                            </div>
                                        </div>
                                    </div>
                                <?php } 
                                } else { ?>
                                    <div class="alert alert-info">
                                        No medicines have been prescribed for this treatment.
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>

                    <!-- Follow-up Section -->
                    <div class="mb-4">
                        <h6 class="mb-3 border-bottom pb-2">Follow-up</h6>
                        <div class="mb-3">
                            <label for="followUpInstructions" class="form-label">Instructions</label>
                            <textarea class="form-control" id="followUpInstructions" name="followUpInstructions" rows="2" ><?php echo $followupdetail; ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                            <label for="followUpDate" class="form-label">Follow-up Date</label>
                            <input type="date" class="form-control" id="followUpDate" name="followUpDate" value="<?php echo $followupdate; ?>" >
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 p-3 bg-light rounded" id="totalPriceContainer">
                      <div class="mb-2">
                        <div class="d-flex justify-content-between">
                            <span>Medicines Total:</span>
                            <span id="medicinesTotal">RM <?php echo number_format($medicine_price, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Consultation Fee:</span>
                            <span id="consultationFee">RM35.00</span>
                        </div>
                      </div>
                      <div class="d-flex justify-content-between align-items-center border-top pt-2">
                        <h5 class="mb-0">Total Treatment Cost:</h5>
                        <h4 class="mb-0 " id="totalPrice" style="color: var(--secondary-color);">RM<?php echo number_format($price, 2);?></h4>
                      </div>
                      <input type="hidden" id="treatmentTotal" name="total_price" value="35">
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-end gap-2">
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
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const viewpatientbtn = document.getElementById('viewpatient');
      viewpatientbtn.addEventListener('click', function(){
        let patId = this.getAttribute('data-user-id');
        window.location.href = `patientdetails.php?patient_id=${patId}`;
      });
    });
  </script>

</body>

</html>