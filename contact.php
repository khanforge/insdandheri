<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$interest = $_POST['intrest'];
$address = $_POST['address'];
$subject = $_POST['subject_line'];

$mail = new PHPMailer(true);

try {

$mail->isSMTP();
$mail->Host       = 'smtp.office365.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'pannache@insdandheri.com';   // Microsoft email
$mail->Password   = 'andheri@77';           // Microsoft password
$mail->SMTPSecure = 'tls';
$mail->Port       = 587;

$mail->setFrom('pannache@insdandheri.com', 'Website Contact Form');
$mail->addAddress('pannache@insdandheri.com'); // where you want to receive mail

$mail->addReplyTo($email, $name);

$mail->isHTML(true);

$mail->Subject = $subject;

$mail->Body = "
<h3>New Inquiry from Website</h3>

<table border='1' cellpadding='10'>
<tr>
<td><b>Name</b></td>
<td>$name</td>
</tr>

<tr>
<td><b>Email</b></td>
<td>$email</td>
</tr>

<tr>
<td><b>Phone</b></td>
<td>$phone</td>
</tr>

<tr>
<td><b>Course of Interest</b></td>
<td>$interest</td>
</tr>

<tr>
<td><b>Address</b></td>
<td>$address</td>
</tr>
</table>
";

$mail->send();

echo "Message Sent Successfully";

} catch (Exception $e) {

echo "Mailer Error: " . $mail->ErrorInfo;

}

}

?>