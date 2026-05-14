<?php
session_start();
include "../dbconnection.php";
include("header.php");
$doctor_id = $_GET['d_id'];


$sql = "SELECT * FROM doctor 
        WHERE Doctor_ID = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $doctor = $result->fetch_assoc();
    $doctor_name = $doctor['name'];
    $photo = $doctor['photo'];
}

$scheduleData = array();


$today = date('Y-m-d');
$endDate = date('Y-m-d', strtotime('+6 days'));

$sql = "SELECT Schedule_ID, starttime, endtime
        FROM schedule 
        WHERE Doctor_ID = ? 
        ORDER BY starttime ASC";

$stmt = $con->prepare($sql);
$stmt->bind_param("s", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

$baseSchedules = array();
while ($row = $result->fetch_assoc()) {
    $baseSchedules[] = array(
        'id' => $row['Schedule_ID'],
        'start' => $row['starttime'],
        'end' => $row['endtime']
    );
}


for ($i = 0; $i < 7; $i++) {
    $currentDate = date('Y-m-d', strtotime($today . ' +' . $i . ' days'));
    $dayOfWeek = date('w', strtotime($currentDate)); // 0 = Sunday, 6 = Saturday
    
    $scheduleData[$currentDate] = array();
    

    if ($dayOfWeek == 0 || $dayOfWeek == 6) {

        $scheduleData[$currentDate]['closed'] = true;
        $scheduleData[$currentDate]['slots'] = array();
    } else {

        $scheduleData[$currentDate]['closed'] = false;
        $scheduleData[$currentDate]['slots'] = array();
        
        foreach ($baseSchedules as $schedule) {
            $checkBookingSql = "SELECT COUNT(*) as booked FROM appointment 
                                WHERE Schedule_ID = ? AND Appo_Date = ? AND Doctor_ID = ? 
                                AND status != 'cancelled' AND del = 0";
            $checkStmt = $con->prepare($checkBookingSql);
            $checkStmt->bind_param("sss", $schedule['id'], $currentDate, $doctor_id);
            $checkStmt->execute();
            $bookingResult = $checkStmt->get_result();
            $bookingRow = $bookingResult->fetch_assoc();
            $isBooked = $bookingRow['booked'] > 0;
            
            $isPastTime = false;
            if ($currentDate === $today) {
                $currentTime = date('H:i');
                $slotTime = date('H:i', strtotime($schedule['start']));
                $isPastTime = $currentTime > $slotTime;
            }
            
            $scheduleData[$currentDate]['slots'][] = array(
                'id' => $schedule['id'] . '_' . $currentDate, 
                'schedule_id' => $schedule['id'],
                'start' => date('H:i', strtotime($schedule['start'])),
                'end' => date('H:i', strtotime($schedule['end'])),
                'available' => !$isBooked && !$isPastTime, // true if not booked and not past time
                'date' => $currentDate,
                'is_booked' => $isBooked,
                'is_past_time' => $isPastTime
            );
        }
    }
}

$con->close();
?>

<!DOCTYPE html>
<html lang="zh-CN">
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
		<link rel="stylesheet" href="css/header.css">
        <link rel="stylesheet" href="css/responsive.css">
        <link rel="stylesheet" href="css/doctor_available.css">
		
		<script src="js/load_headfoot.js"></script>
		<script src="https://kit.fontawesome.com/a1e9f5a896.js" crossorigin="anonymous"></script>

        <style>
            .booked-slot {
                background-color: #f8d7da !important;
                color: #721c24 !important;
                border: 1px solid #f5c6cb !important;
                cursor: not-allowed !important;
                opacity: 0.7;
            }

            .booked-slot:hover {
                background-color: #f8d7da !important;
                transform: none !important;
            }

            .break-row {
                background-color: #f5f5f5 !important;
            }

            .break-time {
                color: #999!important;
                font-style: italic!important;
            }

            .break-notice {
                background-color: #fff3cd!important;
                color: #856404!important;
                padding: 8px 12px!important;
                border-radius: 4px!important;
                text-align: center!important;
                font-size: 14px!important;
                border: 1px solid #ffeaa7!important;
                margin: 2px 0!important;
            }

            .day-cell.weekend {
                background-color: #f8f9fa !important;
                color: #6c757d !important;
                opacity: 0.6;
            }

            .day-cell.weekend.selected {
                background-color: #e9ecef !important;
                color: #495057 !important;
            }

            .closed-notice {
                background-color: #f8d7da !important;
                color: #721c24 !important;
                padding: 20px !important;
                border-radius: 8px !important;
                text-align: center !important;
                font-size: 16px !important;
                font-weight: 500 !important;
                border: 1px solid #f5c6cb !important;
                margin: 20px 0 !important;
            }

            .past-time-slot {
                background-color: #e9ecef !important;
                color: #6c757d !important;
                border: 1px solid #dee2e6 !important;
                cursor: not-allowed !important;
                opacity: 0.5;
                text-decoration: line-through;
            }

            .past-time-slot:hover {
                background-color: #e9ecef !important;
                transform: none !important;
            }
        </style>
</head>
<body>

    <div id="header"></div>
   
    <div class="available">
        <div class="back-button">&#8249;</div>
        <div class="title">Available Slot</div>
        <!-- <div class="menu-icon">⋯</div> -->
    </div>
    
    <div class="doctor-profile">
        <!-- <button class="follow-btn"></button> -->
    </div>
    
    <div class="doctor-card">
        <div class="doctor-avatar">
            <img src="../static/image/<?php echo $photo; ?>" alt="Dr. <?php echo $doctor['name']; ?>" class="doctor-image">
        </div>
        <div class="doctor-info">
            <span class="doctor-title">Dr. </span>
            <span class="doctor-name"><?php echo htmlspecialchars($doctor_name); ?></span>
            
        </div>
        <div class="hospital-info">
            <!--  -->
        </div>
    </div>
    
    <div class="schedule-section">
        <div class="schedule-header">
            <!-- <div class="schedule-title"></div> -->
            <div class="refresh-btn">
                <span>Refresh</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#1890ff" stroke-width="2">
                    <path d="M23 4v6h-6M1 20v-6h6"></path>
                    <path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15"></path>
                </svg>
            </div>
        </div>
        
        <div class="days-container">
            <div class="days-row" id="daysRow">

            </div>
        </div>
        
        <div class="schedule-container">
            <div id="timeTableContainer">

            </div>
        </div>
    </div>
    
    <div class="footer-hint">
        Swipe to Select Another Day
    </div>

    <script>
       
        const scheduleData = <?php echo json_encode($scheduleData); ?>;
        
        const today = new Date();
        
        function formatDate(date) {
            const month = date.getMonth() + 1;
            const day = date.getDate();
            return `${month < 10 ? '0' + month : month}-${day < 10 ? '0' + day : day}`;
        }
        
        function formatDateForKey(date) {
            const year = date.getFullYear();
            const month = date.getMonth() + 1;
            const day = date.getDate();
            return `${year}-${month < 10 ? '0' + month : month}-${day < 10 ? '0' + day : day}`;
        }

        function isWeekend(date) {
            const day = date.getDay();
            return day === 0 || day === 6;
        }
        
        function createDaysRow() {
            const daysRow = document.getElementById('daysRow');
            daysRow.innerHTML = '';
            
            
            const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            
            for (let i = 0; i < 7; i++) {
                const date = new Date();
                date.setDate(today.getDate() + i);
                
                const dayCell = document.createElement('div');
                dayCell.className = 'day-cell';
                dayCell.dataset.date = formatDate(date);
                dayCell.dataset.fullDate = formatDateForKey(date);
                dayCell.dataset.index = i;
                
                if (isWeekend(date)) {
                    dayCell.classList.add('weekend');
                }
                
                if (i === 0) {
                    dayCell.classList.add('selected');
                }
                
                const dateDiv = document.createElement('div');
                dateDiv.className = 'day-date';
                dateDiv.textContent = formatDate(date);
                
                const dayNameDiv = document.createElement('div');
                dayNameDiv.className = 'day-name';
                dayNameDiv.textContent = dayNames[date.getDay()];
                
                dayCell.appendChild(dateDiv);
                dayCell.appendChild(dayNameDiv);
                dayCell.addEventListener('click', selectDay);
                
                daysRow.appendChild(dayCell);
            }
        }
        
        function generateTimetable(dateString) {
            const container = document.getElementById('timeTableContainer');
            container.innerHTML = '';
            
            const dayData = scheduleData[dateString];
            
            if (!dayData) {
                const noSlots = document.createElement('div');
                noSlots.className = 'no-slots';
                noSlots.textContent = 'No data available for this day';
                container.appendChild(noSlots);
                return;
            }
            
            if (dayData.closed) {
                const closedNotice = document.createElement('div');
                closedNotice.className = 'closed-notice';
                closedNotice.innerHTML = `
                    <strong>Clinic Closed</strong><br>
                    We are closed on weekends (Saturday & Sunday)
                `;
                container.appendChild(closedNotice);
                return;
            }
            

            const slots = dayData.slots || [];
            
            if (slots.length === 0) {
                const noSlots = document.createElement('div');
                noSlots.className = 'no-slots';
                noSlots.textContent = 'No slots available for this day';
                container.appendChild(noSlots);
                return;
            }

            const table = document.createElement('table');
            table.className = 'timetable';
            

            const timeSlots = {};
            slots.forEach(slot => {
                if (!timeSlots[slot.start]) {
                    timeSlots[slot.start] = [];
                }
                timeSlots[slot.start].push(slot);
            });
            

            const sortedTimes = Object.keys(timeSlots).sort();
            

            sortedTimes.forEach((time, index) => {
                const row = document.createElement('tr');
                
    
                const timeCell = document.createElement('td');
                timeCell.className = 'time-column';
                timeCell.textContent = time;
                row.appendChild(timeCell);
    
                const slotCell = document.createElement('td');
                
    
                timeSlots[time].forEach(slot => {
                    const slotDiv = document.createElement('div');
                    
                    if (slot.is_booked) {
            
                        slotDiv.className = 'time-slot booked-slot';
                        slotDiv.textContent = 'Already Booked';
                        slotDiv.style.cursor = 'not-allowed';
                    } else if (slot.is_past_time) {
            
                        slotDiv.className = 'time-slot past-time-slot';
                        slotDiv.textContent = 'Slot Not Available';
                        slotDiv.style.cursor = 'not-allowed';
                    } else {
            
                        slotDiv.className = 'time-slot';
                        slotDiv.dataset.scheduleId = slot.schedule_id;
                        slotDiv.dataset.date = slot.date;
                        slotDiv.textContent = `${slot.start}-${slot.end}`;
                        
            
                        slotDiv.addEventListener('click', function() {
                            const scheduleId = this.dataset.scheduleId;
                            const appointmentDate = this.dataset.date;
                            // Redirect to appointment page with slot ID and date
                            window.location.href = `appointment.php?schedule_id=${scheduleId}&date=${appointmentDate}`;
                        });
                    }
                    
                    slotCell.appendChild(slotDiv);
                });
                
                row.appendChild(slotCell);
                table.appendChild(row);
                
                const currentHour = parseInt(time.split(':')[0]);
                const currentMinute = parseInt(time.split(':')[1]);
                const nextIndex = index + 1;
                
                
                if ((currentHour === 12 && currentMinute >= 30) || currentHour === 13) {
                    const nextTime = sortedTimes[nextIndex];
                    if (nextTime) {
                        const nextHour = parseInt(nextTime.split(':')[0]);
                        if (nextHour >= 14) {
                           
                            const breakRow = document.createElement('tr');
                            breakRow.className = 'break-row';
                            
                            const breakTimeCell = document.createElement('td');
                            breakTimeCell.className = 'time-column break-time';
                            breakTimeCell.textContent = '13:00-14:00';
                            breakRow.appendChild(breakTimeCell);
                            
                            const breakSlotCell = document.createElement('td');
                            const breakNotice = document.createElement('div');
                            breakNotice.className = 'break-notice';
                            breakNotice.textContent = 'Lunch Break';
                            breakSlotCell.appendChild(breakNotice);
                            
                            breakRow.appendChild(breakSlotCell);
                            table.appendChild(breakRow);
                        }
                    }
                }
            });
            
            container.appendChild(table);
        }
        
        
        function selectDay(event) {
            
            document.querySelectorAll('.day-cell.selected').forEach(cell => cell.classList.remove('selected'));
            
           
            const target = event.currentTarget;
            target.classList.add('selected');
            
           
            const selectedDate = target.dataset.fullDate;
            
            
            generateTimetable(selectedDate);
        }
        
        
        document.querySelector('.refresh-btn').addEventListener('click', function() {
            
            window.location.reload();
        });
        
        
        function initPage() {
            createDaysRow();
            
            
            const todayString = formatDateForKey(today);
            
            
            generateTimetable(todayString);
        }
        
        
        window.addEventListener('DOMContentLoaded', initPage);
    </script>
                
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
</body>
</html>