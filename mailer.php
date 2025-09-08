<?php
session_start(); 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_POST["submit"])) {

    require 'phpmailer/PHPMailer-master/src/Exception.php';
    require 'phpmailer/PHPMailer-master/src/PHPMailer.php';
    require 'phpmailer/PHPMailer-master/src/SMTP.php';

    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; 
        $mail->SMTPAuth   = true;
        $mail->Username   = 'riyassheriff08@gmail.com';  // your gmail
        $mail->Password   = 'jxziprhllzpmvfvs';      // your app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        //Recipients
        $mail->setFrom('riyassheriff08@gmail.com', 'Riyas Sheriff'); // from address
        $mail->addAddress($_POST['email'], $_POST['name']); // receiver details from form

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Test Email from PHPMailer';
        $mail->Body    = 'Hello <b>' . $_POST['name'] . '</b>, this is a test email sent using PHPMailer!';
        $mail->AltBody = 'Hello ' . $_POST['name'] . ', this is a plain text version of the email content.';
        
          if (!empty($_SESSION['last_pdf']) && file_exists($_SESSION['last_pdf'])) {
            $mail->addAttachment($_SESSION['last_pdf']);
          }

        $mail->send();
        echo '✅ Message has been sent successfully!';
    } catch (Exception $e) {
        echo "❌ Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Email Form</title>
  <style>
    .navbar {
      display: flex;
      background: #fdfdff;
      padding: 10px;
      align-items: center;
      border-radius:10px;
      justify-content: center;
      gap:30px;
      margin-right:1200px;
      
    }
    .navbar a {
      color: black;
      text-decoration: none;
      padding: 10px 15px;
      font-weight: bold;
      
    
    }
    .navbar a:hover {
      background: #f5f5f5;
      border-radius: 10px;
    }
  </style>
</head>
<body>
    <div class="navbar">
    <a href="client1.php">Home</a>
    <a href="mailer.php">E-Mail</a>
    </div>
  <h2>Contact Form</h2>
  <form action="mailer.php" method="post">
    <label for="name">Name:</label><br>
    <input type="text" id="name" name="name" required><br><br>

    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <button type="submit" name="submit">Send</button>
  </form>
</body>
</html>
