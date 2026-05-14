<?php
    session_start();
    include "../dbconnection.php";

    if (!isset($_SESSION["Admin_Name"])) {
    header("location:pages-login.php");
    exit;
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $scheduleId = $_POST['schedule_id'];
        $doctorId = $_POST['doctor'];
        $starttime = $_POST['starttime'];
        $endtime = $_POST['endtime'];
        
        $updateQuery = "UPDATE schedule 
                    SET Doctor_ID = '$doctorId', 
                        starttime = '$starttime', 
                        endtime = '$endtime' 
                    WHERE Schedule_ID = $scheduleId";
        
        if (mysqli_query($con, $updateQuery)) {
            $_SESSION['success'] = "Schedule updated successfully!";
        } else {
            $_SESSION['error'] = "Error updating schedule: " . mysqli_error($con);
        }
        
        header("Location: schedule.php");
        exit;
    }
?>