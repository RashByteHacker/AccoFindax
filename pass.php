<!-- Approved Properties Section -->
<div class="approved-properties mt-4" style="margin-left:2rem; padding-right:2%; padding-bottom:750px;">
    <!-- Section Heading -->
    <h3 style="font-size:1.2rem; color:#fff; font-weight:bold; margin-bottom:0.8rem;">
        <i class="fa fa-building"></i> Available & Approved Properties
    </h3>

    <!-- Search Bar (aligned left with spaced buttons) -->
    <div class="d-flex align-items-center mb-3" style="max-width:450px; gap:8px;">
        <input type="text" id="propertySearch"
            class="form-control form-control-sm bg-light text-dark"
            style="border:1px solid #000;"
            placeholder="Search by title, city, type...">

        <div class="d-flex gap-2">
            <button id="searchBtn" class="btn btn-sm btn-primary">Search</button>
            <button id="resetBtn" class="btn btn-sm btn-secondary">Reset</button>
        </div>
    </div>


    <?php
    $propStmt = $conn->prepare("
        SELECT p.property_id, p.title, p.description, p.address, p.city, p.state, p.postal_code,
               p.property_type, u.full_name AS landlord_name, p.image
        FROM properties p
        LEFT JOIN users u ON u.email = p.landlord_email
        WHERE p.status = 'Approved'
        ORDER BY p.created_at DESC
    ");
    $propStmt->execute();
    $propResult = $propStmt->get_result();
    ?>

    <?php if ($propResult->num_rows > 0): ?>
        <div class="row g-3 property-section" id="propertyList" style="max-height:600px; overflow-y:auto;">
            <?php while ($prop = $propResult->fetch_assoc()): ?>
                <?php
                // Get units
                $unitsStmt = $conn->prepare("
                    SELECT pu.unit_id, pu.property_id, pu.room_type, pu.units_available, pu.price
                    FROM property_units pu
                    WHERE pu.property_id = ? AND pu.units_available > 0
                ");
                $unitsStmt->bind_param('i', $prop['property_id']);
                $unitsStmt->execute();
                $unitsResult = $unitsStmt->get_result();
                $units = $unitsResult->fetch_all(MYSQLI_ASSOC);
                $unitsStmt->close();
                ?>

                <?php if (!empty($units)): ?>
                    <div class="col-md-6 col-lg-4 property-card"
                        data-title="<?= strtolower($prop['title']) ?>"
                        data-city="<?= strtolower($prop['city']) ?>"
                        data-type="<?= strtolower($prop['property_type']) ?>">
                        <div class="card h-100 shadow-sm" style="font-size:0.75rem; border-radius:10px; background-color:#1e1e1e; color:#fff; min-height:220px;">
                            <div class="row g-0">
                                <div class="col-4">
                                    <?php
                                    $imgPath = $prop['image'] ?? '';
                                    if (!preg_match('/^https?:\/\//', $imgPath) && file_exists(__DIR__ . "/../" . $imgPath)) {
                                        $imgPath = "../" . $imgPath;
                                    }
                                    if (empty($imgPath) || !file_exists(str_replace("../", __DIR__ . "/../", $imgPath))) {
                                        $placeholderDir = __DIR__ . "/../Uploads/";
                                        $placeholder = glob($placeholderDir . "placeholder.*");
                                        $imgPath = !empty($placeholder) ? "../Uploads/" . basename($placeholder[0]) : "";
                                    }
                                    ?>
                                    <img src="<?= htmlspecialchars($imgPath) ?>"
                                        class="img-fluid rounded-start"
                                        alt="<?= htmlspecialchars($prop['title']) ?>"
                                        style="height:100%; object-fit:cover;">
                                </div>
                                <div class="col-8">
                                    <div class="card-body p-2">
                                        <h6 class="card-title mb-1">
                                            <?= htmlspecialchars($prop['title']) ?>
                                            <span class="badge bg-success" style="font-size:0.6rem;">Approved</span>
                                        </h6>
                                        <p class="mb-1 text-truncate"><?= htmlspecialchars($prop['description']) ?></p>
                                        <p class="mb-1">
                                            <small>📍 <?= htmlspecialchars($prop['address']) ?>, <?= htmlspecialchars($prop['city']) ?></small><br>
                                            <small>🏢 <?= htmlspecialchars($prop['property_type']) ?> | 👤 <?= htmlspecialchars($prop['landlord_name']) ?></small>
                                        </p>

                                        <!-- Available Units -->
                                        <div class="unit-list" style="max-height:140px; overflow-y:auto;">
                                            <ul class="list-group list-group-flush mt-1" style="background:none">
                                                <?php foreach ($units as $unit): ?>
                                                    <?php
                                                    $imgStmt = $conn->prepare("SELECT image_path FROM unit_images WHERE unit_id = ?");
                                                    $imgStmt->bind_param("i", $unit['unit_id']);
                                                    $imgStmt->execute();
                                                    $imgRes = $imgStmt->get_result();
                                                    $unitImages = [];
                                                    while ($row = $imgRes->fetch_assoc()) {
                                                        $imgPath = $row['image_path'];
                                                        if (!preg_match('/^https?:\/\//', $imgPath) && file_exists(__DIR__ . "/../" . $imgPath)) {
                                                            $imgPath = "../" . $imgPath;
                                                        }
                                                        if (empty($imgPath) || !file_exists(str_replace("../", __DIR__ . "/../", $imgPath))) {
                                                            $placeholderDir = __DIR__ . "/../Uploads/";
                                                            $placeholder = glob($placeholderDir . "placeholder.*");
                                                            $imgPath = !empty($placeholder) ? "../Uploads/" . basename($placeholder[0]) : "";
                                                        }
                                                        $unitImages[] = $imgPath;
                                                    }
                                                    $imgStmt->close();
                                                    $thumbImg = !empty($unitImages) ? $unitImages[0] : "../Uploads/placeholder.png";
                                                    ?>
                                                    <li class="list-group-item d-flex justify-content-between align-items-center p-1"
                                                        style="background: #ded8d8ff; border-radius:5px;">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <img src="<?= htmlspecialchars($thumbImg) ?>"
                                                                alt="Unit Image"
                                                                style="width:40px; height:40px; object-fit:cover; border-radius:3px; cursor:pointer;"
                                                                onclick='openImagePopup(<?= json_encode($unitImages) ?>)'>
                                                            <div>
                                                                <strong><?= htmlspecialchars($unit['room_type']) ?></strong><br>
                                                                <small>$<?= number_format($unit['price'], 2) ?> | Units: <?= htmlspecialchars($unit['units_available']) ?></small>
                                                            </div>
                                                        </div>
                                                        <a href="bookUnit.php?property_id=<?= urlencode($unit['property_id']) ?>&unit_id=<?= urlencode($unit['unit_id']) ?>"
                                                            class="btn btn-sm btn-primary"
                                                            style="font-size:0.6rem; padding:0.15rem 0.3rem;">
                                                            Book
                                                        </a>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="d-flex flex-column align-items-center justify-content-center p-4"
            style="background: linear-gradient(135deg, #2e427fff, #5265a0ff); 
                border-radius: 12px; 
                box-shadow: 0 4px 10px rgba(0,0,0,0.3); 
                color: #fff; 
                text-align:center;">
            <i class="fa fa-home mb-2" style="font-size:2rem; color:#ffd700;"></i>
            <h6 style="margin-bottom:0.5rem;">No Approved Properties Available</h6>
            <p style="font-size:0.8rem; margin:0;">Please check back later - new listings are added regularly!</p>
        </div>
    <?php endif; ?>
</div>