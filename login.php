<?php
session_start();
date_default_timezone_set("Africa/Nairobi");
require 'config.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accofinda | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="../Images/AccofindaLogo1.jpg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #535254ff, #56655dff);
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            max-width: 380px;
            margin: auto;
            margin-top: 5%;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .login-header {
            background-color: #383938ff;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .login-header h4 {
            margin: 0;
            font-weight: bold;
        }

        .login-header p {
            margin: 5px 0 0;
            font-size: 0.9rem;
            opacity: 0.85;
        }

        .form-control {
            padding-left: 40px;
        }

        .input-icon {
            position: absolute;
            top: 10px;
            left: 10px;
            color: #000000ff;
        }

        .btn-green {
            background-color: #4d524dff;
            color: white;
            font-weight: 500;
        }

        .btn-green:hover {
            background-color: #353e47ff;
            color: white;
        }

        .login-footer {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            margin-top: 10px;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.3rem;
            color: white !important;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark" style="background-color: #020202ff;">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fa fa-home"></i> Accofinda
            </a>
            <button class="btn btn-danger btn-sm">
                <i class="fa fa-plug"></i> Offline
            </button>
        </div>
    </nav>

    <!-- Login Card -->
    <div class="login-card">
        <!-- Header -->
        <div class="login-header">
            <i class="fa fa-user fa-2x mb-2"></i>
            <h4>Accofinda</h4>
            <p>Welcome back! Please sign in to your account</p>
        </div>

        <!-- Body -->
        <div class="p-4">

            <!-- Show alert -->
            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger text-center py-2" id="loginAlert">
                    <i class="fa fa-exclamation-circle"></i>
                    <?php
                    echo htmlspecialchars($_SESSION['error']);
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="loginProcess">
                <div class="mb-3 position-relative">
                    <i class="fa fa-envelope input-icon"></i>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="mb-3 position-relative">
                    <i class="fa fa-lock input-icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-green w-100 mb-2">Sign In</button>
            </form>

            <!-- Footer -->
            <div class="login-footer">
                <a href="register" class="btn btn-success btn-sm text-white">
                    <i class="fa fa-user-plus"></i> Sign Up
                </a>
                <a href="forgot_password" class="btn btn-dark btn-sm text-white">
                    <i class="fa fa-key"></i> Forgot password?
                </a>
            </div>
        </div>
    </div>

    <script>
        setTimeout(() => {
            let alertBox = document.getElementById('loginAlert');
            if (alertBox) {
                alertBox.style.transition = "opacity 0.5s ease";
                alertBox.style.opacity = "0";
                setTimeout(() => alertBox.remove(), 500);
            }
        }, 5000);
    </script>

</body>

</html>