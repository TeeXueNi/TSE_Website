<?php
session_start();
include("../dbconnection.php");
date_default_timezone_set('Asia/Kuala_Lumpur');

// Include PHPMailer
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';
require '../PHPMailer/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$error_message = "";
$success_message = "";


function sendPasswordResetOTP($email, $otp) {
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
        $mail->Subject = 'Password Reset OTP - MRIC Clinic';
        
        $mail->Body = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #f8f9fa; padding: 20px; text-align: center; border-radius: 5px; }
                .otp-box { background-color: #e3f2fd; padding: 20px; margin: 20px 0; text-align: center; border-radius: 5px; }
                .otp-code { font-size: 32px; font-weight: bold; color: #1976d2; letter-spacing: 5px; }
                .warning { background-color: #fff3cd; padding: 15px; margin: 20px 0; border-radius: 5px; border-left: 4px solid #ffc107; }
                .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h2>Password Reset Request</h2>
                    <p>MRIC Clinic</p>
                </div>
                
                <p>Hello,</p>
                <p>You have requested to reset your password. Please use the following One-Time Password (OTP) to proceed:</p>
                
                <div class="otp-box">
                    <p>Your OTP Code:</p>
                    <div class="otp-code">' . $otp . '</div>
                </div>
                
                <div class="warning">
                    <strong>Important:</strong>
                    <ul>
                        <li>This code will expire in 10 minutes</li>
                        <li>Do not share this code with anyone</li>
                        <li>If you did not request this reset, please ignore this email</li>
                    </ul>
                </div>
                
                <p>If you continue to have problems, please contact our support team.</p>
                
                <div class="footer">
                    <p>This is an automated message from MRIC Clinic. Please do not reply to this email.</p>
                </div>
            </div>
        </body>
        </html>';
        
        $mail->AltBody = "Your password reset OTP is: $otp\n\nThis code will expire in 10 minutes.\nIf you didn't request this, please ignore this email.";
        
        $mail->send();
        return array('success' => true, 'message' => 'OTP sent successfully');
    } catch (Exception $e) {
        error_log("PHPMailer Error: " . $mail->ErrorInfo);
        return array('success' => false, 'message' => 'Failed to send email: ' . $mail->ErrorInfo);
    }
}


function sendSMSOTP($phone_number, $otp) {
    // Twilio credentials
    $twilio_account_sid = 'AC84710929ad7e14c60da8c68fd92693db';
    $twilio_auth_token = '64c70bea6ecf56982d42cc48603c7d0e';
    $twilio_phone_number = '+17623374735';
    
    $phone_number = preg_replace('/[^0-9+]/', '', $phone_number);
    if (!str_starts_with($phone_number, '+')) {
        
        $phone_number = '+60' . ltrim($phone_number, '0');
    }
    
    
    $url = "https://api.twilio.com/2010-04-01/Accounts/{$twilio_account_sid}/Messages.json";
    
  
    $message = "MRIC Clinic - Your password reset OTP is: {$otp}. This code will expire in 10 minutes. If you didn't request this, please ignore this message.";
    
    
    $data = array(
        'From' => $twilio_phone_number,
        'To' => $phone_number,
        'Body' => $message
    );
    
   
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, $twilio_account_sid . ':' . $twilio_auth_token);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/x-www-form-urlencoded'
    ));
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
   
    error_log("Twilio SMS Response: " . $response);
    
    if ($http_code == 200 || $http_code == 201) {
        $response_data = json_decode($response, true);
        if (isset($response_data['sid'])) {
            return array('success' => true, 'message_sid' => $response_data['sid']);
        }
    }
    
    return array('success' => false, 'error' => $response, 'http_code' => $http_code);
}


if(isset($_POST['send_otp'])) {
    $email = trim($_POST['email']);
    $otp_method = $_POST['otp_method']; // 'email' or 'sms'
    
    if(empty($email)) {
        $error_message = "Please enter your email address.";
    } else {
        try {
            
            $stmt = $con->prepare("SELECT * FROM patient WHERE email = ? AND verification_status = 1");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if($result->num_rows > 0) {
                $patient = $result->fetch_assoc();
                
               
                $otp = sprintf("%06d", mt_rand(1, 999999));
                $otp_expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));
                
               
                $update_stmt = $con->prepare("UPDATE patient SET otp_code = ?, otp_expires_at = ?, otp_type = ?, otp_verified = 0 WHERE email = ?");
                $update_stmt->bind_param("ssss", $otp, $otp_expires, $otp_method, $email);
                
                if($update_stmt->execute()) {
                    if($otp_method == 'email') {
                        
                        $email_result = sendPasswordResetOTP($email, $otp);
                        
                        if($email_result['success']) {
                            $_SESSION['reset_email'] = $email;
                            $_SESSION['otp_method'] = $otp_method;
                            header("Location: verify_otp.php");
                            exit();
                        } else {
                            $error_message = "Failed to send email. Please try again.";
                            error_log("Email sending failed: " . $email_result['message']);
                        }
                    } else if($otp_method == 'sms') {
                        
                        $phone_number = $patient['phonenumber']; 
                        
                        if(empty($phone_number)) {
                            $error_message = "No phone number found. Please use email method.";
                        } else {
                            $sms_result = sendSMSOTP($phone_number, $otp);
                            if($sms_result['success']) {
                                $_SESSION['reset_email'] = $email;
                                $_SESSION['otp_method'] = $otp_method;
                                $success_message = "OTP sent via SMS! Please check your mobile phone and then proceed to verify.";
                                // Don't redirect immediately, show success message first
                                echo "<script>
                                    setTimeout(function() {
                                        window.location.href = 'verify_otp.php';
                                    }, 2000);
                                </script>";
                            } else {
                                $error_message = "Failed to send SMS. Please try email method or ensure your phone number is correct.";
                                error_log("SMS sending failed: " . json_encode($sms_result));
                            }
                        }
                    }
                } else {
                    $error_message = "Failed to generate OTP. Please try again.";
                }
                $update_stmt->close();
            } else {
                $error_message = "Email not found or account not verified.";
            }
            $stmt->close();
        } catch(Exception $e) {
            $error_message = "An error occurred. Please try again.";
            error_log("Forgot password error: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - MRIC Clinic</title>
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
            
            <h1 class="welcome-title">Forgot Password?</h1>
            <p class="welcome-subtitle">Choose how you'd like to receive your password reset code.</p>
            
            <?php if(!empty($error_message)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <?php if(!empty($success_message)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" 
                           placeholder="Enter your registered email address" 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">How would you like to receive the OTP?</label>
                    <div class="radio-group">
                        <div class="radio-option">
                            <input type="radio" id="email_otp" name="otp_method" value="email" checked>
                            <label for="email_otp">Email</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" id="sms_otp" name="otp_method" value="sms">
                            <label for="sms_otp">SMS</label>
                        </div>
                    </div>
                    
                </div>
                
                <button type="submit" name="send_otp" class="login-btn">Send OTP</button>
            </form>
            
            <p class="signup-link">
                Remember your password? <a href="login.php">Login</a>
            </p>
        </div>
        
        <div class="login-right">
            
        </div>
    </div>
</body>
</html>