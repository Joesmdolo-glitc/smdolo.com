<?php
// IMPORTANT: Change this to the email address where you want to receive messages.
$recipient = "smdolojoe@gmail.com";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$subject = trim($_POST["subject"] ?? "");
$message = trim($_POST["message"] ?? "");

if ($name === "" || $subject === "" || $message === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo "Please provide a valid name, email, subject and message.";
    exit;
}

$nameSafe = htmlspecialchars($name, ENT_QUOTES, "UTF-8");
$subjectSafe = htmlspecialchars($subject, ENT_QUOTES, "UTF-8");
$messageSafe = htmlspecialchars($message, ENT_QUOTES, "UTF-8");

$headers = "From: " . $email . "\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$body = "New message from your portfolio website\n\n";
$body .= "Name: " . $nameSafe . "\n";
$body .= "Email: " . $email . "\n";
$body .= "Subject: " . $subjectSafe . "\n\n";
$body .= "Message:\n" . $messageSafe . "\n";

if (mail($recipient, $subjectSafe, $body, $headers)) {
    header("Location: thank-you.html");
    exit;
}

http_response_code(500);
echo "Your server could not send the message. Please configure PHP mail/SMTP on your hosting account.";
?>
