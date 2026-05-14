<?php
session_start();
include("../dbconnection.php");
date_default_timezone_set('Asia/Kuala_Lumpur');


require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';
require '../PHPMailer/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$error_message = "";
$success_message = "";


if(!isset($_SESSION['reset_email'])) {
    header("Location: forgot_pw.php");
    exit();
}

$email = $_SESSION['reset_email'];
$otp_method = $_SESSION['otp_method'];


function resendPasswordResetOTP($email, $otp) {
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
        $mail->Subject = 'New Password Reset OTP - MRIC Clinic';
        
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
                    <h2>New Password Reset OTP</h2>
                    <p>MRIC Clinic</p>
                </div>
                
                <p>Hello,</p>
                <p>You have requested a new OTP for password reset. Here is your new verification code:</p>
                
                <div class="otp-box">
                    <p>Your New OTP Code:</p>
                    <div class="otp-code">' . $otp . '</div>
                </div>
                
                <div class="warning">
                    <strong>Important:</strong>
                    <ul>
                        <li>This NEW code will expire in 10 minutes</li>
                        <li>Your previous OTP code is now invalid</li>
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
        
        $mail->AltBody = "Your new password reset OTP is: $otp\n\nThis code will expire in 10 minutes.\nYour previous OTP is now invalid.\nIf you didn't request this, please ignore this email.";
        
        $mail->send();
        return array('success' => true, 'message' => 'New OTP sent successfully');
    } catch (Exception $e) {
        error_log("PHPMailer Error: " . $mail->ErrorInfo);
        return array('success' => false, 'message' => 'Failed to send email: ' . $mail->ErrorInfo);
    }
}


function sendSMSOTP($phone_number, $otp) {
    
    $twilio_account_sid = 'AC84710929ad7e14c60da8c68fd92693db';
    $twilio_auth_token = '64c70bea6ecf56982d42cc48603c7d0e';
    $twilio_phone_number = '+17623374735';
    
  
    $phone_number = preg_replace('/[^0-9+]/', '', $phone_number);
    if (!str_starts_with($phone_number, '+')) {

        $phone_number = '+60' . ltrim($phone_number, '0');
    }
    
 
    $url = "https://api.twilio.com/2010-04-01/Accounts/{$twilio_account_sid}/Messages.json";
    

    $message = "MRIC Clinic - NEW Password Reset OTP: {$otp}. This code expires in 10 minutes. Your previous OTP is now invalid. If you didn't request this, ignore this message.";
    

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
    
 
    error_log("Twilio SMS Resend Response: " . $response);
    
    if ($http_code == 200 || $http_code == 201) {
        $response_data = json_decode($response, true);
        if (isset($response_data['sid'])) {
            return array('success' => true, 'message_sid' => $response_data['sid']);
        }
    }
    
    return array('success' => false, 'error' => $response, 'http_code' => $http_code);
}


if(isset($_POST['verify_otp'])) {
    $entered_otp = trim($_POST['otp']);
    
    if(empty($entered_otp)) {
        $error_message = "Please enter the OTP code.";
    } else {
        try {
         
            $stmt = $con->prepare("SELECT * FROM patient WHERE email = ? AND otp_code = ? AND otp_expires_at > NOW() AND otp_verified = 0");
            $stmt->bind_param("ss", $email, $entered_otp);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if($result->num_rows > 0) {
         
                $update_stmt = $con->prepare("UPDATE patient SET otp_verified = 1 WHERE email = ?");
                $update_stmt->bind_param("s", $email);
                
                if($update_stmt->execute()) {
                    $_SESSION['otp_verified'] = true;
                    header("Location: reset_pw.php");
                    exit();
                } else {
                    $error_message = "Failed to verify OTP. Please try again.";
                }
                $update_stmt->close();
            } else {
                $error_message = "Invalid or expired OTP code.";
            }
            $stmt->close();
        } catch(Exception $e) {
            $error_message = "An error occurred. Please try again.";
            error_log("OTP verification error: " . $e->getMessage());
        }
    }
}


if(isset($_POST['resend_otp'])) {
    try {
     
        $otp = sprintf("%06d", mt_rand(1, 999999));
        $otp_expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));
        
     
        $update_stmt = $con->prepare("UPDATE patient SET otp_code = ?, otp_expires_at = ?, otp_verified = 0 WHERE email = ?");
        $update_stmt->bind_param("sss", $otp, $otp_expires, $email);
        
        if($update_stmt->execute()) {
            if($otp_method == 'email') {
              
                $email_result = resendPasswordResetOTP($email, $otp);
                
                if($email_result['success']) {
                    $success_message = "New OTP sent to your email.";
                } else {
                    $error_message = "Failed to resend email.";
                    error_log("Email resend failed: " . $email_result['message']);
                }
            } else if($otp_method == 'sms') {
       
                $patient_stmt = $con->prepare("SELECT phonenumber FROM patient WHERE email = ?");
                $patient_stmt->bind_param("s", $email);
                $patient_stmt->execute();
                $patient_result = $patient_stmt->get_result();
                $patient_data = $patient_result->fetch_assoc();
                
                $sms_result = sendSMSOTP($patient_data['phonenumber'], $otp);
                if($sms_result['success']) {
                    $success_message = "New OTP sent to your mobile phone.";
                } else {
                    $error_message = "Failed to resend SMS.";
                    error_log("SMS resend failed: " . json_encode($sms_result));
                }
                $patient_stmt->close();
            }
        } else {
            $error_message = "Failed to generate new OTP.";
        }
        $update_stmt->close();
    } catch(Exception $e) {
        $error_message = "Failed to resend OTP.";
        error_log("Resend OTP error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP - MRIC Clinic</title>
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
            
            <h1 class="welcome-title">Verify OTP</h1>
            <p class="welcome-subtitle">
                We've sent a 6-digit code to your 
                <?php echo $otp_method == 'email' ? ' email' : 'mobile phone'; ?>.
                <br><strong><?php echo htmlspecialchars($email); ?></strong>
            </p>
            
            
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
                    <label for="otp" class="form-label">Enter 6-Digit OTP</label>
                    <input type="text" id="otp" name="otp" class="form-input otp-input" 
                           placeholder="000000" maxlength="6" pattern="[0-9]{6}" 
                           required autocomplete="off">
                </div>
                
                <button type="submit" name="verify_otp" class="login-btn">Verify OTP</button>
            </form>
            
            <div class="resend-section">
                <p>Didn't receive the code?</p>
                <form method="POST" action="" style="display: inline;">
                    <button type="submit" name="resend_otp" class="resend-btn">
                        <?php echo $otp_method == 'email' ? 'Resend Email' : 'Resend SMS'; ?>
                    </button>
                </form>
            </div>
            
            <p class="signup-link">
                <a href="forgot_pw.php">← Back to Forgot Password</a>
            </p>
        </div>
        
        <div class="login-right">
            <!-- Right side content -->
        </div>
    </div>

    <script>
       
        document.getElementById('otp').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        

    </script>
</body>
</html>