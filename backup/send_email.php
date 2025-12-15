<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to      = "raoofp337@hotmail.com";  // Change to your email
    $subject = "Form Submission: " . $_POST['inquiry'];

    $message = "Name: " . $_POST['name'] . "\n";
    $message .= "Email: " . $_POST['email'] . "\n";
    $message .= "Inquiry: " . $_POST['inquiry'] . "\n";
    $message .= "Message:\n" . $_POST['message'];

    $headers = "From: aseebshibin@gmail.com\r\n";
    $headers .= "Reply-To: " . $_POST['email'] . "\r\n";

    if (mail($to, $subject, $message, $headers)) {
        echo "Thank you! Your message has been sent.";
    } else {
        echo "Sorry, your message could not be sent.";
    }
}
?>
