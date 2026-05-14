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

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\SMTP;

    if (isset($_GET["delete"])) {
        $doctorId = $_GET["delete"];
        
        $checkAppointmentSql = "SELECT COUNT(*) as appointment_count FROM appointment 
                              WHERE Schedule_ID IN (SELECT Schedule_ID FROM schedule WHERE Doctor_ID = ?)";
        $checkAppointmentStmt = $con->prepare($checkAppointmentSql);
        $checkAppointmentStmt->bind_param("s", $doctorId);
        $checkAppointmentStmt->execute();
        $appointmentResult = $checkAppointmentStmt->get_result();
        $appointmentRow = $appointmentResult->fetch_assoc();
        $checkAppointmentStmt->close();
        
        if ($appointmentRow['appointment_count'] > 0) {
            echo "<script>
                    alert('Cannot delete doctor. There are appointments associated with this doctor.\\nPlease cancel or reassign these appointments first.');
                    window.location.replace('doctor.php');
                  </script>";
            exit;
        }
        
        $checkScheduleSql = "SELECT COUNT(*) as schedule_count FROM schedule WHERE Doctor_ID = ?";
        $checkScheduleStmt = $con->prepare($checkScheduleSql);
        $checkScheduleStmt->bind_param("s", $doctorId);
        $checkScheduleStmt->execute();
        $scheduleResult = $checkScheduleStmt->get_result();
        $scheduleRow = $scheduleResult->fetch_assoc();
        $checkScheduleStmt->close();
        
        try {
            $con->begin_transaction();
            
            if ($scheduleRow['schedule_count'] > 0) {
                $deleteScheduleSql = "DELETE FROM schedule WHERE Doctor_ID = ?";
                $deleteScheduleStmt = $con->prepare($deleteScheduleSql);
                $deleteScheduleStmt->bind_param("s", $doctorId);
                $deleteScheduleStmt->execute();
                $deleteScheduleStmt->close();
            }
            
            $photoSql = "SELECT photo FROM doctor WHERE Doctor_ID = ?";
            $photoStmt = $con->prepare($photoSql);
            $photoStmt->bind_param("s", $doctorId);
            $photoStmt->execute();
            $photoResult = $photoStmt->get_result();
            
            if ($photoResult->num_rows > 0) {
                $photoRow = $photoResult->fetch_assoc();
                $photo = $photoRow['photo'];
                
                $deleteDoctorSql = "DELETE FROM doctor WHERE Doctor_ID = ?";
                $deleteDoctorStmt = $con->prepare($deleteDoctorSql);
                $deleteDoctorStmt->bind_param("s", $doctorId);
                $deleteDoctorStmt->execute();
                $deleteDoctorStmt->close();
                
                if ($photo != 'default.jpg' && file_exists("../image/doctors/" . $photo)) {
                    unlink("../image/doctors/" . $photo);
                }
                
                $con->commit();
                
                echo "<script>
                        alert('Doctor deleted successfully!');
                        window.location.replace('doctor.php');
                      </script>";
            } else {
                $con->rollback();
                echo "<script>
                        alert('Doctor not found!');
                        window.location.replace('doctor.php');
                      </script>";
            }
            $photoStmt->close();
        } catch (Exception $e) {
            $con->rollback();
            echo "<script>
                    alert('Error deleting doctor: " . addslashes($e->getMessage()) . "');
                    window.location.replace('doctor.php');
                  </script>";
        }
    }

    // Handle edit doctor form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["edit_doctor"])) {
        $doctorId = $_POST["doctorId"];
        $name = $_POST["name"];
        $gender = $_POST["gender"];
        $phone = $_POST["phone"];
        $currentPhoto = $_POST["currentPhoto"];

        $photo = $currentPhoto;
        if (!empty($_FILES["photo"]["name"])) {
            $targetDir = "../static/image/";
            $fileName = basename($_FILES["photo"]["name"]);
            $targetFile = $targetDir . $fileName;
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

            $check = getimagesize($_FILES["photo"]["tmp_name"]);
            if ($check !== false) {
                $uploadOk = 1;
            } else {
                $_SESSION['error'] = "File is not an image.";
                $uploadOk = 0;
            }

            if ($_FILES["photo"]["size"] > 5000000) {
                $_SESSION['error'] = "Sorry, your file is too large.";
                $uploadOk = 0;
            }

            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                $_SESSION['error'] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                $uploadOk = 0;
            }

            if ($uploadOk == 0) {
                header("location: doctor.php");
                exit;
            } else {
                $newFileName = uniqid() . '.' . $imageFileType;
                $targetFile = $targetDir . $newFileName;
                
                if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
                    if ($currentPhoto != 'default.jpg') {
                        unlink($targetDir . $currentPhoto);
                    }
                    $photo = $newFileName;
                } else {
                    $_SESSION['error'] = "Sorry, there was an error uploading your file.";
                    header("location: doctor.php");
                    exit;
                }
            }
        }

        $sql = "UPDATE doctor SET 
                name = ?, 
                gender = ?, 
                phonenumber = ?, 
                photo = ? 
                WHERE Doctor_ID = ?";
        
        $stmt = $con->prepare($sql);
        $stmt->bind_param("sssss", $name, $gender, $phone, $photo, $doctorId);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Doctor updated successfully!";
        } else {
            $_SESSION['error'] = "Error updating doctor: " . $con->error;
        }
        
        $stmt->close();
        
        header("location: doctor.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Doctors - Clinic Management System</title>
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

  <style>
    .doctor-photo {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: 50%;
    }
    .action-btns .btn {
      margin: 2px;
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
      <a class="nav-link" href="doctor.php">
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
      <h1>Doctor Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
          <li class="breadcrumb-item">Management</li>
          <li class="breadcrumb-item active">Doctors</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title">Doctor List</h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
                  <i class="bi bi-plus-circle"></i> Add New Doctor
                </button>
              </div>
              
              <table class="table datatable">
                <thead>
                  <tr>
                    <th>Doctor ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $doctorSql = "SELECT * FROM doctor";
                    $doctorResult = $con->query($doctorSql);

                    if ($doctorResult->num_rows > 0) {
                        while ($doctorRow = $doctorResult->fetch_assoc()) {
                            echo "<tr>";
                            // echo "<td><img src='../image/doctors/" . $doctorRow['photo'] . "' class='doctor-photo' alt='Doctor Photo'></td>";
                            echo "<td>" . $doctorRow['Doctor_ID'] . "</td>";
                            echo "<td>" . $doctorRow['name'] . "</td>";
                            echo "<td>" . $doctorRow['gender'] . "</td>";
                            echo "<td>" . $doctorRow['phonenumber'] . "</td>";
                            echo "<td>" . $doctorRow['email'] . "</td>";
                            echo "<td class='action-btns'>";
                            echo "<button class='btn btn-info btn-sm' data-bs-toggle='modal' data-bs-target='#viewDoctorModal" . $doctorRow['Doctor_ID'] . "'><i class='bi bi-eye'></i></button>";
                            echo "<button class='btn btn-warning btn-sm' data-bs-toggle='modal' data-bs-target='#editDoctorModal" . $doctorRow['Doctor_ID'] . "'><i class='bi bi-pencil'></i></button>";
                            echo "<a href='doctor.php?delete=" . $doctorRow['Doctor_ID'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this doctor?\");'>
                                    <i class='bi bi-trash'></i>
                                  </a>";
                            echo "</td>";
                            echo "</tr>";

                            // View Doctor Modal
                            echo "<div class='modal fade' id='viewDoctorModal" . $doctorRow['Doctor_ID'] . "' tabindex='-1'>";
                            echo "<div class='modal-dialog modal-dialog-centered modal-lg'>";
                            echo "<div class='modal-content'>";
                            echo "<div class='modal-header'>";
                            echo "<h5 class='modal-title'>Doctor Details</h5>";
                            echo "<button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>";
                            echo "</div>";
                            echo "<div class='modal-body'>";
                            echo "<div class='row'>";
                            echo "<div class='col-md-4 text-center'>";
                            echo "<img src='../static/image/" . $doctorRow['photo'] . "' class='img-fluid rounded-circle mb-3' style='width: 200px; height: 200px; object-fit: cover;'>";
                            echo "</div>";
                            echo "<div class='col-md-8'>";
                            echo "<div class='row mb-2'><div class='col-md-4'><strong>Doctor ID:</strong></div><div class='col-md-8'>" . $doctorRow['Doctor_ID'] . "</div></div>";
                            echo "<div class='row mb-2'><div class='col-md-4'><strong>Name:</strong></div><div class='col-md-8'>" . $doctorRow['name'] . "</div></div>";
                            echo "<div class='row mb-2'><div class='col-md-4'><strong>Gender:</strong></div><div class='col-md-8'>" . $doctorRow['gender'] . "</div></div>";
                            echo "<div class='row mb-2'><div class='col-md-4'><strong>Phone:</strong></div><div class='col-md-8'>" . $doctorRow['phonenumber'] . "</div></div>";
                            echo "<div class='row mb-2'><div class='col-md-4'><strong>Email:</strong></div><div class='col-md-8'>" . $doctorRow['email'] . "</div></div>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                            echo "<div class='modal-footer'>";
                            echo "<button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";

                            // Edit Doctor Modal (MUST BE INSIDE THE WHILE LOOP)
                            echo "<div class='modal fade' id='editDoctorModal" . $doctorRow['Doctor_ID'] . "' tabindex='-1'>";
                            echo "<div class='modal-dialog modal-lg'>";
                            echo "<div class='modal-content'>";
                            echo "<div class='modal-header'>";
                            echo "<h5 class='modal-title'>Edit Doctor</h5>";
                            echo "<button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>";
                            echo "</div>";
                            echo "<form method='POST' enctype='multipart/form-data'>";
                            echo "<div class='modal-body'>";
                            echo "<input type='hidden' name='edit_doctor' value='1'>";
                            echo "<input type='hidden' name='doctorId' value='" . $doctorRow['Doctor_ID'] . "'>";
                            echo "<input type='hidden' name='currentPhoto' value='" . $doctorRow['photo'] . "'>";

                            echo "<div class='row mb-3'>";
                            echo "<div class='col-md-12 text-center'>";
                            echo "<img src='../static/image/" . $doctorRow['photo'] . "' id='editPhotoPreview" . $doctorRow['Doctor_ID'] . "' class='img-fluid rounded-circle mb-3' style='width: 200px; height: 200px; object-fit: cover;'>";
                            echo "</div>";
                            echo "</div>";

                            echo "<div class='row mb-3'>";
                            echo "<div class='col-md-6'>";
                            echo "<label for='editName" . $doctorRow['Doctor_ID'] . "' class='form-label'>Full Name</label>";
                            echo "<input type='text' class='form-control' id='editName" . $doctorRow['Doctor_ID'] . "' name='name' value='" . htmlspecialchars($doctorRow['name']) . "' required>";
                            echo "</div>";
                            echo "<div class='col-md-6'>";
                            echo "<label for='editGender" . $doctorRow['Doctor_ID'] . "' class='form-label'>Gender</label>";
                            echo "<select class='form-select' id='editGender" . $doctorRow['Doctor_ID'] . "' name='gender' required>";
                            echo "<option value='Male'" . ($doctorRow['gender'] == 'Male' ? ' selected' : '') . ">Male</option>";
                            echo "<option value='Female'" . ($doctorRow['gender'] == 'Female' ? ' selected' : '') . ">Female</option>";
                            echo "<option value='Other'" . ($doctorRow['gender'] == 'Other' ? ' selected' : '') . ">Other</option>";
                            echo "</select>";
                            echo "</div>";
                            echo "</div>";

                            echo "<div class='row mb-3'>";
                            echo "<div class='col-md-12'>";
                            echo "<label for='editPhone" . $doctorRow['Doctor_ID'] . "' class='form-label'>Phone Number</label>";
                            echo "<input type='tel' class='form-control' id='editPhone" . $doctorRow['Doctor_ID'] . "' name='phone' value='" . htmlspecialchars($doctorRow['phonenumber']) . "' required>";
                            echo "</div>";
                            echo "</div>";

                            echo "<div class='row mb-3'>";
                            echo "<div class='col-md-12'>";
                            echo "<label for='editPhoto" . $doctorRow['Doctor_ID'] . "' class='form-label'>Profile Photo (Leave blank to keep current)</label>";
                            echo "<input class='form-control' type='file' id='editPhoto" . $doctorRow['Doctor_ID'] . "' name='photo' accept='image/*' onchange='previewEditImage(this, \"" . $doctorRow['Doctor_ID'] . "\")'>";
                            echo "</div>";
                            echo "</div>";

                            echo "</div>";
                            echo "<div class='modal-footer'>";
                            echo "<button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Cancel</button>";
                            echo "<button type='submit' class='btn btn-primary'>Save Changes</button>";
                            echo "</div>";
                            echo "</form>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center'>No doctors found</td></tr>";
                    }
                    ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Add Doctor Modal -->
    <div class="modal fade" id="addDoctorModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Add New Doctor</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="add_doctor.php" method="POST" enctype="multipart/form-data">
            <div class="modal-body">
              <div class="row mb-3">
                <div class="col-md-12">
                  <label for="name" class="form-label">Full Name</label>
                  <input type="text" class="form-control" id="name" name="name" required>
                </div>
              </div>
              <div class="row mb-3">
                <div class="col-md-6">
                  <label for="gender" class="form-label">Gender</label>
                  <select class="form-select" id="gender" name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label for="phone" class="form-label">Phone Number</label>
                  <input type="tel" class="form-control" id="phone" name="phone" required>
                </div>
              </div>
              <div class="row mb-3">
                <div class="col-md-12">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" name="email" required>
                </div>
              </div>
              <div class="row mb-3">
                <div class="col-md-12">
                  <label for="photo" class="form-label">Profile Photo</label>
                  <input class="form-control" type="file" id="photo" name="photo" accept="image/*">
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">Add Doctor</button>
            </div>
          </form>
        </div>
      </div>
    </div>

  </main>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
    function confirmLogout() {
        return confirm("Are you sure you want to log out?");
    }
    
    function confirmDelete(doctorId) {
        if (confirm("Are you sure you want to delete this doctor?")) {
            window.location.href = "delete_doctor.php?id=" + doctorId;
        }
    }

    function previewEditImage(input, doctorId) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('editPhotoPreview' + doctorId).src = e.target.result;
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }
            
            window.previewEditImage = previewEditImage;
        });
  </script>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <!-- <script src="assets/vendor/jquery/jquery.min.js"></script> -->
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