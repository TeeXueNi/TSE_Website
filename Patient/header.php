<header class="header">
	<!-- Topbar -->
	<div class="topbar">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-5 col-12">
					<!-- Contact -->
					<!-- <ul class="top-link">
						<li><a href="#">About</a></li>
						<li><a href="doctors.php">Doctors</a></li>
						<li><a href="#">Contact</a></li>
						<li><a href="#">FAQ</a></li>
					</ul> -->
					<!-- End Contact -->
				</div>
				<div class="col-lg-6 col-md-7 col-12">
					<!-- Top Contact -->
					<ul class="top-contact">
						<li><i class="fa fa-phone"></i>+880 1234 56789</li>
						<li><i class="fa fa-envelope"></i><a href="mailto:support@yourmail.com">MedicalCareMRIC@gmail.com</a></li>
					</ul>
					<!-- End Top Contact -->
				</div>
			</div>
		</div>
	</div>
	<!-- End Topbar -->
	<!-- Header Inner -->
	<div class="header-inner">
		<div class="container1">
			<div class="inner">
				<div class="row">
					<div class="col-lg-3 col-md-3 col-12 custom_logo">
						<!-- Start Logo -->
						<div class="logo">
							<a href="index.php"><img src="https://mrichealthcare.com/wp-content/uploads/2025/03/MRIC-Healthcare-Logo.svg" class="bricks-site-logo css-filter" alt="My Blog" loading="eager" decoding="async"></a>
						</div>
						<!-- End Logo -->
						<!-- Mobile Nav -->
						<div class="mobile-nav"></div>
						<!-- End Mobile Nav -->
					</div>
					<div class="col-lg-7 col-md-9 col-12">
						<!-- Main Menu -->
						<div class="main-menu">
							<nav class="navigation">
								<ul class="nav menu">
									<li><a href="index.php">Home</a></li>
									<li><a href="doctors.php">Our Doctors</a></li>
									<li><a href="#">Contact Us</a></li>
									<li><a href="blog.html">About Us</a></li>
									<li><a href="contact.html">FAQ</a></li>
								</ul>
							</nav>
						</div>
						<!--/ End Main Menu -->
					</div>
					<div class="col-lg-2 col-12 head_flex">
						<?php if(isset($_SESSION['patient_id']) && !empty($_SESSION['patient_id'])): ?>
							<!-- User is logged in - Show profile dropdown -->
							<div class="profile-dropdown">
								<div class="profile-icon">
									<i class="fa fa-user-circle"></i>
									<span class="username"><?php echo isset($_SESSION['patient_firstname']) ? htmlspecialchars($_SESSION['patient_firstname']) : 'Patient'; ?></span>
									<i class="fa fa-caret-down"></i>
								</div>
								<div class="dropdown_patient">
									<a href="my_profile.php"><i class="fa fa-user"></i> My Profile</a>
									<a href="my_appointments.php"><i class="fa fa-calendar"></i> My Appointments</a>
									<a href="medical_record.php"><i class="fa-solid fa-file-medical"></i>Medical Records</a>
									<div class="dropdown-divider"></div>
									<a href="logout.php" class="logout-link"><i class="fa fa-sign-out-alt"></i> Logout</a>
								</div>
							</div>
						<?php else:?>
							
							<!-- User is not logged in - Show register/login buttons -->
							<div class="get-quote">
								<a href="register.php" class="btn">Register</a>
							</div>
							<div class="get-quote">
								<a href="login.php" class="btn2">Login</a>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!--/ End Header Inner -->
</header>


<script>
// close dropdown when clicking outside
document.addEventListener('click', function(event) {
	const profileDropdown = document.querySelector('.profile-dropdown');
	if (profileDropdown && !profileDropdown.contains(event.target)) {
		
		profileDropdown.classList.remove('show');
	}
});

// mobile touch support
document.querySelector('.profile-dropdown')?.addEventListener('click', function(e) {
	if (window.innerWidth <= 768) {
		e.preventDefault();
		this.classList.toggle('show');
	}
});
</script>