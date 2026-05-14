<?php
session_start();
include("../dbconnection.php");

require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';
require '../PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$error_message = "";
$success_message = "";


if(!isset($_SESSION['reset_email']) || !isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
    header("Location: forgot_pw.php");
    exit();
}

$email = $_SESSION['reset_email'];


if(isset($_POST['reset_password'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if(empty($new_password) || empty($confirm_password)) {
        $error_message = "Please fill in all fields.";
    } else if(strlen($new_password) < 6) {
        $error_message = "Password must be at least 6 characters long.";
    } else if($new_password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    } else {
        try {
            
            $stmt = $con->prepare("SELECT * FROM patient WHERE email = ? AND otp_verified = 1 AND otp_expires_at > NOW()");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
           
            if($result->num_rows > 0) {
                
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
               
                
                $update_stmt = $con->prepare("UPDATE patient SET password = ?, otp_code = NULL, otp_expires_at = NULL, otp_type = NULL, otp_verified = 0 WHERE email = ?");
                $update_stmt->bind_param("ss", $hashed_password, $email);
               
                if($update_stmt->execute()) {
                    
                    unset($_SESSION['reset_email']);
                    unset($_SESSION['otp_verified']);
                    unset($_SESSION['otp_method']);
                   
                    $success_message = "Password reset successfully! You can now login with your new password.";
                    
                    
                    $mail = new PHPMailer(true);
                    try {
                       
                        $mail->SMTPDebug = 0;
                        $mail->isSMTP();
                        $mail->Host       = 'smtp.gmail.com';
                        $mail->Username   = 'cuppajoy88@gmail.com';
                        $mail->Password   = 'imjo jrya kyki hgjt';
                        $mail->SMTPSecure = 'tls';
                        $mail->Port       = 587;
                        
                        
                        $mail->SMTPAuth = true;
                        
                       
                        $mail->setFrom('cuppajoy88@gmail.com', 'MRIC Clinic');
                        $mail->addAddress($email);
                        
                        
                        $mail->isHTML(true);
                        $mail->Subject = 'Password Reset Successful - MRIC Clinic';
                        $mail->Body = '
                        <!DOCTYPE html>
                        <html>
                        <head>
                            <style>
                                body { 
                                    font-family: Arial, sans-serif; 
                                    background-color: #f5f5f5;
                                    margin: 0;
                                    padding: 20px;
                                }
                                .container {
                                    max-width: 600px;
                                    margin: 0 auto;
                                    background-color: white;
                                    border-radius: 10px;
                                    padding: 40px;
                                    text-align: center;
                                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                                }

                                h1 {
                                    color: #333;
                                    font-size: 24px;
                                    margin-bottom: 20px;
                                }
                                p {
                                    color: #666;
                                    font-size: 16px;
                                    line-height: 1.5;
                                    margin-bottom: 20px;
                                }
                                a {
                                    color: #fff;
                                }
                                .login-btn {
                                    display: inline-block;
                                    background-color: rgba(92, 79, 167, 1);
                                    color: white;
                                    padding: 15px 30px;
                                    text-decoration: none;
                                    border-radius: 8px;
                                    font-size: 16px;
                                    font-weight: 500;
                                    margin: 20px 0;
                                }
                                .login-btn:hover {
                                    background-color: rgba(92, 79, 167, 1);
                                }
                                .warning {
                                    background-color: #fff3cd;
                                    border: 1px solid #ffeaa7;
                                    color: #856404;
                                    padding: 15px;
                                    border-radius: 8px;
                                    margin: 20px 0;
                                }
                                .footer {
                                    font-size: 14px;
                                    color: #999;
                                    margin-top: 30px;
                                }
                            </style>
                        </head>
                        <body>
                            <div class="container">
                                
                                <h1>Password Reset Successful</h1>
                                <p>Your password has been successfully reset for your MRIC Clinic account.</p>
                                
                                <div class="warning">
                                    <strong>Security Notice:</strong> If you did not make this change, please contact us immediately.
                                </div>
                                
                                <p>You can now login with your new password.</p>
                                <a href="http://localhost/TSE/Patient/login.php" class="login-btn">Login to Your Account</a>
                                
                                <div class="footer">
                                    <p>MRIC Healthcare Sdn Bhd</p>
                                    <p>(201901033016)</p>
                                    <p>If you need assistance, please contact our support team.</p>
                                </div>
                            </div>
                        </body>
                        </html>';
                        
                        
                        if($mail->send()) {
                            
                            error_log("Password reset confirmation email sent to: " . $email);
                        } else {
                            
                            error_log("Failed to send password reset confirmation email to: " . $email);
                        }
                        
                    } catch(Exception $e) {
                        
                        error_log("Mailer Error: {$mail->ErrorInfo}");
                        
                    }
                   
                } else {
                    $error_message = "Failed to reset password. Please try again.";
                }
                $update_stmt->close();
            } else {
                $error_message = "Invalid or expired session. Please start over.";
                header("Location: forgot_pw.php");
                exit();
            }
            $stmt->close();
        } catch (Exception $e) {
            $error_message = "An error occurred. Please try again.";
            error_log("Password reset error: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - MRIC Clinic</title>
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
            
            <h1 class="welcome-title">Reset Password</h1>
            <p class="welcome-subtitle">Enter your new password below.</p>
            
            <?php if(!empty($error_message)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <?php if(!empty($success_message)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success_message); ?>
                    <div style="margin-top: 15px;">
                        <a href="login.php" class="login-btn" style="display: inline-block; text-decoration: none; text-align: center;">Go to Login</a>
                    </div>
                </div>
            <?php else: ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="new_password" class="form-label">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-input" 
                           placeholder="Enter new password" minlength="6" required>
                    <small class="form-help">Password must be at least 6 characters long</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-input" 
                           placeholder="Confirm new password" required>
                </div>
                
                <div class="password-strength">
                    <div class="strength-meter">
                        <div class="strength-bar" id="strength-bar"></div>
                    </div>
                    <div class="strength-text" id="strength-text">Password strength</div>
                </div>
                
                <button type="submit" name="reset_password" class="login-btn">Reset Password</button>
            </form>
            
            <?php endif; ?>
            
            <p class="signup-link">
                Remember your password? <a href="login.php">Login</a>
            </p>
        </div>
        
        <div class="login-right">
            <!-- Right side content -->
        </div>
    </div>

    <script>
        
        function checkPasswordStrength(password) {
            let strength = 0;
            let feedback = [];
            
            if (password.length >= 6) strength += 1;
            else feedback.push("at least 6 characters");
            
            if (/[a-z]/.test(password)) strength += 1;
            else feedback.push("lowercase letter");
            
            if (/[A-Z]/.test(password)) strength += 1;
            else feedback.push("uppercase letter");
            
            if (/[0-9]/.test(password)) strength += 1;
            else feedback.push("number");
            
            if (/[^a-zA-Z0-9]/.test(password)) strength += 1;
            else feedback.push("special character");
            
            return { strength, feedback };
        }
        
        document.getElementById('new_password').addEventListener('input', function() {
            const password = this.value;
            const result = checkPasswordStrength(password);
            const strengthBar = document.getElementById('strength-bar');
            const strengthText = document.getElementById('strength-text');
            
           
            const percentage = (result.strength / 5) * 100;
            strengthBar.style.width = percentage + '%';
            
           
            if (result.strength <= 2) {
                strengthBar.className = 'strength-bar weak';
                strengthText.textContent = 'Weak password';
            } else if (result.strength <= 3) {
                strengthBar.className = 'strength-bar medium';
                strengthText.textContent = 'Medium password';
            } else if (result.strength <= 4) {
                strengthBar.className = 'strength-bar good';
                strengthText.textContent = 'Good password';
            } else {
                strengthBar.className = 'strength-bar strong';
                strengthText.textContent = 'Strong password';
            }
        });
        
       
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('new_password').value;
            const confirmPassword = this.value;
            
            if (confirmPassword && password !== confirmPassword) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html>