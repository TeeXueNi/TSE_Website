<?php
    session_start();
    include "../dbconnection.php";

    if (!isset($_SESSION["Admin_Name"])) {
      header("location:pages-login.php");
      exit;
    }

    $patientCount = $con->query("SELECT COUNT(*) FROM patient")->fetch_row()[0];
    $doctorCount = $con->query("SELECT COUNT(*) FROM doctor")->fetch_row()[0];
    $todayAppointments = $con->query("SELECT COUNT(*) FROM appointment WHERE Appo_Date = CURDATE()")->fetch_row()[0];
    $pendingAppointments = $con->query("SELECT COUNT(*) FROM appointment WHERE status = 'pending' AND Appo_Date >= CURDATE()")->fetch_row()[0];

    $recentAppointments = [];
    $result = $con->query("
        SELECT a.Appo_ID, a.Appo_Date, s.starttime, 
              CONCAT(p.firstname, ' ', p.lastname) as patient_name,
              d.name as doctor_name, a.status
        FROM appointment a
        JOIN patient p ON a.Patient_ID = p.Patient_ID
        JOIN doctor d ON a.Doctor_ID = d.Doctor_ID
        JOIN schedule s ON a.Schedule_ID = s.Schedule_ID
        WHERE a.Appo_Date >= CURDATE()
        ORDER BY a.Appo_Date, s.starttime
        LIMIT 5
    ");
    while ($row = $result->fetch_assoc()) {
        $recentAppointments[] = $row;
    }

    $currentAdmin = $_SESSION["Admin_ID"];
    $sql = "SELECT * FROM `admin` WHERE Admin_ID = '$currentAdmin'";
    $gotResult = mysqli_query($con, $sql);

    if ($gotResult && mysqli_num_rows($gotResult) > 0) {
        $row = mysqli_fetch_array($gotResult);
        $name = $row['name'];
        $title = "Admin";
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Dashboard - Clinic Management System</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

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

  <link href="assets/css/style.css" rel="stylesheet">

  
</head>

<body>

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
              <h5><?php echo $name; ?></h5>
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

  <aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">

    <!-- Dashboard -->
    <li class="nav-item">
      <a class="nav-link" href="dashboard.php">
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
      <a class="nav-link collapsed" href="treatment.php">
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
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
    </nav>
  </div>

  <section class="section dashboard">
    <div class="row">
      <!-- Patient Card -->
      <div class="col-xxl-3 col-md-6">
        <div class="card info-card shadow-sm">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary">
                <i class="bi bi-people-fill"></i>
              </div>
              <div class="ps-3">
                <h5 class="card-title">Patients</h5>
                <span class="fs-4 fw-bold"><?php echo $patientCount; ?></span>
                <a href="patient.php" class="small pt-1 fw-bold text-muted d-block">
                  View all <i class="bi bi-arrow-right-short"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Doctor Card -->
      <div class="col-xxl-3 col-md-6">
        <div class="card info-card shadow-sm">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success">
                <i class="bi bi-heart-pulse-fill"></i>
              </div>
              <div class="ps-3">
                <h5 class="card-title">Doctors</h5>
                <span class="fs-4 fw-bold"><?php echo $doctorCount; ?></span>
                <a href="doctor.php" class="small pt-1 fw-bold text-muted d-block">
                  View all <i class="bi bi-arrow-right-short"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Today's Appointments Card -->
      <div class="col-xxl-3 col-md-6">
        <div class="card info-card shadow-sm">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-info">
                <i class="bi bi-calendar-check-fill"></i>
              </div>
              <div class="ps-3">
                <h5 class="card-title">Today's Appointments</h5>
                <span class="fs-4 fw-bold"><?php echo $todayAppointments; ?></span>
                <a href="appointment.php?filterDate=<?php echo date('Y-m-d'); ?>" class="small pt-1 fw-bold text-muted d-block">
                  View today <i class="bi bi-arrow-right-short"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pending Appointments Card -->
      <div class="col-xxl-3 col-md-6">
        <div class="card info-card shadow-sm">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-warning">
                <i class="bi bi-clock-fill"></i>
              </div>
              <div class="ps-3">
                <h5 class="card-title">Pending Appointments</h5>
                <span class="fs-4 fw-bold"><?php echo $pendingAppointments; ?></span>
                <a href="appointment.php?filterStatus=pending" class="small pt-1 fw-bold text-muted d-block">
                  View pending <i class="bi bi-arrow-right-short"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Second Row - Appointments and Chart -->
    <div class="row">
      <div class="col-lg-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="card-title mb-0">Upcoming Appointments</h5>
              <a href="appointment.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            
            <div class="table-responsive">
              <table class="table table-hover align-middle">
                <thead class="table-light">
                  <tr>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date/Time</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($recentAppointments as $appt): ?>
                  <tr onclick="window.location='appointment-details.php?id=<?= $appt['Appo_ID'] ?>';" style="cursor: pointer;">
                    <td class="py-3"><?= htmlspecialchars($appt['patient_name']) ?></td>
                    <td class="py-3">Dr. <?= htmlspecialchars($appt['doctor_name']) ?></td>
                    <td class="py-3">
                      <div class="d-flex flex-column">
                        <span><?= date('M j, Y', strtotime($appt['Appo_Date'])) ?></span>
                        <small class="text-muted"><?= date('h:i A', strtotime($appt['starttime'])) ?></small>
                      </div>
                    </td>
                    <td class="py-3">
                      <span class="badge rounded-pill text-capitalize 
                        <?= $appt['status'] === 'pending' ? 'bg-warning text-dark' : 
                           ($appt['status'] === 'completed' ? 'bg-success' : 'bg-secondary') ?>">
                        <?= ucfirst($appt['status']) ?>
                      </span>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                  <?php if (empty($recentAppointments)): ?>
                  <tr>
                    <td colspan="4" class="text-center py-4 text-muted">No upcoming appointments found</td>
                  </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Appointments Chart -->
      <div class="col-lg-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Appointments Overview</h5>
            <div class="chart-container" style="height: 300px;">
              <canvas id="appointmentsChart"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Quick Actions</h5>
            <div class="row g-3">
              <div class="col-md-3 col-6">
                <a href="appointment.php" class="btn btn-outline-primary d-flex flex-column align-items-center p-3 w-100 h-100">
                  <i class="bi bi-calendar-plus fs-3 mb-2"></i>
                  <span class="small">New Appointment</span>
                </a>
              </div>
              <div class="col-md-3 col-6">
                <a href="patient.php" class="btn btn-outline-success d-flex flex-column align-items-center p-3 w-100 h-100">
                  <i class="bi bi-person-plus fs-3 mb-2"></i>
                  <span class="small">View Patient</span>
                </a>
              </div>
              <div class="col-md-3 col-6">
                <a href="doctor.php" class="btn btn-outline-info d-flex flex-column align-items-center p-3 w-100 h-100">
                  <i class="bi bi-heart-pulse fs-3 mb-2"></i>
                  <span class="small">Add Doctor</span>
                </a>
              </div>
              <div class="col-md-3 col-6">
                <a href="admin.php" class="btn btn-outline-warning d-flex flex-column align-items-center p-3 w-100 h-100">
                  <i class="bi bi-person-badge fs-3 mb-2"></i>
                  <span class="small">Add Admin
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title">System Status</h5>
            <div class="list-group list-group-flush">
              <div class="list-group-item d-flex justify-content-between align-items-center border-0 py-2">
                <div class="d-flex align-items-center">
                  <i class="bi bi-database text-primary me-3"></i>
                  <span>Database Connection</span>
                </div>
                <span class="badge bg-success rounded-pill">Active</span>
              </div>
              <div class="list-group-item d-flex justify-content-between align-items-center border-0 py-2">
                <div class="d-flex align-items-center">
                  <i class="bi bi-server text-primary me-3"></i>
                  <span>Server Load</span>
                </div>
                <span class="badge bg-success rounded-pill">Normal</span>
              </div>
              <div class="list-group-item d-flex justify-content-between align-items-center border-0 py-2">
                <div class="d-flex align-items-center">
                  <i class="bi bi-shield-lock text-primary me-3"></i>
                  <span>Security Status</span>
                </div>
                <span class="badge bg-success rounded-pill">Secure</span>
              </div>
              <div class="list-group-item d-flex justify-content-between align-items-center border-0 py-2">
                <div class="d-flex align-items-center">
                  <i class="bi bi-cloud-arrow-up text-primary me-3"></i>
                  <span>Backup Status</span>
                </div>
                <span class="badge bg-success rounded-pill">Up to date</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<style>
  .card {
    border: none;
    border-radius: 10px;
    transition: transform 0.2s;
  }
  
  .card:hover {
    transform: translateY(-2px);
  }
  
  .card-icon {
    width: 60px;
    height: 60px;
    font-size: 1.5rem;
  }
  
  .info-card .card-title {
    font-size: 0.9rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
  }
  
  .info-card .fs-4 {
    font-size: 1.5rem !important;
  }
  
  .table th {
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #6c757d;
  }
  
  .list-group-item {
    border-left: 0;
    border-right: 0;
  }
  
  .list-group-item:first-child {
    border-top: 0;
  }
  
  .list-group-item:last-child {
    border-bottom: 0;
  }
</style>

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
        // Appointments Chart
        var ctx = document.getElementById('appointmentsChart').getContext('2d');
        
        fetch('get_appointments_chart_data.php')
            .then(response => response.json())
            .then(data => {
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [
                            {
                                label: 'Pending',
                                data: data.pending,
                                backgroundColor: '#fff3cd',
                                borderColor: '#ffeeba',
                                borderWidth: 1
                            },
                            {
                                label: 'Completed',
                                data: data.completed,
                                backgroundColor: '#d4edda',
                                borderColor: '#c3e6cb',
                                borderWidth: 1
                            },
                            {
                                label: 'Cancelled',
                                data: data.cancelled,
                                backgroundColor: '#f8d7da',
                                borderColor: '#f5c6cb',
                                borderWidth: 1
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            },
                            x: {
                                stacked: true,
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': ' + context.raw;
                                    }
                                }
                            }
                        }
                    }
                });
            });
    });
</script>
</body>
</html>