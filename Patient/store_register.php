<?php
include "../dbconnection.php";
include("email_content.php");
session_start();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $age = $_POST['age'];
    $phonenumber = $_POST['phonenumber'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $password = $_POST['password'];
    $ic = $_POST['ic_passport'];
    $ethnicity = $_POST['ethnicity'];
    $address1 = $_POST['address1'];
    $address2 = !empty($_POST['address2']) ? "'" . $_POST['address2'] . "'" : "NULL";
    $postcode = $_POST['postcode'];
    $state = $_POST['state'];
    
   
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
   
    $verification_code = bin2hex(random_bytes(32));
    
 
    $errors = array();
    
    
    $email_check_query = "SELECT * FROM patient WHERE email = '$email' LIMIT 1";
    $email_check_result = mysqli_query($con, $email_check_query);
    
    if(mysqli_num_rows($email_check_result) > 0) {
        $errors[] = "Email address is already registered";
    }

 
    $ic_check_query = "SELECT * FROM patient WHERE IC = '$ic' LIMIT 1";
    $ic_check_result = mysqli_query($con, $ic_check_query);
    
    if(mysqli_num_rows($ic_check_result) > 0) {
        $errors[] = "IC/Passport number is already registered";
    }
    
   
    $phone_check_query = "SELECT * FROM patient WHERE phonenumber = '$phonenumber' LIMIT 1";
    $phone_check_result = mysqli_query($con, $phone_check_query);
    
    if(mysqli_num_rows($phone_check_result) > 0) {
        $errors[] = "Phone number is already registered";
    }
    

    if(!empty($errors)) {
        if(count($errors) == 1) {
            $_SESSION['status'] = $errors[0] . ". Please use a different " . 
                (strpos($errors[0], 'Email') !== false ? "email address" : 
                (strpos($errors[0], 'IC/Passport') !== false ? "IC/Passport number" : "phone number")) . ".";
        } else {
            $_SESSION['status'] = "Multiple fields are already registered: " . implode(", ", $errors) . ". Please use different information.";
        }
        $_SESSION['status_code'] = "error";
        $_SESSION['error_count'] = count($errors);
        $_SESSION['error_types'] = $errors;
        header("Location: register.php");
        exit();
    }
    

    $insert_query = "INSERT INTO patient (firstname, lastname, age, phonenumber, email, gender, password, IC, ethnicity, address1, address2, postcode, state, v_code, verification_status) 
                    VALUES ('$firstname', '$lastname', '$age', '$phonenumber', '$email', '$gender', '$hashed_password', '$ic', '$ethnicity', '$address1', $address2, '$postcode', '$state', '$verification_code', 0)";
    
    $insert_result = mysqli_query($con, $insert_query);
    
    if($insert_result) {
       
        $email_sent = sendmail_verify($email, $verification_code, 'registration');
        
        if($email_sent) {
            $_SESSION['user_email'] = $email;
            $_SESSION['verification_code'] = $verification_code;
            $_SESSION['status'] = "Registration successful! Verification email sent.";
            $_SESSION['status_code'] = "success";
            $_SESSION['start_email'] = "start";
            header("Location: email-verification-sent.php");
            exit();
        } else {
            $_SESSION['status'] = "Registration successful but failed to send verification email. Please contact support.";
            $_SESSION['status_code'] = "warning";
            header("Location: register.php");
            exit();
        }
    } else {
        $_SESSION['status'] = "Registration failed. Please try again.";
        $_SESSION['status_code'] = "error";
        header("Location: register.php");
        exit();
    }
} else {
    header("Location: register.php");
    exit();
}
?>