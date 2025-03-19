<?php

// include('include/functions.php');

// if(isset($_POST['user_login'])){

//     $email=$_POST['email'];
//     $password=$_POST['password'];
//     $select_user="select * from  users_details where Email='$email' && Password ='$password'";
//     $result=mysqli_query($con,$select_user) or die ('failed to query');
//     $row=mysqli_fetch_array($result);
    
//     if(($row['Email']==$email) && password_verify($password, $row['Password']))
//     {
//         // Set session variables
//         $_SESSION['loggedUserName']=$row['FirstName'];
//         $_SESSION['loggedUserId']=$row['UserId'];
        
//         // Handle Remember Me functionality
//         if(isset($_POST['remember']) && $_POST['remember'] == 'on') {
//             // Create secure cookies that will last for 7 days
//             setcookie("user_email", $email, time() + (7 * 24 * 60 * 60), "/", "", true, true);
//             setcookie("user_id", $row['UserId'], time() + (7 * 24 * 60 * 60), "/", "", true, true);
//         }

//         if($row['Email']=="admin@gmail.com"){
//             header("Location:admin/dashboard.php?");
//         } 
//         else 
//         {
//             header("Location:index.php?");
//         }
//     }
//     else{
//         $error="Invalid Username and Password !";
//         error('login.php',$error);
//     } 
// }



// include('include/functions.php');
// include('config.php'); // Ensure database connection is included
// session_start();

// if (isset($_POST['user_login'])) {
//     $email = $_POST['email'];
//     $password = $_POST['password'];

    // Secure query to fetch user by email
    // $sql = "SELECT * FROM users_details WHERE Email = ?";
    // $stmt = $con->prepare($sql);
    // $stmt->bind_param("s", $email);
    // $stmt->execute();
    // $result = $stmt->get_result();
    // $row = $result->fetch_assoc();

    // Check if user exists and verify password
    // if ($row && password_verify($password, $row['Password'])) {
        // Set session variables
        // $_SESSION['loggedUserName'] = $row['FirstName'];
        // $_SESSION['loggedUserId'] = $row['UserId'];

        // Handle Remember Me functionality
        // if (isset($_POST['remember']) && $_POST['remember'] == 'on') {
            // Secure cookies (7 days)
            // setcookie("user_email", $email, time() + (7 * 24 * 60 * 60), "/", "", true, true);
            // setcookie("user_id", $row['UserId'], time() + (7 * 24 * 60 * 60), "/", "", true, true);
        // }

        // Redirect user
        //if ($row['Email'] == "admin@gmail.com") {
          //  header("Location: admin/dashboard.php");
        //} else {
            // header("Location: index.php");
        //}
        // exit;
    // } else {
        // $error = "Invalid Email or Password!";
        // error('login.php', $error);
    // }
// }



// include('include/functions.php');
// include('config.php'); // Ensure database connection
// session_start();

// // 🔹 ADMIN PASSWORD RESET (Optional - Run when needed)
// if (isset($_POST['reset_admin_password'])) {
//     $new_password = $_POST['new_password']; // Get password from form input
//     $hashed_password = password_hash($new_password, PASSWORD_BCRYPT); // Hash password

//     $sql = "UPDATE users_details SET Password = ? WHERE Email = 'admin@gmail.com'";
//     $stmt = $con->prepare($sql);
//     $stmt->bind_param("s", $hashed_password);
//     $stmt->execute();

//     if ($stmt->affected_rows > 0) {
//         echo "✅ Admin password updated successfully!";
//     } else {
//         echo "❌ Failed to update password!";
//     }
// }

// // 🔹 USER LOGIN PROCESS
// if (isset($_POST['user_login'])) {
//     $email = $_POST['email'];
//     $password = $_POST['password'];

//     // Secure query to fetch user by email
//     $sql = "SELECT * FROM users_details WHERE Email = ?";
//     $stmt = $con->prepare($sql);
//     $stmt->bind_param("s", $email);
//     $stmt->execute();
//     $result = $stmt->get_result();
//     $row = $result->fetch_assoc();

//     // Check if user exists and verify password
//     if ($row && password_verify($password, $row['Password'])) {
//         // Set session variables
//         $_SESSION['loggedUserName'] = $row['FirstName'];
//         $_SESSION['loggedUserId'] = $row['UserId'];
//         $_SESSION['is_admin'] = ($row['is_admin'] == 1) ? true : false; // Check if admin

//         // Handle Remember Me functionality
//         if (isset($_POST['remember']) && $_POST['remember'] == 'on') {
//             setcookie("user_email", $email, time() + (7 * 24 * 60 * 60), "/", "", true, true);
//             setcookie("user_id", $row['UserId'], time() + (7 * 24 * 60 * 60), "/", "", true, true);
//         }

//         // Redirect based on role
//         if ($_SESSION['is_admin']) {
//             header("Location: admin/dashboard.php"); // Redirect admin to dashboard
//         } else {
//             header("Location: index.php"); // Redirect normal user
//         }
//         exit;
//     } else {
//         $error = "❌ Invalid Email or Password!";
//         error('login.php', $error);
//     }
// }

include('include/functions.php');
include('include/dbConnect.php'); // Database connection
session_start();

if (isset($_POST['user_login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 🔹 Step 1: Check if the user is an Admin
    $sql = "SELECT * FROM admin WHERE Email = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if ($admin && password_verify($password, $admin['Password'])) {
        // ✅ Admin Login Successful
        $_SESSION['loggedUserName'] = "Admin"; 
        $_SESSION['loggedUserId'] = $admin['AdminID'];
        $_SESSION['is_admin'] = true;

        header("Location: admin/dashboard.php"); // Redirect admin
        exit;
    }

    // 🔹 Step 2: If not admin, check the users table
    $sql = "SELECT * FROM users_details WHERE Email = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['Password'])) {
        // ✅ Normal User Login Successful
        $_SESSION['loggedUserName'] = $user['FirstName'];
        $_SESSION['loggedUserId'] = $user['UserId'];
        $_SESSION['is_admin'] = false;

        header("Location: index.php"); // Redirect user
        exit;
    } else {
        // ❌ Login Failed
        $error = "Invalid Email or Password!";
        error('login.php', $error);
    }
}


?>