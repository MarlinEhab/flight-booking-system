<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Flight Booking System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php
    require_once '../../config/session.php';
    require_once '../../config/database.php';
    require_once '../../config/helpers.php';
    
    requirePassenger();
    
    $userId = getCurrentUserId();
    $usersCollection = getCollection('users');
    $bookingsCollection = getCollection('bookings');
    
    $passenger = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
    $totalBookings = $bookingsCollection->countDocuments(['passenger_id' => $userId, 'status' => 'confirmed']);
    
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
                <li><a href="search_flights.php"><i class="fas fa-search"></i> Search Flights</a></li>
                <li><a href="my_bookings.php"><i class="fas fa-ticket-alt"></i> My Bookings</a></li>
                <li><a href="profile.php" class="active"><i class="fas fa-user"></i> Profile</a></li>
                <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
            </ul>
            <div class="user-info">
                <?php if (!empty($passenger['photo'])): ?>
                    <img src="../../uploads/photos/<?= htmlspecialchars($passenger['photo']) ?>" alt="Photo" class="user-avatar">
                <?php else: ?>
                    <i class="fas fa-user-circle" style="font-size: 24px; color: var(--primary-color);"></i>
                <?php endif; ?>
                <span><?= htmlspecialchars($passenger['name']) ?></span>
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
                <?php if (!empty($passenger['photo'])): ?>
                    <img src="../../uploads/photos/<?= htmlspecialchars($passenger['photo']) ?>" alt="Photo" class="profile-image-large">
                <?php else: ?>
                    <div class="profile-image-large" style="display: flex; align-items: center; justify-content: center; background: var(--light-bg);">
                        <i class="fas fa-user" style="font-size: 64px; color: var(--primary-color);"></i>
                    </div>
                <?php endif; ?>
            </div>
            <div class="profile-info">
                <h2><?= htmlspecialchars($passenger['name']) ?></h2>
                <span class="badge badge-success">Passenger</span>
                <div class="profile-meta">
                    <div class="profile-meta-item">
                        <i class="fas fa-envelope"></i>
                        <?= htmlspecialchars($passenger['email']) ?>
                    </div>
                    <div class="profile-meta-item">
                        <i class="fas fa-phone"></i>
                        <?= htmlspecialchars($passenger['phone']) ?>
                    </div>
                    <div class="profile-meta-item">
                        <i class="fas fa-wallet"></i>
                        Balance: <?= formatCurrency($passenger['account_balance']) ?>
                    </div>
                </div>
                <a href="edit_profile.php" class="btn btn-primary mt-2">
                    <i class="fas fa-edit"></i> Edit Profile
                </a>
            </div>
        </div>

        <div class="grid-2">
            <!-- Personal Information -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Personal Information</h3>
                </div>
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <p><?= htmlspecialchars($passenger['name']) ?></p>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <p><?= htmlspecialchars($passenger['email']) ?></p>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <p><?= htmlspecialchars($passenger['phone']) ?></p>
                </div>
                <?php if (!empty($passenger['passport'])): ?>
                    <div class="form-group">
                        <label class="form-label">Passport Document</label>
                        <p>
                            <a href="../../uploads/passports/<?= htmlspecialchars($passenger['passport']) ?>" target="_blank" class="btn btn-sm btn-outline">
                                <i class="fas fa-file"></i> View Passport
                            </a>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Travel Statistics -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Travel Statistics</h3>
                </div>
                <div class="stat-card success" style="margin-bottom: 15px;">
                    <div class="stat-icon"><i class="fas fa-ticket-alt"></i></div>
                    <div class="stat-value"><?= $totalBookings ?></div>
                    <div class="stat-label">Total Bookings</div>
                </div>
                <div class="stat-card warning">
                    <div class="stat-icon"><i class="fas fa-wallet"></i></div>
                    <div class="stat-value"><?= formatCurrency($passenger['account_balance']) ?></div>
                    <div class="stat-label">Account Balance</div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>
