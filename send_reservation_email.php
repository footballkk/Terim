<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
$conn = new mysqli('localhost', 'root', '', 'munira');
if($conn->connect_error){ die("DB Error: " . $conn->connect_error); }

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $res = $conn->prepare("SELECT full_name, phone, email, date, time, number_of_people FROM reservations WHERE id=?");
    $res->bind_param("i", $id);
    $res->execute();
    $result = $res->get_result();

    if($result->num_rows == 1){
        $row = $result->fetch_assoc();
        $full_name = $row['full_name'];
        $email = $row['email'];
        $date = $row['date'];
        $time = $row['time'];
        $people = $row['number_of_people'];

        if($email){
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'yourgmail@gmail.com';
                $mail->Password = 'your_app_password';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('yourgmail@gmail.com', 'Terim Restaurant');
                $mail->addAddress($email);

                $mail->Subject = 'Reservation Confirmation';
                $mail->Body = "
                    Dear $full_name,\n\n
                    Your reservation on $date at $time for $people people has been confirmed.\n
                    Thank you!
                ";
                $mail->send();

                // mark as sent
                $conn->query("UPDATE reservations SET confirmation_sent=1 WHERE id=$id");
                echo "Email sent successfully to $full_name";

            } catch(Exception $e){
                echo "Email failed: " . $mail->ErrorInfo;
            }
        }
    } else {
        echo "Reservation not found.";
    }

    $res->close();
}
$conn->close();
?>
