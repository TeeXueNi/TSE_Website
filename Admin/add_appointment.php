<?php
    session_start();
    include "../dbconnection.php";

    if (!isset($_SESSION["Admin_ID"])) {
        header("location:pages-login.php");
        exit;
    }

    function generateQueueNumber($con, $doctorId, $appoDate) {
        $query = "SELECT queue_number FROM appointment 
                WHERE Doctor_ID = ? AND Appo_Date = ? AND del = 0
                ORDER BY queue_number DESC LIMIT 1";
        $stmt = $con->prepare($query);
        $stmt->bind_param("ss", $doctorId, $appoDate);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $lastQueue = $row['queue_number'];
            $number = (int)substr($lastQueue, 1);
            $nextNumber = $number + 1;
            $nextQueue = 'Q' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        } else {
            $nextQueue = 'Q0001';
        }
        
        return $nextQueue;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $patientId = $_POST["patient"];
        $doctorId = $_POST["doctor"];
        $appoDate = $_POST["appoDate"];
        $scheduleId = $_POST["schedule"];
        
        $queueNumber = generateQueueNumber($con, $doctorId, $appoDate);
        
        // Check if the schedule slot is already booked
        $checkSql = "SELECT 1 FROM appointment 
                    WHERE Doctor_ID = ? 
                    AND Appo_Date = ? 
                    AND Schedule_ID = ?
                    AND status != 'cancelled'
                    AND del = 0
                    LIMIT 1";
        $checkStmt = $con->prepare($checkSql);
        $checkStmt->bind_param("ssi", $doctorId, $appoDate, $scheduleId);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            $_SESSION["error_message"] = "This time slot is no longer available. Please choose another time.";
            header("Location: appointment.php");
            exit;
        }
        
        // Insert new appointment
        $insertSql = "INSERT INTO appointment 
                    (Patient_ID, Doctor_ID, Schedule_ID, Appo_Date, queue_number, status, del, reminded_status) 
                    VALUES (?, ?, ?, ?, ?, 'pending', 0, 'pending')";
        $insertStmt = $con->prepare($insertSql);
        $insertStmt->bind_param("sssis", $patientId, $doctorId, $scheduleId, $appoDate, $queueNumber);
        
        if ($insertStmt->execute()) {
            $timeSql = "SELECT starttime, endtime FROM schedule WHERE Schedule_ID = ?";
            $timeStmt = $con->prepare($timeSql);
            $timeStmt->bind_param("i", $scheduleId);
            $timeStmt->execute();
            $timeResult = $timeStmt->get_result();
            $timeData = $timeResult->fetch_assoc();
            
            $patientSql = "SELECT firstname, lastname, email FROM patient WHERE Patient_ID = ?";
            $patientStmt = $con->prepare($patientSql);
            $patientStmt->bind_param("i", $patientId);
            $patientStmt->execute();
            $patientResult = $patientStmt->get_result();
            $patientData = $patientResult->fetch_assoc();
            
            $doctorSql = "SELECT name FROM doctor WHERE Doctor_ID = ?";
            $doctorStmt = $con->prepare($doctorSql);
            $doctorStmt->bind_param("s", $doctorId);
            $doctorStmt->execute();
            $doctorResult = $doctorStmt->get_result();
            $doctorData = $doctorResult->fetch_assoc();
            
            sendAppointmentConfirmationEmail(
                $patientData['email'], 
                $patientData, 
                $doctorData, 
                $appoDate, 
                $timeData,
                $queueNumber
            );
            
            $_SESSION["success_message"] = "Appointment created successfully! Queue number: " . $queueNumber;
        } else {
            $_SESSION["error_message"] = "Error creating appointment: " . $con->error;
        }
        
        header("Location: appointment.php");
        exit;
    }

    function sendAppointmentConfirmationEmail($to, $patient, $doctor, $date, $time, $queueNumber) {
        $subject = "Appointment Confirmation";
        $message = "
        <html>
        <head>
            <title>Appointment Confirmation</title>
        </head>
        <body>
            <h2>Your Appointment Details</h2>
            <p>Dear " . htmlspecialchars($patient['firstname']) . ",</p>
            <p>Your appointment has been scheduled successfully.</p>
            <p><strong>Details:</strong></p>
            <ul>
                <li>Doctor: Dr. " . htmlspecialchars($doctor['name']) . "</li>
                <li>Date: " . htmlspecialchars($date) . "</li>
                <li>Time: " . date('h:i A', strtotime($time['starttime'])) . " - " . date('h:i A', strtotime($time['endtime'])) . "</li>
                <li>Queue Number: " . htmlspecialchars($queueNumber) . "</li>
            </ul>
            <p>Please arrive 15 minutes before your scheduled time.</p>
            <p>Best regards,<br>Clinic Management Team</p>
        </body>
        </html>
        ";
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= 'From: clinic@example.com' . "\r\n";
        
        mail($to, $subject, $message, $headers);
    }
?>