<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Dashboard - Flight Booking System</title>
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
    $bookingsCollection = getCollection('bookings');
    
    // Get company data
    $company = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
    
    // Get all company flights
    $flights = $flightsCollection->find(['company_id' => $userId])->toArray();
    
    // Calculate statistics
    $totalFlights = count($flights);
    $completedFlights = 0;
    $pendingFlights = 0;
    $totalRevenue = 0;
    $totalPassengers = 0;
    
    foreach ($flights as $flight) {
        if (isFlightCompleted($flight['end_date'])) {
            $completedFlights++;
        } else {
            $pendingFlights++;
        }
        
        // Count bookings for this flight
        $bookingsCount = $bookingsCollection->countDocuments([
            'flight_id' => (string)$flight['_id'],
            'status' => 'confirmed'
        ]);
        
        $totalPassengers += $bookingsCount;
        $totalRevenue += $bookingsCount * $flight['price'];
    }
    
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
                <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="add_flight.php"><i class="fas fa-plus-circle"></i> Add Flight</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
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

        <div class="page-header">
            <h1 class="page-title">Company Dashboard</h1>
            <p class="page-subtitle">Welcome back, <?= htmlspecialchars($company['name']) ?>!</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-plane"></i></div>
                <div class="stat-value"><?= $totalFlights ?></div>
                <div class="stat-label">Total Flights</div>
            </div>
            
            <div class="stat-card success">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-value"><?= $completedFlights ?></div>
                <div class="stat-label">Completed Flights</div>
            </div>
            
            <div class="stat-card warning">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-value"><?= $pendingFlights ?></div>
                <div class="stat-label">Pending Flights</div>
            </div>
            
            <div class="stat-card success">
                <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
                <div class="stat-value"><?= formatCurrency($totalRevenue) ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-value"><?= $totalPassengers ?></div>
                <div class="stat-label">Total Passengers</div>
            </div>

            <div class="stat-card success">
                <div class="stat-icon"><i class="fas fa-wallet"></i></div>
                <div class="stat-value"><?= formatCurrency($company['account_balance']) ?></div>
                <div class="stat-label">Account Balance</div>
            </div>
        </div>

        <!-- Flights List -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Your Flights</h2>
                <a href="add_flight.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Flight
                </a>
            </div>

            <?php if (empty($flights)): ?>
                <div style="text-align: center; padding: 50px;">
                    <i class="fas fa-plane-slash" style="font-size: 64px; color: var(--text-light); margin-bottom: 20px;"></i>
                    <h3>No flights yet</h3>
                    <p>Create your first flight to get started</p>
                    <a href="add_flight.php" class="btn btn-primary mt-2">
                        <i class="fas fa-plus"></i> Add Flight
                    </a>
                </div>
            <?php else: ?>
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Flight ID</th>
                                <th>Name</th>
                                <th>Route</th>
                                <th>Departure</th>
                                <th>Passengers</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($flights as $flight): 
                                $bookedCount = $bookingsCollection->countDocuments([
                                    'flight_id' => (string)$flight['_id'],
                                    'status' => 'confirmed'
                                ]);
                                $freeSeats = $flight['total_passengers'] - $bookedCount;
                                
                                if (isFlightCompleted($flight['end_date'])) {
                                    $status = 'Completed';
                                    $statusClass = 'success';
                                } elseif (isFlightInProgress($flight['start_date'], $flight['end_date'])) {
                                    $status = 'In Progress';
                                    $statusClass = 'warning';
                                } else {
                                    $status = 'Pending';
                                    $statusClass = 'primary';
                                }
                            ?>
                                <tr onclick="window.location.href='flight_details.php?id=<?= $flight['_id'] ?>'">
                                    <td><strong><?= htmlspecialchars($flight['flight_id']) ?></strong></td>
                                    <td><?= htmlspecialchars($flight['name']) ?></td>
                                    <td>
                                        <?= htmlspecialchars($flight['itinerary'][0]) ?> 
                                        <i class="fas fa-arrow-right"></i> 
                                        <?= htmlspecialchars(end($flight['itinerary'])) ?>
                                    </td>
                                    <td><?= formatDate($flight['start_date']) ?></td>
                                    <td><?= $bookedCount ?> / <?= $flight['total_passengers'] ?></td>
                                    <td><strong><?= formatCurrency($flight['price']) ?></strong></td>
                                    <td><span class="badge badge-<?= $statusClass ?>"><?= $status ?></span></td>
                                    <td>
                                        <a href="flight_details.php?id=<?= $flight['_id'] ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>
