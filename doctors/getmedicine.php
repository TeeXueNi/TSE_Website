<?php

include("../dbconnection.php");

    $sql1 = "SELECT Medicine_ID, name, price FROM medicine";
    $stmt1 = $con->prepare($sql1);
    $stmt1->execute();
    $result = $stmt1->get_result();

    $medicines = [];
    while ($row = $result->fetch_assoc()) {
        $medicines[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'data' => $medicines
    ]);

?>