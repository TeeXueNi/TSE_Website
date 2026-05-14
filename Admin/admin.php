<?php
  session_start();
  include "../dbconnection.php";

  if (!isset($_SESSION["Admin_Name"])) {
    header("location:pages-login.php");
    exit;
  }

  use PHPMailer\PHPMailer\PHPMailer;
  use PHPMailer\PHPMailer\Exception;

  require "../PHPMailer/PHPMailer.php";
  require "../PHPMailer/SMTP.php";
  require "../PHPMailer/Exception.php";

  $currentAdmin = $_SESSION["Admin_ID"];
  $sql = "SELECT * FROM `admin` WHERE Admin_ID = '$currentAdmin'";
  $gotResult = mysqli_query($con, $sql);

  if ($gotResult && mysqli_num_rows($gotResult) > 0) {
      $row = mysqli_fetch_array($gotResult);
      $name = $row['name'];
      $title = "Admin";
  }

  function generateRandomPassword($length = 8) {
      $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
      $password = '';
      for ($i = 0; $i < $length; $i++) {
          $password .= $characters[rand(0, strlen($characters) - 1)];
      }
      return $password;
  }

  function generateAdminID($con) {
      $prefix = "AD-";
      $sql = "SELECT MAX(CAST(SUBSTRING(Admin_ID, 4) AS UNSIGNED)) as max_id FROM admin WHERE Admin_ID LIKE '$prefix%'";
      $result = $con->query($sql);
      
      if ($result && $result->num_rows > 0) {
          $row = $result->fetch_assoc();
          $next_id = $row['max_id'] + 1;
      } else {
          $next_id = 1;
      }
      
      return $prefix . str_pad($next_id, 4, '0', STR_PAD_LEFT);
  }

  // Function to send email
  function sendAdminEmail($adminEmail, $adminName, $adminID, $password) {
      $mail = new PHPMailer(true);

      try {
          $mail->isSMTP();
          $mail->Host       = 'smtp.gmail.com';
          $mail->SMTPAuth   = true;
          $mail->Username   = 'cuppajoy88@gmail.com';
          $mail->Password   = 'imjo jrya kyki hgjt';
          $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
          $mail->Port       = 587;

          $mail->setFrom('cuppajoy88@gmail.com', 'Clinic Management System');
          $mail->addAddress($adminEmail);

          $mail->isHTML(true);
          $mail->Subject = 'Your Admin Account Credentials';
          $mail->Body    = "
              <h2>Welcome to Clinic Management System</h2>
              <p>Dear $adminName,</p>
              <p>Your admin account has been created successfully.</p>
              <p><strong>Admin ID:</strong> $adminID</p>
              <p><strong>Password:</strong> $password</p>
              <p>Please keep your credentials secure and change your password after first login.</p>
              <p>Best regards,<br>Clinic Management Team</p>
          ";

          $mail->send();
          return true;
      } catch (Exception $e) {
          error_log("Mailer Error: " . $mail->ErrorInfo);
          return false;
      }
  }

  // Handle form submissions
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      if (isset($_POST["add_admin"])) {
          $adminId = generateAdminID($con);
          $name = $_POST["name"];
          $phone = $_POST["phone"];
          $email = $_POST["email"];
          $plainPassword = generateRandomPassword();
          $password = password_hash($plainPassword, PASSWORD_DEFAULT);

          // Check if email exists
          $checkEmailQuery = "SELECT * FROM admin WHERE email = ?";
          $stmtCheckEmail = $con->prepare($checkEmailQuery);
          $stmtCheckEmail->bind_param("s", $email);
          $stmtCheckEmail->execute();
          $resultCheckEmail = $stmtCheckEmail->get_result();

          if ($resultCheckEmail && $resultCheckEmail->num_rows > 0) {
              echo "<script>alert('Email already exists in the database.'); window.location.replace('admin.php');</script>";
              exit;
          }

          $sql = "INSERT INTO admin (Admin_ID, name, phone, email, password) VALUES (?, ?, ?, ?, ?)";
          $stmt = $con->prepare($sql);
          
          if ($stmt) {
              $stmt->bind_param("sssss", $adminId, $name, $phone, $email, $password);

              if ($stmt->execute()) {
                  $emailSent = sendAdminEmail($email, $name, $adminId, $plainPassword);
                  
                  if ($emailSent) {
                      echo "<script>alert('New admin added successfully. Credentials sent via email.'); window.location.replace('admin.php');</script>";
                  } else {
                      echo "<script>alert('New admin added successfully, but failed to send email. Manual credential sharing required.'); window.location.replace('admin.php');</script>";
                  }
              } else {
                  echo "<script>alert('Error adding admin: " . addslashes($stmt->error) . "'); window.location.replace('admin.php');</script>";
              }
              $stmt->close();
          } else {
              echo "<script>alert('Error preparing statement: " . addslashes($con->error) . "'); window.location.replace('admin.php');</script>";
          }
      } elseif (isset($_POST["edit_admin"])) {
          $adminId = $_POST["admin_id"];
          $name = $_POST["name"];
          $phone = $_POST["phone"];
          
          if (!empty($_POST["password"])) {
              $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
              $sql = "UPDATE admin SET name = ?, phone = ?, password = ? WHERE Admin_ID = ?";
              $stmt = $con->prepare($sql);
              $stmt->bind_param("ssss", $name, $phone, $password, $adminId);
          } else {
              $sql = "UPDATE admin SET name = ?, phone = ? WHERE Admin_ID = ?";
              $stmt = $con->prepare($sql);
              $stmt->bind_param("sss", $name, $phone, $adminId);
          }
          
          if ($stmt->execute()) {
              echo "<script>alert('Admin updated successfully!'); window.location.replace('admin.php');</script>";
          } else {
              echo "<script>alert('Error updating admin: " . addslashes($stmt->error) . "'); window.location.replace('admin.php');</script>";
          }
          $stmt->close();
      }
  }

  if (isset($_GET["delete"])) {
      $adminId = $_GET["delete"];
      
      if ($adminId == $_SESSION["Admin_ID"]) {
          echo "<script>alert('You cannot delete your own account!'); window.location.replace('admin.php');</script>";
      } else {
          $sql = "DELETE FROM admin WHERE Admin_ID = ?";
          $stmt = $con->prepare($sql);
          $stmt->bind_param("s", $adminId);
          
          if ($stmt->execute()) {
              echo "<script>alert('Admin deleted successfully!'); window.location.replace('admin.php');</script>";
          } else {
              echo "<script>alert('Error deleting admin: " . addslashes($stmt->error) . "'); window.location.replace('admin.php');</script>";
          }
          $stmt->close();
      }
  }
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Admin Management - Clinic Management System</title>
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
      <a class="nav-link" href="admin.php">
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
      <h1>Admin Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
          <li class="breadcrumb-item">Management</li>
          <li class="breadcrumb-item active">Admin</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title">Admin List</h5>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                  <i class="ri-add-line"></i> Add Admin
                </button>
              </div>
              
              <table class="table datatable">
                <thead>
                  <tr>
                    <th>Admin ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>

                <?php
                    $adminSql = "SELECT * FROM admin ORDER BY name";
                    $adminResult = $con->query($adminSql);

                    if ($adminResult->num_rows > 0) {
                      while ($adminRow = $adminResult->fetch_assoc()) {
                          // Admin Details Modal
                          echo "<div class='modal fade' id='adminDetailsModal_" . $adminRow['Admin_ID'] . "' tabindex='-1' aria-labelledby='adminDetailsModalLabel' aria-hidden='true'>";
                          echo "<div class='modal-dialog modal-dialog-centered modal-lg'>";
                          echo "<div class='modal-content'>";
                          echo "<div class='modal-header'>";
                          echo "<h5 class='modal-title' id='adminDetailsModalLabel'>Admin Details</h5>";
                          echo "<button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>";
                          echo "</div>";
                          echo "<div class='modal-body'>";

                          echo '<div class="row detail border-bottom py-2">';
                          echo '<div class="col-sm-3"><strong>Admin ID:</strong></div>';
                          echo '<div class="col-sm-9">' . $adminRow['Admin_ID'] . '</div>';
                          echo '</div>';

                          echo '<div class="row detail border-bottom py-2">';
                          echo '<div class="col-sm-3"><strong>Name:</strong></div>';
                          echo '<div class="col-sm-9">' . $adminRow['name'] . '</div>';
                          echo '</div>';

                          echo '<div class="row detail border-bottom py-2">';
                          echo '<div class="col-sm-3"><strong>Email:</strong></div>';
                          echo '<div class="col-sm-9">' . (!empty($adminRow['email']) ? $adminRow['email'] : 'N/A') . '</div>';
                          echo '</div>';

                          echo '<div class="row detail border-bottom py-2">';
                          echo '<div class="col-sm-3"><strong>Phone:</strong></div>';
                          echo '<div class="col-sm-9">' . $adminRow['phone'] . '</div>';
                          echo '</div>';

                          echo '<div class="row detail border-bottom py-2">';
                          echo '<div class="col-sm-3"><strong>Status:</strong></div>';
                          echo '<div class="col-sm-9">';
                          if ($adminRow['Admin_ID'] == $_SESSION["Admin_ID"]) {
                              echo '<span class="badge bg-primary">Current User</span>';
                          } else {
                              echo '<span class="badge bg-success">Active</span>';
                          }
                          echo '</div>';
                          echo '</div>';

                          if (isset($adminRow['last_login'])) {
                              echo '<div class="row detail py-2">';
                              echo '<div class="col-sm-3"><strong>Last Login:</strong></div>';
                              echo '<div class="col-sm-9">' . date('d M Y H:i', strtotime($adminRow['last_login'])) . '</div>';
                              echo '</div>';
                          }

                          echo "</div>";
                          echo "<div class='modal-footer'>";
                          echo "<button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>";
                          echo "</div>";
                          echo "</div>";
                          echo "</div>";
                          echo "</div>";

                          echo "<tr>";
                          echo "<td>" . $adminRow["Admin_ID"] . "</td>";
                          echo "<td>" . $adminRow["name"] . "</td>";
                          echo "<td>" . $adminRow["phone"] . "</td>";
                          echo "<td style='text-align: center; vertical-align: middle;'>";
                          if ($adminRow['Admin_ID'] == $_SESSION["Admin_ID"]) {
                              echo "<span class='delivery-status completed'>Current User</span>";
                          } else {
                              echo "<span class='delivery-status completed'>Active</span>";
                          }
                          echo "</td>";
                          echo "<td>";
                          echo "<button type='button' class='btn btn-info btn-sm me-1' data-bs-toggle='modal' data-bs-target='#adminDetailsModal_" . $adminRow['Admin_ID'] . "' title='View Details'><i class='ri-eye-line'></i></button>";
                          
                          if ($adminRow['Admin_ID'] != $_SESSION["Admin_ID"]) {
                              echo "<button type='button' class='btn btn-warning btn-sm me-1 edit-btn' 
                                    data-id='" . $adminRow['Admin_ID'] . "'
                                    data-name='" . htmlspecialchars($adminRow['name']) . "'
                                    data-phone='" . htmlspecialchars($adminRow['phone']) . "'>
                                    <i class='ri-edit-line'></i>
                                  </button>";
                              echo "<a href='admin.php?delete=" . $adminRow['Admin_ID'] . "' 
                                    class='btn btn-danger btn-sm' 
                                    onclick='return confirm(\"Are you sure you want to delete this admin?\")' title='Delete'>
                                      <i class='ri-delete-bin-line'></i>
                                    </a>";
                          }
                          echo "</td>";
                          echo "</tr>";
                      }
                  } else {
                      echo "<tr><td colspan='5'>No admins found</td></tr>";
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

<!-- ======= Add Admin Modal ======= -->
<div class="modal fade" id="addAdminModal" tabindex="-1" aria-labelledby="addAdminModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addAdminModalLabel">Add New Admin</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" enctype="multipart/form-data" class="row g-3">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="col-md-6">
              <label for="phone" class="form-label">Phone Number</label>
              <input type="tel" class="form-control" id="phone" name="phone" required>
            </div>
            <div class="col-md-12">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="col-12">
              <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                Admin ID will be automatically generated (AD-XXXX format) and a random password will be emailed.
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" name="add_admin" class="btn btn-primary">Add Admin</button>
        </div>
      </form>
    </div>
  </div>
</div>

  <!-- Edit Admin Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="edit_admin_id" name="admin_id">
                  
                    
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Full Name*</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_phone" class="form-label">Phone Number*</label>
                        <input type="tel" class="form-control" id="edit_phone" name="phone" required>
                    </div>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="edit_admin" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<script>
    function confirmLogout() {
        return confirm("Are you sure you want to log out?");
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                const adminId = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const phone = this.getAttribute('data-phone');
                
                // Set form values
                document.getElementById('edit_admin_id').value = adminId;
                document.getElementById('edit_name').value = name;
                document.getElementById('edit_phone').value = phone;
                
                // Show modal
                new bootstrap.Modal(document.getElementById('editModal')).show();
            });
        });
    });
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