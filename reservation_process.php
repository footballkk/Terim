<?php
session_start();
$_SESSION['reservation_success'] = null;
$_SESSION['reservation_error'] = null;
$user_id = $_SESSION['user_id'] ?? 0;

// PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

// Twilio
// use Twilio\Rest\Client;

// If form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect form data
    $full_name = $_POST['booking-form-name'];
    $phone     = $_POST['booking-form-phone'];
    $email     = $_POST['booking-form-email'] ?? $_SESSION['email'] ?? null;
    $time      = $_POST['booking-form-time'];
    $date      = $_POST['booking-form-date'];
    $people    = $_POST['booking-form-number'];
    $message   = $_POST['booking-form-message'];

    // If user email exists (from login)
    // $email = $_SESSION['email'] ?? null;

    // Connect to MySQL
    $conn = new mysqli('localhost', 'root', '', 'munira');
    if ($conn->connect_error) {
        die("Database Connection Failed: " . $conn->connect_error);
    }

    // Check for double booking (same date & time)
    $stmt = $conn->prepare("SELECT id FROM reservations WHERE date = ? AND time = ?");
    $stmt->bind_param("ss", $date, $time);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['reservation_error'] = "This time slot is already booked. Please choose another time.";
header("Location: reservation.php");
exit;
    } else {

        // Insert reservation
$insert = $conn->prepare("
    INSERT INTO reservations (user_id, full_name, phone, email, date, time, number_of_people, message)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");
$insert->bind_param("isssssis", $user_id, $full_name, $phone, $email, $date, $time, $people, $message);      
     if ($insert->execute()) {
            $_SESSION['reservation_success'] = "Your reservation has been successfully placed!";
            // -------------------------------
            // SEND EMAIL CONFIRMATION TO USER
            // -------------------------------
            if ($email) {
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'seid21225@gmail.com';
                    $mail->Password = 'vhvinieuzyglkcoe';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    $mail->setFrom('yourgmail@gmail.com', 'Terim Restaurant');
                    $mail->addAddress($email);
                    $mail->Subject = 'Reservation Confirmation';
                    $mail->Body =
                        "Dear $full_name,\n\n" .
                        "Your reservation has been received!\n\n" .
                        "📅 Date: $date\n" .
                        "⏰ Time: $time\n" .
                        "👥 Number of People: $people\n\n" .
                        "Thank you for choosing Terim Restaurant!";
                    $mail->send();
                } catch (Exception $e) {
                    $_SESSION['reservation_error'] = "Email service temporarily unavailable.";
                }
            }
            // -------------------------------
            // SEND EMAIL TO ADMIN
            // -------------------------------
            $adminMail = new PHPMailer(true);
            try {
                $adminMail->isSMTP();
                $adminMail->Host = 'smtp.gmail.com';
                $adminMail->SMTPAuth = true;
                $adminMail->Username = 'seid21225@gmail.com';
                $adminMail->Password = 'vhvinieuzyglkcoe';
                $adminMail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $adminMail->Port = 587;
                $adminMail->setFrom('seid21225@gmail.com', 'Terim Booking System');
                $adminMail->addAddress('admin@gmail.com');
                $adminMail->Subject = 'New Reservation Received';
                $adminMail->Body =
                    "A new reservation has been made:\n\n" .
                    "Full Name: $full_name\n" .
                    "Phone: $phone\n" .
                    "Date: $date\n" .
                    "Time: $time\n" .
                    "People: $people\n" .
                    "Message: $message\n";
                $adminMail->send();
            } catch (Exception $e) {
               $_SESSION['reservation_error'] = "Admin notification email failed.";
            }
        } else {
            echo "Error saving reservation: " . $insert->error;
        }

        $insert->close();
    }

    $stmt->close();
    $conn->close();
}
header("Location: reservation.php");
exit;

?>
