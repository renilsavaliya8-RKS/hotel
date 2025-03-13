<?php

include('include/functions.php');

if(isset($_POST['user_login'])){

    $email=$_POST['email'];
    $password=$_POST['password'];
    $select_user="select * from  users_details where Email='$email' && Password ='$password'";
    $result=mysqli_query($con,$select_user) or die ('failed to query');
    $row=mysqli_fetch_array($result);
    
    if(($row['Email']==$email) && ($row['Password']==$password))
    {
        // Set session variables
        $_SESSION['loggedUserName']=$row['FirstName'];
        $_SESSION['loggedUserId']=$row['UserId'];
        
        // Handle Remember Me functionality
        if(isset($_POST['remember']) && $_POST['remember'] == 'on') {
            // Create secure cookies that will last for 7 days
            setcookie("user_email", $email, time() + (7 * 24 * 60 * 60), "/", "", true, true);
            setcookie("user_id", $row['UserId'], time() + (7 * 24 * 60 * 60), "/", "", true, true);
        }

        if($row['Email']=="admin@gmail.com"){
            header("Location:admin/dashboard.php?");
        } 
        else 
        {
            header("Location:index.php?");
        }
    }
    else{
        $error="Invalid Username and Password !";
        error('login.php',$error);
    } 
}
?>