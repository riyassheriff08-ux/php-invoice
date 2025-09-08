<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/PHPMailer-master/src/Exception.php';
require 'phpmailer/PHPMailer-master/src/PHPMailer.php';
require 'phpmailer/PHPMailer-master/src/SMTP.php';

if (isset($_POST['send_mail'])) {
   $client_name  = $_SESSION['client_name'] ?? '';
$client_email = $_SESSION['client_email'] ?? '';

    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'riyassheriff08@gmail.com';
        $mail->Password   = 'jxziprhllzpmvfvs'; // app password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        //Recipients
        $mail->setFrom('riyassheriff08@gmail.com', 'Riyas Sheriff');
        if (!empty($client_email)) {
           $mail->addAddress($client_email);
           echo "mail send successfully";  // client email form la irunthu
            } else {
            echo "❌ Client email is empty, cannot send mail.";
            exit; // stop execution
            }

        //Content
        $mail->isHTML(true);
        $mail->Subject = 'Test Invoice Email';
        $mail->Body    = 'Hello <b>' . $client_name . '</b>, this is your invoice mail.';
        $mail->addAttachment($_SESSION['last_pdf']);
          

        $mail->send();
        $_SESSION['message'] = "Invoice mail sent successfully!";
        header("Location: client1.php");
        exit;
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    echo "No client selected!";
}
?>
