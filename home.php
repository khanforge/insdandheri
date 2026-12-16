<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$message = $_POST['message'];
$interest = $_POST['interest'];
$center = $_POST['center'];
$subject = $_POST['subject_line'];

$mail = new PHPMailer(true);

try {

$mail->isSMTP();
$mail->Host       = 'smtp.office365.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'pannache@insdandheri.com'; // your microsoft email
$mail->Password   = 'andheri@77';    // your email password
$mail->SMTPSecure = 'tls';
$mail->Port       = 587;

$mail->setFrom('pannache@insdandheri.com', 'Website Enquiry');
$mail->addAddress('pannache@insdandheri.com'); // where you want to receive

$mail->isHTML(true);
$mail->Subject = $subject;

$mail->Body = "
<h2>New Website Enquiry</h2>

<b>Name:</b> $name <br>
<b>Email:</b> $email <br>
<b>Phone:</b> $phone <br>
<b>Course Interest:</b> $interest <br>
<b>Center:</b> $center <br><br>

<b>Message:</b><br>
$message
";

$mail->send();

echo "<script>alert('Message Sent Successfully');window.location='index.html';</script>";

} catch (Exception $e) {

echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";

}

}
?>