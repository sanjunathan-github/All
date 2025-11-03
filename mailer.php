<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {

    $to = "sanjunathan.ts@gmail.com"; // <-- replace with your email

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $Services = $_POST['service'];
    $message = $_POST['message'];

    $subject = "New Message from All City Services Website";

    $body = "
    Name: $name\n
    Email: $email\n
    Phone: $phone\n
    Services: $service\n
    Message:\n$message
    ";

    $headers = "From: $email";

    // Send Email
    if(mail($to, $subject, $body, $headers)) {
        echo "Thank you! Your message has been sent.";
    } else {
        echo "Sorry, email could not be sent. Contact support.";
    }
}
?>