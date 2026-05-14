<?php
  session_start();
  include "../dbconnection.php";

  if (!isset($_SESSION['reset_token']) || !isset($_SESSION['reset_email']) || $_SESSION['token_expiry'] < time()) {
      $_SESSION['error_message'] = "Invalid or expired password reset link";
      header("Location: recover_psw.php");
      exit;
  }

  if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['password'])) {
      $password = $_POST['password'];
      $confirm_password = $_POST['confirm_password'];
      $email = $_SESSION['reset_email'];

      if ($password !== $confirm_password) {
          $_SESSION['error_message'] = "Passwords do not match";
          header("Location: reset_psw.php");
          exit;
      }

      if (strlen($password) < 8 || !preg_match("#[0-9]+#", $password) || 
          !preg_match("#[a-zA-Z]+#", $password)) {
          $_SESSION['error_message'] = "Password must be at least 8 characters and contain letters and numbers";
          header("Location: reset_psw.php");
          exit;
      }

      $sql = "SELECT password FROM admin WHERE email = ?";
      $stmt = mysqli_prepare($con, $sql);
      mysqli_stmt_bind_param($stmt, "s", $email);
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);
      $admin = mysqli_fetch_assoc($result);

      if (password_verify($password, $admin['password'])) {
          $_SESSION['error_message'] = "New password cannot be the same as old password";
          header("Location: reset_psw.php");
          exit;
      }

      $hashed_password = password_hash($password, PASSWORD_DEFAULT);
      $update_sql = "UPDATE admin SET password = ? WHERE email = ?";
      $update_stmt = mysqli_prepare($con, $update_sql);
      mysqli_stmt_bind_param($update_stmt, "ss", $hashed_password, $email);
      
      if (mysqli_stmt_execute($update_stmt)) {
          unset($_SESSION['reset_token'], $_SESSION['reset_email'], $_SESSION['token_expiry']);
          $_SESSION['success_message'] = "Password updated successfully! Please login with your new password";
          header("Location: pages-login.php");
          exit;
      } else {
          $_SESSION['error_message'] = "Error updating password. Please try again.";
      }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Reset Password - Clinic Management System</title>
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
    .password-strength-meter {
      margin-top: 10px;
    }
    .password-strength-meter .progress {
      height: 5px;
    }
    .password-requirements {
      margin-top: 10px;
      font-size: 0.9rem;
    }
    .password-requirements .valid {
      color: #28a745;
    }
    .password-requirements .invalid {
      color: #dc3545;
    }
  </style>
</head>

<body>
  <main>
    <div class="container">
      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="index.php" class="logo d-flex align-items-center w-auto">
                  <img src="https://mrichealthcare.com/wp-content/uploads/2025/03/MRIC-Healthcare-Logo.svg" alt="Clinic Logo">
                </a>
              </div>

              <div class="card mb-3">
                <div class="card-body">
                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Reset Password</h5>
                    <p class="text-center small">Create a new password for your account</p>
                  </div>

                  <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
                  <?php endif; ?>

                  <form class="row g-3 needs-validation" novalidate method="post" id="resetForm">
                    <div class="col-12">
                      <label for="password" class="form-label">New Password</label>
                      <input type="password" name="password" class="form-control" id="password" required>
                      <div class="password-strength-meter mt-2">
                        <div class="progress">
                          <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                        </div>
                      </div>
                      <div class="password-requirements">
                        <p id="length" class="invalid">• At least 8 characters</p>
                        <p id="letter" class="invalid">• At least one letter</p>
                        <p id="number" class="invalid">• At least one number</p>
                      </div>
                    </div>

                    <div class="col-12">
                      <label for="confirm_password" class="form-label">Confirm Password</label>
                      <input type="password" name="confirm_password" class="form-control" id="confirm_password" required>
                      <div class="invalid-feedback">Please confirm your password.</div>
                      <div id="passwordMatch" class="mt-2 small"></div>
                    </div>

                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Reset Password</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const password = document.getElementById('password');
      const confirm_password = document.getElementById('confirm_password');
      const passwordMatch = document.getElementById('passwordMatch');
      const progressBar = document.querySelector('.progress-bar');
      const requirements = {
        length: document.getElementById('length'),
        letter: document.getElementById('letter'),
        number: document.getElementById('number')
      };

      // Password strength checker
      password.addEventListener('input', function() {
        const value = password.value;
        let strength = 0;
        
        if (value.length >= 8) {
          strength += 1;
          requirements.length.classList.remove('invalid');
          requirements.length.classList.add('valid');
        } else {
          requirements.length.classList.remove('valid');
          requirements.length.classList.add('invalid');
        }
        
        if (/[a-zA-Z]/.test(value)) {
          strength += 1;
          requirements.letter.classList.remove('invalid');
          requirements.letter.classList.add('valid');
        } else {
          requirements.letter.classList.remove('valid');
          requirements.letter.classList.add('invalid');
        }
        
        if (/[0-9]/.test(value)) {
          strength += 1;
          requirements.number.classList.remove('invalid');
          requirements.number.classList.add('valid');
        } else {
          requirements.number.classList.remove('valid');
          requirements.number.classList.add('invalid');
        }
        
        const width = (strength / 3) * 100;
        progressBar.style.width = width + '%';
        
        if (width < 50) {
          progressBar.className = 'progress-bar bg-danger';
        } else if (width < 100) {
          progressBar.className = 'progress-bar bg-warning';
        } else {
          progressBar.className = 'progress-bar bg-success';
        }
      });

      confirm_password.addEventListener('input', function() {
        if (confirm_password.value !== password.value) {
          passwordMatch.innerHTML = '<span class="text-danger">Passwords do not match</span>';
        } else {
          passwordMatch.innerHTML = '<span class="text-success">Passwords match</span>';
        }
      });

      document.getElementById('resetForm').addEventListener('submit', function(e) {
        if (password.value !== confirm_password.value) {
          e.preventDefault();
          passwordMatch.innerHTML = '<span class="text-danger">Passwords must match</span>';
          confirm_password.focus();
        }
        
        if (password.value.length < 8) {
          e.preventDefault();
          requirements.length.classList.add('text-danger');
          password.focus();
        }
      });
    });
  </script>
</body>
</html>