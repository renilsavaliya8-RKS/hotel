<?php
require __DIR__ . '/../vendor/autoload.php';
// Install via composer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendResetEmail($email, $resetLink) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Change this to your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'mahimangaming39@gmail.com';
        $mail->Password = 'bzci yqyw zcev diqj';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('mahimangaming39@gmail.com', 'Ek Dantay Hotel');
        $mail->addAddress($email);
        $mail->Subject = "Password Reset";
        $mail->Body = "Click this link to reset your password: $resetLink";

        $mail->send();
    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
