<?php
session_start();
include "../dbconnection.php";
if (!isset($_SESSION['patient_id']) || empty($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];

$appointment_query = "SELECT a.*, d.name as doctor_name, t.Diagnosis, t.treatmentdetail, t.followup_date, t.followup_instruction
                      FROM appointment a 
                      LEFT JOIN doctor d ON a.Doctor_ID = d.Doctor_ID 
                      LEFT JOIN treatment t ON a.Appo_ID = t.Appo_ID
                      WHERE a.Patient_ID = $patient_id AND status = 'completed'
                      ORDER BY a.Appo_Date DESC";
$appointment_result = mysqli_query($con, $appointment_query);
$invoice_query = "SELECT i.*, a.Appo_Date, d.name
                  FROM invoice i
                  LEFT JOIN appointment a ON i.Appo_ID = a.Appo_ID
                  LEFT JOIN doctor d ON a.Doctor_ID = d.Doctor_ID
                  WHERE a.Patient_ID = $patient_id
                  ORDER BY i.Invoice_Date DESC";
$invoice_result = mysqli_query($con, $invoice_query);
?>

<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name='copyright' content=''>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <title>Medical Records - MRIC Clinic</title>
   <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Nice Select CSS -->
    <link rel="stylesheet" href="css/nice-select.css">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- icofont CSS -->
    <link rel="stylesheet" href="css/icofont.css">
    <!-- Slicknav -->
    <link rel="stylesheet" href="css/slicknav.min.css">
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="css/owl-carousel.css">
    <!-- Datepicker CSS -->
    <link rel="stylesheet" href="css/datepicker.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="css/animate.min.css">
    <!-- Magnific Popup CSS -->
    <link rel="stylesheet" href="css/magnific-popup.css">
    
    <!-- Medipro CSS -->
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/record.css">
    
    <script src="js/load_headfoot.js"></script>
    <script src="https://kit.fontawesome.com/a1e9f5a896.js" crossorigin="anonymous"></script>
</head>
<body>
    
    <!-- Header Area -->
    <?php include 'header.php'; ?>
    <!-- End Header Area -->
    
    <!-- Medical Records Section -->
    <section class="medical-records-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <h2>My Medical Records</h2>
                        <!-- <p>View your appointment history, treatment records, invoices, and prescribed medications</p> -->
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <div class="records-container">
                        <!-- Tabs Navigation -->
                        <div class="records-tabs">
                            <ul>
                                <li><a href="#invoices" class="tab-link active" onclick="showTab(event, 'invoices')">Invoices & Prescriptions</a></li>
                                <li><a href="#treatments" class="tab-link" onclick="showTab(event, 'treatments')">Treatment Records</a></li>
                            </ul>
                        </div>

                        <!-- Invoices Tab -->
                        <div id="invoices" class="tab-content active">
                            <h3>Invoices & Prescriptions</h3>
                            <?php if (mysqli_num_rows($invoice_result) > 0): ?>
                                <?php while ($invoice = mysqli_fetch_assoc($invoice_result)): 
                                    $medicine_query = "SELECT im.*, m.name, m.medicine_detail, m.price 
                                    FROM invoice_medicine im 
                                    LEFT JOIN medicine m ON im.Medicine_ID = m.Medicine_ID 
                                    WHERE im.Invoice_ID = " . $invoice['Invoice_ID'];
                                    $medicine_result = mysqli_query($con, $medicine_query);
                                    
                                
                                    $medicines_total = 0;
                                    $medicines = [];
                                    while ($medicine = mysqli_fetch_assoc($medicine_result)) {
                                        $medicines[] = $medicine;
                                        $medicines_total += $medicine['quantity'] * $medicine['price'];
                                    }
                                    
                                   
                                    $subtotal = $medicines_total + 35;
                                ?>
                                    
                                    <div class="record-item">
                                        <div class="record-header">
                                            <div class="record-date">
                                                Invoice #<?php echo $invoice['Invoice_ID']; ?> - 
                                                <?php echo date('F d, Y', strtotime($invoice['Invoice_Date'])); ?>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 15px;">
                                                <div class="detail-value" style="font-weight: 600; color: #ef4390;">
                                                    Total: RM <?php echo number_format($subtotal, 2); ?>
                                                </div>
                                                <a href="print_invoice.php?id=<?php echo $invoice['Invoice_ID']; ?>" class="btn-view-invoice">
                                                   <i class="fa fa-print"></i> Print Invoice
                                                </a>
                                            </div>
                                        </div>
                                        
                                        <div class="record-details">
                                            <div class="detail-item">
                                                <span class="detail-label">Doctor</span>
                                                <span class="detail-value"><?php echo htmlspecialchars($invoice['name'] ?? 'N/A'); ?></span>
                                            </div>
                                            <div class="detail-item">
                                                <span class="detail-label">Appointment Date</span>
                                                <span class="detail-value"><?php echo date('F d, Y', strtotime($invoice['Appo_Date'])); ?></span>
                                            </div>
                                        </div>
                                        
                                      
                                        <?php
                                        $medicine_query = "SELECT im.*, m.name, m.medicine_detail, m.price 
                                                          FROM invoice_medicine im 
                                                          LEFT JOIN medicine m ON im.Medicine_ID = m.Medicine_ID 
                                                          WHERE im.Invoice_ID = " . $invoice['Invoice_ID'];
                                        $medicine_result = mysqli_query($con, $medicine_query);
                                        ?>
                                        
                                        <?php if (mysqli_num_rows($medicine_result) > 0): ?>
                                            <div class="medicine-list">
                                                <h5 style="margin-bottom: 15px; color: #333;">Prescribed Medicines</h5>
                                                <?php while ($medicine = mysqli_fetch_assoc($medicine_result)): ?>
                                                    <div class="medicine-item">
                                                        <div class="medicine-name"><?php echo htmlspecialchars($medicine['name']); ?></div>
                                                        <div class="medicine-details">
                                                            <div><strong>Quantity:</strong> <?php echo $medicine['quantity']; ?></div>
                                                            <div><strong>Frequency:</strong> <?php 
                                                                $frequency = htmlspecialchars($medicine['frequency']);
                                                                $frequencyDescriptions = [
                                                                    'OD' => 'Once daily',
                                                                    'BD' => 'Twice daily', 
                                                                    'TDS' => 'Three times daily',
                                                                    'QID' => 'Four times daily',
                                                                    'PRN' => 'As needed'
                                                                ];

                                                                echo $frequency;
                                                                echo ' (' . $frequencyDescriptions[strtoupper($frequency)] . ')';
                                                                ?>
                                                            </div>
                                                            <div><strong>Price:</strong> RM <?php echo number_format($medicine['price'], 2); ?></div>
                                                        </div>
                                                        <?php if ($medicine['Instruction']): ?>
                                                            <div style="margin-top: 8px;">
                                                                <strong>Instructions:</strong> <?php echo htmlspecialchars($medicine['Instruction']); ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        <?php if ($medicine['medicine_detail']): ?>
                                                            <div style="margin-top: 8px; font-size: 12px; color: #666;">
                                                                <strong>Details:</strong> <?php echo htmlspecialchars($medicine['medicine_detail']); ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endwhile; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="no-records">
                                    <i class="fa fa-file-medical" style="font-size: 48px; color: #ccc; margin-bottom: 20px;"></i>
                                    <h4>No Invoices Found</h4>
                                    <p>You don't have any invoices or prescriptions yet.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Treatment Records Tab -->
                        <div id="treatments" class="tab-content">
                            <h3>Treatment Records</h3>
                            <?php if (mysqli_num_rows($appointment_result) > 0): ?>
                                <?php while ($appointment = mysqli_fetch_assoc($appointment_result)): ?>
                                    <div class="record-item">
                                        <div class="record-header">
                                            <div class="record-date">
                                                Appointment - <?php echo date('F d, Y', strtotime($appointment['Appo_Date'])); ?>
                                            </div>
                                            <div class="appointment-status" style="font-weight: 600; color: #ef4390;">
                                                <?php echo ucfirst($appointment['status']); ?>
                                            </div>
                                        </div>
                                        
                                        <div class="record-details">
                                            <div class="detail-item">
                                                <span class="detail-label">Doctor</span>
                                                <span class="detail-value"><?php echo htmlspecialchars($appointment['doctor_name'] ?? 'N/A'); ?></span>
                                            </div>
                                            <!-- <div class="detail-item">
                                                <span class="detail-label">Department</span>
                                                <span class="detail-value"><?php// echo htmlspecialchars($appointment['Department'] ?? 'N/A'); ?></span>
                                            </div> -->
                                        </div>
                                        
                                        <?php if ($appointment['Diagnosis'] || $appointment['treatmentdetail']): ?>
                                            <div class="treatment-details" style="margin-top: 20px; padding: 15px; background-color: #f8f9fa; border-radius: 8px;">
                                                <h5 style="margin-bottom: 15px; color: #333;">Treatment Information</h5>
                                                
                                                <?php if ($appointment['Diagnosis']): ?>
                                                    <div class="treatment-item" style="margin-bottom: 15px;">
                                                        <div style="font-weight: 600; color: #ef4390; margin-bottom: 5px;">Diagnosis:</div>
                                                        <div><?php echo nl2br(htmlspecialchars($appointment['Diagnosis'])); ?></div>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if ($appointment['treatmentdetail']): ?>
                                                    <div class="treatment-item" style="margin-bottom: 15px;">
                                                        <div style="font-weight: 600; color: #ef4390; margin-bottom: 5px;">Treatment Details:</div>
                                                        <div><?php echo nl2br(htmlspecialchars($appointment['treatmentdetail'])); ?></div>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <div class="followup-section" style="border-top: 1px solid #dee2e6; padding-top: 15px;">
                                                    <div style="font-weight: 600; color: #ef4390; margin-bottom: 10px;">Follow-up Information:</div>
                                                    <div>
                                                        <div style="margin-bottom: 8px;">
                                                            <strong>Follow-up Date:</strong> 
                                                            <?php 
                                                            if ($appointment['followup_date'] && $appointment['followup_date'] != '0000-00-00') {
                                                                echo date('F d, Y', strtotime($appointment['followup_date']));
                                                            } else {
                                                                echo '-';
                                                            }
                                                            ?>
                                                        </div>
                                                        <div>
                                                            <strong>Follow-up Instructions:</strong> 
                                                            <?php 
                                                            if ($appointment['followup_instruction'] && trim($appointment['followup_instruction']) != '') {
                                                                echo nl2br(htmlspecialchars($appointment['followup_instruction']));
                                                            } else {
                                                                echo '-';
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <div style="margin-top: 15px; padding: 10px; background-color: #fff3cd; border-radius: 5px; color: #856404;">
                                                <i class="fa fa-info-circle" style="margin-right: 8px;"></i>
                                                Treatment information not yet available for this appointment.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="no-records">
                                    <i class="fa fa-stethoscope" style="font-size: 48px; color: #ccc; margin-bottom: 20px;"></i>
                                    <h4>No Treatment Records Found</h4>
                                    <p>You don't have any treatment records yet.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Medical Records Section -->
    
    <!-- Footer Area -->
    <div id="footer"></div>
    <!--/ End Footer Area -->
    
    <!-- jquery Min JS -->
    <script src="js/jquery.min.js"></script>
    <!-- jquery Migrate JS -->
    <script src="js/jquery-migrate-3.0.0.js"></script>
    <!-- jquery Ui JS -->
    <script src="js/jquery-ui.min.js"></script>
    <!-- Easing JS -->
    <script src="js/easing.js"></script>
    <!-- Color JS -->
    <script src="js/colors.js"></script>
    <!-- Popper JS -->
    <script src="js/popper.min.js"></script>
    <!-- Bootstrap Datepicker JS -->
    <script src="js/bootstrap-datepicker.js"></script>
    <!-- Jquery Nav JS -->
    <script src="js/jquery.nav.js"></script>
    <!-- Slicknav JS -->
    <script src="js/slicknav.min.js"></script>
    <!-- ScrollUp JS -->
    <script src="js/jquery.scrollUp.min.js"></script>
    <!-- Niceselect JS -->
    <script src="js/niceselect.js"></script>
    <!-- Tilt Jquery JS -->
    <script src="js/tilt.jquery.min.js"></script>
    <!-- Owl Carousel JS -->
    <script src="js/owl-carousel.js"></script>
    <!-- counterup JS -->
    <script src="js/jquery.counterup.min.js"></script>
    <!-- Steller JS -->
    <script src="js/steller.js"></script>
    <!-- Wow JS -->
    <script src="js/wow.min.js"></script>
    <!-- Magnific Popup JS -->
    <script src="js/jquery.magnific-popup.min.js"></script>
    <!-- Counter Up CDN JS -->
    <script src="http://cdnjs.cloudflare.com/ajax/libs/waypoints/2.0.3/waypoints.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Main JS -->
    <script src="js/main.js"></script>
    
    <script>
        function showTab(evt, tabName) {
            var i, tabcontent, tablinks;
            evt.preventDefault();
            // Hide all tab content
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].classList.remove("active");
            }
            
            // Remove active class from all tab links
            tablinks = document.getElementsByClassName("tab-link");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove("active");
            }
            
            // Show the selected tab content and mark the button as active
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
            // window.scrollTo(0, 0);
        }
    </script>
</body>
</html>

<?php
mysqli_close($con);
?>