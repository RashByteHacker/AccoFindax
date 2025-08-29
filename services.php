<?php
session_start();
require '../config.php';

// ✅ Access Control
if (!isset($_SESSION['role']) || !in_array(strtolower($_SESSION['role']), ['landlord', 'tenant', 'admin', 'manager', 'service provider'])) {
    header("Location: ../login.php");
    exit();
}

// ✅ Helper function to safely escape strings
function safe($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// ✅ Fetch approved service providers
$query = "SELECT id, full_name, username, email, phone_number, role, service_type, serviceprovider_status, gender, date_of_birth, 
                 national_id, verification_status, bio, address_line1, address_line2, city, state, country, postal_code 
          FROM users 
          WHERE role = 'service provider' AND serviceprovider_status = 'approved'";
$result = $conn->query($query);

// ✅ Group providers by service_type
$providers = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $service = !empty($row['service_type']) ? $row['service_type'] : 'Other';
        $providers[$service][] = $row;
    }
}

// ✅ Define categories (colors & icons)
$services = [
    "Repairs" => ["color" => "#ffe0e0", "icon" => "fa-tools", "iconColor" => "#e53935"],
    "Plumbing" => ["color" => "#e0f7fa", "icon" => "fa-faucet", "iconColor" => "#0097a7"],
    "Electrical" => ["color" => "#fff3e0", "icon" => "fa-bolt", "iconColor" => "#f57c00"],
    "Cleaning" => ["color" => "#e8f5e9", "icon" => "fa-broom", "iconColor" => "#388e3c"],
    "Laundry" => ["color" => "#ede7f6", "icon" => "fa-shirt", "iconColor" => "#6a1b9a"],
    "Wi-Fi Setup" => ["color" => "#f3e5f5", "icon" => "fa-wifi", "iconColor" => "#8e24aa"],
    "Movers" => ["color" => "#f9fbe7", "icon" => "fa-truck", "iconColor" => "#827717"],
    "Furniture/Fittings" => ["color" => "#e1f5fe", "icon" => "fa-couch", "iconColor" => "#0277bd"],
    "Gas Refill" => ["color" => "#fbe9e7", "icon" => "fa-warehouse", "iconColor" => "#d84315"],
    "Transport Services" => ["color" => "#f1f8e9", "icon" => "fa-motorcycle", "iconColor" => "#2e7d32"],
    "Garbage Pickup" => ["color" => "#edeef2", "icon" => "fa-trash", "iconColor" => "#37474f"],
    "Security" => ["color" => "#fce4ec", "icon" => "fa-shield-alt", "iconColor" => "#c2185b"],
    "Saloon & Barber Sevices" => ["color" => "#f0f4c3", "icon" => "fa-wand-magic-sparkles", "iconColor" => "#000000ff"],
    "Fumigation Services" => ["color" => "#eecfbaff", "icon" => "fa-spider", "iconColor" => "#1976d2"],
    "Pedicure & Manicure" => ["color" => "#d19dccff", "icon" => "fa-hand-sparkles", "iconColor" => "#000000ff"],
    "Painters" => ["color" => "#88dee1ff", "icon" => "fa-paint-roller", "iconColor" => "#000000ff"],
    "Photography/Videography" => ["color" => "#e3f2fd", "icon" => "fa-camera", "iconColor" => "#660cbaff"],
    "Catering" => ["color" => "#accea4ff", "icon" => "fa-pizza-slice", "iconColor" => "#000000ff"],
    "Healthcare" => ["color" => "#97c1d8ff", "icon" => "fa-stethoscope", "iconColor" => "#000000ff"],
    "Touring" => ["color" => "#e3f2fd", "icon" => "fa-horse", "iconColor" => "#0c49baff"],
    "Gymnastics" => ["color" => "#eec48eff", "icon" => "fa-dumbbell", "iconColor" => "#ba3d0cff"],
    "Landscaping" => ["color" => "#c28997ff", "icon" => "fa-person-digging", "iconColor" => "#000000ff"],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Service Providers - AccoFinda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="../Images/AccofindaLogo1.jpg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #c0c0c0ff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .category-card {
            border-radius: 18px;
            padding: 20px;
            height: 100%;
            min-height: 380px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
            transition: transform 0.2s;
            display: flex;
            flex-direction: column;
        }

        .category-card:hover {
            transform: translateY(-5px);
        }

        .category-header {
            padding: 10px;
            border-radius: 12px;
            margin-bottom: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .provider-list {
            max-height: 250px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .provider-card {
            background: #111;
            color: #eee;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 10px;
            font-size: 0.85rem;
        }

        .provider-card small {
            font-size: 0.75rem;
        }

        .provider-card .btn {
            font-size: 0.7rem;
            padding: 3px 6px;
        }

        .sub-search {
            margin-bottom: 8px;
            font-size: 0.8rem;
            padding: 4px 8px;
            border-radius: 6px;
        }

        footer {
            background: #000000ff;
            color: white;
            text-align: center;
            padding: 10px;
            margin-top: auto;
        }

        /* Scrollbar styling */
        .provider-list::-webkit-scrollbar {
            width: 6px;
        }

        .provider-list::-webkit-scrollbar-thumb {
            background: #666;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg px-3 py-4" style="background: #000000ff; width:100%;">
        <a href="javascript:history.back()" class="btn btn-light me-3">
            <i class="fa fa-arrow-left"></i> Back
        </a>
        <div class="mx-auto text-white fw-bold fs-5">Our Services</div>
        <div class="ms-auto text-white fw-bold">AccoFinda</div>
    </nav>

    <!-- Search & Filters -->
    <div class="container my-4">
        <div class="search-section p-4 shadow-lg rounded-4"
            style="background: #ffffffff; max-width: 1350px; margin: 0 auto; border: 2px solid #52899aff;">

            <!-- Search Bar -->
            <div class="d-flex flex-wrap justify-content-start mb-3 gap-2">
                <input type="text" id="searchInput"
                    class="form-control shadow-sm"
                    placeholder="Search for services, providers, or locations..."
                    style="max-width: 1000px; border-radius: 10px; padding: 10px;"
                    onkeyup="filterServices()"> <!-- Auto search on typing -->
            </div>

            <!-- Filters -->
            <div class="d-flex justify-content-start gap-3 flex-wrap">

                <!-- Category Filter -->
                <select id="categoryFilter" class="form-select shadow-sm"
                    style="border-radius: 8px; max-width: 150px; text-align:center; font-size:0.8rem;"
                    onchange="filterServices()">
                    <option value="">All Categories</option>
                    <option value="Repairs">Repairs</option>
                    <option value="Plumbing">Plumbing</option>
                    <option value="Electrical">Electrical</option>
                    <option value="Cleaning">Cleaning</option>
                </select>

                <!-- Location Filter with Search -->
                <div class="county-filter-wrapper" style="max-width: 200px; position: relative;">
                    <!-- Search box -->
                    <input type="text" id="countySearch" class="form-control shadow-sm mb-1"
                        placeholder="Search county..." onkeyup="filterCountyOptions()"
                        style="border-radius: 8px; font-size:0.75rem; padding:4px 6px; text-align:center;">

                    <!-- Dropdown with 47 counties -->
                    <select id="locationFilter" class="form-select shadow-sm"
                        style="border-radius: 8px; font-size:0.75rem; text-align:center; height:32px;"
                        onchange="filterServices()">
                        <option value="">All Locations</option>
                        <option value="Baringo">Baringo</option>
                        <option value="Bomet">Bomet</option>
                        <option value="Bungoma">Bungoma</option>
                        <option value="Busia">Busia</option>
                        <option value="Elgeyo Marakwet">Elgeyo Marakwet</option>
                        <option value="Embu">Embu</option>
                        <option value="Garissa">Garissa</option>
                        <option value="Homa Bay">Homa Bay</option>
                        <option value="Isiolo">Isiolo</option>
                        <option value="Kajiado">Kajiado</option>
                        <option value="Kakamega">Kakamega</option>
                        <option value="Kericho">Kericho</option>
                        <option value="Kiambu">Kiambu</option>
                        <option value="Kilifi">Kilifi</option>
                        <option value="Kirinyaga">Kirinyaga</option>
                        <option value="Kisii">Kisii</option>
                        <option value="Kisumu">Kisumu</option>
                        <option value="Kitui">Kitui</option>
                        <option value="Kwale">Kwale</option>
                        <option value="Laikipia">Laikipia</option>
                        <option value="Lamu">Lamu</option>
                        <option value="Machakos">Machakos</option>
                        <option value="Makueni">Makueni</option>
                        <option value="Mandera">Mandera</option>
                        <option value="Marsabit">Marsabit</option>
                        <option value="Meru">Meru</option>
                        <option value="Migori">Migori</option>
                        <option value="Mombasa">Mombasa</option>
                        <option value="Murang'a">Murang'a</option>
                        <option value="Nairobi">Nairobi</option>
                        <option value="Nakuru">Nakuru</option>
                        <option value="Nandi">Nandi</option>
                        <option value="Narok">Narok</option>
                        <option value="Nyamira">Nyamira</option>
                        <option value="Nyandarua">Nyandarua</option>
                        <option value="Nyeri">Nyeri</option>
                        <option value="Samburu">Samburu</option>
                        <option value="Siaya">Siaya</option>
                        <option value="Taita Taveta">Taita Taveta</option>
                        <option value="Tana River">Tana River</option>
                        <option value="Tharaka Nithi">Tharaka Nithi</option>
                        <option value="Trans Nzoia">Trans Nzoia</option>
                        <option value="Turkana">Turkana</option>
                        <option value="Uasin Gishu">Uasin Gishu</option>
                        <option value="Vihiga">Vihiga</option>
                        <option value="Wajir">Wajir</option>
                        <option value="West Pokot">West Pokot</option>
                    </select>
                </div>

                <!-- Rating Filter -->
                <select id="ratingFilter" class="form-select shadow-sm"
                    style="border-radius: 8px; max-width: 150px; text-align:center; font-size:0.8rem;"
                    onchange="filterServices()">
                    <option value="">All Ratings</option>
                    <option value="5">5 Stars</option>
                    <option value="4">4+ Stars</option>
                    <option value="3">3+ Stars</option>
                </select>
            </div>
        </div>
    </div>
    <!-- Services Section -->
    <div class="container py-4">
        <div class="row g-4">
            <?php foreach ($services as $service => $style): ?>
                <div class="col-md-4 service-category">
                    <div class="category-card" style="background: <?= $style['color'] ?>;">
                        <div class="category-header" style="color: <?= $style['iconColor'] ?>;">
                            <i class="fa <?= $style['icon'] ?> fa-lg me-2"></i> <?= $service ?>
                        </div>

                        <!-- Sub-search within category -->
                        <input type="text" class="form-control sub-search"
                            placeholder="Search <?= $service ?>..."
                            onkeyup="filterCategory(this, '<?= $service ?>')">

                        <div class="provider-list" id="list-<?= $service ?>">
                            <?php if (!empty($providers[$service])): ?>
                                <?php foreach ($providers[$service] as $prov): ?>
                                    <div class="provider-card" style="position: relative;">
                                        <!-- Status Badge -->
                                        <span class="badge bg-success text-light"
                                            style="position: absolute; top: 5px; right: 5px; font-size: 0.65rem; padding: 2px 6px;">
                                            <?= htmlspecialchars(ucfirst($prov['serviceprovider_status'] ?? 'pending')) ?>
                                        </span>
                                        <strong><?= safe($prov['full_name']) ?></strong><br>
                                        📧 <?= safe($prov['email']) ?><br>
                                        📞 <?= safe($prov['phone_number']) ?><br>
                                        📍 <?= safe($prov['city']) ?><?= !empty($prov['country']) ? ', ' . safe($prov['country']) : '' ?><br>
                                        <?php if (!empty($prov['bio'])): ?>
                                            <small class="text-muted"><?= safe($prov['bio']) ?></small><br>
                                        <?php endif; ?>
                                        <a href="mailto:<?= safe($prov['email']) ?>" class="btn btn-sm btn-success mt-1" style="font-size: 0.75rem; padding: 3px 8px;">
                                            <i class="fa fa-envelope me-1"></i>Email
                                        </a>
                                        <a href="tel:<?= safe($prov['phone_number']) ?>" class="btn btn-sm btn-primary mt-1" style="font-size: 0.75rem; padding: 3px 8px;">
                                            <i class="fa fa-phone me-1"></i>Call
                                        </a>
                                        <a href="https://wa.me/<?= preg_replace('/\D/', '', safe($prov['phone_number'])) ?>" target="_blank" class="btn btn-sm btn-success mt-1" style="background: #128e3fff; border:none; font-size: 0.75rem; padding: 3px 8px;">
                                            <i class="fab fa-whatsapp me-1"></i>Whatsapp
                                        </a>

                                        <!-- Request Service Button inside subcard -->
                                        <a href="requestService?provider_id=<?= $prov['id'] ?>&service_type=<?= urlencode($service) ?>"
                                            class="btn btn-sm btn-warning"
                                            style="position: absolute; bottom: 10px; right: 10px; font-size: 0.75rem; padding: 3px 8px;">
                                            <i class="fa fa-plus-circle me-1"></i> Request Service
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted">No approved providers yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <footer>
        <p>&copy; <?= date("Y") ?> AccoFinda. All Rights Reserved</p>
    </footer>

    <script>
        function filterServices() {
            let search = document.getElementById("searchInput").value.toLowerCase();
            let category = document.getElementById("categoryFilter").value.toLowerCase();
            let location = document.getElementById("locationFilter").value.toLowerCase();
            let rating = document.getElementById("ratingFilter").value;

            // Loop through categories
            let categories = document.querySelectorAll(".service-category");
            categories.forEach(cat => {
                let categoryName = cat.querySelector(".category-header").innerText.toLowerCase();
                let text = cat.innerText.toLowerCase(); // includes providers inside

                let matchesSearch = search === "" || text.includes(search) || categoryName.includes(search);
                let matchesCategory = category === "" || categoryName.includes(category);
                let matchesLocation = location === "" || text.includes(location);
                let matchesRating = rating === "" || text.includes(rating);

                if (matchesSearch && matchesCategory && matchesLocation && matchesRating) {
                    cat.style.display = "block";
                } else {
                    cat.style.display = "none";
                }
            });
        }
    </script>

    <script>
        function filterCategory(input, categoryName) {
            let filter = input.value.toLowerCase();
            let list = document.getElementById("list-" + categoryName);

            if (!list) return;

            let providers = list.querySelectorAll(".provider-card");
            providers.forEach(card => {
                let text = card.innerText.toLowerCase();
                if (text.includes(filter)) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        }
    </script>
    <!-- JS: Search functionality for counties -->
    <script>
        function filterCountyOptions() {
            const input = document.getElementById("countySearch").value.toLowerCase();
            const select = document.getElementById("locationFilter");
            for (let i = 0; i < select.options.length; i++) {
                let option = select.options[i];
                if (i === 0) continue; // Skip "All Locations"
                let txt = option.text.toLowerCase();
                option.style.display = txt.includes(input) ? "" : "none";
            }
        }
    </script>
</body>

</html>