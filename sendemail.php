<?php
$to_email = "maheshbhawsar1966@gmail.com";
$subject = "Wynn Resort";
$body = "Thank You for Showing Interest in Wynn Resort";
$headers = "From: kartikbhawsar2@gmail.com";
 
if (mail($to_email, $subject, $body, $headers)) {
    echo "Email successfully sent to $to_email...";
} else {
    echo "Email sending failed...";
}
?>
