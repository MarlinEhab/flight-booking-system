<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passenger Dashboard - Flight Booking System</title>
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
    $flightsCollection = getCollection('flights');
    
    $passenger = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
    
    // Get all bookings
    $bookings = $bookingsCollection->find(['passenger_id' => $userId])->toArray();
    
    $completedFlights = [];
    $currentFlights = [];
    
    foreach ($bookings as $booking) {
        if ($booking['status'] !== 'confirmed') continue;
        
        $flight = $flightsCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($booking['flight_id'])]);
        if (!$flight) continue;
        
        $booking['flight'] = $flight;
        
        if (isFlightCompleted($flight['end_date'])) {
            $completedFlights[] = $booking;
        } else {
            $currentFlights[] = $booking;
        }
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
                <li><a href="search_flights.php"><i class="fas fa-search"></i> Search Flights</a></li>
                <li><a href="my_bookings.php"><i class="fas fa-ticket-alt"></i> My Bookings</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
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

        <div class="page-header">
            <h1 class="page-title">Welcome, <?= htmlspecialchars(explode(' ', $passenger['name'])[0]) ?>! ✈️</h1>
            <p class="page-subtitle">Manage your flights and bookings</p>
        </div>

        <!-- Quick Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-plane"></i></div>
                <div class="stat-value"><?= count($currentFlights) ?></div>
                <div class="stat-label">Current Flights</div>
            </div>
            
            <div class="stat-card success">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-value"><?= count($completedFlights) ?></div>
                <div class="stat-label">Completed Flights</div>
            </div>
            
            <div class="stat-card warning">
                <div class="stat-icon"><i class="fas fa-wallet"></i></div>
                <div class="stat-value"><?= formatCurrency($passenger['account_balance']) ?></div>
                <div class="stat-label">Account Balance</div>
            </div>
        </div>

        <div style="margin-bottom: 30px;">
            <button onclick="addMoneyToAccount()" class="btn btn-secondary">
                <i class="fas fa-plus-circle"></i> Add Money to Account
            </button>
            <a href="search_flights.php" class="btn btn-primary">
                <i class="fas fa-search"></i> Search Flights
            </a>
        </div>

        <!-- Current Flights -->
        <div class="card mb-3">
            <div class="card-header">
                <h2 class="card-title">Current & Upcoming Flights</h2>
            </div>

            <?php if (empty($currentFlights)): ?>
                <div style="text-align: center; padding: 50px;">
                    <i class="fas fa-plane-slash" style="font-size: 64px; color: var(--text-light); margin-bottom: 20px;"></i>
                    <h3>No current flights</h3>
                    <p>Search for flights and book your next adventure!</p>
                    <a href="search_flights.php" class="btn btn-primary mt-2">
                        <i class="fas fa-search"></i> Search Flights
                    </a>
                </div>
            <?php else: ?>
                <div class="grid-2">
                    <?php foreach ($currentFlights as $booking): 
                        $flight = $booking['flight'];
                        $company = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($flight['company_id'])]);
                    ?>
                        <div class="flight-card" onclick="window.location.href='booking_details.php?id=<?= $booking['_id'] ?>'">
                            <div class="flight-header">
                                <span class="flight-id"><?= htmlspecialchars($flight['flight_id']) ?></span>
                                <?php if (isFlightInProgress($flight['start_date'], $flight['end_date'])): ?>
                                    <span class="badge badge-warning">In Progress</span>
                                <?php else: ?>
                                    <span class="badge badge-primary">Upcoming</span>
                                <?php endif; ?>
                            </div>
                            <h4><?= htmlspecialchars($flight['name']) ?></h4>
                            <p class="text-muted" style="font-size: 14px;">
                                <i class="fas fa-building"></i> <?= htmlspecialchars($company['name']) ?>
                            </p>
                            <div class="flight-route">
                                <span><?= htmlspecialchars($flight['itinerary'][0]) ?></span>
                                <i class="fas fa-arrow-right"></i>
                                <span><?= htmlspecialchars(end($flight['itinerary'])) ?></span>
                            </div>
                            <div class="flight-details">
                                <div class="flight-detail-item">
                                    <span class="flight-detail-label">Departure</span>
                                    <span class="flight-detail-value"><?= formatDate($flight['start_date']) ?></span>
                                </div>
                                <div class="flight-detail-item">
                                    <span class="flight-detail-label">Seats</span>
                                    <span class="flight-detail-value"><?= $booking['seats'] ?></span>
                                </div>
                            </div>
                            <div class="flight-footer">
                                <span class="flight-price"><?= formatCurrency($booking['total_price']) ?></span>
                                <a href="booking_details.php?id=<?= $booking['_id'] ?>" class="btn btn-sm btn-primary" onclick="event.stopPropagation()">
                                    View Details
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Completed Flights -->
        <?php if (!empty($completedFlights)): ?>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Completed Flights (<?= count($completedFlights) ?>)</h2>
                </div>

                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Flight ID</th>
                                <th>Name</th>
                                <th>Route</th>
                                <th>Company</th>
                                <th>Date</th>
                                <th>Seats</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($completedFlights as $booking): 
                                $flight = $booking['flight'];
                                $company = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($flight['company_id'])]);
                            ?>
                                <tr onclick="window.location.href='booking_details.php?id=<?= $booking['_id'] ?>'">
                                    <td><strong><?= htmlspecialchars($flight['flight_id']) ?></strong></td>
                                    <td><?= htmlspecialchars($flight['name']) ?></td>
                                    <td>
                                        <?= htmlspecialchars($flight['itinerary'][0]) ?> 
                                        <i class="fas fa-arrow-right"></i> 
                                        <?= htmlspecialchars(end($flight['itinerary'])) ?>
                                    </td>
                                    <td><?= htmlspecialchars($company['name']) ?></td>
                                    <td><?= formatDate($flight['start_date']) ?></td>
                                    <td><?= $booking['seats'] ?></td>
                                    <td><strong><?= formatCurrency($booking['total_price']) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Add Money Modal -->
    <div id="addMoneyModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add Money to Account</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" action="../../actions/add_money_action.php">
                <div class="form-group">
                    <label class="form-label required" for="amount">Amount ($)</label>
                    <input type="number" id="amount" name="amount" class="form-control" step="0.01" min="1" required>
                </div>
                <p style="color: var(--text-light); font-size: 14px;">
                    <i class="fas fa-info-circle"></i> This is a dummy button for demonstration. Money will be added to your account instantly.
                </p>
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-plus-circle"></i> Add Money
                </button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function addMoneyToAccount() {
            document.getElementById('addMoneyModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('addMoneyModal').classList.remove('active');
        }

        window.onclick = function(event) {
            const modal = document.getElementById('addMoneyModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>
