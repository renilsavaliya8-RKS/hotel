<?php
if(!isset($_SESSION['loggedUserId']) && isset($_COOKIE['user_email']) && isset($_COOKIE['user_id'])) {
    // If user is not logged in but has remember me cookies
    $email = $_COOKIE['user_email'];
    $user_id = $_COOKIE['user_id'];
    
    // Verify the cookie data against database
    $select_user = "SELECT * FROM users_details WHERE Email='$email' AND UserId='$user_id'";
    $result = mysqli_query($con, $select_user);
    $row = mysqli_fetch_array($result);
    
    if($row) {
        // If user found, create session
        $_SESSION['loggedUserName'] = $row['FirstName'];
        $_SESSION['loggedUserId'] = $row['UserId'];
    } else {
        // If no matching user found, clear cookies
        setcookie("user_email", "", time() - 3600, "/");
        setcookie("user_id", "", time() - 3600, "/");
    }
}
?> 