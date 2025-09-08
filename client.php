<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/PHPMailer-master/src/Exception.php';
require 'phpmailer/PHPMailer-master/src/PHPMailer.php';
require 'phpmailer/PHPMailer-master/src/SMTP.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check form submitted
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit'])) {
    
    // DB Connection
    $conn = mysqli_connect('localhost', 'root', '', 'demo_3');
    if (!$conn) {
        die("DB Connection Failed: " . mysqli_connect_error());
    }

    // Collect data
    $invoice_id = trim($_POST['invoice_id'] ?? '');
    $client_name = trim($_POST['client_name'] ?? '');
    $recruiter = trim($_POST['recruiter'] ?? '');
    $created_date = trim($_POST['created_date'] ?? date('Y-m-d'));
    $client_email = trim($_POST['client_email'] ?? '');

    function sanitizeCurrency($val) {
        $val = str_replace([',', '₹', ' '], '', $val);
        return (float) filter_var($val, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }

    $sub_total = sanitizeCurrency($_POST['sub_total'] ?? 0);
    $gst_amount = sanitizeCurrency($_POST['gst_amount'] ?? 0);
    $total_amount = sanitizeCurrency($_POST['total_amount'] ?? 0);

    // Insert into DB
    $sql = "INSERT INTO invoices1 (invoice_id, client_name, recruiter, sub_total, gst_amount, total_amount, created_date)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Prepare Failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, 'sssddds', $invoice_id, $client_name, $recruiter, $sub_total, $gst_amount, $total_amount, $created_date);

    if (mysqli_stmt_execute($stmt)) {
        $inserted_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        // ✅ Send Email
        try {
            $mail = new PHPMailer(true);
            // $mail->SMTPDebug = 2;
            $mail->Debugoutput = 'html';

            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'riyassheriff08@gmail.com';
            $mail->Password   = 'jxziprhllzpmvfvs';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;


            $mail->setFrom('riyassheriff08@gmail.com', 'Riyas Sheriff');
           if (!empty($client_email)) {
           $mail->addAddress($client_email);
           echo "mail send successfully";  // client email form la irunthu
            } else {
            echo "❌ Client email is empty, cannot send mail.";
            exit; // stop execution
            }



            $mail->isHTML(true);
            $mail->Subject = 'Invoice Generated';
            $mail->Body    = "Dear $client_name,<br><br>Your invoice <b>$invoice_id</b> has been successfully created.<br><br>Thanks.";
$mail->addAttachment($_SESSION['last_pdf']);
            // Attach PDF if exists
            if (!empty($_SESSION['last_pdf']) && file_exists($_SESSION['last_pdf'])) {
                $mail->addAttachment($_SESSION['last_pdf']);
            }

            $mail->send();
             $mailStatus = "✅ Mail sent successfully to $client_email";
        } catch (Exception $e) {
            $mailStatus = "❌ Mail could not be sent. Error: " . $mail->ErrorInfo;
        }
                $_SESSION['client_name'] = $client_name;
$_SESSION['client_email'] = $client_email;
         $_SESSION['message'] = "Invoice saved successfully. $mailStatus";
  

        // Redirect after success
         header("Location: view1.php?success=1&id=$inserted_id");
         exit;

    } else {
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        die("Insert Failed: " . htmlspecialchars($error));
    }
}
?>
