<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    
    // Check if email exists in DB (pseudo-code)
    // You'd query the DB and create a unique token

    // Generate a unique token
    $token = bin2hex(random_bytes(50)); // 100 characters

    // Save the token with expiration in your DB (pseudo-code)
    // Example: UPDATE users SET reset_token='$token', token_expiry=DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE email='$email'

    // Send email to user with the reset link
    $resetLink = "https://yourdomain.com/reset_password.php?token=$token";
    $subject = "Password Reset Request";
    $message = "Click the link below to reset your password:\n$resetLink";

    // You'd replace this with actual mail function
    mail($email, $subject, $message);

    echo "Password reset link sent to your email.";
}
?>