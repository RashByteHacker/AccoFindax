<?php
date_default_timezone_set('Africa/Nairobi'); 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'config.php';
require 'vendor/autoload.php'; // or include PHPMailer classes manually if no composer

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", time() + 3600); // 1 hour

        $stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE email = ?");
        $stmt->bind_param("sss", $token, $expires, $email);
        $stmt->execute();

        $resetLink = "http://localhost/Accofinda/reset_password.php?token=$token";

        // Send email using PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // use your SMTP host
            $mail->SMTPAuth = true;
            $mail->Username = 'rashidartificiali@gmail.com'; // your Gmail or SMTP email
            $mail->Password = 'rcimcgwyalejhpjg';    // app password, NOT your Gmail login
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('rashidartificiali@gmail.com', 'Accofinda');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Link';
            $mail->Body = "Click the link below to reset your password:<br><a href='$resetLink'>$resetLink</a><br>This link expires in 1 hour.";

            $mail->send();
            echo "✅ Reset link sent to your email.";
        } catch (Exception $e) {
            echo "❌ Email failed to send. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "❌ No account found with that email.";
    }
}
?>
