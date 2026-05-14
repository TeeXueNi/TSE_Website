<?php
    session_start();
    include "../dbconnection.php";

    if (!isset($_SESSION["Admin_Name"])) {
        header("location:pages-login.php");
        exit;
    }

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require "../PHPMailer/PHPMailer.php";
    require "../PHPMailer/SMTP.php";
    require "../PHPMailer/Exception.php";

    function generateRandomPassword($length = 8) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $password;
    }

    function generateDoctorID($con) {
        $prefix = "DR-";
        $sql = "SELECT MAX(CAST(SUBSTRING(Doctor_ID, 4) AS UNSIGNED)) as max_id FROM doctor WHERE Doctor_ID LIKE '$prefix%'";
        $result = $con->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $next_id = $row['max_id'] + 1;
        } else {
            $next_id = 1;
        }
        
        return $prefix . str_pad($next_id, 4, '0', STR_PAD_LEFT);
    }

    // Function to send email
    function sendDoctorEmail($doctorEmail, $doctorName, $doctorID, $password) {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'cuppajoy88@gmail.com';
            $mail->Password   = 'imjo jrya kyki hgjt';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('cuppajoy88@gmail.com', 'Clinic Management System');
            $mail->addAddress($doctorEmail);

            $mail->isHTML(true);
            $mail->Subject = 'Your Doctor Account Credentials';
            $mail->Body    = "
                <h2>Welcome to Clinic Management System</h2>
                <p>Dear Dr. $doctorName,</p>
                <p>Your doctor account has been created successfully.</p>
                <p><strong>Doctor ID:</strong> $doctorID</p>
                <p><strong>Password:</strong> $password</p>
                <p>Please keep your credentials secure and change your password after first login.</p>
                <p>Best regards,<br>Clinic Management Team</p>
            ";

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Mailer Error: " . $mail->ErrorInfo);
            return false;
        }
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $doctorId = generateDoctorID($con);
        $name = $_POST["name"];
        $gender = $_POST["gender"];
        $phone = $_POST["phone"];
        $email = $_POST["email"];
        $plainPassword = generateRandomPassword();
        $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
        
    $photoPath = 'default_doctor.jpg';

    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == UPLOAD_ERR_OK) {
        $targetDir = "../static/image/";
        
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        
        $check = getimagesize($_FILES["photo"]["tmp_name"]);
        if ($check === false) {
            die("Error: File is not an image.");
        }
        
        $fileExtension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (!in_array($fileExtension, $allowedExtensions)) {
            die("Error: Only JPG, JPEG, PNG & GIF files are allowed.");
        }
        
        $newFilename = "doctor_" . uniqid() . "." . $fileExtension;
        $targetFile = $targetDir . $newFilename;
        
        if ($_FILES["photo"]["size"] > 2000000) {
            die("Error: File is too large. Max 2MB allowed.");
        }
        
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
            $photoPath = $newFilename;
        } else {
            die("Error uploading file.");
        }
    }

    $checkEmailQuery = "SELECT * FROM doctor WHERE email = ?";
    $stmtCheckEmail = $con->prepare($checkEmailQuery);
    $stmtCheckEmail->bind_param("s", $email);
    $stmtCheckEmail->execute();
    $resultCheckEmail = $stmtCheckEmail->get_result();

    if ($resultCheckEmail && $resultCheckEmail->num_rows > 0) {
        echo "<script>alert('Email already exists in the database.');
        window.location.replace('doctor.php');
        </script>";
        exit;
    }

    $sql = "INSERT INTO doctor (Doctor_ID, name, gender, phonenumber, email, password, photo) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $con->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("sssssss", $doctorId, $name, $gender, $phone, $email, $hashedPassword, $photoPath);

        if ($stmt->execute()) {
            $newDoctorId = $doctorId;
            
            $scheduleTimes = array(
                array('08:00:00', '08:30:00'),
                array('08:30:00', '09:00:00'),
                array('09:00:00', '09:30:00'),
                array('09:30:00', '10:00:00'),
                array('10:00:00', '10:30:00'),
                array('10:30:00', '11:00:00'),
                array('11:00:00', '11:30:00'),
                array('11:30:00', '12:00:00'),
                array('12:00:00', '12:30:00'),
                array('12:30:00', '13:00:00'),
                array('14:00:00', '14:30:00'),
                array('14:30:00', '15:00:00'),
                array('15:00:00', '15:30:00'),
                array('15:30:00', '16:00:00'),
                array('16:00:00', '16:30:00'),
                array('16:30:00', '17:00:00')
            );
            
            $scheduleSql = "INSERT INTO schedule (Doctor_ID, starttime, endtime) VALUES (?, ?, ?)";
            $stmtSchedule = $con->prepare($scheduleSql);
            
            if ($stmtSchedule) {
                $success = true;
                foreach ($scheduleTimes as $timeSlot) {
                    $stmtSchedule->bind_param("sss", $newDoctorId, $timeSlot[0], $timeSlot[1]);
                    if (!$stmtSchedule->execute()) {
                        $success = false;
                        error_log("Error inserting schedule: " . $stmtSchedule->error);
                        break;
                    }
                }
                
                $stmtSchedule->close();
                
                if (!$success) {
                    echo "<script>alert('Doctor added but failed to create all schedule slots.');
                    window.location.replace('doctor.php');
                    </script>";
                    exit;
                }
            } else {
                error_log("Error preparing schedule statement: " . $con->error);
            }
            
            $emailSent = sendDoctorEmail($email, $name, $doctorId, $plainPassword);
            
            if ($emailSent) {
                echo "<script>alert('New doctor added successfully with schedule slots. Credentials sent via email.');
                window.location.replace('doctor.php');
                </script>";
            } else {
                echo "<script>alert('New doctor added successfully with schedule slots, but failed to send email. Manual credential sharing required.');
                window.location.replace('doctor.php');
                </script>";
            }
        } else {
            echo "<script>alert('Error adding doctor: " . addslashes($stmt->error) . "');
            window.location.replace('doctor.php');
            </script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Error preparing statement: " . addslashes($con->error) . "');
        window.location.replace('doctor.php');
        </script>";
    }
}
?>