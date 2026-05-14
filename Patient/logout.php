<?php
session_start();


$user_name = "";
if(isset($_SESSION['patient_firstname'])) {
    $user_name = $_SESSION['patient_firstname'];
}


function destroySession() {

    $_SESSION = array();

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    session_destroy();
}


function removeRememberMeCookie() {
    if(isset($_COOKIE['remember_patient'])) {
        setcookie('remember_patient', '', time() - 3600, '/');
        unset($_COOKIE['remember_patient']);
    }
}


$logout_success = false;
$redirect_delay = 5; // seconds

try {

    removeRememberMeCookie();
    

    destroySession();
    
    $logout_success = true;
    
} catch(Exception $e) {
    // Log error but still proceed with logout
    error_log("Logout error: " . $e->getMessage());
    $logout_success = true; // Still show success to user
}


if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    header('Content-Type: application/json');
    echo json_encode(['success' => $logout_success, 'message' => 'Logged out successfully']);
    exit();
}


if(isset($_GET['confirm']) && $_GET['confirm'] == '1') {

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Healthcare Portal</title>
    <link rel="stylesheet" href="css/logout.css">
</head>
<body>
    <div class="logout-container">
        <?php if($logout_success): ?>
            <!-- Logout Successful -->
            <div class="logout-icon success-icon">✓</div>
            <h1>Logout Successful</h1>
            <div class="logout-message">
                <?php if(!empty($user_name)): ?>
                    Goodbye, <span class="user-name"><?php echo htmlspecialchars($user_name); ?></span>!<br>
                <?php endif; ?>
                You have been successfully logged out from your account.
            </div>
            
            <div class="countdown">
                <div class="countdown-text">Redirecting to home page in:</div>
                <div class="countdown-timer" id="countdown"><?php echo $redirect_delay; ?></div>
            </div>
            
            <div class="action-buttons">
                <a href="login.php" class="btn btn-primary">Login Again</a>
                <a href="register.php" class="btn btn-secondary">Sign Up</a>
            </div>
            
        <?php else: ?>
            <!-- Logout Confirmation -->
            <div class="logout-icon">👋</div>
            <h1>Confirm Logout</h1>
            <div class="logout-message">
                <?php if(!empty($user_name)): ?>
                    Hi <span class="user-name"><?php echo htmlspecialchars($user_name); ?></span>,<br>
                <?php endif; ?>
                Are you sure you want to logout from your account?
            </div>
            
            <div class="action-buttons">
                <button onclick="confirmLogout()" class="btn btn-primary" id="logoutBtn">
                    Yes, Logout
                </button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
            
            <div class="loading" id="loading">
                <div class="spinner"></div>
                <p style="margin-top: 15px; color: #666;">Logging out...</p>
            </div>
        <?php endif; ?>
        
        <div class="footer-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
        </div>
    </div>

    <script>
        <?php if($logout_success): ?>
            // Auto redirect countdown
            let timeLeft = <?php echo $redirect_delay; ?>;
            const countdownElement = document.getElementById('countdown');
            
            const countdownTimer = setInterval(function() {
                timeLeft--;
                countdownElement.textContent = timeLeft;
                
                if(timeLeft <= 0) {
                    clearInterval(countdownTimer);
                    window.location.href = 'index.php';
                }
            }, 1000);
            
        <?php else: ?>
            // Logout confirmation
            function confirmLogout() {
                const logoutBtn = document.getElementById('logoutBtn');
                const loading = document.getElementById('loading');
                
                // Show loading state
                logoutBtn.style.display = 'none';
                loading.style.display = 'block';
                
                // Perform logout
                setTimeout(function() {
                    window.location.href = 'logout.php?confirm=1';
                }, 1000);
            }
            
            // Handle browser back button
            window.addEventListener('pageshow', function(event) {
                if (event.persisted) {
                    window.location.reload();
                }
            });
        <?php endif; ?>
        
        // Prevent going back to previous page after logout
        if(window.location.search.includes('logout=success')) {
            history.replaceState(null, null, 'login.php');
        }
    </script>
</body>
</html>