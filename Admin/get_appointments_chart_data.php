<?php
    session_start();
    include "../dbconnection.php";

    if (!isset($_SESSION["Admin_Name"])) {
        die("Unauthorized access");
    }

    // Get data for 3 days before today, today, and 3 days after today
    $labels = [];
    $pendingData = [];
    $completedData = [];
    $cancelledData = [];

    for ($i = -3; $i <= 3; $i++) {
        $date = date('Y-m-d', strtotime("$i days"));
        
        if ($i == 0) {
            $labels[] = '' . date('M j') . '';
        } else {
            $labels[] = date('M j', strtotime($date));
        }
        
        // Pending appointments
        $stmt = $con->prepare("SELECT COUNT(*) FROM appointment WHERE Appo_Date = ? AND status = 'pending'");
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $pendingData[] = $stmt->get_result()->fetch_row()[0];
        
        // Completed appointments
        $stmt = $con->prepare("SELECT COUNT(*) FROM appointment WHERE Appo_Date = ? AND status = 'completed'");
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $completedData[] = $stmt->get_result()->fetch_row()[0];
        
        // Cancelled appointments
        $stmt = $con->prepare("SELECT COUNT(*) FROM appointment WHERE Appo_Date = ? AND status = 'cancelled'");
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $cancelledData[] = $stmt->get_result()->fetch_row()[0];
    }

    echo json_encode([
        'labels' => $labels,
        'pending' => $pendingData,
        'completed' => $completedData,
        'cancelled' => $cancelledData
    ]);
?>