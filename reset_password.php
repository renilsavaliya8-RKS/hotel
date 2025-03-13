<?php
include('include/header.php');
require './include/dbConnect.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['token'] ?? ''; // Avoid undefined key errors
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($newPassword) || empty($confirmPassword)) {
        $error = "Both password fields are required!";
    } elseif ($newPassword !== $confirmPassword) {
        $error = "Passwords do not match!";
    } else {
        $new_password_hashed = password_hash($confirmPassword, PASSWORD_DEFAULT);
    
        date_default_timezone_set("Asia/Kolkata"); // Set the timezone
        $crr_time = date("Y-m-d H:i:s");

        // ✅ Corrected: Use MySQLi's `bind_param()` properly
        $stmt = $con->prepare("SELECT Email FROM users_details WHERE reset_token=? AND token_expiry > ?");
        $stmt->bind_param("ss", $token, $crr_time); // Bind parameters
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close(); // ✅ Close statement after fetching results
        
        if ($user) {
            $stmt = $con->prepare("UPDATE users_details SET password=?, reset_token=NULL, token_expiry=NULL WHERE Email=?");
            $stmt->bind_param("ss", $new_password_hashed, $user['Email']); // Bind parameters
            $stmt->execute();
            $stmt->close(); // ✅ Close statement after execution
            $success = "Password updated successfully!";
        } else {
            $error = "Invalid or expired token!";
        }
    }
}
?>

<form method="POST">
    <input type="hidden" name="token" value="<?= isset($_GET['token']) ? htmlspecialchars($_GET['token']) : '' ?>">

    <input type="password" name="new_password" placeholder="New Password" class="form-control-1" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" class="form-control-1" style="margin-top:20px;" required>
    
    <button type="submit" class="btn btn-primary login-btn btn-block" style="display: flex; justify-content: center; align-items: center; height: auto; width: 50%; margin: auto; margin-top: 20px; margin-bottom:100px;">Reset Password</button>
</form>

<?php
if (isset($error)) {
    echo "<p style='color: red;'>$error</p>";
}
if (isset($success)) {
    echo "<p style='color: green;'>$success</p>";
}
?>
