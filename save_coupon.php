<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$con = mysqli_connect("localhost:3306", "root", "root", "giveaway");

if (!$con) {
    die("Database connection failed");
}

$code = $_GET['code'] ?? '';
$email = trim($_GET['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address");
}

$stmt = mysqli_prepare(
    $con,
    "UPDATE users SET coupon_code = ? WHERE email = ?"
);

mysqli_stmt_bind_param($stmt, "ss", $code, $email);
$run = mysqli_stmt_execute($stmt);

if ($run && mysqli_stmt_affected_rows($stmt) >= 0) {

    $mail = new PHPMailer(true);

    try {

        $env = parse_ini_file('C:/xampp/private/maku.env');

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = $env['SMTP_EMAIL'];
        $mail->Password = $env['SMTP_PASSWORD'];

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom($env['SMTP_EMAIL'], 'Giveaway');
        $mail->addAddress($email);

        $mail->Subject = "Your Coupon Code";
        $mail->Body = "Congratulations! Your coupon code is: " . $code;

        $mail->send();

        echo "Coupon saved and email sent to: " .
             htmlspecialchars($email);

    } catch (Exception $e) {
        echo "Email failed: " . htmlspecialchars($mail->ErrorInfo);
    }

} else {
    echo "Database Error";
}

?>