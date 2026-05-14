<?php
session_start();
include "../dbconnection.php";


if (!isset($_SESSION['patient_id'])) {
    header('Location: login.php');
    exit();
}


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: my_profile.php');
    exit();
}

try {
  
    $patient_id = $_SESSION['patient_id'];
    
   
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $ethnicity = trim($_POST['ethnicity'] ?? '');
    $address1 = trim($_POST['address1'] ?? '');
    $address2 = trim($_POST['address2'] ?? '');
    $postcode = trim($_POST['postcode'] ?? '');
    $state = trim($_POST['state'] ?? '');
    
    
    $errors = [];
    
   
    if (empty($firstname)) {
        $errors[] = 'First name is required';
    } elseif (strlen($firstname) < 2) {
        $errors[] = 'First name must be at least 2 characters';
    }
    
    if (empty($lastname)) {
        $errors[] = 'Last name is required';
    } elseif (strlen($lastname) < 2) {
        $errors[] = 'Last name must be at least 2 characters';
    }
    
  
    if (empty($age)) {
        $errors[] = 'Age is required';
    } else {
        $ageNum = intval($age);
        if ($ageNum < 1 || $ageNum > 150) {
            $errors[] = 'Age must be between 1 and 150';
        }
    }
    
    if (empty($gender)) {
        $errors[] = 'Gender is required';
    } elseif (!in_array($gender, ['Male', 'Female'])) {
        $errors[] = 'Invalid gender selection';
    }
    
    if (empty($ethnicity)) {
        $errors[] = 'Ethnicity is required';
    }
    
    if (empty($address1)) {
        $errors[] = 'Address line 1 is required';
    } elseif (!preg_match('/\d/', $address1)) {
        $errors[] = 'Address should include a number';
    }
    
    if (empty($postcode)) {
        $errors[] = 'Postcode is required';
    } elseif (!preg_match('/^\d{5}$/', $postcode)) {
        $errors[] = 'Postcode must be 5 digits';
    }
    
    if (empty($state)) {
        $errors[] = 'State is required';
    }
    
   
    $allowed_states = [
        'Johor', 'Kedah', 'Kelantan', 'Kuala Lumpur', 'Labuan', 'Melaka',
        'Negeri Sembilan', 'Pahang', 'Penang', 'Perak', 'Perlis', 'Putrajaya',
        'Sabah', 'Sarawak', 'Selangor', 'Terengganu'
    ];
    
    if (!in_array($state, $allowed_states)) {
        $errors[] = 'Invalid state selection';
    }
    
  
    $allowed_ethnicities = [
        'Malay', 'Chinese', 'Indian', 'Bumiputera Sabah', 'Bumiputera Sarawak',
        'Other Bumiputera Sabah', 'Other Bumiputera Sarawak', 'Orang Asli',
        'Bajau', 'Kadazan', 'Kadazan Dusun', 'Murut', 'Malay Sarawak',
        'Melanau', 'Kadayan', 'Iban', 'Bidayuh', 'Others'
    ];
    
    if (!in_array($ethnicity, $allowed_ethnicities)) {
        $errors[] = 'Invalid ethnicity selection';
    }
    
    
    if (!empty($errors)) {
        $_SESSION['profile_status'] = implode(', ', $errors);
        $_SESSION['profile_status_code'] = 'error';
        header('Location: my_profile.php');
        exit();
    }
    
    
    $sql = "UPDATE patient SET 
                firstname = ?,
                lastname = ?,
                age = ?,
                gender = ?,
                ethnicity = ?,
                address1 = ?,
                address2 = ?,
                postcode = ?,
                state = ?
            WHERE patient_id = ?";
    
    $stmt = $con->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Database prepare error: " . $con->error);
    }
    
    $stmt->bind_param("sssssssssi", 
        $firstname, 
        $lastname, 
        $age,
        $gender, 
        $ethnicity, 
        $address1, 
        $address2, 
        $postcode, 
        $state, 
        $patient_id
    );
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            // Update session data with new values
            $_SESSION['firstname'] = $firstname;
            $_SESSION['lastname'] = $lastname;
            $_SESSION['age'] = $age;
            $_SESSION['gender'] = $gender;
            $_SESSION['ethnicity'] = $ethnicity;
            $_SESSION['address1'] = $address1;
            $_SESSION['address2'] = $address2;
            $_SESSION['postcode'] = $postcode;
            $_SESSION['state'] = $state;
            
            $_SESSION['profile_status'] = 'Your profile has been updated successfully!';
            $_SESSION['profile_status_code'] = 'success';
            
           
            error_log("Profile updated for patient ID: $patient_id at " . date('Y-m-d H:i:s'));
        } else {
            $_SESSION['profile_status'] = 'No changes were made to your profile.';
            $_SESSION['profile_status_code'] = 'info';
        }
    } else {
        throw new Exception("Database execution error: " . $stmt->error);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
 
    error_log("Profile update error: " . $e->getMessage());
    $_SESSION['profile_status'] = 'An error occurred while updating your profile. Please try again.';
    $_SESSION['profile_status_code'] = 'error';
}


header('Location: my_profile.php');
exit();
?>