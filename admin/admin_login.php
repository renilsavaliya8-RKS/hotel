<?php
include('../include/dbConnect.php'); // Ensure database connection

$admin_email = "admin@gmail.com"; 
$admin_password = "admin@123"; // Change this to your preferred password

// Hash the password
$hashed_password = password_hash($admin_password, PASSWORD_BCRYPT);

// Insert into admin table
$sql = "INSERT INTO admin (Email, Password) VALUES (?, ?)";
$stmt = $con->prepare($sql);
$stmt->bind_param("ss", $admin_email, $hashed_password);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "✅ Admin account created successfully!";
} else {
    echo "❌ Failed to create admin account!";
}
?>
