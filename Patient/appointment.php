<?php
session_start();
include("../dbconnection.php");

// Check if user is logged in
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

$schedule_id = $_GET['schedule_id'] ?? null;
$appointment_date = $_GET['date'] ?? null;

// Validate parameters
if (!$schedule_id || !$appointment_date) {
    die("Invalid request parameters.");
}

// Get schedule details
$sql = "SELECT s.*, d.Doctor_ID, d.name AS doctor_name 
        FROM schedule s 
        JOIN doctor d ON s.Doctor_ID = d.Doctor_ID 
        WHERE s.Schedule_ID = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $schedule_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Invalid schedule.");
}

$schedule = $result->fetch_assoc();
$doctor_name = $schedule['doctor_name'];
$start_time = $schedule['starttime'];
$end_time = $schedule['endtime'];

// Get patient details
$patient_id = $_SESSION['patient_id'];
$sql = "SELECT * FROM patient WHERE Patient_ID = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();

// Add this check after fetching patient
if (!$patient) {
    // Handle missing patient - redirect to login
    session_destroy();
    header("Location: login.php");
    exit();
}

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // IMPORTANT: Check if slot is still available before booking
    // This prevents double booking and accounts for cancelled appointments
    $checkAvailabilitySql = "SELECT COUNT(*) as booked FROM appointment 
                            WHERE Schedule_ID = ? AND Appo_Date = ? AND Doctor_ID = ? 
                            AND status != 'cancelled' AND del = 0";
    $checkStmt = $con->prepare($checkAvailabilitySql);
    $checkStmt->bind_param("iss", $schedule_id, $appointment_date, $schedule['Doctor_ID']);
    $checkStmt->execute();
    $availabilityResult = $checkStmt->get_result();
    $availabilityRow = $availabilityResult->fetch_assoc();
    
    // If slot is already booked, redirect with error
    if ($availabilityRow['booked'] > 0) {
        header("Location: doctor_available.php?d_id=" . $schedule['Doctor_ID'] . "&error=slot_taken");
        exit();
    }
    
    // Check if patient already has an appointment for the same date and time
    $duplicateCheckSql = "SELECT COUNT(*) as duplicate FROM appointment 
                         WHERE Patient_ID = ? AND Appo_Date = ? AND Schedule_ID = ? 
                         AND status != 'cancelled' AND del = 0";
    $duplicateStmt = $con->prepare($duplicateCheckSql);
    $duplicateStmt->bind_param("isi", $patient_id, $appointment_date, $schedule_id);
    $duplicateStmt->execute();
    $duplicateResult = $duplicateStmt->get_result();
    $duplicateRow = $duplicateResult->fetch_assoc();
    
    if ($duplicateRow['duplicate'] > 0) {
        header("Location: doctor_available.php?d_id=" . $schedule['Doctor_ID'] . "&error=duplicate_booking");
        exit();
    }
    
    // Generate queue number
    $queue_prefix = "Q";

    // Count how many ACTIVE appointments already exist for the selected date
    // Only count non-cancelled, non-deleted appointments
    $sql = "SELECT COUNT(*) AS count FROM appointment 
            WHERE Appo_Date = ? AND status != 'cancelled' AND del = 0";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $appointment_date);
    $stmt->execute();
    $count_result = $stmt->get_result()->fetch_assoc();

    // Add 1 to the count to get the next queue number
    $next_number = $count_result['count'] + 1;

    // Format the number with leading zeros to make it 4 digits
    $queue_number = $queue_prefix . str_pad($next_number, 4, '0', STR_PAD_LEFT);

    // Insert appointment - Remove Appo_ID from INSERT (let it auto-increment)
    $sql = "INSERT INTO appointment 
            (Patient_ID, Doctor_ID, Schedule_ID, Appo_Date, queue_number, status, del) 
            VALUES (?, ?, ?, ?, ?, 'pending', 0)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("isiss", 
        $patient_id,
        $schedule['Doctor_ID'],
        $schedule_id,
        $appointment_date,
        $queue_number
    );

    if ($stmt->execute()) {
        // Get the auto-generated appointment ID
        $appo_id = $con->insert_id;
        header("Location: booking_confirmation.php?appo_id=$appo_id");
        exit();
    } else {
        $error = "Booking failed: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Appointment - MRIC Clinic</title>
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
    
    <script src="js/load_headfoot.js"></script>
    <script src="https://kit.fontawesome.com/a1e9f5a896.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/appointment.css">
</head>
<body>
    <?php include('header.php'); ?>
    
    <div class="appointment-container">
        <div class="appointment-header">
            <h1>Confirm Appointment</h1>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <div class="appointment-section">
            <h2>Appointment Details</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Doctor</div>
                    <div><?= htmlspecialchars($doctor_name) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Date</div>
                    <div><?= htmlspecialchars($appointment_date) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Time</div>
                    <div><?= date('h:i A', strtotime($start_time)) ?> - <?= date('h:i A', strtotime($end_time)) ?></div>
                </div>
            </div>
        </div>
        
        <div class="appointment-section">
            <h2>Your Information</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Full Name</div>
                    <div><?= htmlspecialchars($patient['firstname'] . ' ' . $patient['lastname']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">IC Number</div>
                    <div><?= htmlspecialchars($patient['IC']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Age</div>
                    <div><?= $patient['age'] ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Gender</div>
                    <div><?= $patient['gender'] ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Phone</div>
                    <div><?= $patient['phonenumber'] ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div><?= $patient['email'] ?></div>
                </div>
            </div>
        </div>
        
        <form method="POST">
            <div class="appointment-btn-group">
                <button type="submit" class="btn-confirm">Confirm Booking</button>
                <a href="available.php?d_id=<?= $schedule['Doctor_ID'] ?>" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
    
    <div id="footer"></div>

    <!-- jquery Min JS -->
        <script src="js/jquery.min.js"></script>
		<!-- jquery Migrate JS -->
		<script src="js/jquery-migrate-3.0.0.js"></script>
		<!-- jquery Ui JS -->
		<script src="js/jquery-ui.min.js"></script>
		<!-- Easing JS -->
        <script src="js/easing.js"></script>
		<!-- Color JS -->
		<script src="js/colors.js"></script>
		<!-- Popper JS -->
		<script src="js/popper.min.js"></script>
		<!-- Bootstrap Datepicker JS -->
		<script src="js/bootstrap-datepicker.js"></script>
		<!-- Jquery Nav JS -->
        <script src="js/jquery.nav.js"></script>
		<!-- Slicknav JS -->
		<script src="js/slicknav.min.js"></script>
		<!-- ScrollUp JS -->
        <script src="js/jquery.scrollUp.min.js"></script>
		<!-- Niceselect JS -->
		<script src="js/niceselect.js"></script>
		<!-- Tilt Jquery JS -->
		<script src="js/tilt.jquery.min.js"></script>
		<!-- Owl Carousel JS -->
        <script src="js/owl-carousel.js"></script>
		<!-- counterup JS -->
		<script src="js/jquery.counterup.min.js"></script>
		<!-- Steller JS -->
		<script src="js/steller.js"></script>
		<!-- Wow JS -->
		<script src="js/wow.min.js"></script>
		<!-- Magnific Popup JS -->
		<script src="js/jquery.magnific-popup.min.js"></script>
		<!-- Counter Up CDN JS -->
		<script src="http://cdnjs.cloudflare.com/ajax/libs/waypoints/2.0.3/waypoints.min.js"></script>
		<!-- Bootstrap JS -->
		<script src="js/bootstrap.min.js"></script>
		<!-- Main JS -->
		<script src="js/main.js"></script>
</body>
</html>