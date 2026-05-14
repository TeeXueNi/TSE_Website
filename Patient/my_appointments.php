<?php
session_start();
include("../dbconnection.php");
include("header.php");

if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];

// Fetch appointments
$sql = "SELECT a.Appo_ID, a.Appo_Date, a.queue_number, a.status, 
               s.starttime, s.endtime, d.name AS doctor_name 
        FROM appointment a 
        JOIN schedule s ON a.Schedule_ID = s.Schedule_ID 
        JOIN doctor d ON a.Doctor_ID = d.Doctor_ID 
        WHERE a.Patient_ID = ? 
        ORDER BY a.Appo_Date DESC, s.starttime DESC";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$appointments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Function to generate Google Calendar URL
function generateGoogleCalendarURL($appointment) {
    $title = "Medical Appointment with Dr. " . $appointment['doctor_name'];
    $startDateTime = $appointment['Appo_Date'] . ' ' . $appointment['starttime'];
    $endDateTime = $appointment['Appo_Date'] . ' ' . $appointment['endtime'];
    
    // Convert to Google Calendar format (YYYYMMDDTHHMMSS)
    $startFormatted = date('Ymd\THis', strtotime($startDateTime));
    $endFormatted = date('Ymd\THis', strtotime($endDateTime));

    $details = "Appointment Details:\n";
    $details .= "Doctor: Dr. " . $appointment['doctor_name'] . "\n";
    $details .= "Queue Number: " . $appointment['queue_number'] . "\n";
    $details .= "Appointment ID: " . $appointment['Appo_ID'] . "\n\n";

    $details .= "Please arrive 15 minutes early for check-in.";
    
    $url = "https://calendar.google.com/calendar/render?action=TEMPLATE";
    $url .= "&text=" . urlencode($title);
    $url .= "&dates=" . $startFormatted . "/" . $endFormatted;
    $url .= "&details=" . urlencode($details);
    $url .= "&location=" . urlencode("MRIC Clinic");  
    
    return $url;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments</title>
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
            font-size: 30px;
            font-weight: bold;
            color: #5C4FA7;
            margin: 0;
            padding: 0;            
        }
        h3 {
            line-height: 50px;
        }
        .container_app {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 2rem;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .appointment-card {
            border: 1px solid #e8e8e8;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            position: relative;
        }
        .status-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        .status-pending {
            background: #fffbe6;
            color: #faad14;
            border: 1px solid #ffe58f;
        }
        .status-completed {
            background: #f6ffed;
            color: #52c41a;
            border: 1px solid #b7eb8f;
        }
        .status-cancelled {
            background: #fff2f0;
            color: #ff4d4f;
            border: 1px solid #ffccc7;
        }
        .btn {
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-block;
            margin-top: 10px;
            margin-right: 10px;
        }
        .btn-cancel {
            background: #fff1f0;
            color: #f5222d;
            border: 1px solid #ffa39e;
        }
        .btn-cancel:hover {
            background: #ffccc7;
        }
        .btn-calendar {
            background: #e6f7ff;
            color: #1890ff;
            border: 1px solid #91d5ff;
        }
        .btn-calendar:hover {
            background: #bae7ff;
            text-decoration: none;
            color: #1890ff;
        }
        .btn-calendar i {
            margin-right: 5px;
        }
        .appointment-actions {
            margin-top: 15px;
        }
        .no-appointments {
            text-align: center;
            padding: 2rem;
            color: #999;
        }
        .alert {
            padding: 12px 20px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
        .alert i {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    
    <div class="container_app">
        <h1>My Appointments</h1><br>
        
        <?php if (isset($_GET['cancel_success'])): ?>
            <div class="alert alert-success" role="alert">
                <i class="fas fa-check-circle"></i> Your appointment has been successfully cancelled.
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-circle"></i> 
                <?php 
                if ($_GET['error'] === 'invalid_request') {
                    echo 'Invalid request. Please try again.';
                } elseif ($_GET['error'] === 'invalid_appointment') {
                    echo 'Invalid appointment or appointment cannot be cancelled.';
                } else {
                    echo 'An error occurred. Please try again.';
                }
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (count($appointments) > 0): ?>
            <?php foreach ($appointments as $app): ?>
                <div class="appointment-card">
                    <div class="status-badge status-<?= $app['status'] ?>">
                        <?= ucfirst($app['status']) ?>
                    </div>
                    
                    <h3>Appointment #<?= $app['Appo_ID'] ?></h3>
                    <p><strong>Date:</strong> <?= $app['Appo_Date'] ?></p>
                    <p><strong>Time:</strong> <?= date('h:i A', strtotime($app['starttime'])) ?> - <?= date('h:i A', strtotime($app['endtime'])) ?></p>
                    <p><strong>Doctor:</strong> Dr. <?= $app['doctor_name'] ?></p>
                    <p><strong>Queue Number:</strong> <?= $app['queue_number'] ?></p>
                    
                    <div class="appointment-actions">
                        <?php if ($app['status'] !== 'cancelled'): ?>
                            <!-- Add to Google Calendar Button -->
                            <a href="<?= generateGoogleCalendarURL($app) ?>" 
                               target="_blank" 
                               class="btn btn-calendar">
                                <i class="fab fa-google"></i>Add to Google Calendar
                            </a>
                        <?php endif; ?>
                        
                        <?php if ($app['status'] === 'pending'): ?>
                            <form action="cancel_appointment.php" method="post" style="display: inline-block;" onsubmit="return confirmCancel();">
                                <input type="hidden" name="appo_id" value="<?= $app['Appo_ID'] ?>">
                                <button type="submit" class="btn btn-cancel">Cancel Appointment</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-appointments">
                <p>You have no upcoming appointments.</p>
                <a href="doctors.php" class="btn">Book an Appointment</a>
            </div>
        <?php endif; ?>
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
    <script>
        function confirmCancel() {
            return confirm("Are you sure you want to cancel your appointment?");
        }
    </script>

</body>
</html>