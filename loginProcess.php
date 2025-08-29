<?php
session_start();
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // ✅ Set all necessary session variables
                $_SESSION['id'] = $user['id'];           // this fixes your issue
                $_SESSION['user_id'] = $user['id'];      // keep existing
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = strtolower($user['role']);

                // Redirect based on role
                switch ($_SESSION['role']) {
                    case 'admin':
                        header("Location: Admins/adminDashboard");
                        break;
                    case 'manager':
                        header("Location: Managers/manager");
                        break;
                    case 'landlord':
                        header("Location: Landlords/landlord");
                        break;
                    case 'tenant':
                        header("Location: Tenants/tenant");
                        break;
                    case 'service provider':
                        header("Location: ServiceProviders/serviceProvider");
                        break;
                    case 'property owner':
                        header("Location: dashboard/propertyOwner");
                        break;
                    default:
                        header("Location: dashboard/general");
                        break;
                }
                exit();
            } else {
                $_SESSION['error'] = "Incorrect password.";
            }
        } else {
            $_SESSION['error'] = "No account found with that email.";
        }
    } else {
        $_SESSION['error'] = "Please enter email and password.";
    }
}

header("Location: login");
exit();
