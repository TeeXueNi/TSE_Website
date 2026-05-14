<?php
    include "../dbconnection.php";

    $doctorId = $_GET['doctor'];
    $date = $_GET['date'];

    $query = "SELECT MAX(queue_number) as max_queue FROM appointment 
            WHERE Doctor_ID = ? AND Appo_Date = ? AND del = 0";
    $stmt = $con->prepare($query);
    $stmt->bind_param("is", $doctorId, $date);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $nextQueue = ($row['max_queue']) ? $row['max_queue'] + 1 : 1;

    echo json_encode(['queueNumber' => $nextQueue]);
?>