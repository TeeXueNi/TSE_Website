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

    <div class="doctors-container">
        <div class="doc_header_container">
            <h3 class="doctor_header">Our Doctor</h3>
        </div>

        <!-- Search Field -->
        <div class="search-container">
            <div class="search-field">
                <i class="fa fa-search search-icon"></i>
                <input type="text" id="doctorSearch" placeholder="Search name or id..." autocomplete="off">
                <div id="searchLoader" class="search-loader" style="display: none;">
                    <i class="fa fa-spinner fa-spin"></i>
                </div>
            </div>
        </div>

        <!-- Doctor Cards Container -->
        <div class="sub_container_doc" id="doctorsContainer">
            <!-- Initial doctor list will be loaded here -->
        </div>

        <!-- No Results Message -->
        <div id="noResultsMessage" class="no-results" style="display: none;">
            <i class="fa fa-user-md"></i>
            <h4>No doctors found</h4>
            <p>Sorry there is no doctor for "<span id="searchValue"></span>"</p>
        </div>
    </div>
    <!-- end of doctor container -->
     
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

         <!-- Doctor Search Script -->
        <script>
        $(document).ready(function() {
            
            loadDoctors('');

            let searchTimeout;
            
            $('#doctorSearch').on('input', function() {
                const searchTerm = $(this).val().trim();
                
             
                clearTimeout(searchTimeout);
                
             
                $('#searchLoader').show();
                
             
                searchTimeout = setTimeout(function() {
                    if (searchTerm.length >= 1 || searchTerm.length === 0) {
                        loadDoctors(searchTerm);
                    } else {
                     
                        $('#searchLoader').hide();
                    }
                }, 400); 
            });

            function loadDoctors(searchTerm) {
                $.ajax({
                    url: 'search_doc.php',
                    type: 'POST',
                    data: { search: searchTerm },
                    dataType: 'json',
                    success: function(response) {
                        $('#searchLoader').hide();
                        
                        if (response.success) {
                            if (response.doctors.length > 0) {
                                displayDoctors(response.doctors);
                                $('#doctorsContainer').show();
                                $('#noResultsMessage').hide();
                            } else {
                                $('#doctorsContainer').hide();
                                $('#searchValue').text(searchTerm);
                                $('#noResultsMessage').show();
                            }
                        } else {
                            console.error('Error:', response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#searchLoader').hide();
                        console.error('AJAX Error:', error);
                    }
                });
            }

            function displayDoctors(doctors) {
                $('#doctorsContainer').show();
                let html = '';
                doctors.forEach(function(doctor) {
                    html += `
                        <div class="doctor-card">
                            <img src="../static/image/${doctor.photo}" alt="Dr. ${doctor.name}" class="doctor-image">
                            <h3 class="doctor-name">${doctor.name}</h3>
                            <p class="doctor-email">${doctor.email}</p>
                            <button class="availability-btn" onclick="window.location.href = 'available.php?d_id=${doctor.Doctor_ID}'">View Availability</button>
                        </div>
                    `;
                });
                $('#doctorsContainer').html(html);
            }
        });
    </script>
</body>
</html>