<?php
  session_start();
  include "../dbconnection.php";

  if (!isset($_SESSION["Admin_Name"])) {
    header("location:pages-login.php");
    exit;
  }

  $currentAdmin = $_SESSION["Admin_ID"];
  $sql = "SELECT * FROM `admin` WHERE Admin_ID = '$currentAdmin'";

  require '../PHPMailer/PHPMailer.php';
  require '../PHPMailer/SMTP.php';
  require '../PHPMailer/Exception.php';

  use PHPMailer\PHPMailer\PHPMailer;
  use PHPMailer\PHPMailer\SMTP;
  use PHPMailer\PHPMailer\Exception;

  $sql2 = "SELECT a.Patient_ID, a.Doctor_ID, a.Schedule_ID, a.Appo_Date, a.reminded_status, p.firstname, p.lastname, p.email, d.name, s.starttime, s.endtime
          FROM appointment a 
          JOIN patient p ON a.Patient_ID = p.Patient_ID
          JOIN doctor d ON d.Doctor_ID = a.Doctor_ID
          JOIN schedule s ON a.Schedule_ID = s.Schedule_ID
          WHERE reminded_status != 'reminded' AND status ='pending'";
  $stmt2 = $con->prepare($sql2);
  $stmt2->execute();
  $result2 = $stmt2->get_result();

  if($result2->num_rows > 0){
      
      while($row = $result2->fetch_assoc()) {
          $patientName = $row['firstname'] . ' ' . $row['lastname'];
          $doctorName = $row['name'];
          $appointmentDate = date('F j, Y', strtotime($row['Appo_Date']));
          $appointmentTime = date('g:i a', strtotime($row['starttime'])) . ' - ' . date('g:i a', strtotime($row['endtime']));
          $patientEmail = $row['email'];
          
          // Compose email
          $subject = "Reminder: Upcoming Appointment with Dr. " . $doctorName;
          $message = "
              <html>
              <head>
                  <title>Appointment Reminder</title>
              </head>
              <body>
                  <p>Dear $patientName,</p>
                  <p>This is a friendly reminder about your upcoming appointment:</p>
                  <p><strong>Doctor:</strong> Dr. $doctorName</p>
                  <p><strong>Date:</strong> $appointmentDate</p>
                  <p><strong>Time:</strong> $appointmentTime</p>
                  <p>Please arrive 15 minutes before your scheduled time.</p>
                  <p>If you need to reschedule or cancel, please contact our office.</p>
                  <p>Best regards,<br>Your Healthcare Team</p>
              </body>
              </html>
          ";
          
          // Send email using PHPMailer
          $mail = new PHPMailer;
          $mail->isSMTP();
          $mail->Host = 'smtp.gmail.com';
          $mail->SMTPAuth = true;
          $mail->Username = 'cuppajoy88@gmail.com';
          $mail->Password = 'imjo jrya kyki hgjt';
          $mail->SMTPSecure = 'tls';
          $mail->Port = 587;
          
          $mail->setFrom('cuppajoy88@gmail.com', 'MRIC Clinic');
          $mail->addAddress($patientEmail, $patientName);
          $mail->isHTML(true);
          $mail->Subject = $subject;
          $mail->Body = $message;
          $mail->SMTPOptions = array(
              'ssl' => array(
                  'verify_peer' => false,
                  'verify_peer_name' => false,
                  'allow_self_signed' => true
              )
          );
          
          if(!$mail->send()){
              ?>
              <script>
                  //alert("<?php echo "Invalid Email"; ?>");
              </script>
              <?php
          } else {
              $updateSql = "UPDATE appointment SET reminded_status = 'reminded' WHERE Patient_ID = ? AND Doctor_ID = ? AND Schedule_ID = ?";
              $updateStmt = $con->prepare($updateSql);
              $updateStmt->bind_param("iii", $row['Patient_ID'], $row['Doctor_ID'], $row['Schedule_ID']);
              $updateStmt->execute();
              
              ?>
              <script>
                  //alert('Email Reminder successfully send out.');
              </script>
              <?php
          }
      }
  } else {
      echo "No pending appointment reminders found.";
  }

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

  <title>Patients - Clinic Management System</title>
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
            <!-- Removed photo since not in admin table -->
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $name; ?></span>
        </a>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
          <li class="dropdown-header">
              <h6><?php echo $name; ?></h6>
              <span><?php echo $title; ?></span>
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
      <a class="nav-link" href="patient.php">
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
      <h1>Patient Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
          <li class="breadcrumb-item">Management</li>
          <li class="breadcrumb-item active">Patients</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Patient List</h5>
              <table class="table datatable">
                <thead>
                  <tr>
                    <th>Patient ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>IC Number</th>
                    <th>Contact</th>
                    <th>Verification Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>

                <?php
                    $patientSql = "SELECT Patient_ID, firstname, lastname, IC, phonenumber, verification_status, verified_at FROM patient";
                    $patientResult = $con->query($patientSql);

                    if ($patientResult->num_rows > 0) {
                      while ($patientRow = $patientResult->fetch_assoc()) {
                        echo "<div class='modal fade' id='patientDetailsModal_" . $patientRow['Patient_ID'] . "' tabindex='-1' aria-labelledby='patientDetailsModalLabel' aria-hidden='true'>";
                        echo "<div class='modal-dialog modal-dialog-centered modal-lg'>";
                        echo "<div class='modal-content'>";
                        echo "<div class='modal-header'>";
                        echo "<h5 class='modal-title' id='patientDetailsModalLabel'>Patient Details</h5>";
                        echo "<button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>";
                        echo "</div>";
                        echo "<div class='modal-body'>";
                        
                        // Patient Basic Info
                        echo '<div class="row detail border-bottom py-2">';
                        echo '<div class="col-sm-3"><strong>Patient ID:</strong></div>';
                        echo '<div class="col-sm-9">' . $patientRow['Patient_ID'] . '</div>';
                        echo '</div>';

                        echo '<div class="row detail border-bottom py-2">';
                        echo '<div class="col-sm-3"><strong>Name:</strong></div>';
                        echo '<div class="col-sm-9">' . $patientRow['firstname'] . " " . $patientRow['lastname'] . '</div>';
                        echo '</div>';

                        echo '<div class="row detail border-bottom py-2">';
                        echo '<div class="col-sm-3"><strong>IC Number:</strong></div>';
                        echo '<div class="col-sm-9">' . $patientRow['IC'] . '</div>';
                        echo '</div>';

                        echo '<div class="row detail border-bottom py-2">';
                        echo '<div class="col-sm-3"><strong>Contact Number:</strong></div>';
                        echo '<div class="col-sm-9">' . $patientRow['phonenumber'] . '</div>';
                        echo '</div>';

                        $patientDetailSql = "SELECT age, gender, ethnicity, address1, address2, postcode, state, email 
                                           FROM patient 
                                           WHERE Patient_ID = '" . $patientRow['Patient_ID'] . "'";
                        $patientDetailResult = $con->query($patientDetailSql);
                        
                        if ($patientDetailResult->num_rows > 0) {
                            $detailRow = $patientDetailResult->fetch_assoc();
                            
                            echo '<div class="row detail border-bottom py-2">';
                            echo '<div class="col-sm-3"><strong>Age:</strong></div>';
                            echo '<div class="col-sm-9">' . $detailRow['age'] . '</div>';
                            echo '</div>';
                            
                            echo '<div class="row detail border-bottom py-2">';
                            echo '<div class="col-sm-3"><strong>Gender:</strong></div>';
                            echo '<div class="col-sm-9">' . $detailRow['gender'] . '</div>';
                            echo '</div>';
                            
                            echo '<div class="row detail border-bottom py-2">';
                            echo '<div class="col-sm-3"><strong>Ethnicity:</strong></div>';
                            echo '<div class="col-sm-9">' . $detailRow['ethnicity'] . '</div>';
                            echo '</div>';
                            
                            echo '<div class="row detail border-bottom py-2">';
                            echo '<div class="col-sm-3"><strong>Email:</strong></div>';
                            echo '<div class="col-sm-9">' . $detailRow['email'] . '</div>';
                            echo '</div>';
                            
                            echo '<div class="row detail border-bottom py-2">';
                            echo '<div class="col-sm-3"><strong>Address:</strong></div>';
                            echo '<div class="col-sm-9">' . $detailRow['address1'];
                            if (!empty($detailRow['address2'])) {
                                echo ', ' . $detailRow['address2'];
                            }
                            echo ', ' . $detailRow['postcode'] . ', ' . $detailRow['state'] . '</div>';
                            echo '</div>';
                        }

                        echo '<div class="row detail border-bottom py-2">';
                        echo '<div class="col-sm-3"><strong>Verification Status:</strong></div>';
                        echo '<div class="col-sm-9">';
                        if ($patientRow['verification_status'] == 1) {
                            echo 'Verified on ' . date('d M Y, h:i A', strtotime($patientRow['verified_at']));
                        } else {
                            echo 'Not Verified';
                        }
                        echo '</div>';
                        echo '</div>';

                        echo "</div>";
                        echo "<div class='modal-footer'>";
                        echo "<button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>";
                        echo "</div>";
                        echo "</div>";
                        echo "</div>";
                        echo "</div>";

                        $statusClass = $patientRow['verification_status'] == 1 ? 'completed' : 'pending';

                        echo "<tr>";
                        echo "<td>" . $patientRow["Patient_ID"] . "</td>";
                        echo "<td>" . $patientRow["firstname"] . "</td>";
                        echo "<td>" . $patientRow["lastname"] . "</td>";
                        echo "<td>" . $patientRow["IC"] . "</td>";
                        echo "<td>" . $patientRow["phonenumber"] . "</td>";
                        echo "<td style='text-align: center; vertical-align: middle;'>";
                        echo "<span class='delivery-status " . $statusClass . "'>" . ($patientRow["verification_status"] == 1 ? 'Verified' : 'Pending') . "</span>";
                        echo "</td>";
                        echo "<td><button type='button' class='btn btn-info btn-sm' data-bs-toggle='modal' data-bs-target='#patientDetailsModal_" . $patientRow['Patient_ID'] . "'>View Details</button></td>";
                        echo "</tr>";
                      }
                    } else {
                      echo "<tr><td colspan='7'>No patients found</td></tr>";
                    }
                  ?>
                  
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <script>
    function confirmLogout() {
        return confirm("Are you sure you want to log out?");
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