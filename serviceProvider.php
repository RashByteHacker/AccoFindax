<?php
session_start();
require '../config.php';

// Restrict access to service provider only
if (!isset($_SESSION['email']) || strtolower($_SESSION['role']) !== 'service provider') {
    die("Access denied. Service Providers only.");
}

$providerEmail = $_SESSION['email'] ?? '';

// 🔹 Fetch provider details from users table (including service_type)
$stmt = $conn->prepare("SELECT id, full_name, email, phone_number, service_type 
                        FROM users 
                        WHERE email = ?");
$stmt->bind_param("s", $providerEmail);
$stmt->execute();
$result = $stmt->get_result();
$provider = $result->fetch_assoc();
$stmt->close();

if (!$provider) {
    die("Provider not found.");
}

$providerId       = $provider['id'];
$providerName     = $provider['full_name'] ?? 'Service Provider';
$providerPhone    = $provider['phone_number'] ?? 'N/A';
$providerCategory = $provider['service_type'] ?? 'General Services';

// 🔹 Dashboard Stats (replace previous queries)
$newRequests = 0;
$topClients = 0;
$paymentsDue = 0;
$completedJobs = 0;

// Pending requests from service_requests table
$sql = "SELECT COUNT(*) AS total FROM services WHERE provider_id = ? AND status = 'pending'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $providerId);
$stmt->execute();
$stmt->bind_result($newRequests);
$stmt->fetch();
$stmt->close();

/* Top clients (distinct client_id in service_requests)
$sql = "SELECT COUNT(DISTINCT client_id) AS total FROM services WHERE provider_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $providerId);
$stmt->execute();
$stmt->bind_result($topClients);
$stmt->fetch();
$stmt->close();
Payments due
$sql = "SELECT COALESCE(SUM(amount),0) AS total FROM payments WHERE provider_id = ? AND status = 'unpaid'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $providerId);
$stmt->execute();
$stmt->bind_result($paymentsDue);
$stmt->fetch();
$stmt->close();*/

// Completed jobs
$sql = "SELECT COUNT(*) AS total FROM services WHERE provider_id = ? AND status = 'completed'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $providerId);
$stmt->execute();
$stmt->bind_result($completedJobs);
$stmt->fetch();
$stmt->close();

// 🔹 Provider’s offered services
$myServices = [];
$sql = "SELECT service_title, description, price_range, availability_days, availability_hours, location, rating, status
        FROM services WHERE provider_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $providerId);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $myServices[] = $row;
}
$stmt->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Providers - Dashboard</title>
    <link rel="icon" type="image/jpeg" href="../Images/AccofindaLogo1.jpg">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
            font-size: 12px;
        }

        .sidebar {
            background: linear-gradient(180deg, #353a3eff, #393c39ff);
            min-height: 100vh;
            color: #ffffff;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar a {
            color: white;
            display: flex;
            padding: 12px 18px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: rgba(0, 0, 0, 1);
        }

        .profile-card {
            background: rgba(0, 0, 0, 1);
            border-radius: 10px;
            padding: 10px;
            font-size: 0.75rem;
            color: white;
        }

        footer {
            background: #212529;
            color: #eee;
            text-align: center;
            padding: 10px 7px;
            font-size: 0.9rem;
            margin-top: auto;
        }

        /* Dashboard Cards */
        .dashboard-cards .card {
            border-radius: 12px;
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.1);
            color: #ffffffff;
        }

        .bg-requests {
            background: #50575fff;
        }

        .bg-clients {
            background: #354539ff;
        }

        .bg-payments {
            background: #524133ff;
        }

        .bg-completed {
            background: #3e3353ff;
        }

        /* Online Button */
        .online-btn {
            background-color: #094316ff;
            color: #fff;
            font-size: 0.8rem;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 500;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">
    <div class="container-fluid flex-grow-1">
        <div class="row flex-nowrap">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <div class="sidebar-profile text-center p-2">
                    <img src="../Images/AccofindaLogo1.jpg" alt="Accofinda Logo"
                        class="mb-3 sidebar-logo" width="90" height="40">
                    <div class="profile-card">
                        <h6 class="mb-1"><?php echo htmlspecialchars($providerName); ?></h6>
                        <p class="mb-1"><i class="fa fa-envelope"></i> <?php echo htmlspecialchars($providerEmail); ?></p>
                        <p class="mb-0"><i class="fa fa-phone"></i> <?php echo htmlspecialchars($providerPhone); ?></p>
                    </div>
                </div>

                <a href="#"><i class="fa fa-chart-line me-2" style="color:#FFD700;"></i> Dashboard</a>
                <a href="#"><i class="fa fa-toolbox me-2" style="color:#4CAF50;"></i> Service Requests</a>
                <a href="#"><i class="fa fa-users me-2" style="color:#FF69B4;"></i> My Clients</a>
                <a href="#"><i class="fa fa-credit-card me-2" style="color:#8A2BE2;"></i> Payments</a>
                <a href="#"><i class="fa fa-envelope me-2" style="color:#00CED1;"></i> Messages</a>
                <a href="../Shared/services" class="sidebar-link"><i class="fa fa-tools" style="color: #fd7e14;"></i> Service Providers</a>
                <a href="../Shared/updateProfile" class="sidebar-link"><i class="fa fa-user-edit me-2" style="color:#198754;"></i> Update Profile</a>
                <a href="../logout" class="mt-3 d-block text-center"
                    style="background-color: #972e2eff; color:#fff; padding:10px 15px; border-radius:8px; text-decoration:none; font-weight:500;">
                    <i class="fa fa-sign-out-alt me-2"></i> Logout
                </a>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 d-flex flex-column p-0">
                <!-- Top Nav -->
                <nav class="navbar navbar-expand-lg navbar-dark bg-secondary w-100 justify-content-between px-3">
                    <div class="d-flex align-items-center">
                        <!-- Avatar -->
                        <div class="avatar-circle bg-dark text-white d-flex align-items-center justify-content-center me-3"
                            style="width:40px;height:40px;border-radius:50%;font-weight:600;">
                            <?php
                            $parts = explode(' ', trim($providerName));
                            $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                            echo $initials;
                            ?>
                        </div>
                        <div class="text-white">
                            <div class="fw-bold">Welcome, <?php echo htmlspecialchars($providerName); ?></div>
                            <small class="text-light"><?php echo ucfirst($_SESSION['role']); ?></small>
                        </div>
                    </div>

                    <!-- Centered Category -->
                    <div class="mx-auto text-white fw-bold fs-4">
                        <?php echo htmlspecialchars($providerCategory); ?>
                    </div>

                    <div class="ms-auto d-flex align-items-center">
                        <!-- Online Button -->
                        <button class="btn btn-success me-3">
                            Online
                        </button>

                        <!-- Simple Dropdown Menu -->
                        <div class="dropdown">
                            <button class="btn btn-outline-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-bars"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="../Shared/updateProfile">
                                        <i class="fa fa-user-edit"></i> Update Profile
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item text-danger" href="../logout">
                                        <i class="fa fa-sign-out-alt"></i> Logout
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>


                <!-- Dashboard Cards -->
                <div class="container my-4 dashboard-cards">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="card p-3 text-center bg-requests">
                                <i class="fa fa-bell"></i>
                                <h6 class="mt-2">New Requests</h6>
                                <p class="small"><?= $newRequests ?> Pending</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card p-3 text-center bg-clients">
                                <i class="fa fa-users"></i>
                                <h6 class="mt-2">Top Clients</h6>
                                <p class="small"><?= $topClients ?> Active</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card p-3 text-center bg-payments">
                                <i class="fa fa-credit-card"></i>
                                <h6 class="mt-2">Payments Due</h6>
                                <p class="small">$<?= number_format($paymentsDue, 2) ?> Pending</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card p-3 text-center bg-completed">
                                <i class="fa fa-check-circle"></i>
                                <h6 class="mt-2">Completed Jobs</h6>
                                <p class="small"><?= $completedJobs ?> Done</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- My Services Overview -->
                <div class="container mb-5">
                    <h4 class="mb-3">My Services Overview</h4>
                    <div class="row g-3">
                        <?php if ($myServices): ?>
                            <?php foreach ($myServices as $srv): ?>
                                <div class="col-md-4">
                                    <div class="card p-3 h-100">
                                        <h6><i class="fa fa-tools"></i> <?= htmlspecialchars($srv['service_name']); ?></h6>
                                        <p class="small text-muted"><?= htmlspecialchars($srv['description']); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">No services registered yet.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Footer -->
                <footer>
                    <p>&copy; <?= date('Y') ?> Accofinda. All Rights Reserved.</p>
                </footer>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>