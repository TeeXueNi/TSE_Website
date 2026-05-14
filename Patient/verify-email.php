<?php
include "../dbconnection.php";
session_start();

if(isset($_COOKIE['remember_patient'])) {
    setcookie('remember_patient', '', time() - 3600, '/');
    unset($_COOKIE['remember_patient']);
}

if(isset($_GET['token'])){
    $token = $_GET['token'];
    

    $token_check_query = "SELECT * FROM patient WHERE v_code = '$token' AND verification_status = 0 LIMIT 1";
    $token_check_result = mysqli_query($con, $token_check_query);
    
    if(mysqli_num_rows($token_check_result) > 0) {

        $update_query = "UPDATE patient SET verification_status = 1, verified_at = NOW() WHERE v_code = '$token' LIMIT 1";
        $update_result = mysqli_query($con, $update_query);
        
        if($update_result) {
            $_SESSION['status'] = "Email verified successfully! You can now login to your account.";
            $_SESSION['status_code'] = "success";
            ?>
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Email Verification Success - MRIC Clinic</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
                <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
                <style>
                    * {
                        margin: 0;
                        padding: 0;
                        box-sizing: border-box;
                    }

                    body {
                        font-family: 'Poppins', sans-serif;
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        min-height: 100vh;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        padding: 20px;
                        position: relative;
                        overflow: hidden;
                    }

   
                    body::before {
                        content: '';
                        position: absolute;
                        top: -50%;
                        left: -50%;
                        width: 200%;
                        height: 200%;
                        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><radialGradient id="a" cx="50%" cy="50%" r="50%"><stop offset="0%" stop-color="rgba(255,255,255,0.1)"/><stop offset="100%" stop-color="rgba(255,255,255,0)"/></radialGradient></defs><circle cx="20" cy="20" r="2" fill="url(%23a)"><animate attributeName="r" values="0;5;0" dur="3s" repeatCount="indefinite"/></circle><circle cx="80" cy="40" r="3" fill="url(%23a)"><animate attributeName="r" values="0;7;0" dur="4s" repeatCount="indefinite"/></circle><circle cx="40" cy="80" r="2" fill="url(%23a)"><animate attributeName="r" values="0;6;0" dur="3.5s" repeatCount="indefinite"/></circle></svg>') repeat;
                        animation: float 20s ease-in-out infinite;
                        pointer-events: none;
                    }

                    @keyframes float {
                        0%, 100% { transform: translate(0, 0) rotate(0deg); }
                        25% { transform: translate(-20px, -20px) rotate(90deg); }
                        50% { transform: translate(20px, -10px) rotate(180deg); }
                        75% { transform: translate(-10px, 20px) rotate(270deg); }
                    }

                    .verification-container {
                        position: relative;
                        z-index: 10;
                        width: 100%;
                        max-width: 480px;
                    }

                    .success-card {
                        background: rgba(255, 255, 255, 0.95);
                        backdrop-filter: blur(20px);
                        border: 1px solid rgba(255, 255, 255, 0.2);
                        padding: 3rem 2rem;
                        border-radius: 24px;
                        box-shadow: 
                            0 20px 60px rgba(0, 0, 0, 0.1),
                            0 8px 32px rgba(0, 0, 0, 0.05),
                            inset 0 1px 0 rgba(255, 255, 255, 0.6);
                        text-align: center;
                        position: relative;
                        overflow: hidden;
                        animation: slideInUp 0.8s ease-out;
                    }

                    .success-card::before {
                        content: '';
                        position: absolute;
                        top: 0;
                        left: -100%;
                        width: 100%;
                        height: 100%;
                        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
                        animation: shimmer 2s ease-in-out 0.5s;
                    }

                    @keyframes slideInUp {
                        from {
                            opacity: 0;
                            transform: translateY(30px) scale(0.95);
                        }
                        to {
                            opacity: 1;
                            transform: translateY(0) scale(1);
                        }
                    }

                    @keyframes shimmer {
                        0% { left: -100%; }
                        100% { left: 100%; }
                    }

                    .checkmark-container {
                        position: relative;
                        margin: 0 auto 2rem;
                        width: 100px;
                        height: 100px;
                    }

                    .checkmark {
                        width: 100px;
                        height: 100px;
                        background: green;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        position: relative;
                    }

                    .checkmark::before {
                        content: '';
                        position: absolute;
                        width: 100%;
                        height: 100%;
                        border-radius: 50%;
                        background: green;
                    }

                    .checkmark i {
                        color: white;
                        font-size: 2.5rem;
                        position: relative;
                        z-index: 2;
                        animation: checkmarkIcon 0.6s ease-out 0.6s both;
                    }

                    @keyframes checkmarkPulse {
                        0% {
                            transform: scale(0);
                            opacity: 0;
                        }
                        50% {
                            transform: scale(1.1);
                        }
                        100% {
                            transform: scale(1);
                            opacity: 1;
                        }
                    }

                    @keyframes checkmarkIcon {
                        0% {
                            transform: scale(0) rotate(-45deg);
                            opacity: 0;
                        }
                        100% {
                            transform: scale(1) rotate(0deg);
                            opacity: 1;
                        }
                    }

                    @keyframes ripple {
                        0% {
                            transform: scale(1);
                            opacity: 0.6;
                        }
                        100% {
                            transform: scale(1.4);
                            opacity: 0;
                        }
                    }

                    .success-title {
                        color: #2c3e50;
                        font-weight: 700;
                        font-size: 1.75rem;
                        margin-bottom: 1rem;
                        opacity: 0;
                        animation: fadeInUp 0.6s ease-out 0.9s both;
                    }

                    .success-message {
                        color: #5a6c7d;
                        font-size: 1rem;
                        line-height: 1.6;
                        margin-bottom: 1.5rem;
                        opacity: 0;
                        animation: fadeInUp 0.6s ease-out 1.1s both;
                    }

                    .countdown-section {
                        background: rgba(102, 126, 234, 0.1);
                        padding: 1.5rem;
                        border-radius: 16px;
                        margin-bottom: 2rem;
                        border: 1px solid rgba(102, 126, 234, 0.2);
                        opacity: 0;
                        animation: fadeInUp 0.6s ease-out 1.3s both;
                    }

                    .countdown-text {
                        color: #667eea;
                        font-weight: 500;
                        margin-bottom: 1rem;
                        font-size: 0.95rem;
                    }

                    .countdown-number {
                        font-weight: 700;
                        color: #667eea;
                        background: linear-gradient(135deg, #667eea, #764ba2);
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                        background-clip: text;
                        font-size: 1.1rem;
                    }

                    .progress-container {
                        position: relative;
                        height: 6px;
                        background: rgba(102, 126, 234, 0.2);
                        border-radius: 10px;
                        overflow: hidden;
                    }

                    .progress-bar {
                        height: 100%;
                        background: linear-gradient(90deg, #667eea, #764ba2);
                        border-radius: 10px;
                        transition: width 1s ease;
                        position: relative;
                        overflow: hidden;
                    }

                    .progress-bar::before {
                        content: '';
                        position: absolute;
                        top: 0;
                        left: -100%;
                        width: 100%;
                        height: 100%;
                        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.6), transparent);
                        animation: progressShimmer 2s ease-in-out infinite;
                    }

                    @keyframes progressShimmer {
                        0% { left: -100%; }
                        100% { left: 100%; }
                    }

                    .login-button {
                        background: rgba(92, 79, 167, 1);
                        color: white;
                        border: none;
                        padding: 14px 32px;
                        border-radius: 50px;
                        font-weight: 600;
                        font-size: 1rem;
                        text-decoration: none;
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        transition: all 0.3s ease;
                        opacity: 0;
                        animation: fadeInUp 0.6s ease-out 1.5s both;
                    }

                    .login-button:hover {
                        transform: translateY(-2px);
                        box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
                        color: white;
                    }

                    .login-button:active {
                        transform: translateY(0);
                    }

                    @keyframes fadeInUp {
                        from {
                            opacity: 0;
                            transform: translateY(20px);
                        }
                        to {
                            opacity: 1;
                            transform: translateY(0);
                        }
                    }

              
                    @media (max-width: 576px) {
                        .success-card {
                            padding: 2rem 1.5rem;
                            margin: 0 10px;
                        }
                        
                        .success-title {
                            font-size: 1.5rem;
                        }
                        
                        .checkmark {
                            width: 80px;
                            height: 80px;
                        }
                        
                        .checkmark i {
                            font-size: 2rem;
                        }
                    }

          
                    @media (prefers-color-scheme: dark) {
                        .success-card {
                            background: rgba(30, 30, 30, 0.95);
                            border: 1px solid rgba(255, 255, 255, 0.1);
                        }
                        
                        .success-title {
                            color: #e2e8f0;
                        }
                        
                        .success-message {
                            color: #a0aec0;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="verification-container">
                    <div class="success-card">
                        <div class="checkmark-container">
                            <div class="checkmark">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                        
                        <h2 class="success-title">Email Verified Successfully!</h2>
                        <p class="success-message">Your email has been verified successfully. You can now access your account and enjoy all the features of MRIC Clinic.</p>
                        
                        <div class="countdown-section">
                            <p class="countdown-text">Redirecting to login page in <span class="countdown-number" id="countdown">5</span> seconds...</p>
                            <div class="progress-container">
                                <div class="progress-bar" id="progressBar" style="width: 100%"></div>
                            </div>
                        </div>
                        
                        <a href="login.php" class="login-button">
                            <i class="fas fa-sign-in-alt"></i>
                            Login Now
                        </a>
                    </div>
                </div>

                <script>
                    let seconds = 5;
                    const countdownElement = document.getElementById('countdown');
                    const progressBar = document.getElementById('progressBar');
                    const totalSeconds = 5;
                    
                    const countdown = setInterval(() => {
                        seconds--;
                        countdownElement.textContent = seconds;
                        
             
                        const progressPercent = (seconds / totalSeconds) * 100;
                        progressBar.style.width = progressPercent + '%';
                        
                        if (seconds <= 0) {
                            clearInterval(countdown);
                            window.location.href = 'login.php';
                        }
                    }, 1000);

                    
                    document.querySelector('.login-button').addEventListener('click', function(e) {
                        this.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            this.style.transform = '';
                        }, 150);
                    });
                </script>
            </body>
            </html>
            <?php
            exit();
        } else {
            $_SESSION['status'] = "Verification failed. Please try again or contact support.";
            $_SESSION['status_code'] = "error";
            header("Location: index.php");
            exit();
        }
    } else {

        $already_verified_query = "SELECT * FROM patient WHERE v_code = '$token' AND verification_status = 1 LIMIT 1";
        $already_verified_result = mysqli_query($con, $already_verified_query);
        
        if(mysqli_num_rows($already_verified_result) > 0) {
            $_SESSION['status'] = "Your email has already been verified. Please login.";
            $_SESSION['status_code'] = "info";
            header("Location: login.php");
            exit();
        } else {
            $_SESSION['status'] = "Invalid verification link. Please try registering again.";
            $_SESSION['status_code'] = "error";
            header("Location: register.php");
            exit();
        }
    }
} else {
    $_SESSION['status'] = "Invalid verification link.";
    $_SESSION['status_code'] = "error";
    header("Location: register.php");
    exit();
}
?>