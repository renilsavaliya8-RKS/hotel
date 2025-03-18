<?php

include('include/functions.php');

if(isset($_POST['user_registration'])){
    include('db_connection.php'); // Ensure database connection is included

    $firstname = mysqli_real_escape_string($con, $_POST['firstname']);
    $lastname = mysqli_real_escape_string($con, $_POST['lastname']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $contactno = mysqli_real_escape_string($con, $_POST['contactno']);  
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $confirmPassword = mysqli_real_escape_string($con, $_POST['conformPassword']);

    // Profile image upload
    $profileImageName = $_FILES["profileImage"]["name"];
    $tempname = $_FILES["profileImage"]["tmp_name"];   
    $folder = "assets/picture/profiles/".$profileImageName;

    // Check if the username or email already exists
    $User_details = "SELECT * FROM users_details WHERE FirstName='$firstname' OR Email='$email'";
    $result = mysqli_query($con, $User_details) or die("Error fetching user details!");
    $num = mysqli_num_rows($result);

    if ($firstname == "admin") {
        $error = "Invalid Username (You cannot use 'admin' as your username!)";
        error("signup.php", $error);
    } elseif ($num > 0) {
        $error = "Username or email ID is already taken!";
        error("signup.php", $error);
    } else {
        // Password validation
        $number = preg_match('@[0-9]@', $password);
        $uppercase = preg_match('@[A-Z]@', $password);
        $lowercase = preg_match('@[a-z]@', $password);
        $specialChars = preg_match('@[^\w]@', $password);

        if (strlen($password) < 8 || !$number || !$uppercase || !$lowercase || !$specialChars) {
            $error = "Password must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character.";
            error("signup.php", $error);
        } elseif ($password !== $confirmPassword) {
            $error = "Password and confirm password do not match!";
            error("signup.php", $error);
        } else {
            // Encrypt the password before storing it
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            // Insert user into database
            $insert = "INSERT INTO users_details (FirstName, LastName, Email, Password, ContactNo, Gender, ProfileImage) 
                       VALUES ('$firstname', '$lastname', '$email', '$hashedPassword', '$contactno', '$gender', '$profileImageName')";

            if (mysqli_query($con, $insert)) {
                if (!move_uploaded_file($tempname, $folder)) {
                    $error = "Error in uploading profile image. Try again later!";
                    error("signup.php", $error);
                } else {
                    header("Location: login.php");
                    exit();
                }
            } else {
                $error = "Error in registration. Please try again later!";
                error("signup.php", $error);
            }
        }
    }
}
?>
