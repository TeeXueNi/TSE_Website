<?php
session_start();
include("email_content.php");
include("../dbconnection.php");
if(isset($_SESSION['start_email'])){
// Handle resend verification email
if(isset($_POST['resend_email'])) {
    
    if(isset($_SESSION['user_email']) && isset($_SESSION['verification_code'])) {
        

        if(function_exists('sendmail_verify')) {            
            try {
                $email_sent = sendmail_verify($_SESSION['user_email'], $_SESSION['verification_code'], 'resend');
                
                if($email_sent) {
                    $_SESSION['resend_status'] = "Verification email resent successfully!";
                    $_SESSION['resend_status_code'] = "success";
                    // Set countdown start time
                    $_SESSION['countdown_start'] = time();
                } else {
                    $_SESSION['resend_status'] = "Failed to send verification email. Please try again.";
                    $_SESSION['resend_status_code'] = "error";
                    
                }
            } catch (Exception $e) {
                $_SESSION['resend_status'] = "Error sending email: " . $e->getMessage();
                $_SESSION['resend_status_code'] = "error";
                
            }
        } else {
            $_SESSION['resend_status'] = "Email function not found. Please contact support.";
            $_SESSION['resend_status_code'] = "error";
            echo "<script>console.log('sendmail_verify function not found');</script>";
        }
    } else {
        $_SESSION['resend_status'] = "Session expired. Please register again.";
        $_SESSION['resend_status_code'] = "error";
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
elseif(isset($_SESSION['email']) && isset($_SESSION['v_code'])) {
        

        if(function_exists('sendmail_verify')) {            
            try {
                $email_sent = sendmail_verify($_SESSION['email'], $_SESSION['v_code'], 'resend');
                
                if($email_sent) {
                    $_SESSION['resend_status'] = "Verification email resent successfully!";
                    $_SESSION['resend_status_code'] = "success";
                  
                    $_SESSION['countdown_start'] = time();
                    unset($_SESSION['user_email']);
                    unset($_SESSION['verification_code']);
                } else {
                    $_SESSION['resend_status'] = "Failed to send verification email. Please try again.";
                    $_SESSION['resend_status_code'] = "error";
                    
                }
            } catch (Exception $e) {
                $_SESSION['resend_status'] = "Error sending email: " . $e->getMessage();
                $_SESSION['resend_status_code'] = "error";
                
            }
        } else {
            $_SESSION['resend_status'] = "Email function not found. Please contact support.";
            $_SESSION['resend_status_code'] = "error";
        }
}


$countdown_remaining = 0;
$show_countdown = false;

if(isset($_SESSION['countdown_start'])) {
    $elapsed = time() - $_SESSION['countdown_start'];
    $countdown_remaining = max(0, 60 - $elapsed);
    
    if($countdown_remaining > 0) {
        $show_countdown = true;
    } else {
       
        unset($_SESSION['countdown_start']);
    }
}


if(!isset($_SESSION['user_email']) && !isset($_SESSION['email'])) {
    header("Location: register.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification Sent</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            max-width: 500px;
            width: 100%;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #e91e63, #9c27b0);
            border-radius: 20px;
            margin: 0 auto 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo::before {
            content: "📧";
            font-size: 32px;
        }
        
        h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .message {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        
        .email-address {
            background-color: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            font-family: monospace;
            color: #495057;
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }
        
        .resend-form {
            margin-bottom: 20px;
        }
        
        .btn {
            background-color: #333;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }
        
        .btn:hover:not(:disabled) {
            background-color: #555;
        }
        
        .btn:disabled {
            cursor: not-allowed;
            opacity: 0.6;
        }
        
        .btn-secondary {
            background-color: #6c757d;
            margin-left: 10px;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        
        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .back-link {
            margin-top: 20px;
        }
        
        .back-link a {
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
        
        .countdown {
            font-size: 14px;
            color: #6c757d;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo"></div>
        
        <h1>Check Your Email</h1>
        
        <?php if(isset($_SESSION['resend_status'])): ?>
            <div class="alert <?php echo $_SESSION['resend_status_code'] == 'success' ? 'alert-success' : 'alert-error'; ?>">
                <?php 
                echo htmlspecialchars($_SESSION['resend_status']); 
                unset($_SESSION['resend_status']);
                unset($_SESSION['resend_status_code']);
                ?>
            </div>
        <?php endif; ?>
        
        <div class="message">
            <p>Verification email successfully sent! We've sent a verification link to:</p>
        </div>
        
        <div class="email-address">
            <?php if(isset($_SESSION['user_email']) && isset($_SESSION['verification_code'])):echo htmlspecialchars($_SESSION['user_email']); ?>
            <?php elseif(isset($_SESSION['email']) && isset($_SESSION['v_code'])):echo htmlspecialchars($_SESSION['email']); endif?>
        </div>
        
        <div class="message">
            <p>Please check your email and click the verification link to complete your registration. Don't forget to check your spam folder if you don't see the email in your inbox.</p>
        </div>
        
        <form method="POST" class="resend-form" id="resendForm">
            <button type="submit" name="resend_email" class="btn" id="resendBtn">
                Click here to send again
            </button>
        </form>
        
        <div class="countdown" id="countdown" style="display: none;">
            You can resend in <span id="timer">60</span> seconds
        </div>
        
        <div class="back-link">
            <a href="register.php">← Back to Registration</a> | 
            <a href="login.php">Go to Login</a>
        </div>
    </div>

    <script>
        
        if (performance.navigation.type === 1) {
            window.location.href = '404.php';
        }

       
        document.addEventListener('DOMContentLoaded', function() {
            let countdown = <?php echo $countdown_remaining; ?>;
            let countdownInterval = null;
            let resendBtn = document.getElementById('resendBtn');
            let countdownDiv = document.getElementById('countdown');
            let timerSpan = document.getElementById('timer');
            let resendForm = document.getElementById('resendForm');
            
           
            resendForm.addEventListener('submit', function(e) {
                console.log('Form submit event triggered, countdown:', countdown);
                
                if(countdown > 0) {
                    console.log('Preventing submission due to countdown');
                    e.preventDefault();
                    return false;
                }
            });
            
            function startCountdown() {
                if(countdown <= 0) return;
                
                resendBtn.disabled = true;
                resendBtn.textContent = 'Please wait...';
                countdownDiv.style.display = 'block';
                
               
                if(countdownInterval) {
                    clearInterval(countdownInterval);
                }
                
                countdownInterval = setInterval(function() {
                    countdown--;
                    timerSpan.textContent = countdown;
                    console.log('Countdown:', countdown);
                    
                    if(countdown <= 0) {
                        console.log('Countdown finished');
                        clearInterval(countdownInterval);
                        countdownInterval = null;
                        resendBtn.disabled = false;
                        resendBtn.textContent = 'Click here to send again';
                        countdownDiv.style.display = 'none';
                    }
                }, 1000);
            }

            
            <?php if($show_countdown): ?>
                console.log('Starting countdown with remaining time:', countdown);
                startCountdown();
            <?php endif; ?>
        });
    </script>
</body>
</html>
<?php
    }else{
        header("Location: 404.php");
        exit();
    }
?>