<?php
session_start();
include("../dbconnection.php");

if (!isset($_SESSION["Admin_Name"])) {
    header("location:pages-login.php");
    exit;
}

$currentAdmin = $_SESSION["Admin_ID"];
$sql = "SELECT * FROM `admin` WHERE Admin_ID = '$currentAdmin'";

$gotResult = mysqli_query($con, $sql);

if ($gotResult && mysqli_num_rows($gotResult) > 0) {
    while ($row = mysqli_fetch_array($gotResult)) {
        $name = $row['name'];
        $phno = $row['phone'];
        $Email = $row['email'];
        $password = $row['password'];
        $title = "Admin";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['saveChanges'])) {
    $updatedName = mysqli_real_escape_string($con, $_POST['fullName']);
    $updatedPhone = mysqli_real_escape_string($con, $_POST['phoneNumber']);

    $sql1 = "UPDATE `admin` SET name = ?, phone = ?, email = ? WHERE Admin_ID = ?";
    $stmt1 = mysqli_prepare($con, $sql1);
    mysqli_stmt_bind_param($stmt1, "ssss", $updatedName, $updatedPhone, $Email, $currentAdmin);

    $result1 = mysqli_stmt_execute($stmt1);

    if ($result1) {
        echo "<script type='text/javascript'>
                alert('Profile updated successfully!');
                window.location.href = 'users-profile.php';
              </script>";
        exit;
    } else {
        echo "Error updating profile: " . mysqli_error($con);
    }
}

if (isset($_POST['password'])) {
    $pass1 = $_POST['password'];
    $newpass = $_POST['newpassword'];
    $newcfpass = $_POST['renewpassword'];

    if($newpass != $pass1){
        if($newpass == $newcfpass){
            $newpass = password_hash($newpass, PASSWORD_DEFAULT);
            if (password_verify($pass1, $password)) {
                $sql1 = "UPDATE `admin` SET password = ? WHERE Admin_ID = ?";
                $stmt1 = mysqli_prepare($con, $sql1);
                mysqli_stmt_bind_param($stmt1, "ss", $newpass, $currentAdmin);

                $result1 = mysqli_stmt_execute($stmt1);

                if ($result1) {
                    echo "<script type='text/javascript'>
                            alert('Password updated successfully!');
                            window.location.href = 'users-profile.php';
                          </script>";
                    exit;
                } else {
                    echo "Error updating password: " . mysqli_error($con);
                }
                mysqli_stmt_close($stmt1);
            } else {
                echo "<script type='text/javascript'>alert('Old password is incorrect, please enter again.');</script>";
            }
        } else {
            echo "<script type='text/javascript'>alert('Your new password and confirm password do not match.');</script>";
        }
    } else {
        echo "<script type='text/javascript'>alert('Your new password cannot be same as the old password.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Profile - Clinic Management System</title>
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
 
  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <style>
    #message { display:none; color: #000; position: relative; margin-left: 10px; font-family: "Poppins", sans-serif; font-size: 14px; }
    #message p { font-size: 14px; margin-top: -10px; }
    .valid { color: green; }
    .invalid { color: red; }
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
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $name ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6><?php echo $name ?></h6>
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
      <li class="nav-item">
        <a class="nav-link collapsed" href="dashboard.php">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>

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

      <li class="nav-heading">Account</li>
      <li class="nav-item">
        <a class="nav-link" href="users-profile.php">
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
      <h1>Profile</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
          <li class="breadcrumb-item">Account</li>
          <li class="breadcrumb-item active">Profile</li>
        </ol>
      </nav>
    </div>

    <section class="section profile">
      <div class="row">
        <div class="col-xl-4">
          <div class="card">
            <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
              <h2><?php echo $name ?></h2>
              <span><?php echo $title; ?></span>
            </div>
          </div>
        </div>

        <div class="col-xl-8">
          <div class="card">
            <div class="card-body pt-3">
              <ul class="nav nav-tabs nav-tabs-bordered">
                <li class="nav-item">
                  <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Overview</button>
                </li>
                <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit Profile</button>
                </li>
                <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password">Change Password</button>
                </li>
              </ul>
              
              <div class="tab-content pt-2">
                <div class="tab-pane fade show active profile-overview" id="profile-overview">
                  <h5 class="card-title">Profile Details</h5>
                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Admin ID</div>
                    <div class="col-lg-9 col-md-8"><?php echo $currentAdmin ?></div>
                  </div>
                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Name</div>
                    <div class="col-lg-9 col-md-8"><?php echo $name ?></div>
                  </div>
                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Contact Number</div>
                    <div class="col-lg-9 col-md-8"><?php echo $phno ?></div>
                  </div>
                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Email</div>
                    <div class="col-lg-9 col-md-8"><?php echo $Email ?></div>
                  </div>
                </div>

                <div class="tab-pane fade profile-edit pt-3" id="profile-edit">
                  <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                    <div class="row mb-3">
                      <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Name</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="fullName" type="text" class="form-control" id="fullName" value="<?php echo $name; ?>" required>
                      </div>
                    </div>
                    <div class="row mb-3">
                      <label for="phoneNumber" class="col-md-4 col-lg-3 col-form-label">Phone Number</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="phoneNumber" type="text" class="form-control" id="phoneNumber" value="<?php echo $phno; ?>" required>
                        <div id="phoneError" class="text-danger"></div>
                      </div>
                    </div>
                    <div class="text-center">
                      <button type="submit" name="saveChanges" class="btn btn-primary">Save Changes</button>
                    </div>
                  </form>
                </div>

                <div class="tab-pane fade pt-3" id="profile-change-password">
                  <form method="post">
                    <div class="row mb-3">
                      <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Current Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="password" type="password" class="form-control" id="currentPassword" required>
                      </div>
                    </div>
                    <div class="row mb-3">
                      <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="newpassword" type="password" class="form-control" id="newPassword" required>
                      </div>
                    </div>
                    <div id="message">
                      <p id="letter" class="invalid"><i class="bi bi-info-circle me-1"></i>A <b>lowercase</b> letter</p>
                      <p id="capital" class="invalid"><i class="bi bi-info-circle me-1"></i>A <b>capital (uppercase)</b> letter</p>
                      <p id="number" class="invalid"><i class="bi bi-info-circle me-1"></i>A <b>number</b></p>
                      <p id="length" class="invalid"><i class="bi bi-info-circle me-1"></i>Min <b>8 characters</b></p>
                    </div>
                    <div class="row mb-3">
                      <label for="renewPassword" class="col-md-4 col-lg-3 col-form-label">Re-enter New Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="renewpassword" type="password" class="form-control" id="renewPassword" required>
                      </div>
                    </div>
                    <div class="text-center">
                      <button type="submit" class="btn btn-primary">Change Password</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script>
    // Password validation
    const pwField = document.getElementById("newPassword");
    const message = document.getElementById("message");
    const letter = document.getElementById("letter");
    const capital = document.getElementById("capital");
    const number = document.getElementById("number");
    const length = document.getElementById("length");

    pwField.onfocus = function() {
      message.style.display = "block";
    };

    pwField.onblur = function() {
      message.style.display = "none";
    };

    pwField.onkeyup = function() {
      const lowerCaseLetters = /[a-z]/g;
      if (pwField.value.match(lowerCaseLetters)) {
        letter.classList.remove("invalid");
        letter.classList.add("valid");
      } else {
        letter.classList.remove("valid");
        letter.classList.add("invalid");
      }

      const upperCaseLetters = /[A-Z]/g;
      if (pwField.value.match(upperCaseLetters)) {
        capital.classList.remove("invalid");
        capital.classList.add("valid");
      } else {
        capital.classList.remove("valid");
        capital.classList.add("invalid");
      }

      const numbers = /[0-9]/g;
      if (pwField.value.match(numbers)) {
        number.classList.remove("invalid");
        number.classList.add("valid");
      } else {
        number.classList.remove("valid");
        number.classList.add("invalid");
      }

      if (pwField.value.length >= 8) {
        length.classList.remove("invalid");
        length.classList.add("valid");
      } else {
        length.classList.remove("valid");
        length.classList.add("invalid");
      }
    };

    function validateForm() {
      document.getElementById('phoneError').textContent = '';

      let phoneInput = document.getElementById('phoneNumber');
      let phoneNumber = phoneInput.value.trim();
      let phonePattern = /^\d{10,11}$/;
      if (!phonePattern.test(phoneNumber)) {
        document.getElementById('phoneError').textContent = 'Phone number must be 10-11 digits';
        return false;
      }

      return true;
    }

    function confirmLogout() {
      return confirm("Are you sure you want to log out?");
    }

    $(document).ready(function() {
      $('#profile-change-password form').on('submit', function(e) {
        if ($('#letter').hasClass('invalid') || 
            $('#capital').hasClass('invalid') || 
            $('#number').hasClass('invalid') || 
            $('#length').hasClass('invalid')) {
          alert('Please make sure your password meets all requirements.');
          e.preventDefault();
          return false;
        }
        
        if ($('#newPassword').val() !== $('#renewPassword').val()) {
          alert('New password and confirmation password do not match.');
          e.preventDefault();
          return false;
        }
        
        return true;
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