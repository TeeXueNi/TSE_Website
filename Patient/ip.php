<?php
session_start();
include "../dbconnection.php";
include("header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta Tags -->
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="keywords" content="Site keywords here">
		<meta name="description" content="">
		<meta name='copyright' content=''>
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		
		<!-- Title -->
        <title>Doctors - MRIC Clinic</title>
		
		<!-- Favicon -->
        <!-- <link rel="icon" href="img/favicon.png"> -->
		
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

        <style>
        :root {
            --primary: #5c4fa7;
            --secondary: #4a9dc8;
            --accent: #5cb85c;
            --light: #f8f9fa;
            --dark: #343a40;
            --danger: #d9534f;
            --warning: #f0ad4e;
            --gray: #6c757d;
        }
        
        .partners-container {
            padding: 60px 0;
            background-color: #f5f7f9;
        }
        
        .page-header {
            margin-bottom: 30px;
            text-align: center;
        }
        
        .page-header h2 {
            font-size: 32px;
            color: var(--primary);
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        /* Tabs */
        .partners-tabs {
            display: flex;
            background-color: white;
            border-radius: 8px 8px 0 0;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 0;
        }
        
        .partners-tab {
            padding: 15px 25px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
            color: var(--dark);
            flex: 1;
            text-align: center;
        }
        
        .partners-tab.active {
            color: var(--primary);
            border-bottom: 3px solid var(--primary);
            background-color: rgba(42, 90, 140, 0.05);
        }
        
        .partners-tab-content {
            display: none;
            background-color: white;
            padding: 30px;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .partners-tab-content.active {
            display: block;
        }
        
        .partners-tab-content h3 {
            font-size: 24px;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .partners-tab-content > p {
            color: var(--gray);
            margin-bottom: 25px;
        }
        
        /* Card Styles */
        .partners-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            overflow: hidden;
        }
        
        .partners-card-header {
            padding: 15px 20px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            font-weight: 600;
            color: var(--primary);
            font-size: 18px;
        }
        
        .partners-card-body {
            padding: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--secondary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(74, 157, 200, 0.1);
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn-primary:hover {
            background-color: #1f466e;
        }
        
        /* Providers Grid */
        .providers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        .provider-card {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            transition: all 0.3s ease;
            background: white;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .provider-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .provider-logo {
            height: 60px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .provider-logo i {
            font-size: 40px;
            margin-right: 15px;
        }
        
        .provider-logo h4 {
            margin: 0;
            color: var(--primary);
            font-size: 18px;
        }
        
        .provider-info {
            margin-bottom: 20px;
            flex-grow: 1;
        }
        
        .provider-info p {
            color: var(--gray);
            font-size: 14px;
            line-height: 1.6;
        }
        
        .provider-action {
            margin-top: auto;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .partners-tabs {
                flex-direction: column;
            }
            
            .providers-grid {
                grid-template-columns: 1fr;
            }
            
            .partners-tab-content {
                padding: 20px 15px;
            }
        }
    </style>
		
		<!-- Medipro CSS -->
        <link rel="stylesheet" href="css/normalize.css">
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="css/responsive.css">
        <link rel="stylesheet" href="css/header.css">
        <link rel="stylesheet" href="css/doctor_list.css">
		
		<script src="js/load_headfoot.js"></script>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader">
        <div class="loader">
            <div class="loader-outter"></div>
            <div class="loader-inner"></div>

            <div class="indicator"> 
                <svg width="16px" height="12px">
                    <polyline id="back" points="1 6 4 6 6 11 10 1 12 6 15 6"></polyline>
                    <polyline id="front" points="1 6 4 6 6 11 10 1 12 6 15 6"></polyline>
                </svg>
            </div>
        </div>
    </div>
    <!-- End Preloader -->
    
        <!-- Main Content -->
        <div class="container main-content">
            <div class="page-header">
                <h2>Our Partners</h2>
            </div>
            
            <div class="partners-tabs">
                <div class="partners-tab active" data-tab="insurance">Insurance Partners</div>
                <div class="partners-tab" data-tab="pharmacy">Pharmacy Partners</div>
            </div>
            
            <!-- Insurance Tab Content -->
            <div class="partners-tab-content active" id="insurance-content">
                <h3>Insurance Partners</h3>
                <p>We work with leading insurance providers to ensure you receive the best healthcare with maximum coverage. Select your insurance provider to check coverage details.</p>
                
                <div class="partners-card">
                    <div class="partners-card-header">
                        My Insurance Information
                    </div>
                    <div class="partners-card-body">
                        <div class="form-group">
                            <label for="insurance-provider">Primary Insurance Provider</label>
                            <select class="form-control" id="insurance-provider">
                                <option value="">Select Insurance Provider</option>
                                <option value="bluecross">BlueCross BlueShield</option>
                                <option value="aetna">Aetna</option>
                                <option value="united">UnitedHealthcare</option>
                                <option value="cigna">Cigna</option>
                                <option value="humana">Humana</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="member-id">Member ID</label>
                            <input type="text" class="form-control" id="member-id" placeholder="Enter your member ID">
                        </div>
                        <div class="form-group">
                            <label for="group-number">Group Number</label>
                            <input type="text" class="form-control" id="group-number" placeholder="Enter your group number">
                        </div>
                        <button class="btn btn-primary">Save Insurance Information</button>
                    </div>
                </div>
                
                <h4>Our Insurance Partners</h4>
                <div class="providers-grid">
                    <div class="provider-card">
                        <div class="provider-logo">
                            <i class="icofont-shield-alt" style="color: #2a5a8c;"></i>
                            <h4>BlueCross BlueShield</h4>
                        </div>
                        <div class="provider-info">
                            <p>Comprehensive coverage for medical, dental, and vision care. In-network provider with excellent benefits.</p>
                        </div>
                        <div class="provider-action">
                            <button class="btn btn-primary">View Coverage</button>
                        </div>
                    </div>
                    
                    <div class="provider-card">
                        <div class="provider-logo">
                            <i class="icofont-heart-beat" style="color: #d9534f;"></i>
                            <h4>Aetna</h4>
                        </div>
                        <div class="provider-info">
                            <p>Wide network of healthcare providers. Specialized plans for individuals, families, and businesses.</p>
                        </div>
                        <div class="provider-action">
                            <button class="btn btn-primary">View Coverage</button>
                        </div>
                    </div>
                    
                    <div class="provider-card">
                        <div class="provider-logo">
                            <i class="icofont-medical-sign" style="color: #5cb85c;"></i>
                            <h4>MalaysiaHealthcare</h4>
                        </div>
                        <div class="provider-info">
                            <p>Nationwide coverage with innovative digital tools to manage your health benefits and claims.</p>
                        </div>
                        <div class="provider-action">
                            <button class="btn btn-primary">View Coverage</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pharmacy Tab Content -->
            <div class="partners-tab-content" id="pharmacy-content">
                <h3>Pharmacy Partners</h3>
                <p>We've partnered with trusted pharmacies to ensure you have convenient access to your medications. Select your preferred pharmacy for prescription transfers and refills.</p>
                
                <div class="partners-card">
                    <div class="partners-card-header">
                        My Pharmacy Preferences
                    </div>
                    <div class="partners-card-body">
                        <div class="form-group">
                            <label for="pharmacy-select">Preferred Pharmacy</label>
                            <select class="form-control" id="pharmacy-select">
                                <option value="">Select Preferred Pharmacy</option>
                                <option value="cvs">CVS Pharmacy</option>
                                <option value="walgreens">Walgreens</option>
                                <option value="riteaid">Rite Aid</option>
                                <option value="walmart">Walmart Pharmacy</option>
                                <option value="other">Other Local Pharmacy</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pharmacy-location">Preferred Location</label>
                            <input type="text" class="form-control" id="pharmacy-location" placeholder="Enter preferred location">
                        </div>
                        <button class="btn btn-primary">Save Preferences</button>
                    </div>
                </div>
                
                <h4>Our Pharmacy Partners</h4>
                <div class="providers-grid">
                    <div class="provider-card">
                        <div class="provider-logo">
                            <i class="icofont-plus" style="color: #d9534f;"></i>
                            <h4>CVS Pharmacy</h4>
                        </div>
                        <div class="provider-info">
                            <p><i class="icofont-google-map"></i> Jalan 1/2, Anytown</p>
                            <p><i class="icofont-phone"></i> (60)7-123-4567</p>
                            <p>24/7 pharmacy services with drive-thru pickup available.</p>
                        </div>
                        <div class="provider-action">
                            <button class="btn btn-primary">Request Transfer</button>
                        </div>
                    </div>
                    
                    <div class="provider-card">
                        <div class="provider-logo">
                            <i class="icofont-medicine" style="color: #4a9dc8;"></i>
                            <h4>Walgreens</h4>
                        </div>
                        <div class="provider-info">
                            <p><i class="icofont-google-map"></i> Jalan Hang Tuah, Anytown</p>
                            <p><i class="icofont-phone"></i> (60)6-987-6543</p>
                            <p>Complete pharmacy services with online refill options.</p>
                        </div>
                        <div class="provider-action">
                            <button class="btn btn-primary">Request Transfer</button>
                        </div>
                    </div>
                    
                    <div class="provider-card">
                        <div class="provider-logo">
                            <i class="icofont-capsule" style="color: #5cb85c;"></i>
                            <h4>Rite Aid</h4>
                        </div>
                        <div class="provider-info">
                            <p><i class="icofont-google-map"></i> Jalan Hang Jebat, Anytown</p>
                            <p><i class="icofont-phone"></i> (60)6-456-7890</p>
                            <p>Friendly pharmacy services with free delivery options.</p>
                        </div>
                        <div class="provider-action">
                            <button class="btn btn-primary">Request Transfer</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!-- End Partners Section -->
        
    <!-- Footer -->
        <div id="footer"></div>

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
        // Tab functionality
        document.querySelectorAll('.partners-tab').forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs and content
                document.querySelectorAll('.partners-tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.partners-tab-content').forEach(c => c.classList.remove('active'));
                
                // Add active class to clicked tab
                tab.classList.add('active');
                
                // Show corresponding content
                const tabName = tab.getAttribute('data-tab');
                document.getElementById(`${tabName}-content`).classList.add('active');
            });
        });
        
        // Simulate loading insurance information (would come from backend in real application)
        document.addEventListener('DOMContentLoaded', function() {
            // This would be replaced with actual API calls in a real application
            console.log('Page loaded. Would fetch insurance and pharmacy data here.');
        });
    </script>
</body>
</html>