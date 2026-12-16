<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$subject = $_POST['subject_line'];

$wish = $_POST['wish'];
$name = $_POST['name'];
$fname = $_POST['fname'];
$mname = $_POST['mname'];
$birth = $_POST['birth'];
$gender = $_POST['gender'];
$lastq = $_POST['lastq'];
$passing = $_POST['passing'];
$cdetails = $_POST['cdetails'];
$number = $_POST['number'];
$email = $_POST['email'];
$address = $_POST['address'];
$branch = $_POST['branch'];
$city = $_POST['city'];
$hear = $_POST['hear'];
$achieve = $_POST['achieve'];

$gname = $_POST['gname'];
$pnumber = $_POST['pnumber'];
$paddress = $_POST['paddress'];
$occu = $_POST['occu'];
$femail = $_POST['femail'];
$support = $_POST['support'];

$mail = new PHPMailer(true);

try {

$mail->isSMTP();
$mail->Host       = 'smtp.office365.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'pannache@insdandheri.com'; 
$mail->Password   = 'andheri@77';
$mail->SMTPSecure = 'tls';
$mail->Port       = 587;

$mail->setFrom('pannache@insdandheri.com', 'INSD Website');
$mail->addAddress('pannache@insdandheri.com');

$mail->isHTML(true);
$mail->Subject = $subject;

$mail->Body = "

<h2>New Online Application</h2>

<h3>Course Information</h3>
<b>Course Applied For:</b> $wish <br><br>

<h3>Personal Information</h3>
<b>Student Name:</b> $name <br>
<b>Father's Name:</b> $fname <br>
<b>Mother's Name:</b> $mname <br>
<b>Date of Birth:</b> $birth <br>
<b>Gender:</b> $gender <br>
<b>Last Qualification:</b> $lastq <br>
<b>Year of Passing:</b> $passing <br>

<h3>Contact Details</h3>
<b>Residential Phone:</b> $cdetails <br>
<b>Mobile Number:</b> $number <br>
<b>Email:</b> $email <br>
<b>Address:</b> $address <br>

<h3>Course Details</h3>
<b>Branch:</b> $branch <br>
<b>City:</b> $city <br>
<b>How did you hear about INSD:</b> $hear <br>

<h3>Student Goal</h3>
<b>What do you want to achieve:</b><br>
$achieve <br><br>

<h3>Parent / Guardian Information</h3>
<b>Guardian Name:</b> $gname <br>
<b>Phone:</b> $pnumber <br>
<b>Address:</b> $paddress <br>
<b>Occupation:</b> $occu <br>
<b>Email:</b> $femail <br>
<b>Support:</b> $support <br>

";

$mail->send();

echo "<script>
alert('Application submitted successfully');
window.location='index.html';
</script>";

} catch (Exception $e) {

echo "Mailer Error: {$mail->ErrorInfo}";

}

}
?>