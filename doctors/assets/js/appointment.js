document.addEventListener('DOMContentLoaded', function() {
    // View switching functionality
    const dayViewBtn = document.getElementById('day-view-btn');
    const weekViewBtn = document.getElementById('week-view-btn');
    const dayView = document.getElementById('day-view');
    const weekView = document.getElementById('week-view');
    
    // Initially show day view
    dayView.style.display = 'block';
    weekView.style.display = 'none';
    
    dayViewBtn.addEventListener('click', function() {
        dayView.style.display = 'block';
        weekView.style.display = 'none';
        dayViewBtn.classList.add('active');
        weekViewBtn.classList.remove('active');
    });
    
    weekViewBtn.addEventListener('click', function() {
        dayView.style.display = 'none';
        weekView.style.display = 'block';
        dayViewBtn.classList.remove('active');
        weekViewBtn.classList.add('active');
    });
    
    // Handle appointment clicks
    /*document.querySelectorAll('.appointmentblock, .detailed-appointment').forEach(appt => {
        appt.addEventListener('click', function(e) {
            // Don't trigger if clicking on a button inside the appointment
            if (e.target.tagName === 'BUTTON') return;
            
            const apptId = this.getAttribute('data-appointment-id');
            // You can redirect to appointment details or show a modal
            window.location.href = `appointment_details.php?id=${apptId}`;
        });
    });*/
    
    // Handle "Start Consultation" button clicks
    document.querySelectorAll('.start-consultation').forEach(btn => {
        btn.addEventListener('click', function() {
            const apptId = this.getAttribute('data-appointment-id');
            const patientId = this.getAttribute('data-user-id');
            
            // Start consultation - could be an AJAX call or redirect
            window.location.href = `addTreatment.php?appt_id=${apptId}&patient_id=${patientId}`;
        });
    });
    
    // Handle "View Patient Details" button clicks
    document.querySelectorAll('.btn-viewdetail').forEach(btn => {
        btn.addEventListener('click', function() {
            const patId = this.getAttribute('data-user-id');
            
            // Show patient details - could be a modal or redirect
            window.location.href = `patientdetails.php?patient_id=${patId}`;
        });
    });
    document.querySelectorAll('.view-treatment').forEach(btn => {
        btn.addEventListener('click', function() {
            const apptId = this.getAttribute('data-appointment-id');
            
            // Show patient details - could be a modal or redirect
            window.location.href = `viewmodifyTreatment.php?appointment_id=${apptId}`;
        });
    });
});