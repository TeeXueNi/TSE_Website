<?php
    session_start();
    include "../dbconnection.php";

    if (!isset($_SESSION["Admin_Name"])) {
        die("Unauthorized access");
    }

    if (isset($_GET['id'])) {
        $appointmentId = $con->real_escape_string($_GET['id']);
        
        $query = "SELECT a.*, p.firstname as patient_fname, p.lastname as patient_lname, 
                d.name as doctor_name, s.starttime, s.endtime
                FROM appointment a
                JOIN patient p ON a.Patient_ID = p.Patient_ID
                JOIN doctor d ON a.Doctor_ID = d.Doctor_ID
                JOIN schedule s ON a.Schedule_ID = s.Schedule_ID
                WHERE a.Appo_ID = '$appointmentId'";
        
        $result = $con->query($query);
        
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $statusClass = 'status-' . $row['status'];
            
            echo "<div class='row mb-3'>";
            echo "<div class='col-md-4'><strong>Appointment ID:</strong></div>";
            echo "<div class='col-md-8'>{$row['Appo_ID']}</div>";
            echo "</div>";
            
            echo "<div class='row mb-3'>";
            echo "<div class='col-md-4'><strong>Date & Time:</strong></div>";
            echo "<div class='col-md-8'>" . date('l, d F Y', strtotime($row['Appo_Date'])) . "<br>" . 
                date('h:i A', strtotime($row['starttime'])) . " - " . 
                date('h:i A', strtotime($row['endtime'])) . "</div>";
            echo "</div>";
            
            echo "<div class='row mb-3'>";
            echo "<div class='col-md-4'><strong>Patient:</strong></div>";
            echo "<div class='col-md-8'>{$row['patient_fname']} {$row['patient_lname']}</div>";
            echo "</div>";
            
            echo "<div class='row mb-3'>";
            echo "<div class='col-md-4'><strong>Doctor:</strong></div>";
            echo "<div class='col-md-8'>{$row['doctor_name']}</div>";
            echo "</div>";
            
            echo "<div class='row mb-3'>";
            echo "<div class='col-md-4'><strong>Queue Number:</strong></div>";
            echo "<div class='col-md-8'>{$row['queue_number']}</div>";
            echo "</div>";
            
            echo "<div class='row mb-3'>";
            echo "<div class='col-md-4'><strong>Status:</strong></div>";
            echo "<div class='col-md-8'><span class='badge {$statusClass}'>" . ucfirst($row['status']) . "</span></div>";
            echo "</div>";
        } else {
            echo "<div class='alert alert-danger'>Appointment not found</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Invalid request</div>";
    }
?>