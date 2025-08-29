<?php
session_start();
require 'config.php'; // Database connection
date_default_timezone_set("Africa/Nairobi");

// ✅ Load PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Make sure PHPMailer is installed via Composer

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if all fields are filled
    if (empty($full_name) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: register.php");
        exit();
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format.";
        header("Location: register.php");
        exit();
    }

    // Validate phone number
    if (!preg_match("/^[0-9]{7,15}$/", $phone)) {
        $_SESSION['error'] = "Invalid phone number format.";
        header("Location: register.php");
        exit();
    }

    // Check password match
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match.";
        header("Location: register.php");
        exit();
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION['error'] = "Email is already registered.";
        header("Location: register.php");
        exit();
    }

    // Insert tenant (role fixed as 'Tenant')
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $role = "Tenant";
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone_number, password, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $full_name, $email, $phone, $hashed_password, $role);

    if ($stmt->execute()) {
        // ✅ Email content
        $subject = "Welcome to Accofinda – Your Account is Ready";
        $message_body = "Hello $full_name,\n\n" .
            "Your account has been successfully created in the Accofinda system.\n\n" .
            "Role: $role\n" .
            "Email (Username): $email\n\n" .
            "You can now log in at:\n" .
            "https://Accofinda.com/login\n\n" .
            "For your security, please change your password after logging in.\n\n" .
            "If you have any questions, please contact us at support@accofinda.com.\n\n" .
            "Regards, Accofinda Team";

        // ✅ Send email using PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'rashidartificiali@gmail.com'; // your Gmail
            $mail->Password   = 'uxvtarleuiaciuri';   // Gmail App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('rashidartificiali@gmail.com', 'Accofinda');
            $mail->addAddress($email, $full_name);
            $mail->addReplyTo('support@accofinda.com', 'Support');

            $mail->Subject = $subject;
            $mail->Body    = $message_body;
            $mail->AltBody = $message_body; // for non-HTML mail clients

            $mail->send();
        } catch (Exception $e) {
            // Log error if needed
            error_log("Mailer Error: " . $mail->ErrorInfo);
        }

        $_SESSION['success'] = "Registration successful! Please check your email for details.";
        header("Location: register.php");
        exit();
    } else {
        $_SESSION['error'] = "Something went wrong. Please try again.";
        header("Location: register");
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accofinda | Tenant Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="../Images/AccofindaLogo1.jpg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #34445dff, #4e7158ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .register-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
            padding: 2rem;
            width: 100%;
            max-width: 450px;
        }

        .register-header {
            text-align: center;
            margin-bottom: 1rem;
        }

        .register-header h4 {
            font-weight: bold;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-primary {
            border-radius: 10px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="register-card">
        <div class="register-header">
            <i class="fa fa-home fa-3x text-primary mb-2"></i>
            <h4>Accofinda Tenant Registration</h4>
            <p class="text-muted">Find your perfect home easily</p>
        </div>

        <?php
        if (isset($_SESSION['error'])) {
            echo "<div class='alert alert-danger'>" . $_SESSION['error'] . "</div>";
            unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
            echo "<div class='alert alert-success'>" . $_SESSION['success'] . "</div>";
            unset($_SESSION['success']);
        }
        ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label"><i class="fa fa-user"></i> Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label"><i class="fa fa-envelope"></i> Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label"><i class="fa fa-phone"></i> Phone Number</label>
                <input type="text" name="phone" class="form-control" placeholder="0712345678" required>
            </div>
            <div class="mb-3">
                <label class="form-label"><i class="fa fa-lock"></i> Password</label>
                <input type="password" name="password" class="form-control" placeholder="********" required>
            </div>
            <div class="mb-3">
                <label class="form-label"><i class="fa fa-lock"></i> Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="********" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mt-3"><i class="fa fa-user-plus"></i> Sign Up</button>
        </form>

        <div class="text-center mt-3">
            <p class="mb-0 text-muted">
                Already have an account?
                <a href="login.php" class="btn btn-dark btn-sm text-white px-3">
                    <i class="fa fa-sign-in-alt"></i> Log In
                </a>
            </p>
        </div>
    </div>

</body>

</html>