<?php
require __DIR__ . '/../vendor/autoload.php';
// Install via composer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

function sendResetEmail($email, $resetLink) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        // Enable verbose debug output for diagnosis (remove in production)
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        $mail->Debugoutput = 'html';
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'renilsavaliya08@gmail.com';
        $mail->Password = 'lpwkupdmolmprzvh';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        // Relax SSL checks for local/dev testing; remove or tighten for production
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];

        $mail->setFrom('renilsavaliya08@gmail.com', 'Ek Dantay Hotel');
        $mail->addAddress($email);
        $mail->Subject = "Password Reset";
        $mail->Body = "Click this link to reset your password: $resetLink";

        $mail->send();
    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
