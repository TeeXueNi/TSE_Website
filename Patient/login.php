<?php
session_start();
include("../dbconnection.php");

$error_message = "";
$show_verification_link = false;
$unverified_email = "";
unset($_SESSION['start_email']);


if(isset($_SESSION['patient_id'])) {
    header("Location: index.php");
    exit();
}


if(isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $remember_me = isset($_POST['remember_me']);
    
    if(empty($email) || empty($password)) {
        $error_message = "Please enter both email and password.";
    } else {
        try {
           
            $stmt = $con->prepare("SELECT * FROM patient WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if($result->num_rows > 0) {
                $patient = $result->fetch_assoc();
                
                
                if($patient['verification_status'] != 1 && password_verify($password, $patient['password'])) {
                    $error_message = "Your account is not verified yet. Please check your email and verify your account.";
                    $show_verification_link = true;
                    $unverified_email = $email;
                    
                   
                    $_SESSION['email'] = $email;
                    $_SESSION['v_code'] = $patient['v_code'];
                    $_SESSION['start_email'] = "start";
                } else {
                    
                    if(password_verify($password, $patient['password'])) {
                        // Login successful
                        $_SESSION['patient_id'] = $patient['Patient_ID'];
                        $_SESSION['patient_firstname'] = $patient['firstname'];
                        $_SESSION['patient_lastname'] = $patient['lastname'];
                        $_SESSION['patient_email'] = $patient['email'];
                        
                        
                        if($remember_me) {
                           
                            $cookie_value = base64_encode($patient['Patient_ID'] . '|' . $patient['email']);
                            setcookie('remember_patient', $cookie_value, time() + (30 * 24 * 60 * 60), '/');
                        }
                        
                        header("Location: index.php");
                        exit();
                    } else {
                        $error_message = "Incorrect email or password.";
                    }
                }
            } else {
                $error_message = "Incorrect email or password.";
            }
            
            $stmt->close();
        } catch(Exception $e) {
            $error_message = "An error occurred. Please try again.";
            error_log("Login error: " . $e->getMessage());
        }
    }
}

elseif(isset($_COOKIE['remember_patient']) && !isset($_SESSION['patient_id'])) {
    $cookie_data = base64_decode($_COOKIE['remember_patient']);
    $parts = explode('|', $cookie_data);
    
    if(count($parts) == 2) {
        $patient_id = $parts[0];
        $email = $parts[1];
        
        try {
            $stmt = $con->prepare("SELECT * FROM patient WHERE Patient_ID = ? AND email = ? AND verification_status = 1");
            $stmt->bind_param("is", $patient_id, $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if($result->num_rows > 0) {
                $patient = $result->fetch_assoc();
                $_SESSION['patient_id'] = $patient['Patient_ID'];
                $_SESSION['patient_firstname'] = $patient['firstname'];
                $_SESSION['patient_lastname'] = $patient['lastname'];
                $_SESSION['patient_email'] = $patient['email'];
                
                header("Location: index.php");
                exit();
            }
            $stmt->close();
        } catch(Exception $e) {
            // Invalid cookie, delete it
            setcookie('remember_patient', '', time() - 3600, '/');
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login - MRIC Clinic</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <div class="brand">
                <div class="logo">
						<a href="index.php"><img src="https://mrichealthcare.com/wp-content/uploads/2025/03/MRIC-Healthcare-Logo.svg" class="bricks-site-logo css-filter" alt="My Blog" loading="eager" decoding="async"></a>
				</div>
            </div>
            
            <h1 class="welcome-title">Welcome Back!</h1>
            <p class="welcome-subtitle">Please login to your patient account.</p>
            
            <?php if(!empty($error_message)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error_message); ?>
                    <?php if($show_verification_link): ?>
                        <div class="verification-link">
                            <form action="email-verification-sent.php" method="POST" style="display: inline;">
                                <input type="hidden" name="resend_email" value="1">
                                <button type="submit" style="background: none; border: none; color: blue; text-decoration: underline; cursor: pointer; padding: 0;">Resend verification email</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" 
                           placeholder="Enter your email address" 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-input" 
                           placeholder="Enter your password" required>
                </div>
                
                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember_me" name="remember_me">
                        <label for="remember_me">Remember Me</label>
                    </div>
                    <a href="forgot_pw.php" class="forgot-password">Forgot Password?</a>
                </div>
                
                <button type="submit" name="login" class="login-btn">Login</button>
            </form>
            
            <p class="signup-link">
                Don't have an account? <a href="register.php">Sign Up</a>
            </p>
            
            <!-- <div class="social-login">
                <div class="social-divider">Or login with</div>
                <div class="social-buttons">
                    <a href="#" class="social-btn">Facebook</a>
                    <a href="#" class="social-btn">LinkedIn</a>
                    <a href="#" class="social-btn">Google</a>
                </div>
            </div> -->
        </div>
        
        <div class="login-right">
            <!-- <div class="illustration">
                <div class="bike-illustration"></div>
            </div> -->
        </div>
    </div>
</body>
</html>