<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

$mail = new PHPMailer(true);

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'dunjikfoto@gmail.com';
$mail->Password = 'wvdgnzxswyyqcuxc';
$mail->SMTPSecure = 'ssl';
$mail->Port = 465;

$mail->setFrom('dunjikfoto@gmail.com');
$mail->addAddress($_POST["email"]);
$mail->isHTML(true);
$mail->Subject = "=?UTF-8?B?" . base64_encode($_POST["subject"]) . "?=";
$mail->Body = $_POST["message"];

try {
    $mail->send();
    echo "Email successfully sent!";
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
