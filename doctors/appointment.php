<?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);

  session_start();
  include("../dbconnection.php");

  if (!isset($_SESSION["ID"])) {
    header("location:pages-login.php");
    exit;
  }

  date_default_timezone_set('Asia/Kuala_Lumpur');

  $today = new DateTime('now', new DateTimeZone('Asia/Kuala_Lumpur'));
  $weekStart = clone $today;
  $weekStart->modify('this week');
  $weekEnd = clone $weekStart;
  $weekEnd->modify('+6 days');

  function getAppointments($con, $startDate, $endDate) {
    $stmt1 = $con->prepare("SELECT a.Appo_ID, a.Patient_ID, a.Doctor_ID, a.Schedule_ID, a.Appo_Date, a.queue_number, a.status, s.starttime, s.endtime, p.firstname, p.lastname
        FROM 
            appointment a
        JOIN 
            schedule s ON a.Schedule_ID = s.Schedule_ID
        JOIN
            patient p ON a.Patient_ID = p.Patient_ID
        WHERE 
            a.Appo_Date BETWEEN ? AND ?
            AND a.Doctor_ID = ?
        ORDER BY 
            a.Appo_Date, s.starttime
    ");
    
    $start = $startDate->format('Y-m-d');
    $end = $endDate->format('Y-m-d');
    $stmt1->bind_param("sss", $start, $end, $_SESSION["ID"]);
    $stmt1->execute();
    
    $result1 = $stmt1->get_result();
    $appointments = [];
    while ($row1 = $result1->fetch_assoc()) {
        $appointments[] = $row1;
    }

    return $appointments;
  }

  $appointments = getAppointments($con, $weekStart, $weekEnd);

  $appointmentsByDate = [];
  foreach ($appointments as $appointment) {
    $date = $appointment['Appo_Date'];
    if (!isset($appointmentsByDate[$date])) {
        $appointmentsByDate[$date] = [];
    }
    $appointmentsByDate[$date][] = $appointment;
  }

  $todayAppointments = isset($appointmentsByDate[$today->format('Y-m-d')]) ? 
      $appointmentsByDate[$today->format('Y-m-d')] : [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Appointment List - MRIC Clinic</title>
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
        <a class="nav-link " href="appointment.php">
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
      <h1>Appointment Schedule</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Appointment Schedule</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <!-- calendar -->
          <div class="calendar-header">
                <div class="month-navigation">
                    <div class="day-view-title" id="todayDate"><?= $today->format('F j, Y') ?></div>
                </div>
                <div class="view-options">
                    <button id="day-view-btn" class="active">Day</button>
                    <button id="week-view-btn">Week</button>
                </div>
            </div>
                    
            <div id="week-view">
                <div class="calendar-grid">
                    <!-- Day headers -->
                    <div class="day-header">Sun</div>
                    <div class="day-header">Mon</div>
                    <div class="day-header">Tue</div>
                    <div class="day-header">Wed</div>
                    <div class="day-header">Thu</div>
                    <div class="day-header">Fri</div>
                    <div class="day-header">Sat</div>
                    
                    <?php
                    // Generate calendar days for the week
                    $currentDay = clone $weekStart;
                    for ($i = 0; $i < 7; $i++) {
                        $dayClass = 'calendar-day';
                        $dayDate = $currentDay->format('Y-m-d');
                        $dayNumber = $currentDay->format('j');
                        
                        if ($dayDate == $today->format('Y-m-d')) {
                            $dayClass .= ' today';
                        }
                        
                        echo "<div class='$dayClass'>";
                        echo "<div class='day-number'>$dayNumber</div>";
                        
                        // Display appointments for this day if any exist
                        if (isset($appointmentsByDate[$dayDate])) {
                            echo "<div class='time-slots'>";
                            
                            // Group appointments by time for better display
                            $timeSlots = [];
                            foreach ($appointmentsByDate[$dayDate] as $appointment) {
                                $time = date('g:i A', strtotime($appointment['starttime']));
                                if (!isset($timeSlots[$time])) {
                                    $timeSlots[$time] = [];
                                }
                                $timeSlots[$time][] = $appointment;
                            }
                            
                            foreach ($timeSlots as $time => $slotAppointments) {
                                echo "<div class='time-slot'>";
                                echo "<div class='time-label'>$time</div>";
                                
                                foreach ($slotAppointments as $appointment) {
                                    //$appointmentClass = (strtotime($appointment['starttime']) < time()) ? 'pass' : 'coming';
                                    $patientName = htmlspecialchars($appointment['firstname'] . ' ' . $appointment['lastname']);
                                    
                                    echo "<div class='appointmentblock ".$appointment['status']."' data-appointment-id='{$appointment['Appo_ID']}'>";
                                    echo "<div class='appointment-time'>{$appointment['starttime']}</div>";
                                    echo "<div class='appointment-patient'>$patientName</div>";
                                    echo "</div>";
                                }
                                
                                echo "</div>"; // Close time-slot
                            }
                            
                            echo "</div>"; // Close time-slots
                        }
                        
                        echo "</div>"; // Close calendar-day
                        $currentDay->modify('+1 day');
                    }
                    ?>
                </div>
            </div>
                    
            <div id="day-view" class="day-view">
                <div class="time-column">
                    <?php
                    // Define time slots for the day (8AM-1PM and 2PM-5PM)
                    $morningSlots = range(8, 12);
                    $afternoonSlots = range(14, 17);
                    
                    // Display morning appointments (8AM-1PM)
                    foreach ($morningSlots as $hour) {
                        $timeLabel = date('g:i A', strtotime("$hour:00"));
                        echo "<div class='time-slot-hour'>$timeLabel</div>";
                        echo "<div class='time-slot-appointments'>";
                        
                        // Find appointments for this hour
                        $hourAppointments = array_filter($todayAppointments, function($appt) use ($hour) {
                            $apptHour = date('G', strtotime($appt['starttime']));
                            return $apptHour == $hour;
                        });
                        
                        if (!empty($hourAppointments)) {
                            foreach ($hourAppointments as $appointment) {
                                //$appointmentClass = (strtotime($appointment['starttime']) < time()) ? 'pass' : 'coming';
                                $patientName = htmlspecialchars($appointment['firstname'] . ' ' . $appointment['lastname']);
                                $timeRange = date('g:i A', strtotime($appointment['starttime'])) . ' - ' . 
                                             date('g:i A', strtotime($appointment['endtime']));
                                
                                echo "<div class='detailed-appointment ".$appointment['status']."' data-appointment-id='{$appointment['Appo_ID']}'>";
                                echo "<div class='appointment-header'>";
                                echo "<div class='appointment-time'>$timeRange</div>";
                                echo '<div class="appointment-status status-'. $appointment['status'].'">'. ucfirst($appointment['status']).'</div>';
                                echo "</div>";
                                echo "<div class='patient-name'>$patientName</div>";
                                echo "<div class='appointment-actions'>";
                                echo "<button class=' btn-viewdetail' data-user-id='{$appointment['Patient_ID']}'>View Patient Details</button>";
                                if ($appointment['status'] == 'pending') {
                                    echo "<button class=' start-consultation' data-appointment-id='{$appointment['Appo_ID']}' data-user-id='{$appointment['Patient_ID']}'>Start Consultation</button>";
                                } else if($appointment['status'] == 'completed') {
                                    echo "<button class=' view-treatment' data-appointment-id='{$appointment['Appo_ID']}'>View Treatment</button>";
                                }
                                echo "</div>";
                                echo "</div>";
                            }
                        }
                        
                        echo "</div>"; // Close time-slot-appointments
                    }
                    
                    // Display lunch break
                    echo "<div class='time-slot-hour' style='color: #dc3545; font-style: italic;'>1:00 PM - 2:00 PM</div>";
                    echo "<div class='time-slot-appointments' style='font-style: italic; color: #7f8c8d;'>";
                    echo "Lunch break - no appointments";
                    echo "</div>";
                    
                    // Display afternoon appointments (2PM-5PM)
                    foreach ($afternoonSlots as $hour) {
                        $timeLabel = date('g:i A', strtotime("$hour:00"));
                        echo "<div class='time-slot-hour'>$timeLabel</div>";
                        echo "<div class='time-slot-appointments'>";
                        
                        // Find appointments for this hour
                        $hourAppointments = array_filter($todayAppointments, function($appt) use ($hour) {
                            $apptHour = date('G', strtotime($appt['starttime']));
                            return $apptHour == $hour;
                        });
                        
                        if (!empty($hourAppointments)) {
                            foreach ($hourAppointments as $appointment) {
                                //$appointmentClass = (strtotime($appointment['starttime']) < time()) ? 'pass' : 'coming';
                                $patientName = htmlspecialchars($appointment['firstname'] . ' ' . $appointment['lastname']);
                                $timeRange = date('g:i A', strtotime($appointment['starttime'])) . ' - ' . 
                                             date('g:i A', strtotime($appointment['endtime']));
                                
                                echo "<div class='detailed-appointment " . $appointment['status'] . "' data-appointment-id='{$appointment['Appo_ID']}'>";
                                echo "<div class='appointment-header'>";
                                echo "<div class='appointment-time'>$timeRange</div>";
                                echo '<div class="appointment-status status-'. $appointment['status'].'">'. ucfirst($appointment['status']).'</div>';
                                echo "</div>";
                                echo "<div class='patient-name'>$patientName</div>";
                                echo "<div class='appointment-actions'>";
                                echo "<button class='btn-viewdetail' data-user-id='{$appointment['Patient_ID']}'>View Patient Details</button>";
                                if ($appointment['status'] == 'pending') {
                                    echo "<button class='btn start-consultation' data-appointment-id='{$appointment['Appo_ID']}' data-user-id='{$appointment['Patient_ID']}'>Start Consultation</button>";
                                } else if($appointment['status'] == 'completed'){
                                    echo "<button class='view-treatment' data-appointment-id='{$appointment['Appo_ID']}'>View Treatment</button>";
                                }
                                echo "</div>";
                                echo "</div>";
                            }
                        }
                        
                        echo "</div>"; // Close time-slot-appointments
                    }
                    ?>
                </div>
            </div>
        </div>
      </div>
    </section>

    <div id="appointment-modal" style="display: none;">
        <!-- Modal content would go here -->
    </div>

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
  <script src="assets/js/appointment.js"></script>
  <script>

  </script>

</body>

</html>