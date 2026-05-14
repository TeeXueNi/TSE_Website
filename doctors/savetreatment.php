<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../dbconnection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $required = ['diagnosis', 'diagnosisDetails', 'appointment_id', 'invoice_id', 'patient_id'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    $stmt = $con->prepare("INSERT INTO treatment 
        (Diagnosis, treatmentdetail, followup_instruction, followup_date, Appo_ID) 
        VALUES (?, ?, ?, ?, ?)");
    $result1 = $stmt->execute([
        $_POST['diagnosis'],
        $_POST['diagnosisDetails'],
        $_POST['followUpInstructions'] ?? null,
        $_POST['followUpDate'] ?? null,
        $_POST['appointment_id']
    ]);

    if (!empty($_POST['medications'])) {
        foreach ($_POST['medications'] as $med) {
            if (empty($med['medicine_id']) || empty($med['quantity']) || empty($med['frequency'])) {
                continue;
            }

            $medStmt = $con->prepare("INSERT INTO invoice_medicine 
                (Invoice_ID, Medicine_ID, frequency, quantity, Instruction) 
                VALUES (?, ?, ?, ?, ?)");
            $result2 = $medStmt->execute([
                $_POST['invoice_id'],
                $med['medicine_id'],
                $med['frequency'],
                $med['quantity'],
                $med['instructions'] ?? null
            ]);
        }
    }

    $stmt3 = $con->prepare("UPDATE invoice SET Invoice_Date = NOW(), Total_Amount = ? WHERE Invoice_ID = ?");
    $result3 = $stmt3->execute([
        $_POST['total_price'] ?? 35,
        $_POST['invoice_id']
    ]);

    $sql4 = "UPDATE appointment SET status = 'completed' WHERE Appo_ID = ?";
    $stmt4 = $con->prepare($sql4);
    $stmt4->bind_param("d", $_POST['appointment_id']);
    $stmt4->execute();

    echo "success";

} else {
    http_response_code(405);
    echo "Error: Method not allowed";
}
?>