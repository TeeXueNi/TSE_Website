<?php
include "../dbconnection.php";

header('Content-Type: application/json');


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}


$searchTerm = isset($_POST['search']) ? trim($_POST['search']) : '';

try {
    if (empty($searchTerm)) {

        $sql = "SELECT `Doctor_ID`, `name`, `email`, `photo` FROM `doctor` ORDER BY `name` ASC";
        $stmt = $con->prepare($sql);
    } else {

        $sql = "SELECT `Doctor_ID`, `name`, `email`, `photo` FROM `doctor` 
                WHERE `name` LIKE ? OR `Doctor_ID` LIKE ? 
                ORDER BY `name` ASC";
        $stmt = $con->prepare($sql);
        $searchParam = "%{$searchTerm}%";
        $stmt->bind_param("ss", $searchParam, $searchParam);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    
    $doctors = [];
    while ($row = $result->fetch_assoc()) {
        $doctors[] = [
            'Doctor_ID' => $row['Doctor_ID'],
            'name' => htmlspecialchars($row['name']),
            'email' => htmlspecialchars($row['email']),
            'photo' => htmlspecialchars($row['photo'])
        ];
    }
    
    echo json_encode([
        'success' => true, 
        'doctors' => $doctors,
        'count' => count($doctors)
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

$con->close();
?>