<?php
include('include/header.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require './include/dbConnect.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // Check if email exists
    $stmt = $con->prepare("SELECT email FROM users_details WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) { // ✅ MySQLi uses num_rows instead of rowCount()
        $stmt->close(); // Close the previous statement

        // Generate secure token
        $token = bin2hex(random_bytes(32));
        date_default_timezone_set("Asia/Kolkata");
        $expiry_time = date("Y-m-d H:i:s", strtotime("+2 hours"));

        // Store token in database
        $stmt = $con->prepare("UPDATE users_details SET reset_token=?, token_expiry=? WHERE email=?");
        $stmt->bind_param("sss", $token, $expiry_time, $email);
        $stmt->execute();
        $stmt->close();

        // Generate reset link
        $reset_link = "http://localhost/EkDantayHotel/reset_password.php?token=" . urlencode($token);

        // Send email with PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'mahimangaming39@gmail.com';
            $mail->Password = 'bzci yqyw zcev diqj'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('no-reply@example.com', 'Ek Dantay Hotel');
            $mail->addAddress($email);
            $mail->Subject = "Password Reset Request";
            $mail->Body = "Click the link below to reset your password:\n\n$reset_link\n\nThis link is valid for 2 hours.";

            $mail->send();
            echo "A password reset link has been sent to your email.";
        } catch (Exception $e) {
            echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "Email not found.";
    }
}
?>

<form method="POST">
    <input type="email" name="email" placeholder="Enter your email" class="form-control-1" required>
    <button type="submit" class="btn btn-primary login-btn btn-block" style="display: flex; justify-content: center; align-items: center; width: 50%; margin: auto; margin-top: 20px; margin-bottom:100px;">
        Send Password Reset Link
    </button>
</form>

<?php include('include/footer.php'); ?>
