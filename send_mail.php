<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Load PHPMailer

function sendLoginEmail($toEmail, $name, $user_id, $password) {
    $mail = new PHPMailer(true);

    try {
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // or your SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'olorunmowajumarysc@gmail.com'; // your Gmail
        $mail->Password   = 'ejhspjrakeqiwmgo';     // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender and recipient
        $mail->setFrom('your_email@gmail.com', 'University HR System');
        $mail->addAddress($toEmail, $name);

        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'Staff Login Credentials';
        $mail->Body    = "
            <h3>Hello $name,</h3>
            <p>You have been registered to the staff portal.</p>
            <p><strong>User ID:</strong> $user_id<br>
            <strong>Password:</strong> $password</p>
            <p>Please log in and change your password after first login.</p>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
