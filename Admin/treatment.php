<?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);

  session_start();
  include "../dbconnection.php";

  if (!isset($_SESSION["Admin_Name"])) {
    header("location:pages-login.php");
    exit;
  }

  $currentAdmin = $_SESSION["Admin_ID"];
  $sql = "SELECT * FROM `admin` WHERE Admin_ID = '$currentAdmin'";
  $gotResult = mysqli_query($con, $sql);

  if ($gotResult && mysqli_num_rows($gotResult) > 0) {
      $row = mysqli_fetch_array($gotResult);
      $name = $row['name'];
      $title = "Admin";
  }


  $sql1 = "SELECT a.Appo_ID, a.Doctor_ID, a.Patient_ID, t.Treatment_ID, t.Diagnosis, 
                  p.firstname, p.lastname, a.Appo_date, i.Invoice_Date,
                  d.name as doctor_name
          FROM appointment a
          JOIN patient p ON a.Patient_ID = p.Patient_ID
          JOIN treatment t ON t.Appo_ID = a.Appo_ID
          JOIN invoice i ON i.Appo_ID = a.Appo_ID
          JOIN doctor d ON a.Doctor_ID = d.Doctor_ID
          ORDER BY i.Invoice_Date DESC";
  $result1 = $con->query($sql1);

  $result1 = $con->query($sql1);
  $treatments = [];
  if($result1->num_rows > 0){
      while($row1 = $result1->fetch_assoc()){
          $treatments[] = $row1;
      }
  }
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Treatment List - MRIC Clinic</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="https://mrichealthcare.com/wp-content/uploads/2025/03/cropped-Icon-MRIC-Healhcare-32x32.png" rel="icon">
  <!-- <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon"> -->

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
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <link href="assets/css/style.css" rel="stylesheet">

  <style>
    .card {
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .card-title {
        color: #2c3e50;
        font-weight: 600;
    }
    
    .table th {
        background-color: #f8f9fa;
        color: #495057;
        font-weight: 600;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .view-treatment {
        transition: all 0.3s ease;
    }
    
    .view-treatment:hover {
        transform: translateY(-2px);
    }
    
    .search-bar {
        width: 300px;
    }
    
    @media (max-width: 768px) {
        .search-bar {
            width: 100%;
            margin-top: 15px;
        }
        
        .d-flex {
            flex-direction: column;
        }
    }
  </style>

</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
      <i class="bi bi-list toggle-sidebar-btn me-3"></i>
      <a href="dashboard.php" class="logo">
        <img src="https://mrichealthcare.com/wp-content/uploads/2025/03/MRIC-Healthcare-Logo.svg" alt="MRIC Healthcare Logo" style="height: 15px;">
      </a>
    </div>

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
        <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $name; ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6><?php echo $name; ?></h6>
              <span><?php echo $title; ?></span>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.php">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="pages-login.php" onclick="return confirmLogout();">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </nav>
  </header>

  <!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">

    <!-- Dashboard -->
    <li class="nav-item">
      <a class="nav-link collapsed" href="dashboard.php">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </li>

    <!-- Management Section -->
    <li class="nav-heading">Management</li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="admin.php">
        <i class="ri-admin-fill"></i>
        <span>Admin</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="doctor.php">
        <i class="ri-user-heart-fill"></i>
        <span>Doctors</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="patient.php">
        <i class="bx bx-group"></i>
        <span>Patients</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="medicine.php">
        <i class="ri-capsule-fill"></i>
        <span>Medicine</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="appointment.php">
        <i class="ri-calendar-check-fill"></i>
        <span>Appointments</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="treatment.php">
        <i class="ri-stethoscope-fill"></i>
        <span>Treatment</span>
      </a>
    </li>

    <!-- Account Section -->
    <li class="nav-heading">Account</li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="users-profile.php">
        <i class="bx bxs-user-circle"></i>
        <span>Profile</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="pages-login.php" onclick="return confirmLogout();">
        <i class="bx bxs-log-out"></i>
        <span>Sign Out</span>
      </a>
    </li>

  </ul>
</aside>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Treatment</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Treatment</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
          <div class="col-lg-12">
              <div class="card">
                  <div class="card-body">
                      <div class="d-flex justify-content-between align-items-center mb-4">
                          <h5 class="card-title mb-0">Treatment History</h5>
                      </div>
                      
                      <?php if(empty($treatments)){ ?>
                          <div class="alert alert-info">
                              <i class="bi bi-info-circle me-2"></i> No treatment history found.
                          </div>
                      <?php }else{ ?>
                      <!-- Table with stripped rows -->
                      <div class="table-responsive">
                          <table class="table datatable tt" id="treatmentTable">
                              <thead>
                                  <tr>
                                      <th class="otcol-1">
                                          <b>Treatment ID</b>
                                      </th>
                                      <th class="otcol-2">Patient Name</th>
                                      <th class="otcol-3">Diagnosis</th>
                                      <th class="otcol-4" data-type="date" data-format="DD/MM/YYYY">Date</th>
                                      <th class="otcol-5 text-center">Action</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  <?php foreach($treatments as $treatment){ ?>
                                      <tr class="table-row">
                                          <td class="otcol-1"><?php echo $treatment['Treatment_ID']; ?></td>
                                          <td class="otcol-2"><?php echo $treatment['firstname'] . " " . $treatment['lastname']; ?></td>
                                          <td class="otcol-3"><?php echo $treatment['Diagnosis']; ?></td>
                                          <td class="otcol-4"><?php echo date('F j, Y', strtotime($treatment['Invoice_Date'])); ?></td>
                                          <td class="otcol-5 text-center">
                                              <button class="btn btn-sm btn-primary view-treatment" 
                                                      data-appointment-id="<?php echo $treatment['Appo_ID']; ?>">
                                                  View Details
                                              </button>
                                          </td>
                                      </tr>
                                  <?php } ?>
                              </tbody>
                          </table>
                      </div>
                      <?php } ?>
                  </div>
              </div>
          </div>
      </div>
    </section>

  </main>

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
  $(document).ready(function() {
      
      $('.view-treatment').on('click', function() {
          const appoId = $(this).data('appointment-id');
          console.log('View treatment for appointment ID:', appoId);
          window.location.href = 'viewtreatment.php?appointment_id=' + appoId;
      });
  });
  </script>
</body>

</html>