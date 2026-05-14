<?php
session_start();
include("../dbconnection.php");

if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: my_appointments.php");
    exit();
}

$appo_id = $_POST['appo_id'] ?? null;
$patient_id = $_SESSION['patient_id'];

if (!$appo_id) {
    header("Location: my_appointments.php?error=invalid_request");
    exit();
}

// Verify appointment belongs to patient and is pending
$sql = "SELECT * FROM appointment 
        WHERE Appo_ID = ? AND Patient_ID = ? AND status = 'pending'";
$stmt = $con->prepare($sql);
$stmt->bind_param("si", $appo_id, $patient_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: my_appointments.php?error=invalid_appointment");
    exit();
}

// Mark appointment as cancelled
$sql = "UPDATE appointment SET status = 'cancelled' WHERE Appo_ID = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $appo_id);

if ($stmt->execute()) {
    header("Location: my_appointments.php?cancel_success=1");
} else {
    die("Error updating appointment: " . $stmt->error);
}
exit();