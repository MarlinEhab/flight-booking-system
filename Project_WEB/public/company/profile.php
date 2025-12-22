<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Profile - Flight Booking System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php
    require_once '../../config/session.php';
    require_once '../../config/database.php';
    require_once '../../config/helpers.php';
    
    requireCompany();
    
    $userId = getCurrentUserId();
    $usersCollection = getCollection('users');
    $flightsCollection = getCollection('flights');
    
    $company = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
    $flights = $flightsCollection->find(['company_id' => $userId])->toArray();
    
    $flash = getFlashMessage();
    ?>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="dashboard.php" class="navbar-brand">
                <i class="fas fa-plane-departure"></i>
                FlightBook
            </a>
            <ul class="navbar-menu">
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="add_flight.php"><i class="fas fa-plus-circle"></i> Add Flight</a></li>
                <li><a href="profile.php" class="active"><i class="fas fa-user"></i> Profile</a></li>
                <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
            </ul>
            <div class="user-info">
                <?php if (!empty($company['logo'])): ?>
                    <img src="../../uploads/logos/<?= htmlspecialchars($company['logo']) ?>" alt="Logo" class="user-avatar">
                <?php else: ?>
                    <i class="fas fa-building" style="font-size: 24px; color: var(--primary-color);"></i>
                <?php endif; ?>
                <span><?= htmlspecialchars($company['name']) ?></span>
                <a href="../logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <!-- Profile Header -->
        <div class="profile-header">
            <div>
                <?php if (!empty($company['logo'])): ?>
                    <img src="../../uploads/logos/<?= htmlspecialchars($company['logo']) ?>" alt="Logo" class="profile-image-large">
                <?php else: ?>
                    <div class="profile-image-large" style="display: flex; align-items: center; justify-content: center; background: var(--light-bg);">
                        <i class="fas fa-building" style="font-size: 64px; color: var(--primary-color);"></i>
                    </div>
                <?php endif; ?>
            </div>
            <div class="profile-info">
                <h2><?= htmlspecialchars($company['name']) ?></h2>
                <span class="badge badge-primary">Flight Company</span>
                <div class="profile-meta">
                    <div class="profile-meta-item">
                        <i class="fas fa-envelope"></i>
                        <?= htmlspecialchars($company['email']) ?>
                    </div>
                    <div class="profile-meta-item">
                        <i class="fas fa-phone"></i>
                        <?= htmlspecialchars($company['phone']) ?>
                    </div>
                    <div class="profile-meta-item">
                        <i class="fas fa-wallet"></i>
                        Balance: <?= formatCurrency($company['account_balance']) ?>
                    </div>
                </div>
                <a href="edit_profile.php" class="btn btn-primary mt-2">
                    <i class="fas fa-edit"></i> Edit Profile
                </a>
            </div>
        </div>

        <div class="grid-2">
            <!-- Company Information -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Company Information</h3>
                </div>
                <div class="form-group">
                    <label class="form-label">Bio</label>
                    <p><?= nl2br(htmlspecialchars($company['bio'] ?? 'No bio provided')) ?></p>
                </div>
                <div class="form-group">
                    <label class="form-label">Address</label>
                    <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($company['address'] ?? 'N/A') ?></p>
                </div>
                <?php if (!empty($company['location'])): ?>
                    <div class="form-group">
                        <label class="form-label">Location</label>
                        <p><i class="fas fa-globe"></i> <?= htmlspecialchars($company['location']) ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Flight Statistics -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Flight Statistics</h3>
                </div>
                <div class="stat-card" style="margin-bottom: 15px;">
                    <div class="stat-icon"><i class="fas fa-plane"></i></div>
                    <div class="stat-value"><?= count($flights) ?></div>
                    <div class="stat-label">Total Flights</div>
                </div>
            </div>
        </div>

        <!-- Flights List -->
        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">Your Flights</h3>
            </div>
            <?php if (empty($flights)): ?>
                <p style="text-align: center; padding: 30px; color: var(--text-light);">
                    No flights created yet
                </p>
            <?php else: ?>
                <div class="grid-3">
                    <?php foreach ($flights as $flight): ?>
                        <div class="flight-card" onclick="window.location.href='flight_details.php?id=<?= $flight['_id'] ?>'">
                            <div class="flight-header">
                                <span class="flight-id"><?= htmlspecialchars($flight['flight_id']) ?></span>
                                <?php 
                                    if (isFlightCompleted($flight['end_date'])) {
                                        echo '<span class="badge badge-success">Completed</span>';
                                    } else {
                                        echo '<span class="badge badge-primary">Active</span>';
                                    }
                                ?>
                            </div>
                            <h4><?= htmlspecialchars($flight['name']) ?></h4>
                            <div class="flight-route">
                                <span><?= htmlspecialchars($flight['itinerary'][0]) ?></span>
                                <i class="fas fa-arrow-right"></i>
                                <span><?= htmlspecialchars(end($flight['itinerary'])) ?></span>
                            </div>
                            <div class="flight-footer">
                                <span class="flight-price"><?= formatCurrency($flight['price']) ?></span>
                                <a href="flight_details.php?id=<?= $flight['_id'] ?>" class="btn btn-sm btn-primary" onclick="event.stopPropagation()">
                                    View Details
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>
