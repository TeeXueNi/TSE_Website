<?php
session_start();
include("../dbconnection.php");

if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

$appo_id = $_GET['appo_id'] ?? null;

if (!$appo_id) {
    die("Invalid appointment ID.");
}

// Get appointment details
$sql = "SELECT a.*, d.name AS doctor_name, s.starttime, s.endtime 
        FROM appointment a 
        JOIN doctor d ON a.Doctor_ID = d.Doctor_ID 
        JOIN schedule s ON a.Schedule_ID = s.Schedule_ID 
        WHERE a.Appo_ID = ? AND a.Patient_ID = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("si", $appo_id, $_SESSION['patient_id']);
$stmt->execute();
$appointment = $stmt->get_result()->fetch_assoc();

if (!$appointment) {
    die("Appointment not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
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
    <link rel="stylesheet" href="css/style.css">
    <style>
        h1 {
            font-size: 25px;
            font-weight: bold;
            color: #5C4FA7;
            margin: 0;
            padding: 0;  
        }
        .confirmation-card {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .success-icon {
            font-size: 4rem;
            color: #52c41a;
            margin-bottom: 1rem;
        }
        .appointment-btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-confirm {
            padding: 12px 30px;
            background: #5C4FA7;
            color: white !important;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s;
            flex: 1;
        }

        .btn-confirm:hover {
            background: #44399b;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(92, 79, 167, 0.3);
        }

        .btn-cancel {
            padding: 12px 30px;
            background: #f0f0f0;
            color: #5C4FA7;
            border: 1px solid #e0e0e0;
            border-radius: 30px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s;
            flex: 1;
            text-align: center;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background: #e0e0e0;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .appointment-container {
                padding: 1.5rem;
                margin: 1rem;
            }
            
            .appointment-btn-group {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .appointment-header h1 {
                font-size: 20px;
            }
            
            .appointment-section h2 {
                font-size: 16px;
            }
            
            .info-item {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>
    
    <div class="confirmation-card">
        <div class="success-icon">✓</div>
        <h1>Appointment Confirmed!</h1>
        <p>Your appointment has been successfully booked.</p>
        
        <div class="appointment-details">
            <p><strong>Appointment ID:</strong> <?= $appointment['Appo_ID'] ?></p>
            <p><strong>Doctor:</strong> Dr. <?= $appointment['doctor_name'] ?></p>
            <p><strong>Date:</strong> <?= $appointment['Appo_Date'] ?></p>
            <p><strong>Time:</strong> <?= date('h:i A', strtotime($appointment['starttime'])) ?> - <?= date('h:i A', strtotime($appointment['endtime'])) ?></p>
            <p><strong>Queue Number:</strong> <?= $appointment['queue_number'] ?></p>
            <p><strong>Status:</strong> <span style="color: #faad14;"><?= ucfirst($appointment['status']) ?></span></p>
        </div>
        
        <div class="appointment-btn-group">
            <a href="my_appointments.php" class="btn-confirm">My Appointments</a>
            <a href="index.php" class="btn-cancel">Back to Home</a>
        </div>
    </div>
    
    <!-- Footer Area -->
    <div id="footer"></div>
    <!--/ End Footer Area -->
    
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