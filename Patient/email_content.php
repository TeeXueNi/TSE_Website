<?php

require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';
require '../PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendmail_verify($email, $verification_code, $type) {
    //require 'vendor/autoload.php';
    $mail = new PHPMailer(true);

    try {
        // SMTP configuration
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->Username   = 'cuppajoy88@gmail.com'; 
        $mail->Password   = 'imjo jrya kyki hgjt'; 
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Enable SMTP authentication
        $mail->SMTPAuth = true;

        // Set sender and recipient
        $mail->setFrom('cuppajoy88@gmail.com', 'MIRC Clinic');
        $mail->addAddress($email);

        // Email content
        $mail->isHTML(true);

        switch ($type) {
            case 'registration':
                $subject = 'Verify your email';
                $body = '
                <!DOCTYPE html>
                <html>
                <head>
                    <style>
                        body { 
                            font-family: Arial, sans-serif; 
                            background-color: #f5f5f5;
                            margin: 0;
                            padding: 20px;
                        }
                        .container {
                            max-width: 600px;
                            margin: 0 auto;
                            background-color: white;
                            border-radius: 10px;
                            padding: 40px;
                            text-align: center;
                            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                        }
                        .logo {
                            width: 60px;
                            height: 60px;
                            background: linear-gradient(45deg, #e91e63, #9c27b0);
                            border-radius: 15px;
                            margin: 0 auto 30px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        }
                        .logo::before {
                            content: "✓";
                            color: white;
                            font-size: 24px;
                            font-weight: bold;
                        }
                        h1 {
                            color: #333;
                            font-size: 24px;
                            margin-bottom: 20px;
                        }
                        p {
                            color: #666;
                            font-size: 16px;
                            line-height: 1.5;
                            margin-bottom: 30px;
                        }
                        .verify-btn {
                            display: inline-block;
                            background-color: #333;
                            color: white;
                            padding: 15px 30px;
                            text-decoration: none;
                            border-radius: 8px;
                            font-size: 16px;
                            font-weight: 500;
                            margin-bottom: 30px;
                        }
                        .verify-btn a{
                            color: #fff; 
                        }
                        .verify-btn:hover {
                            background-color: #555;
                        }
                        .footer {
                            font-size: 14px;
                            color: #999;
                            margin-top: 30px;
                        }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="logo"></div>
                        <h1>Verify your email</h1>
                        <p>Please verify your email address by clicking the link below.</p>
                        <a href="http://localhost/TSE/Patient/verify-email.php?token='.$verification_code.'" class="verify-btn">Confirm my account</a>
                        <div class="footer">
                            <p>MRIC Healthcare Sdn Bhd</p>
                            <p>(201901033016)</p>
                        </div>
                    </div>
                </body>
                </html>';
                break;
                
            case 'resend':
                $subject = 'Verify your email - Resent';
                $body = '
                <!DOCTYPE html>
                <html>
                <head>
                    <style>
                        body { 
                            font-family: Arial, sans-serif; 
                            background-color: #f5f5f5;
                            margin: 0;
                            padding: 20px;
                        }
                        .container {
                            max-width: 600px;
                            margin: 0 auto;
                            background-color: white;
                            border-radius: 10px;
                            padding: 40px;
                            text-align: center;
                            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                        }
                        .logo {
                            width: 60px;
                            height: 60px;
                            background: linear-gradient(45deg, #e91e63, #9c27b0);
                            border-radius: 15px;
                            margin: 0 auto 30px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        }
                        .logo::before {
                            content: "✓";
                            color: white;
                            font-size: 24px;
                            font-weight: bold;
                        }
                        h1 {
                            color: #333;
                            font-size: 24px;
                            margin-bottom: 20px;
                        }
                        p {
                            color: #666;
                            font-size: 16px;
                            line-height: 1.5;
                            margin-bottom: 30px;
                        }
                        .verify-btn {
                            display: inline-block;
                            background-color: #333;
                            color: #fff;
                            padding: 15px 30px;
                            text-decoration: none;
                            border-radius: 8px;
                            font-size: 16px;
                            font-weight: 500;
                            margin-bottom: 30px;
                        }
                        .container a{
                            color: #fff; 
                        }
                        .verify-btn:hover {
                            background-color: #555;
                        }
                        .footer {
                            font-size: 14px;
                            color: #999;
                            margin-top: 30px;
                        }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="logo"></div>
                        <h1>Verify your email</h1>
                        <p>You requested to resend the verification email. Please verify your email address by clicking the link below.</p>
                        <a href="http://localhost/TSE/Patient/verify-email.php?token='.$verification_code.'" class="verify-btn">Confirm my account</a>
                        <div class="footer">
                            <p>MRIC Healthcare Sdn Bhd</p>
                            <p>(201901033016)</p>
                        </div>
                    </div>
                </body>
                </html>';
                break;
                
            default:
                $subject = 'Email Verification';
                $body = '<p>Please verify your email address.</p>';
                break;
        }
        
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        if($mail->send()){
            return true;
        } else {
            return false;
        }
    } catch (Exception $e) {
        return false;
    }
}
?>