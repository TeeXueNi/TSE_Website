<?php
session_start();
include "../dbconnection.php";
include("header.php");


if (!isset($_SESSION['patient_id'])) {
    header('Location: login.php');
    exit();
}
$patient_id = $_SESSION['patient_id'];


$show_popup = false;
$popup_message = '';
$popup_title = 'Profile Update';
$popup_type = 'success';

if (isset($_SESSION['profile_status']) && isset($_SESSION['profile_status_code'])) {
    $show_popup = true;
    $popup_message = $_SESSION['profile_status'];
    $popup_type = $_SESSION['profile_status_code'];
    
    if ($popup_type === 'success') {
        $popup_title = 'Profile Updated Successfully';
    } else {
        $popup_title = 'Profile Update Failed';
    }
    
    unset($_SESSION['profile_status']);
    unset($_SESSION['profile_status_code']);
}


$sql = "SELECT * FROM `patient` WHERE `patient_id` = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Nice Select CSS -->
    <link rel="stylesheet" href="css/nice-select.css">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- icofont CSS -->
    <link rel="stylesheet" href="css/icofont.css">
    <!-- Slicknav -->
    <link rel="stylesheet" href="css/slicknav.min.css">
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="css/owl-carousel.css">
    <!-- Datepicker CSS -->
    <link rel="stylesheet" href="css/datepicker.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="css/animate.min.css">
    <!-- Magnific Popup CSS -->
    <link rel="stylesheet" href="css/magnific-popup.css">
    
    <!-- Medipro CSS -->
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/profile.css">
    
    <script src="js/load_headfoot.js"></script>
    <script src="https://kit.fontawesome.com/a1e9f5a896.js" crossorigin="anonymous"></script>
    <title>My Profile - MRIC Healthcare</title>
    <style>


    </style>
</head>
<body>
    <!-- Success/Error Popup Modal -->
    <div id="statusPopup" class="popup-overlay">
        <div class="popup-modal">
            <div class="popup-icon">
                <i class="uil uil-check-circle" id="popupIconElement"></i>
            </div>
            <div class="popup-title" id="popupTitle">Profile Update</div>
            <div class="popup-message" id="popupMessage">
                Your profile has been updated successfully.
            </div>
            <div class="popup-btn-container">
                <button class="popup-button" onclick="closePopup()">Continue</button>
            </div>
        </div>
    </div>
    <div class="profile_container">
        <!-- Header Section -->
        <div class="profile-header">
            <div class="header-actions">
                <a href="index.php" class="btn back-btn">
                    <i class="uil uil-arrow-left"></i>
                    Back to Home
                </a>
            </div>
        </div>

        <div class="page-title">
            <h1><i class="uil uil-user-circle"></i> My Profile</h1>
            <p>Manage and update your personal information</p>
        </div>

        <div class="profile-form">

            <form id="profileForm" action="update_profile.php" method="POST">
                <!-- Personal Information Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3><i class="uil uil-user"></i> Personal Information</h3>
                        <p>Update your personal details below</p>
                    </div>

                    <div class="fields">
                        <div class="input-field">
                            <label>First Name *</label>
                            <input type="text" name="firstname" id="firstname" 
                                   value="<?php echo htmlspecialchars($row['firstname']); ?>" 
                                   placeholder="Enter your first name" required>
                            <span class="error-message" id="firstname-error"></span>
                        </div>

                        <div class="input-field">
                            <label>Last Name *</label>
                            <input type="text" name="lastname" id="lastname" 
                                   value="<?php echo htmlspecialchars($row['lastname']); ?>" 
                                   placeholder="Enter your last name" required>
                            <span class="error-message" id="lastname-error"></span>
                        </div>

                        <div class="input-field">
                            <label>Age *</label>
                            <input type="number" name="age" id="age" 
                                   value="<?php echo htmlspecialchars($row['age']); ?>" 
                                   placeholder="Enter your age" required min="1" max="150">
                            <span class="error-message" id="age-error"></span>
                        </div>

                        <div class="input-field">
                            <label>Gender *</label>
                            <select name="gender" id="gender" required>
                                <option value="">Select gender</option>
                                <option value="Male" <?php echo ($row['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($row['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                            </select>
                            <span class="error-message" id="gender-error"></span>
                        </div>

                        <div class="input-field">
                            <label>Ethnicity *</label>
                            <select name="ethnicity" id="ethnicity" required>
                                <option value="">Select ethnicity</option>
                                <option value="Malay" <?php echo ($row['ethnicity'] === 'Malay') ? 'selected' : ''; ?>>Malay</option>
                                <option value="Chinese" <?php echo ($row['ethnicity'] === 'Chinese') ? 'selected' : ''; ?>>Chinese</option>
                                <option value="Indian" <?php echo ($row['ethnicity'] === 'Indian') ? 'selected' : ''; ?>>Indian</option>
                                <option value="Bumiputera Sabah" <?php echo ($row['ethnicity'] === 'Bumiputera Sabah') ? 'selected' : ''; ?>>Bumiputera Sabah</option>
                                <option value="Bumiputera Sarawak" <?php echo ($row['ethnicity'] === 'Bumiputera Sarawak') ? 'selected' : ''; ?>>Bumiputera Sarawak</option>
                                <option value="Other Bumiputera Sabah" <?php echo ($row['ethnicity'] === 'Other Bumiputera Sabah') ? 'selected' : ''; ?>>Other Bumiputera Sabah</option>
                                <option value="Other Bumiputera Sarawak" <?php echo ($row['ethnicity'] === 'Other Bumiputera Sarawak') ? 'selected' : ''; ?>>Other Bumiputera Sarawak</option>
                                <option value="Orang Asli" <?php echo ($row['ethnicity'] === 'Orang Asli') ? 'selected' : ''; ?>>Orang Asli</option>
                                <option value="Bajau" <?php echo ($row['ethnicity'] === 'Bajau') ? 'selected' : ''; ?>>Bajau</option>
                                <option value="Kadazan" <?php echo ($row['ethnicity'] === 'Kadazan') ? 'selected' : ''; ?>>Kadazan</option>
                                <option value="Kadazan Dusun" <?php echo ($row['ethnicity'] === 'Kadazan Dusun') ? 'selected' : ''; ?>>Kadazan Dusun</option>
                                <option value="Murut" <?php echo ($row['ethnicity'] === 'Murut') ? 'selected' : ''; ?>>Murut</option>
                                <option value="Malay Sarawak" <?php echo ($row['ethnicity'] === 'Malay Sarawak') ? 'selected' : ''; ?>>Malay Sarawak</option>
                                <option value="Melanau" <?php echo ($row['ethnicity'] === 'Melanau') ? 'selected' : ''; ?>>Melanau</option>
                                <option value="Kadayan" <?php echo ($row['ethnicity'] === 'Kadayan') ? 'selected' : ''; ?>>Kadayan</option>
                                <option value="Iban" <?php echo ($row['ethnicity'] === 'Iban') ? 'selected' : ''; ?>>Iban</option>
                                <option value="Bidayuh" <?php echo ($row['ethnicity'] === 'Bidayuh') ? 'selected' : ''; ?>>Bidayuh</option>
                                <option value="Others" <?php echo ($row['ethnicity'] === 'Others') ? 'selected' : ''; ?>>Others</option>
                            </select>
                            <span class="error-message" id="ethnicity-error"></span>
                        </div>

                        <!-- Read-only Fields -->
                        <div class="input-field readonly">
                            <label>Email</label>
                            <input type="email" value="<?php echo htmlspecialchars($row['email']); ?>" readonly>
                            <small class="field-note">Email cannot be changed</small>
                        </div>

                        <div class="input-field readonly">
                            <label>Phone Number</label>
                            <input type="tel" value="<?php echo htmlspecialchars($row['phonenumber']); ?>" readonly>
                            <small class="field-note">Phone number cannot be changed</small>
                        </div>

                        <div class="input-field readonly">
                            <label>IC/Passport Number</label>
                            <input type="text" value="<?php echo htmlspecialchars($row['IC']); ?>" readonly>
                            <small class="field-note">IC/Passport cannot be changed</small>
                        </div>
                    </div>
                </div>

                <!-- Address Information Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3><i class="uil uil-map-marker"></i> Address Information</h3>
                        <p>Update your address details</p>
                    </div>

                    <div class="fields">
                        <div class="input-field full-width">
                            <label>Address Line 1 *</label>
                            <input type="text" name="address1" id="address1" 
                                   value="<?php echo htmlspecialchars($row['address1']); ?>" 
                                   placeholder="Enter your address" required>
                            <span class="error-message" id="address1-error"></span>
                        </div>

                        <div class="input-field full-width">
                            <label>Address Line 2</label>
                            <input type="text" name="address2" id="address2" 
                                   value="<?php echo htmlspecialchars($row['address2']); ?>" 
                                   placeholder="Enter additional address (optional)">
                            <span class="error-message" id="address2-error"></span>
                        </div>

                        <div class="input-field">
                            <label>Postcode *</label>
                            <input type="text" name="postcode" id="postcode" 
                                   value="<?php echo htmlspecialchars($row['postcode']); ?>" 
                                   placeholder="Enter postcode" required>
                            <span class="error-message" id="postcode-error"></span>
                        </div>

                        <div class="input-field">
                            <label>State *</label>
                            <select name="state" id="state" required>
                                <option value="">Select state</option>
                                <option value="Johor" <?php echo ($row['state'] === 'Johor') ? 'selected' : ''; ?>>Johor</option>
                                <option value="Kedah" <?php echo ($row['state'] === 'Kedah') ? 'selected' : ''; ?>>Kedah</option>
                                <option value="Kelantan" <?php echo ($row['state'] === 'Kelantan') ? 'selected' : ''; ?>>Kelantan</option>
                                <option value="Kuala Lumpur" <?php echo ($row['state'] === 'Kuala Lumpur') ? 'selected' : ''; ?>>Kuala Lumpur</option>
                                <option value="Labuan" <?php echo ($row['state'] === 'Labuan') ? 'selected' : ''; ?>>Labuan</option>
                                <option value="Melaka" <?php echo ($row['state'] === 'Melaka') ? 'selected' : ''; ?>>Melaka</option>
                                <option value="Negeri Sembilan" <?php echo ($row['state'] === 'Negeri Sembilan') ? 'selected' : ''; ?>>Negeri Sembilan</option>
                                <option value="Pahang" <?php echo ($row['state'] === 'Pahang') ? 'selected' : ''; ?>>Pahang</option>
                                <option value="Penang" <?php echo ($row['state'] === 'Penang') ? 'selected' : ''; ?>>Penang</option>
                                <option value="Perak" <?php echo ($row['state'] === 'Perak') ? 'selected' : ''; ?>>Perak</option>
                                <option value="Perlis" <?php echo ($row['state'] === 'Perlis') ? 'selected' : ''; ?>>Perlis</option>
                                <option value="Putrajaya" <?php echo ($row['state'] === 'Putrajaya') ? 'selected' : ''; ?>>Putrajaya</option>
                                <option value="Sabah" <?php echo ($row['state'] === 'Sabah') ? 'selected' : ''; ?>>Sabah</option>
                                <option value="Sarawak" <?php echo ($row['state'] === 'Sarawak') ? 'selected' : ''; ?>>Sarawak</option>
                                <option value="Selangor" <?php echo ($row['state'] === 'Selangor') ? 'selected' : ''; ?>>Selangor</option>
                                <option value="Terengganu" <?php echo ($row['state'] === 'Terengganu') ? 'selected' : ''; ?>>Terengganu</option>
                            </select>
                            <span class="error-message" id="state-error"></span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-actions">
                    <button type="submit" class="btn save-btn">
                        <i class="uil uil-save"></i>
                        <span class="btnText">Save Changes</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div id="footer">

    </div>

    <script src="js/profile.js"></script>
    <script>
        function showPopup() {
            document.getElementById('statusPopup').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closePopup() {
            document.getElementById('statusPopup').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        document.getElementById('statusPopup').addEventListener('click', function(e) {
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
                
                const iconElement = document.getElementById('popupIconElement');
                const popup = document.querySelector('.popup-modal');
                
                <?php if ($popup_type === 'success'): ?>
                    iconElement.className = 'uil uil-check-circle';
                    popup.classList.add('success');
                <?php else: ?>
                    iconElement.className = 'uil uil-exclamation-triangle';
                    popup.classList.add('error');
                <?php endif; ?>
                
                showPopup();
            <?php endif; ?>
            
        });

    </script>
</body>
</html>