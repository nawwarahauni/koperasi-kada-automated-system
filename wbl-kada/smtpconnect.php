<?php
require 'config.php';

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_EMAIL;
    $mail->Password = SMTP_PASSWORD;       
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Email details
    $mail->setFrom('admin@kada.com', 'Koperasi Kakitangan KADA Kelantan');
    $mail->addAddress($email, $name);
?>