<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Flight Booking System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php
    require_once '../../config/session.php';
    require_once '../../config/database.php';
    require_once '../../config/helpers.php';
    
    $userType = getCurrentUserType();
    if ($userType === 'company') {
        requireCompany();
    } else {
        requirePassenger();
    }
    
    $userId = getCurrentUserId();
    $usersCollection = getCollection('users');
    $user = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
    
    $flash = getFlashMessage();
    ?>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="<?= $userType === 'company' ? '../company/dashboard.php' : '../passenger/dashboard.php' ?>" class="navbar-brand">
                <i class="fas fa-plane-departure"></i>
                FlightBook
            </a>
            <ul class="navbar-menu">
                <?php if ($userType === 'company'): ?>
                    <li><a href="../company/dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="../company/add_flight.php"><i class="fas fa-plus-circle"></i> Add Flight</a></li>
                    <li><a href="../company/profile.php" class="active"><i class="fas fa-user"></i> Profile</a></li>
                    <li><a href="../company/messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <?php else: ?>
                    <li><a href="../passenger/dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="../passenger/search_flights.php"><i class="fas fa-search"></i> Search Flights</a></li>
                    <li><a href="../passenger/my_bookings.php"><i class="fas fa-ticket-alt"></i> My Bookings</a></li>
                    <li><a href="../passenger/profile.php" class="active"><i class="fas fa-user"></i> Profile</a></li>
                    <li><a href="../passenger/messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <?php endif; ?>
            </ul>
            <div class="user-info">
                <span><?= htmlspecialchars($user['name']) ?></span>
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

        <div class="page-header">
            <h1 class="page-title">Edit Profile</h1>
            <p class="page-subtitle">Update your information</p>
        </div>

        <div class="card">
            <form method="POST" action="../../actions/update_profile_action.php" enctype="multipart/form-data">
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label required" for="name">Name</label>
                        <input type="text" id="name" name="name" class="form-control" 
                               value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label required" for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" class="form-control" 
                               value="<?= htmlspecialchars($user['phone']) ?>" required>
                    </div>
                </div>

                <?php if ($userType === 'company'): ?>
                    <div class="form-group">
                        <label class="form-label" for="bio">Bio</label>
                        <textarea id="bio" name="bio" class="form-control"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="address">Address</label>
                        <input type="text" id="address" name="address" class="form-control" 
                               value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="location">Location</label>
                        <input type="text" id="location" name="location" class="form-control" 
                               value="<?= htmlspecialchars($user['location'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="logo">Update Logo</label>
                        <input type="file" id="logo" name="logo" accept="image/*">
                    </div>
                <?php else: ?>
                    <div class="form-group">
                        <label class="form-label" for="photo">Update Photo</label>
                        <input type="file" id="photo" name="photo" accept="image/*">
                    </div>
                <?php endif; ?>

                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="<?= $userType === 'company' ? '../company/profile.php' : '../passenger/profile.php' ?>" class="btn btn-outline btn-lg">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>
