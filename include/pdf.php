<?php
include("functions.php");
require('fpdf/fpdf.php');
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Function to generate PDF
function generatePDF($result, $isRoomBooking = true) {
    $pdf = new FPDF();
    $pdf->AddPage();

    // Add blue background for the header
    $pdf->SetFillColor(204, 154, 72); 
    $pdf->Rect(0, 0, 210, 40, 'F');

    // Add hotel logo
    $pdf->Image('C:\xampp3\htdocs\EkDantayHotel\assets\picture\blue.black.ekdantay.png', 10, 0, 40);

    // Hotel Name in Header
    $pdf->SetFont('Arial', 'B', 20);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(0, 20, "Ek Dantay Hotel", 0, 1, 'C');
    $pdf->Ln(10);

    // Invoice Title
    $pdf->SetFont('Arial', 'B', 18);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Cell(0, 10, $isRoomBooking ? "ROOM BOOKING INVOICE" : "EVENT BOOKING INVOICE", 0, 1, 'C');
    $pdf->Ln(5);

    // Draw bordered box
    $pdf->SetLineWidth(0.5);
    $pdf->Rect(10, 50, 190, 180);

    // User Details
    $pdf->SetFont('Arial', '', 12);
    $pdf->Ln(10);
    $pdf->Cell(100, 8, "User Name", 0, 0);
    $pdf->Cell(50, 8, ": " . $result['FirstName'], 0, 1);

    $pdf->Cell(100, 8, "Email", 0, 0);
    $pdf->Cell(50, 8, ": " . $result['Email'], 0, 1);

    $pdf->Cell(100, 8, "Phone Number", 0, 0);
    $pdf->Cell(50, 8, ": " . $result['Phone_number'], 0, 1);
    $pdf->Ln(5);

    // Booking Details
    $pdf->SetFillColor(200, 200, 200);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(180, 10, $isRoomBooking ? "ROOM BOOKING DETAILS" : "EVENT BOOKING DETAILS", 1, 1, 'C', true);

    $pdf->SetFont('Arial', '', 12);

    if ($isRoomBooking) {
        $pdf->Cell(100, 8, "Check-in Date", 1);
        $pdf->Cell(80, 8, $result['CheckIn'], 1, 1);

        $pdf->Cell(100, 8, "Check-out Date", 1);
        $pdf->Cell(80, 8, $result['CheckOut'], 1, 1);

        $pdf->Cell(100, 8, "No of Guests", 1);
        $pdf->Cell(80, 8, $result['NoOfGuest'], 1, 1);

        $pdf->Cell(100, 8, "Room Type", 1);
        $pdf->Cell(80, 8, $result['RoomType'], 1, 1);

        $pdf->Cell(100, 8, "Room Number", 1);
        $pdf->Cell(80, 8, $result['RoomNumber'], 1, 1);
    } else {
        $pdf->Cell(100, 8, "Event Date", 1);
        $pdf->Cell(80, 8, $result['Event_date'], 1, 1);

        $pdf->Cell(100, 8, "Event Time", 1);
        $pdf->Cell(80, 8, $result['EventTime'], 1, 1);

        $pdf->Cell(100, 8, "Package (Hrs)", 1);
        $pdf->Cell(80, 8, $result['Package'] . " Hrs", 1, 1);

        $pdf->Cell(100, 8, "Event Type", 1);
        $pdf->Cell(80, 8, $result['EventType'], 1, 1);

        $pdf->Cell(100, 8, "Hall Number", 1);
        $pdf->Cell(80, 8, $result['HallNumber'], 1, 1);
    }

    // Payment Details
    $pdf->Ln(5);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetFillColor(200, 200, 200);
    $pdf->Cell(180, 10, "PAYMENT DETAILS", 1, 1, 'C', true);

    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(100, 8, "Date of Booking", 1);
    $pdf->Cell(80, 8, $result['Date'], 1, 1);

    $pdf->Cell(100, 8, "Total Amount", 1);
    $pdf->Cell(80, 8, "Rs." . $result['Amount'], 1, 1);

    $pdf->Cell(100, 8, "Status", 1);
    $pdf->SetTextColor(0, 255, 0);
    $pdf->Cell(80, 8, $result['Status'], 1, 1);

    // Footer
    $pdf->Ln(15);
    $pdf->SetFont('Arial', 'I', 14);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Cell(0, 10, "Thank you for booking with Ek Dantay Hotel!", 0, 1, 'C');

    ob_clean();
    $pdfPath = __DIR__ . '/invoice.pdf';
    $pdf->Output($pdfPath, 'F');

    return $pdfPath;
}

// Function to send email with PDF
function sendEmailWithPDF($recipientEmail, $pdfPath) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'mahimangaming39@gmail.com';
        $mail->Password = 'bzci yqyw zcev diqj';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('mahimangaming39@gmail.com', 'Ek Dantay Hotel');
        $mail->addAddress($recipientEmail);
        $mail->Subject = 'Your Booking Invoice';
        $mail->Body = 'Dear Customer, please find your invoice attached.';

        if (file_exists($pdfPath)) {
            $mail->addAttachment($pdfPath);
        } else {
            echo "❌ PDF file not found!";
            return;
        }

        if ($mail->send()) {
            echo "✅ Email sent successfully!";
        } else {
            echo "❌ Email could not be sent!";
        }
        if ($mail->send()) {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                Swal.fire({
                    title: 'DONE 👍',
                    text: '✅ Email sent successfully!',
                    icon: 'success'
                }).then(() => {
                    window.location.href = '../index.php'; 
                });
            </script>";
        } else {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                Swal.fire({
                    title: 'Oops!!!',
                    text: '❌ Email could not be sent. Please try again!',
                    icon: 'error'
                }).then(() => {
                    window.location.href = '../index.php'; 
                });
            </script>";
        }
        
    } catch (Exception $e) {
        echo "❌ Mailer Error: " . $mail->ErrorInfo;
    }
}

// Handle Room Booking
if (isset($_POST['bookingId'])) {
    $bId = $_POST['bookingId'];
    $SQL = "SELECT rm.*, rt.RoomType, rl.RoomNumber, us.FirstName, us.Email FROM room_booking rm
            INNER JOIN room_list rl ON rl.RoomId = rm.RoomId
            INNER JOIN room_type rt ON rl.RoomTypeId = rt.RoomTypeId
            INNER JOIN users_details us ON us.Userid = rm.User_id
            WHERE BookingId ='$bId'";

    $query = mysqli_query($con, $SQL);
    $result = mysqli_fetch_assoc($query);

    $pdfPath = generatePDF($result, true);
    sendEmailWithPDF($result['Email'], $pdfPath);
}

// Handle Event Booking
if (isset($_POST['eventBookingId'])) {
    $bId = $_POST['eventBookingId'];
    $query = mysqli_query($con, "SELECT * FROM event_booking WHERE BookingId ='$bId'");
    $result = mysqli_fetch_assoc($query);

    $pdfPath = generatePDF($result, false);
    sendEmailWithPDF($result['Email'], $pdfPath);
}
?>
