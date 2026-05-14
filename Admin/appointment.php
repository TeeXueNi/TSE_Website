<?php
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

    $appointments = [];
    $query = "SELECT a.Appo_ID, a.Appo_Date, s.starttime, s.endtime, 
              CONCAT(p.firstname, ' ', p.lastname) as patient_name,
              d.name as doctor_name, a.status, a.queue_number
              FROM appointment a
              JOIN patient p ON a.Patient_ID = p.Patient_ID
              JOIN doctor d ON a.Doctor_ID = d.Doctor_ID
              JOIN schedule s ON a.Schedule_ID = s.Schedule_ID
              WHERE a.del = 0
              ORDER BY a.Appo_Date, s.starttime";

    $result = $con->query($query);
    while ($row = $result->fetch_assoc()) {
        $appointments[] = [
            'id' => $row['Appo_ID'],
            'title' => $row['patient_name'] . ' (Dr. ' . $row['doctor_name'] . ') - Q#' . $row['queue_number'],
            'start' => $row['Appo_Date'] . 'T' . $row['starttime'],
            'end' => $row['Appo_Date'] . 'T' . $row['endtime'],
            'status' => $row['status'],
            'className' => 'status-' . $row['status']
        ];
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cancel_appointment'])) {
        $appointmentId = $_POST['appointment_id'];
        
        // Update status to cancelled
        $sql = "UPDATE appointment SET status = 'cancelled' WHERE Appo_ID = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $appointmentId);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Appointment cancelled successfully";
        } else {
            $_SESSION['error_message'] = "Error cancelling appointment: " . $stmt->error;
        }
        
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Appointment Calendar - Clinic Management System</title>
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
  
  <!-- FullCalendar CSS -->
  <link href='assets/vendor/fullcalendar/main.min.css' rel='stylesheet' />

  <link href="assets/css/style.css" rel="stylesheet">

  <style>
    .fc-event {
      cursor: pointer;
    }
    .status-pending {
      background-color: #fff3cd;
      border-color: #ffeeba;
      color: #856404;
    }
    .status-cancelled {
      background-color:rgb(255, 204, 204);
      border-color: #b8daff;
      color: #004085;
    }
    .status-completed {
      background-color: #d4edda;
      border-color: #c3e6cb;
      color: #155724;
    }
    .calendar-container {
      background-color: white;
      border-radius: 5px;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .legend {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }
    .legend-item {
      display: flex;
      align-items: center;
      margin: 0 10px;
    }
    .legend-color {
      width: 20px;
      height: 20px;
      border-radius: 3px;
      margin-right: 5px;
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
      <a class="nav-link" href="appointment.php">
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
      <h1>Appointment Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
          <li class="breadcrumb-item">Management</li>
          <li class="breadcrumb-item active">Appointments</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title">Appointment List</h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAppointmentModal">
                  <i class="bi bi-plus-circle"></i> New Appointment
                </button>
              </div>
              
              <!-- Filter Section -->
              <div class="filter-section mb-4">
                <form method="GET" action="">
                  <div class="row">
                    <div class="col-md-3">
                      <label for="filterDate" class="form-label">Date</label>
                      <input type="date" class="form-control" id="filterDate" name="filterDate" value="<?php echo isset($_GET['filterDate']) ? $_GET['filterDate'] : ''; ?>">
                    </div>
                    <div class="col-md-3">
                      <label for="filterDoctor" class="form-label">Doctor</label>
                      <select class="form-select" id="filterDoctor" name="filterDoctor">
                        <option value="">All Doctors</option>
                        <?php
                        $doctorQuery = "SELECT Doctor_ID, name FROM doctor";
                        $doctorResult = $con->query($doctorQuery);
                        while ($doctor = $doctorResult->fetch_assoc()) {
                          $selected = (isset($_GET['filterDoctor']) && $_GET['filterDoctor'] == $doctor['Doctor_ID']) ? 'selected' : '';
                          echo "<option value='{$doctor['Doctor_ID']}' $selected>{$doctor['name']}</option>";
                        }
                        ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="filterStatus" class="form-label">Status</label>
                      <select class="form-select" id="filterStatus" name="filterStatus">
                        <option value="">All Statuses</option>
                        <option value="pending" <?php echo (isset($_GET['filterStatus']) && $_GET['filterStatus'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="cancelled" <?php echo (isset($_GET['filterStatus']) && $_GET['filterStatus'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        <option value="completed" <?php echo (isset($_GET['filterStatus']) && $_GET['filterStatus'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                      </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                      <button type="submit" class="btn btn-primary">Filter</button>
                      <a href="appointment.php" class="btn btn-outline-secondary ms-2">Reset</a>
                    </div>
                  </div>
                </form>
              </div>
              
              <table class="table datatable">
                <thead>
                  <tr>
                    <th>Appt ID</th>
                    <th>Date</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Queue #</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $query = "SELECT a.*, p.firstname as patient_fname, p.lastname as patient_lname, 
                           d.name as doctor_name, s.starttime, s.endtime
                           FROM appointment a
                           JOIN patient p ON a.Patient_ID = p.Patient_ID
                           JOIN doctor d ON a.Doctor_ID = d.Doctor_ID
                           JOIN schedule s ON a.Schedule_ID = s.Schedule_ID
                           WHERE a.del = 0";
                  
                  if (isset($_GET['filterDate']) && !empty($_GET['filterDate'])) {
                    $filterDate = $con->real_escape_string($_GET['filterDate']);
                    $query .= " AND a.Appo_Date = '$filterDate'";
                  }
                  
                  if (isset($_GET['filterDoctor']) && !empty($_GET['filterDoctor'])) {
                    $filterDoctor = $con->real_escape_string($_GET['filterDoctor']);
                    $query .= " AND a.Doctor_ID = '$filterDoctor'";
                  }
                  
                  if (isset($_GET['filterStatus']) && !empty($_GET['filterStatus'])) {
                    $filterStatus = $con->real_escape_string($_GET['filterStatus']);
                    $query .= " AND a.status = '$filterStatus'";
                  }
                  
                  $query .= " ORDER BY a.Appo_Date, a.queue_number";
                  
                  $result = $con->query($query);
                  
                  if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                      $statusClass = 'status-' . $row['status'];
                      echo "<tr>";
                      echo "<td>{$row['Appo_ID']}</td>";
                      echo "<td>" . date('d M Y', strtotime($row['Appo_Date'])) . "<br><small>" . 
                           date('h:i A', strtotime($row['starttime'])) . " - " . 
                           date('h:i A', strtotime($row['endtime'])) . "</small></td>";
                      echo "<td>{$row['patient_fname']} {$row['patient_lname']}</td>";
                      echo "<td>{$row['doctor_name']}</td>";
                      echo "<td>{$row['queue_number']}</td>";
                      echo "<td><span class='status-badge {$statusClass}'>" . ucfirst($row['status']) . "</span></td>";
                      echo "<td>";
                      echo "<button class='btn btn-info btn-sm me-1' data-bs-toggle='modal' data-bs-target='#viewAppointmentModal{$row['Appo_ID']}'><i class='bi bi-eye'></i></button>";

                      if ($row['status'] == 'pending') {
                          echo "<button class='btn btn-danger btn-sm me-1' onclick='confirmCancel({$row['Appo_ID']})'>
                                  <i class='bi bi-x-circle'></i> Cancel
                                </button>";
                      }

                      echo "</td>";
                      echo "</tr>";
                      
                      // View Appointment Modal
                      echo "<div class='modal fade' id='viewAppointmentModal{$row['Appo_ID']}' tabindex='-1'>";
                      echo "<div class='modal-dialog modal-dialog-centered modal-lg'>";
                      echo "<div class='modal-content'>";
                      echo "<div class='modal-header'>";
                      echo "<h5 class='modal-title'>Appointment Details</h5>";
                      echo "<button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>";
                      echo "</div>";
                      echo "<div class='modal-body'>";
                      echo "<div class='row mb-3'>";
                      echo "<div class='col-md-4'><strong>Appointment ID:</strong></div>";
                      echo "<div class='col-md-8'>{$row['Appo_ID']}</div>";
                      echo "</div>";
                      echo "<div class='row mb-3'>";
                      echo "<div class='col-md-4'><strong>Date & Time:</strong></div>";
                      echo "<div class='col-md-8'>" . date('l, d F Y', strtotime($row['Appo_Date'])) . "<br>" . 
                           date('h:i A', strtotime($row['starttime'])) . " - " . 
                           date('h:i A', strtotime($row['endtime'])) . "</div>";
                      echo "</div>";
                      echo "<div class='row mb-3'>";
                      echo "<div class='col-md-4'><strong>Patient:</strong></div>";
                      echo "<div class='col-md-8'>{$row['patient_fname']} {$row['patient_lname']}</div>";
                      echo "</div>";
                      echo "<div class='row mb-3'>";
                      echo "<div class='col-md-4'><strong>Doctor:</strong></div>";
                      echo "<div class='col-md-8'>{$row['doctor_name']}</div>";
                      echo "</div>";
                      echo "<div class='row mb-3'>";
                      echo "<div class='col-md-4'><strong>Queue Number:</strong></div>";
                      echo "<div class='col-md-8'>{$row['queue_number']}</div>";
                      echo "</div>";
                      echo "<div class='row mb-3'>";
                      echo "<div class='col-md-4'><strong>Status:</strong></div>";
                      echo "<div class='col-md-8'><span class='status-badge {$statusClass}'>" . ucfirst($row['status']) . "</span></div>";
                      echo "</div>";
                      echo "</div>";
                      echo "<div class='modal-footer'>";
                      echo "<button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>";
                      echo "</div>";
                      echo "</div>";
                      echo "</div>";
                      echo "</div>";
                    }
                  } else {
                    echo "<tr><td colspan='7' class='text-center'>No appointments found</td></tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>

  <div class="modal fade" id="addAppointmentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">New Appointment</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="add_appointment.php" method="POST">
          <div class="modal-body">
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="patient" class="form-label">Patient</label>
                <select class="form-select" id="patient" name="patient" required>
                  <option value="">Select Patient</option>
                  <?php
                  $patientQuery = "SELECT Patient_ID, CONCAT(firstname, ' ', lastname) as fullname FROM patient";
                  $patientResult = $con->query($patientQuery);
                  while ($patient = $patientResult->fetch_assoc()) {
                    echo "<option value='{$patient['Patient_ID']}'>{$patient['fullname']}</option>";
                  }
                  ?>
                </select>
              </div>
              <div class="col-md-6">
                <label for="doctor" class="form-label">Doctor</label>
                <select class="form-select" id="doctor" name="doctor" required>
                  <option value="">Select Doctor</option>
                  <?php
                  $doctorQuery = "SELECT Doctor_ID, name FROM doctor";
                  $doctorResult = $con->query($doctorQuery);
                  while ($doctor = $doctorResult->fetch_assoc()) {
                    echo "<option value='{$doctor['Doctor_ID']}'>{$doctor['name']}</option>";
                  }
                  ?>
                </select>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="appoDate" class="form-label">Date</label>
                <input type="date" class="form-control" id="appoDate" name="appoDate" required 
                      min="<?php echo date('Y-m-d'); ?>" 
                      max="<?php echo date('Y-m-d', strtotime('+1 week')); ?>">
              </div>
              <div class="col-md-6">
                <label for="schedule" class="form-label">Time Slot</label>
                <select class="form-select" id="schedule" name="schedule" required>
                  <option value="">Select Time Slot</option>
                </select>
              </div>
            </div>
            <input type="hidden" id="queueNumber" name="queueNumber">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Create Appointment</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>

<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<script>
    function confirmLogout() {
      return confirm("Are you sure you want to log out?");
    }
    
    function confirmCancel(appointmentId) {
        if (confirm("Are you sure you want to cancel this appointment?")) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'appointment_id';
            input.value = appointmentId;
            
            const input2 = document.createElement('input');
            input2.type = 'hidden';
            input2.name = 'cancel_appointment';
            input2.value = '1';
            
            form.appendChild(input);
            form.appendChild(input2);
            document.body.appendChild(form);
            form.submit();
        }
    }
    
    document.getElementById('doctor').addEventListener('change', fetchAvailableData);
    document.getElementById('appoDate').addEventListener('change', fetchAvailableData);
    
    function fetchAvailableData() {
      const doctorId = document.getElementById('doctor').value;
      const appoDate = document.getElementById('appoDate').value;
      
      if (doctorId && appoDate) {
        fetchAvailableSlots(doctorId, appoDate);
        
        fetchQueueNumber(doctorId, appoDate);
      }
    }
    
    function fetchAvailableSlots(doctorId, appoDate) {
        fetch(`get_available_slots.php?doctor=${doctorId}&date=${appoDate}`)
            .then(response => response.json())
            .then(data => {
                const scheduleSelect = document.getElementById('schedule');
                scheduleSelect.innerHTML = '<option value="">Select Time Slot</option>';
                
                data.forEach(slot => {
                    if (slot.available) {  
                        const option = document.createElement('option');
                        option.value = slot.Schedule_ID;
                        const startTime = new Date(`1970-01-01T${slot.starttime}`).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                        const endTime = new Date(`1970-01-01T${slot.endtime}`).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                        option.textContent = `${startTime} - ${endTime}`;
                        scheduleSelect.appendChild(option);
                    }
                });
                
                fetchQueueNumber(doctorId, appoDate);
            });
    }
    
    function fetchQueueNumber(doctorId, appoDate) {
      fetch(`get_queue_number.php?doctor=${doctorId}&date=${appoDate}`)
        .then(response => response.json())
        .then(data => {
          document.getElementById('queueNumber').value = data.queueNumber;
        });
    }
    
</script>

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