<?php
    session_start();
    include "../dbconnection.php";

    if (!isset($_SESSION["Admin_ID"])) {
        die(json_encode(['error' => 'Unauthorized']));
    }

    $doctorId = $_GET['doctor'] ?? '';
    $date = $_GET['date'] ?? '';

    if (empty($doctorId) || empty($date)) {
        die(json_encode(['error' => 'Missing parameters']));
    }

    $scheduleQuery = "SELECT s.Schedule_ID, s.starttime, s.endtime 
                    FROM schedule s 
                    WHERE s.Doctor_ID = ?";
    $stmt = $con->prepare($scheduleQuery);
    $stmt->bind_param("s", $doctorId);
    $stmt->execute();
    $result = $stmt->get_result();

    $availableSlots = [];
    while ($slot = $result->fetch_assoc()) {
        $bookingQuery = "SELECT 1 FROM appointment 
                        WHERE Doctor_ID = ? 
                        AND Appo_Date = ? 
                        AND Schedule_ID = ?
                        AND status != 'cancelled'
                        AND del = 0";
        $bookingStmt = $con->prepare($bookingQuery);
        $bookingStmt->bind_param("ssi", $doctorId, $date, $slot['Schedule_ID']);
        $bookingStmt->execute();
        $bookingResult = $bookingStmt->get_result();
        
        $slot['available'] = ($bookingResult->num_rows === 0);
        $availableSlots[] = $slot;
    }

    header('Content-Type: application/json');
    echo json_encode($availableSlots);
?>