<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    session_start();
    include("../dbconnection.php");

    if (!isset($_SESSION["ID"])) {
      header("location:pages-login.php");
      exit;
    }

    $id = $_SESSION["ID"];

    $sql1 = "SELECT * FROM doctor WHERE Doctor_ID = ?";
    $stmt1 = mysqli_prepare($con, $sql1);
    mysqli_stmt_bind_param($stmt1, "s", $id);
    mysqli_stmt_execute($stmt1);
    $result = mysqli_stmt_get_result($stmt1);

    if($result && mysqli_num_rows($result) == 1) {
        $row1 = mysqli_fetch_array($result);
        $name = $row1['name'];
        $gender = $row1['gender'];
        $phoneno = $row1['phonenumber'];
        $photo = $row1['photo'] ?? '';
        $email = $row1['email'];
        $password = $row1['password'];
    }

  $errors = [];
  $success = false;

  if(isset($_POST['doctor_name'])){
    if($_SERVER['REQUEST_METHOD'] == "POST"){
      $editedname = $_POST['doctor_name'];
      $editedgender = $_POST['gender'];
      $editedphone = $_POST['doctor_phone'];
      $editemail = $_POST['doctor_email'];
      
      $editedphoto = $photo;
      
      if (isset($_FILES["profile-image"]) && $_FILES["profile-image"]["error"] == 0) {
        $targetDir = "../static/image/";
        $targetFile = $targetDir . basename($_FILES["profile-image"]["name"]);
        $editedphoto = $_FILES["profile-image"]["name"];
        
        if (move_uploaded_file($_FILES["profile-image"]["tmp_name"], $targetFile)) {
        } else {
          echo "Error uploading photo.";
        }
      }

      if (empty($editedname) || !preg_match('/^[a-zA-Z\s]{3,}$/', $editedname)) {
        $errors['doctor_name'] = 'Please enter a valid name (min 3 letters)';
      }
      
      if (!in_array($editedgender, ['Male', 'Female', 'Other'])) {
        $errors['gender'] = 'Invalid gender selection';
      }
      
      if (empty($editedphone) || !preg_match('/^[\d\s\-+]{10,15}$/', $editedphone)) {
        $errors['doctor_phone'] = 'Please enter a valid phone number (10-15 digits)';
      }
      
      if (empty($editemail) || !filter_var($editemail, FILTER_VALIDATE_EMAIL)) {
        $errors['doctor_email'] = 'Please enter a valid email address';
      } elseif ($editemail != $email) {
        $stmt = $con->prepare("SELECT Doctor_ID FROM doctor WHERE email = ? AND Doctor_ID != ?");
        $stmt->bind_param("ss", $editemail, $id);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $errors['doctor_email'] = 'This email is already registered';
        }
        $stmt->close();
      }
      
      if(empty($errors)){
          $sql2 = "UPDATE doctor SET name = ?, gender = ?, phonenumber = ?, email = ?, photo = ? WHERE Doctor_ID = ?";
        $stmt2 = mysqli_prepare($con, $sql2);
        if (!$stmt2) {
          die("Prepare failed: " . mysqli_error($con));
        }
        
        mysqli_stmt_bind_param($stmt2, "ssssss", $editedname, $editedgender, $editedphone, $editemail, $editedphoto, $id);
        $result2 = mysqli_stmt_execute($stmt2);
        
        if ($result2) {
          $_SESSION["name"] = $editedname;
          $_SESSION["photo"] = $editedphoto;
          ?>
          <script type="text/javascript">
              alert("Profile changed successfully.");
              window.location.href = "users-profile.php";
          </script>
          <?php
          exit;
        } else {
            echo "Error updating profile: " . mysqli_error($con);
        }
        mysqli_stmt_close($stmt2);
      }else {
        // Convert errors to JavaScript alert
        $errorMessages = [];
        foreach($errors as $field => $message) {
            $errorMessages[] = $message;
        }
        echo "<script type='text/javascript'>
                alert('Please fix the following errors:\\n\\n" . implode("\\n", $errorMessages) . "');
              </script>";
      }
    }
  }

  if (isset($_POST['current_password'])) {
    $pass1 = $_POST['current_password'];
    $newpass = $_POST['new_password'];
    $newcfpass = $_POST['confirm_password'];

    if($newpass != $pass1){
    if($newpass == $newcfpass){
      $newpass = password_hash($newpass, PASSWORD_DEFAULT);
      if (password_verify($pass1, $password)) {
      $sql3 = "UPDATE `doctor` SET password = ? WHERE Doctor_ID = ?";

      $stmt3 = mysqli_prepare($con, $sql3);
      mysqli_stmt_bind_param($stmt3, "ss", $newpass, $id);

      $result3 = mysqli_stmt_execute($stmt3);

      if ($result3) {
        echo "<script type='text/javascript'>
                alert('Update Successfully!');
                window.location.href = 'users-profile.php';
                </script>";
        exit;
      } else {
        echo "Error updating profile: " . mysqli_error($con);
      }
      mysqli_stmt_close($stmt3);
      } else {
        echo "<script type='text/javascript'>alert('Old password is incorrect, please enter again.');</script>";
      }
    }else {
      echo "<script type='text/javascript'>alert('Your new password and confirm password is not the same, please enter again.');</script>";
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

  <title>Profile - MRIC Clinic</title>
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
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
  <style>
    #message { color: #000; position: relative; margin-left: 10px; font-family: "Poppins", sans-serif; font-size: 14px; }
    #message p { font-size: 14px; margin-top: -10px; }
    .valid { color: green; }
    .invalid { color: red; }
  </style>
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
        <a class="nav-link " href="users-profile.php">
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
      <h1>Profile</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Profile</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section profile">
      <div class="row">
        <div class="col-xl-4">

          <div class="card">
            <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

              <img src="../static/image/<?php echo $photo; ?>" alt="Profile" class="rounded-circle">
              <h2><?php echo $name; ?></h2>
              <!-- <h3>Web Designer</h3> -->
              <div class="social-links mt-2">
                <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
                <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
              </div>
            </div>
          </div>

        </div>

        <div class="col-xl-8">

          <div class="card">
            <div class="card-body pt-3">
              <!-- Bordered Tabs -->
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
                    <div class="col-lg-3 col-md-4 label ">Full Name</div>
                    <div class="col-lg-9 col-md-8"><?php echo $name; ?></div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Gender</div>
                    <div class="col-lg-9 col-md-8"><?php echo $gender; ?></div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Phone</div>
                    <div class="col-lg-9 col-md-8"><?php echo $phoneno; ?></div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Email</div>
                    <div class="col-lg-9 col-md-8"><?php echo $email; ?></div>
                  </div>

                </div>

                <div class="tab-pane fade profile-edit pt-3" id="profile-edit">

                  <!-- Profile Edit Form -->
                  <form method="POST"  enctype="multipart/form-data" class="needs-validation" novalidate id="editprofilefrm">
                    <div class="row mb-3">
                      <label for="profileImage" class="col-md-4 col-lg-3 col-form-label">Profile Image</label>
                      <div class="col-md-8 col-lg-9">
                          <?php if(empty($photo)): ?>
                              <i class="fas fa-user-md default-avatar"></i>
                              <img src="" alt="Profile" id="profile-image" style="display: none;">
                          <?php else: ?>
                              <img src="../static/image/<?php echo $photo; ?>" alt="Profile" id="profile-image">
                          <?php endif; ?>
                          <div class="pt-2">
                              <input type="file" id="upload-input" name="profile-image" accept="image/*" class="profile-image-input">
                              <label for="upload-input" class="btn btn-primary btn-sm" style="color: white;">
                                <i class="bi bi-upload"></i>
                                <span>Upload Image</span>
                              </label>
                          </div>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="doctor_name" class="col-md-4 col-lg-3 col-form-label">Full Name</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="doctor_name" type="text" class="form-control" id="doctor_name" value="<?php echo $name; ?>" required>
                      </div>
                      <div class="invalid-feedback">
                        Please provide a valid name.
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="gender" class="col-md-4 col-lg-3 col-form-label">Gender</label>
                      <div class="col-md-8 col-lg-9">
                        <div class="col-sm-10">
                          <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" id="gender1" value="Male" <?= $gender == 'Male' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="gender1">
                              Male
                            </label>
                          </div>
                          <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" id="gender2" value="Female" <?= $gender == 'Female' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="gender2">
                              Female
                            </label>
                          </div>
                          <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" id="gender3" value="Other"<?= $gender == 'other' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="gender3">
                              Other
                            </label>
                          </div>
                        </div>
                      </div>
                      <div class="invalid-feedback">
                        Please provide a valid gender.
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="doctor_phone" class="col-md-4 col-lg-3 col-form-label">Phone</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="doctor_phone" type="text" class="form-control" id="doctor_phone" value="<?php echo $phoneno; ?>" required>
                      </div>
                      <div class="invalid-feedback">
                        Please provide a valid phone number.
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="doctor_email" class="col-md-4 col-lg-3 col-form-label">Email</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="doctor_email" type="email" class="form-control" id="doctor_email" value="<?php echo $email; ?>" required>
                      </div>
                      <div class="invalid-feedback">
                        Please provide a valid email.
                      </div>
                    </div>

                    <div class="text-center">
                      <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                  </form><!-- End Profile Edit Form -->

                </div>

                <div class="tab-pane fade pt-3" id="profile-change-password">
                  <!-- Change Password Form -->
                  <form method="POST" class="needs-validation" novalidate>

                    <div class="row mb-3">
                      <label for="current_password" class="col-md-4 col-lg-3 col-form-label">Current Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="current_password" type="password" class="form-control" id="current_password" required>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="new_password" class="col-md-4 col-lg-3 col-form-label">New Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="new_password" type="password" class="form-control" id="new_password" required>
                      </div>
                    </div>
                    <div id="message">
                      <p id="letter" class="invalid"><i class="bi bi-info-circle me-1"></i>A <b>lowercase</b> letter</p>
                      <p id="capital" class="invalid"><i class="bi bi-info-circle me-1"></i>A <b>capital (uppercase)</b> letter</p>
                      <p id="number" class="invalid"><i class="bi bi-info-circle me-1"></i>A <b>number</b></p>
                      <p id="length" class="invalid"><i class="bi bi-info-circle me-1"></i>Min <b>8 characters</b></p>
                    </div>

                    <div class="row mb-3">
                      <label for="confirm_password" class="col-md-4 col-lg-3 col-form-label">Re-enter New Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="confirm_password" type="password" class="form-control" id="confirm_password" required>
                      </div>
                    </div>

                    <div class="text-center">
                      <button type="submit" class="btn btn-primary">Change Password</button>
                    </div>
                  </form><!-- End Change Password Form -->

                </div>

              </div><!-- End Bordered Tabs -->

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
  <script src="assets/js/profile.js"></script>
  <script>
    document.getElementById('upload-input').addEventListener('change', function(event) {
      const file = event.target.files[0];
      if (file) {
          if (!file.type.match('image.*')) {
              alert('Please select an image file (JPEG, PNG, etc.)');
              return;
          }

          if (file.size > 2 * 1024 * 1024) {
              alert('Image must be less than 2MB');
              return;
          }

          const reader = new FileReader();
          const preview = document.getElementById('profile-image');
          const defaultAvatar = document.querySelector('.default-avatar');
          
          reader.onload = function(e) {
              preview.style.display = 'block';
              preview.src = e.target.result;
              if (defaultAvatar) {
                  defaultAvatar.style.display = 'none';
              }
              
              setTimeout(() => {
                  uploadLabel.textContent = 'Change Image';
              }, 2000);
          }
          
          reader.onerror = function() {
              alert('Error reading file. Please try another image.');
          };
          
          reader.readAsDataURL(file);
      }
    });

    const pwField = document.getElementById("new_password");
    const message = document.getElementById("message");
    const letter = document.getElementById("letter");
    const capital = document.getElementById("capital");
    const number = document.getElementById("number");
    const length = document.getElementById("length");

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
    $(document).ready(function() {
      function submitPasswordForm(event) {
        if ($('#letter').hasClass('invalid') || 
            $('#capital').hasClass('invalid') || 
            $('#number').hasClass('invalid') || 
            $('#length').hasClass('invalid')) {
            alert('Please enter password correctly.');
            event.preventDefault();
            return false;
        }
        return true;
      }

      $('#profile-change-password form').on('submit', submitPasswordForm);
    });


  </script>

</body>

</html>