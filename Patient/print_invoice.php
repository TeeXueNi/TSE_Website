<?php
session_start();
require_once 'vendor/autoload.php';
require_once "../dbconnection.php";

if (!isset($_SESSION['patient_id']) || empty($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: medical_record.php");
    exit();
}

$invoice_id = $_GET['id'];
$patient_id = $_SESSION['patient_id'];


$invoice_query = "SELECT i.*, a.Appo_Date, d.name as doctor_name, d.email as doctor_email,
                         CONCAT(p.firstname, ' ', p.lastname) as patient_name, 
                         CONCAT(p.address1, CASE WHEN p.address2 IS NOT NULL AND p.address2 != '' THEN CONCAT(', ', p.address2) ELSE '' END, ', ', p.postcode, ' ', p.state) as patient_address, 
                         p.phonenumber as patient_contact,
                         p.email as patient_email, p.age as patient_age, p.gender as patient_gender,
                         p.IC as patient_ic, p.ethnicity as patient_ethnicity
                  FROM invoice i 
                  LEFT JOIN appointment a ON i.Appo_ID = a.Appo_ID 
                  LEFT JOIN doctor d ON a.Doctor_ID = d.Doctor_ID 
                  LEFT JOIN patient p ON a.Patient_ID = p.Patient_ID
                  WHERE i.Invoice_ID = $invoice_id AND a.Patient_ID = $patient_id";

$invoice_result = mysqli_query($con, $invoice_query);

if (mysqli_num_rows($invoice_result) == 0) {
    header("Location: medical_record.php");
    exit();
}

$invoice = mysqli_fetch_assoc($invoice_result);


$medicine_query = "SELECT im.*, m.name, m.medicine_detail, m.price 
                   FROM invoice_medicine im 
                   LEFT JOIN medicine m ON im.Medicine_ID = m.Medicine_ID 
                   WHERE im.Invoice_ID = $invoice_id";
$medicine_result = mysqli_query($con, $medicine_query);


$treatment_query = "SELECT t.* FROM treatment t 
                    LEFT JOIN appointment a ON t.Appo_ID = a.Appo_ID 
                    WHERE a.Appo_ID = {$invoice['Appo_ID']}";
$treatment_result = mysqli_query($con, $treatment_query);
$treatment = mysqli_fetch_assoc($treatment_result);


$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);


$pdf->SetCreator('MRIC Clinic System');
$pdf->SetAuthor('MRIC Clinic');
$pdf->SetTitle('Medical Invoice - #' . $invoice['Invoice_ID']);
$pdf->SetSubject('Medical Invoice and Treatment Record');


$pdf->SetHeaderData('', 0, 'MRIC CLINIC', 'Medical Invoice & Treatment Record');


$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));


$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);


$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);


$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);


$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);


$pdf->AddPage();


$pdf->SetFont('helvetica', '', 10);


$html = '
<style>
    .clinic-header { text-align: center; background-color: #f8f9fa; padding: 20px; margin-bottom: 20px; }
    .clinic-name { font-size: 24px; font-weight: bold; color: rgba(92, 79, 167, 1); margin-bottom: 10px; }
    .clinic-info { font-size: 12px; color: #666; }
    .invoice-header { background-color: rgba(92, 79, 167, 1); color: white; padding: 15px; margin: 10px 0; }
    .invoice-title { font-size: 18px; font-weight: bold; }
    .patient-info { margin: 5px 0; }
    .info-row { margin-bottom: 8px; }
    .label { font-weight: bold; color: #333; }
    .value { color: #666; }
    .medicine-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
    .medicine-table th { background-color: #ef4390; color: white; padding: 10px; text-align: left; }
    .medicine-table td { padding: 8px; border-bottom: 1px solid #ddd; }
    .total-section { text-align: right; margin: 10px 0; font-size: 14px; }
    .total-amount { font-size: 18px; font-weight: bold; color: rgba(92, 79, 167, 1); }
</style>

<div class="clinic-header">
    <div class="clinic-name">MRIC CLINIC</div>
    <div class="clinic-info">
        123 Medical Center Drive, Healthcare City, HC 12345<br>
        Phone: (555) 123-4567 | Email: info@mricclinic.com<br>
        Website: www.mricclinic.com | License: MC-2024-001
    </div>
</div>

<div class="invoice-header">
    <table width="100%">
        <tr>
            <td width="50%">
                <div class="invoice-title">MEDICAL INVOICE</div>
                <div>Invoice #: ' . $invoice['Invoice_ID'] . '</div>
            </td>
            <td width="50%" style="text-align: right;">
                <div>Invoice Date: ' . date('F d, Y', strtotime($invoice['Invoice_Date'])) . '</div>
                <div>Appointment Date: ' . date('F d, Y', strtotime($invoice['Appo_Date'])) . '</div>
            </td>
        </tr>
    </table>
</div>

<div class="patient-info">
    <h3 style="color: rgba(92, 79, 167, 1); margin-bottom: 5px;">Patient Information</h3>
    <table width="100%">
        <tr>
            <td width="50%">
                <div class="info-row"><span class="label">Name:</span> ' . htmlspecialchars($invoice['patient_name']) . '</div>
                <div class="info-row"><span class="label">Contact:</span> ' . htmlspecialchars($invoice['patient_contact']) . '</div>
                <div class="info-row"><span class="label">Email:</span> ' . htmlspecialchars($invoice['patient_email']) . '</div>
                <div class="info-row"><span class="label">IC Number:</span> ' . htmlspecialchars($invoice['patient_ic']) . '</div>
            </td>
            <td width="50%">
                <div class="info-row"><span class="label">Age:</span> ' . $invoice['patient_age'] . ' years old</div>
                <div class="info-row"><span class="label">Gender:</span> ' . htmlspecialchars($invoice['patient_gender']) . '</div>
                <div class="info-row"><span class="label">Ethnicity:</span> ' . htmlspecialchars($invoice['patient_ethnicity']) . '</div>
            </td>
        </tr>
    </table>
    <div class="info-row" style="margin-top: 10px;"><span class="label">Address:</span> ' . htmlspecialchars($invoice['patient_address']) . '</div>
    <div class="info-row"><span class="label">Attending Doctor:</span> ' . htmlspecialchars($invoice['doctor_name']) . '</div>
</div>

<h3 style="color: rgba(92, 79, 167, 1); margin: 20px 0 10px 0;">Prescribed Medications</h3>
<table class="medicine-table">
    <thead>
        <tr>
            <th width="30%" align="left">Medicine Name</th>
            <th width="15%" align="center">Quantity</th>
            <th width="20%" align="center">Frequency</th>
            <th width="15%" align="center">Unit Price</th>
            <th width="20%" align="center">Instructions</th>
        </tr>
    </thead>
    <tbody>';

$subtotal = 0;

$consultation = 35.00;

while ($medicine = mysqli_fetch_assoc($medicine_result)) {
    $frequency = htmlspecialchars($medicine['frequency']);
$frequencyDescriptions = [
    'OD' => ' (once daily)',
    'BD' => ' (twice daily)', 
    'TDS' => ' (three times daily)',
    'QID' => ' (four times daily)',
    'PRN' => ' (as needed)'
];
$description = $frequencyDescriptions[strtoupper($medicine['frequency'])] ?? '';
    $line_total = $medicine['quantity'] * $medicine['price'];
    $subtotal += $line_total;
    
    $html .= '
        <tr>
            <td width="30%">' . htmlspecialchars($medicine['name']) . '</td>
            <td width="15%" align="right">' . $medicine['quantity'] . '</td>
            <td width="20%" align="right">' . $frequency . $description . '</td>
            <td width="15%" align="right">$' . number_format($medicine['price'], 2) . '</td>
            <td width="20%" align="right">' . htmlspecialchars($medicine['Instruction'] ?? '-') . '</t>
        </tr>';
}

$total = 0;
$total =$subtotal + $consultation;

$html .= '
    </tbody>
</table>

<div class="total-section">
    <div style="margin-bottom: 5px;">Subtotal: RM' . number_format($subtotal, 2) . '</div>
    <div style="margin-bottom: 5px;">Consultation Fee: RM' . number_format($consultation, 2) . '</div>
    <div class="total-amount">Total Amount: RM' . number_format($total, 2) . '</div>
</div>

<div style="margin-top: 5px; padding: 0px; background-color: #f8f9fa; border-left: 3px solid rgba(92, 79, 167, 1); max-width: 100%;">
    <div style="font-size: 12px; line-height: 1;">
        <div style="margin-bottom: 2px;">Payment Status: <strong>Paid</strong></div>
        <div style="margin-bottom: 2px;">Payment Date: ' . date('F d, Y', strtotime($invoice['Invoice_Date'])) . '</div>
        <div>Payment Method: Cash/Card</div>
    </div>
</div>';


$pdf->writeHTML($html, true, false, true, false, '');


$pdf->AddPage();



$treatment_html = '
<table width="100%" cellpadding="8" cellspacing="0" style="background-color: #5c4fa7; color: white; margin-bottom: 10px;">
    <tr>
        <td>
            <div style="font-size: 16px; font-weight: bold;">TREATMENT RECORD</div>
            <div style="font-size: 12px;">Patient: ' . htmlspecialchars($invoice['patient_name']) . ' | Date: ' . date('F d, Y', strtotime($invoice['Appo_Date'])) . '</div>
        </td>
    </tr>
</table>';

if ($treatment) {
    $treatment_html .= '
    <table width="100%" cellpadding="2" cellspacing="0" style="border: 1px solid #ddd; margin-bottom: 15px;">
        <tr>
            <td colspan="2" style="background-color: #ef4390; color: white; text-align: center;">
                <h3 style="font-size: 16px; margin: 0;">Medical Assessment & Treatment Record</h3>
            </td>
        </tr>
        
        <tr>
            <td width="25%" style="background-color: #f0f0f0; font-weight: bold; color: #333;">Diagnosis:</td>
            <td width="75%" style="border-left: 3px solid #ef4390; padding-left: 10px;">
                ' . nl2br(htmlspecialchars($treatment['Diagnosis'] ?? 'No diagnosis recorded')) . '
            </td>
        </tr>
        
        <tr>
            <td style="background-color: #f0f0f0; font-weight: bold; color: #333;">Treatment Details:</td>
            <td style="border-left: 3px solid #17a2b8; padding-left: 10px;">
                ' . nl2br(htmlspecialchars($treatment['treatmentdetail'] ?? 'No treatment details recorded')) . '
            </td>
        </tr>
        
        <tr>
            <td style="background-color: #f0f0f0; font-weight: bold; color: #333;">Follow-up Date:</td>
            <td style="border-left: 3px solid #ffc107; padding-left: 10px;">';
    
    if ($treatment['followup_date'] && $treatment['followup_date'] != '0000-00-00') {
        $treatment_html .= date('F d, Y', strtotime($treatment['followup_date']));
    } else {
        $treatment_html .= 'Not scheduled';
    }
    
    $treatment_html .= '
            </td>
        </tr>
        
        <tr>
            <td style="background-color: #f0f0f0; font-weight: bold; color: #333;">Follow-up Instructions:</td>
            <td style="border-left: 3px solid #ffc107; padding-left: 10px;">
                ' . nl2br(htmlspecialchars($treatment['followup_instruction'] ?? 'No specific instructions')) . '
            </td>
        </tr>
    </table>';
} else {
    $treatment_html .= '
    <table width="100%" cellpadding="15" cellspacing="0" style="background-color: #f8f9fa; border: 1px solid #ddd; margin-bottom: 15px;">
        <tr>
            <td style="text-align: center;">
                <div style="color: #666; font-size: 12px;">No treatment record available for this appointment.</div>
            </td>
        </tr>
    </table>';
}


mysqli_data_seek($medicine_result, 0);

$treatment_html .= '
<h2 style="color: rgba(92, 79, 167, 1); font-size: 15px; margin-top: 20px;">Detailed Medication Instructions</h2>';

while ($medicine = mysqli_fetch_assoc($medicine_result)) {
    $frequency = htmlspecialchars($medicine['frequency']);
    $frequencyDescriptions = [
        'OD' => ' (once daily)',
        'BD' => ' (twice daily)', 
        'TDS' => ' (three times daily)',
        'QID' => ' (four times daily)',
        'PRN' => ' (as needed)'
    ];
    $description = $frequencyDescriptions[strtoupper($medicine['frequency'])] ?? '';
    $treatment_html .= '
    <table width="100%" cellpadding="5" cellspacing="0" style="border: 1px solid #ddd; margin-bottom: 20px;">
        <tr>
            <td>
                <h4 style="color: #ef4390; font-size: 14px; margin: 0 0 8px 0;">' . htmlspecialchars($medicine['name']) . '</h4>
                
                <table width="100%" cellpadding="5" cellspacing="0" style="margin-bottom: 8px; font-size: 11px;">
                    <tr>
                        <td width="25%"><strong>Quantity:</strong></td>
                        <td width="25%">' . $medicine['quantity'] . ' units</td>
                        <td width="25%"><strong>Price per unit:</strong></td>
                        <td width="25%">$' . number_format($medicine['price'], 2) . '</td>
                    </tr>
                    <tr>
                        <td><strong>Frequency:</strong></td>
                        <td colspan="1">' . $frequency . $description. '</td>
                        <td><strong>Instructions:</strong></td>
                        <td colspan="1">' . htmlspecialchars($medicine['Instruction']) . '</td>
                    </tr>';
                    if ($medicine['medicine_detail']) {
                    $treatment_html .= '
                    <tr>
                        <td><strong>Medicine Details</strong></td>
                        <td width="75%">' . htmlspecialchars($medicine['medicine_detail']) . '</td>
                    </tr>
                </table>
                ';
                    }
    
    $treatment_html .= '
            </td>
        </tr>
    </table>';
}

$treatment_html .= '
<table width="100%" cellpadding="5" cellspacing="0" style="background-color: #d4edda; border: 1px solid #c3e6cb; margin-top: 20px;">
    <tr>
        <td>
            <h4 style="color: #155724; font-size: 14px; margin: 0 0 8px 0;">Important Notes:</h4>
            <div style="color: #155724; font-size: 11px; line-height: 1.4;">
                • Take medications exactly as prescribed<br>
                • Complete the full course of treatment even if you feel better<br>
                • Contact the clinic if you experience any adverse reactions<br>
                • Keep all follow-up appointments as scheduled<br>
                • Store medications in a cool, dry place away from children
            </div>
        </td>
    </tr>
</table>

<table width="100%" cellpadding="15" cellspacing="0" style="border-top: 2px solid #ef4390; margin-top: 20px;">
    <tr>
        <td style="text-align: center;">
            <div style="color: #666; font-size: 10px; line-height: 1.3;">
                This is a computer-generated document. For any queries, please contact MRIC Clinic.<br>
                Phone: (555) 123-4567 | Email: info@mricclinic.com<br>
                Generated on: ' . date('F d, Y \a\t g:i A') . '
            </div>
        </td>
    </tr>
</table>';


$pdf->writeHTML($treatment_html, true, false, true, false, '');


$pdf->Output('Invoice_' . $invoice['Invoice_ID'] . '_' . date('Y-m-d') . '.pdf', 'I');

mysqli_close($con);
?>