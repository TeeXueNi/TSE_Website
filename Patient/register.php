<?php
session_start();

$show_popup = false;
$popup_message = '';
$popup_title = 'Registration Error'; // Default title
unset($_SESSION['start_email']);
if (isset($_SESSION['status']) && isset($_SESSION['status_code'])) {
    if ($_SESSION['status_code'] === 'error') {
        $show_popup = true;
        $popup_message = $_SESSION['status'];
        
    
        if (isset($_SESSION['error_count']) && $_SESSION['error_count'] > 1) {
            $popup_title = 'Multiple Fields Already Exist';
        } else {
        
            if (strpos($_SESSION['status'], 'Email') !== false) {
                $popup_title = 'Email Already Exists';
            } elseif (strpos($_SESSION['status'], 'IC/Passport') !== false) {
                $popup_title = 'IC/Passport Already Exists';
            } elseif (strpos($_SESSION['status'], 'Phone') !== false) {
                $popup_title = 'Phone Number Already Exists';
            }
        }
    }

    unset($_SESSION['status']);
    unset($_SESSION['status_code']);
    unset($_SESSION['error_count']);
    unset($_SESSION['error_types']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="css/register.css">
    <title>Patient Registration Form</title>
    <style>
        /* Additional styles for single page layout */
        .form.second {
            display: block !important;
        }
        
        .form {
            margin-bottom: 30px;
        }
        
        .nextBtn {
            display: none !important;
        }
        
        .backBtn {
            display: none !important;
        }
        
        .submitBtn {
            width: 100%;
            margin-top: 20px;
        }
        
        .buttons {
            justify-content: center;
        }
        
    </style>
</head>
<body>
    <!-- Error Popup Modal -->
    <div id="errorPopup" class="popup-overlay">
        <div class="popup-modal">
            <div class="popup-icon">
                <i class="uil uil-exclamation-triangle"></i>
            </div>
            <div class="popup-title" id="popupTitle">Registration Error</div>
            <div class="popup-message" id="popupMessage">
                An error occurred during registration. Please try again.
            </div>
            <div class="tryagainbtn"><button class="popup-button" onclick="closePopup()">Try Again</button></div>
        </div>
    </div>

    <div class="container">
        <div class="brand">
            <div class="logo">
                <a href="index.php"><img src="https://mrichealthcare.com/wp-content/uploads/2025/03/MRIC-Healthcare-Logo.svg" class="bricks-site-logo css-filter" alt="My Blog" loading="eager" decoding="async"></a>
            </div>
        </div>
        <header>Patient Registration</header>

        <form id="registrationForm" action="store_register.php" method="POST">
            <!-- Personal Information Section -->
            <div class="form first">
                <div class="details personal">
                    <span class="title">Personal Information</span>

                    <div class="fields">
                        <div class="input-field">
                            <label>First Name *</label>
                            <input type="text" name="firstname" id="firstname" placeholder="Enter your first name" required>
                            <span class="error-message" id="firstname-error"></span>
                        </div>

                        <div class="input-field">
                            <label>Last Name *</label>
                            <input type="text" name="lastname" id="lastname" placeholder="Enter your last name" required>
                            <span class="error-message" id="lastname-error"></span>
                        </div>

                        <div class="input-field">
                            <label>Age *</label>
                            <input type="number" name="age" id="age" placeholder="Enter your age" min="1" max="150" required>
                            <span class="error-message" id="age-error"></span>
                        </div>

                        <div class="input-field">
                            <label>Phone Number *</label>
                            <input type="tel" name="phonenumber" id="phonenumber" placeholder="Enter phone number" required>
                            <span class="error-message" id="phonenumber-error"></span>
                        </div>

                        <div class="input-field">
                            <label>Email *</label>
                            <input type="email" name="email" id="email" placeholder="Enter your email" required>
                            <span class="error-message" id="email-error"></span>
                        </div>

                        <div class="input-field">
                            <label>Gender *</label>
                            <select name="gender" id="gender" required>
                                <option value="">Select gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                            <span class="error-message" id="gender-error"></span>
                        </div>

                        <div class="input-field">
                            <label>Password *</label>
                            <div class="password-container">
                                <input type="password" name="password" id="password" placeholder="Enter password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                    <i class="uil uil-eye-slash" id="password-icon"></i>
                                </button>
                            </div>
                            <span class="error-message" id="password-error"></span>
                        </div>

                        <div class="input-field">
                            <label>Confirm Password *</label>
                            <div class="password-container">
                                <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm your password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">
                                    <i class="uil uil-eye-slash" id="confirm_password-icon"></i>
                                </button>
                            </div>
                            <span class="error-message" id="confirm_password-error"></span>
                        </div>

                        <div class="input-field">
                            <label>IC/Passport Number *</label>
                            <input type="text" name="ic_passport" id="ic_passport" placeholder="Enter IC or Passport number" required>
                            <span class="error-message" id="ic_passport-error"></span>
                        </div>

                        <div class="input-field">
                            <label>Ethnicity *</label>
                            <select name="ethnicity" id="ethnicity" required>
                                <option value="">Select ethnicity</option>
                                <option value="Malay">Malay</option>
                                <option value="Chinese">Chinese</option>
                                <option value="Indian">Indian</option>
                                <option value="Bumiputera Sabah">Bumiputera Sabah</option>
                                <option value="Bumiputera Sarawak">Bumiputera Sarawak</option>
                                <option value="Other Bumiputera Sabah">Other Bumiputera Sabah</option>
                                <option value="Other Bumiputera Sarawak">Other Bumiputera Sarawak</option>
                                <option value="Orang Asli">Orang Asli</option>
                                <option value="Bajau">Bajau</option>
                                <option value="Kadazan">Kadazan</option>
                                <option value="Kadazan Dusun">Kadazan Dusun</option>
                                <option value="Murut">Murut</option>
                                <option value="Malay Sarawak">Malay Sarawak</option>
                                <option value="Melanau">Melanau</option>
                                <option value="Kadayan">Kadayan</option>
                                <option value="Iban">Iban</option>
                                <option value="Bidayuh">Bidayuh</option>
                                <option value="Others">Others</option>
                            </select>
                            <span class="error-message" id="ethnicity-error"></span>
                        </div>
                        <div class="details address">

                            <div class="fields">
                                <div class="input-field full-width">
                                    <label>Address Line 1 *</label>
                                    <input type="text" name="address1" id="address1" placeholder="Enter your address" required>
                                    <span class="error-message" id="address1-error"></span>
                                </div>

                                <div class="input-field full-width">
                                    <label>Address Line 2</label>
                                    <input type="text" name="address2" id="address2" placeholder="Enter additional address (optional)">
                                    <span class="error-message" id="address2-error"></span>
                                </div>

                                <div class="input-field">
                                    <label>Postcode *</label>
                                    <input type="text" name="postcode" id="postcode" placeholder="Enter postcode" required>
                                    <span class="error-message" id="postcode-error"></span>
                                </div>

                                <div class="input-field">
                                    <label>State *</label>
                                    <select name="state" id="state" required>
                                        <option value="">Select state</option>
                                        <option value="Johor">Johor</option>
                                        <option value="Kedah">Kedah</option>
                                        <option value="Kelantan">Kelantan</option>
                                        <option value="Kuala Lumpur">Kuala Lumpur</option>
                                        <option value="Labuan">Labuan</option>
                                        <option value="Melaka">Melaka</option>
                                        <option value="Negeri Sembilan">Negeri Sembilan</option>
                                        <option value="Pahang">Pahang</option>
                                        <option value="Penang">Penang</option>
                                        <option value="Perak">Perak</option>
                                        <option value="Perlis">Perlis</option>
                                        <option value="Putrajaya">Putrajaya</option>
                                        <option value="Sabah">Sabah</option>
                                        <option value="Sarawak">Sarawak</option>
                                        <option value="Selangor">Selangor</option>
                                        <option value="Terengganu">Terengganu</option>
                                    </select>
                                    <span class="error-message" id="state-error"></span>
                                </div>
                            </div>

                            <div class="buttons">
                                <button type="submit" class="submitBtn">
                                    <span class="btnText">Register</span>
                                    <i class="uil uil-check-circle"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <!-- Login Link Section -->
        <div class="login-link">
            <p>Already have an account? <a href="login.php">Sign in here</a></p>
        </div>
    </div>

    <script>
    
        function togglePassword(fieldId) {
            const passwordField = document.getElementById(fieldId);
            const passwordIcon = document.getElementById(fieldId + '-icon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                passwordIcon.className = 'uil uil-eye';
            } else {
                passwordField.type = 'password';
                passwordIcon.className = 'uil uil-eye-slash';
            }
        }
        
    
        function showPopup() {
            document.getElementById('errorPopup').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closePopup() {
            document.getElementById('errorPopup').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

    
        document.getElementById('errorPopup').addEventListener('click', function(e) {
            if (e.target === this) {
                closePopup();
            }
        });

    
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePopup();
            }
        });

    
        window.addEventListener('DOMContentLoaded', function() {
            <?php if ($show_popup): ?>
            
                document.getElementById('popupTitle').textContent = '<?php echo addslashes($popup_title); ?>';
                document.getElementById('popupMessage').textContent = '<?php echo addslashes($popup_message); ?>';
                showPopup();
            <?php endif; ?>
        });
        
    </script>
    <script src="js/registerForm.js"></scrip
</body>
</html>