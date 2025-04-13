<?php

include("../include/functions.php");


//set paid 
if(isset($_POST['paymentType'])){
    $bookingID = $_POST['bookingId'];
    $Type = $_POST['paymentType'];
    $query_updateStatus = "UPDATE room_booking SET Status='Paid' where BookingId= '$bookingID'";

    // Room Id -> to set Available
    $query_fetchRoomId = "SELECT * from room_booking where BookingId= $bookingID ";
    $result = mysqli_query($con,$query_fetchRoomId);
    $row = mysqli_fetch_assoc($result);

    $query_insert = "INSERT INTO room_payment(BookingId,PaymentType,PaymentDate,Amount) values('$bookingID','$Type',CURDATE(),".$row['Amount'].")";
    
    $sendData = array();
    if( (mysqli_query($con,$query_updateStatus)) && (mysqli_query($con,$query_insert)) ){
        $message = "Payment Successful!";
        $sendData = array(
            "msg"=>$message,
            "error"=>""
        );
       
    }else{
        $error = "Oh no ! Your Payment is Failed , Try After sometimes";
        $sendData = array(
            "msg"=>"",
            "error"=>$error
        );
      
    }

    echo json_encode($sendData);
    exit;
}

header("Content-Type: application/json");
include '../include/dbConnect.php'; // Include your database connection file

$response = array(); // Initialize response array


// -------------------------------------- Event Action ------------------------------------------

//set paid for Event Booking

if(isset($_POST['eventPaymentType'])){
    $bookingID = $_POST['eventBookingId'];
    $Type = $_POST['eventPaymentType'];
    $query_updateStatus = "UPDATE event_booking SET Status='Paid' where BookingId= '$bookingID'";

    echo '<script>window.location.reload();</script>';
    // Room Id -> to set Available
    $query_fetchRoomId = "SELECT * from event_booking where BookingId= $bookingID ";
    $result = mysqli_query($con,$query_fetchRoomId);
    $row = mysqli_fetch_assoc($result);

    $query_insert = "INSERT INTO event_payment(BookingId,PaymentType,PaymentDate,Amount) values('$bookingID','$Type',CURDATE(),".$row['Amount'].")";
    $sendData = array();
    if( (mysqli_query($con,$query_updateStatus)) && (mysqli_query($con,$query_insert)) ){
        $message = "Payment Successful!";
        $sendData = array(
            "msg"=>$message,
            "error"=>""
        );

        
       
    }else{
        $error = "Oh no ! Your Payment is Failed , Try After sometimes";
        $sendData = array(
            "msg"=>"",
            "error"=>$error
        );

        header("Refresh:0");
      
    }

    echo json_encode($sendData);
    exit;
}


// Check if BookingId is received via POST request
if (isset($_POST['BookingId'])) {
    $bookingID = $_POST['BookingId'];

    // Use prepared statements to prevent SQL injection
    $stmt_fetchRoomId = $con->prepare("SELECT RoomId FROM room_booking WHERE BookingId = ?");
    $stmt_fetchRoomId->bind_param("i", $bookingID);
    $stmt_fetchRoomId->execute();
    $result = $stmt_fetchRoomId->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $roomId = $row["RoomId"];

        // Start transaction
        $con->begin_transaction();

        // Update booking status to 'Cancelled'
        $stmt_updateStatus = $con->prepare("UPDATE room_booking SET Status = 'Cancelled' WHERE BookingId = ?");
        $stmt_updateStatus->bind_param("i", $bookingID);
        $statusUpdated = $stmt_updateStatus->execute();

        // Update room availability
        $stmt_updateAvail = $con->prepare("UPDATE room_list SET Booking_status = 'Available' WHERE RoomId = ?");
        $stmt_updateAvail->bind_param("i", $roomId);
        $roomUpdated = $stmt_updateAvail->execute();

        // If both updates are successful, commit transaction
        if ($statusUpdated && $roomUpdated) {
            $con->commit();
            $response["success"] = true;
            $response["message"] = "Your booking was cancelled.";
            echo json_encode($response);
            exit;
        } else {
            $con->rollback();
            $response["success"] = false;
            $response["message"] = "Oh no! Your action failed. Please try again later.";
            echo json_encode($response);
            exit;
        }
    } else {
        $response["success"] = false;
        $response["message"] = "Invalid Booking ID!";

        echo json_encode($response);
        exit;
    }

    // Close prepared statements
    $stmt_fetchRoomId->close();
    $stmt_updateStatus->close();
    $stmt_updateAvail->close();
} else {
    $response["success"] = false;
    $response["message"] = "No Booking ID received!";

    echo json_encode($response);
    exit;
}

// Send JSON response
// echo json_encode($response);
// exit;




// cancel the event booking from client side


if(isset($_POST['eventBookingCancel'])){
    $bookingID = $_POST['bookingId'];
    $query_updateStatus = "UPDATE event_booking SET Status='Cancelled' where BookingId= '$bookingID'";

    // Event Id -> to set Available
    $query_fetchEventId = "SELECT EventId from event_booking where BookingId= $bookingID ";
    $result = mysqli_query($con,$query_fetchEventId);
    $row = mysqli_fetch_assoc($result);
    $query_updateAvail = "UPDATE event_list SET Booking_status='Available' where EventId= '".$row["EventId"]."'";


    $sendData = array();
    if(mysqli_query($con,$query_updateStatus)  &&  mysqli_query($con,$query_updateAvail) ){
        $error = "Your Booking Was Cancelled";
        $sendData = array(
            "msg"=>"",
            "error"=>$error
        );
       
    }else{
        $error = "Oh no ! Your Action is Failed , Try After sometimes";
        $sendData = array(
            "msg"=>"",
            "error"=>$error
        );
      
    }
    
    echo json_encode($sendData);
    exit;
}

?>