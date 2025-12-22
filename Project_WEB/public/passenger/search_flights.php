<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Flights - Flight Booking System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
</head>
<body>
    <?php
    require_once '../../config/session.php';
    require_once '../../config/database.php';
    require_once '../../config/helpers.php';
    
    requirePassenger();
    
    $userId = getCurrentUserId();
    $usersCollection = getCollection('users');
    $flightsCollection = getCollection('flights');
    
    $passenger = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
    
    // Get search parameters
    $searchFrom = $_GET['from'] ?? '';
    $searchTo = $_GET['to'] ?? '';
    $searchDate = $_GET['date'] ?? '';
    $withLayovers = isset($_GET['layovers']);
    
    // Build query
    $query = ['status' => ['$ne' => 'cancelled']];
    
    if ($searchFrom) {
        $query['itinerary.0'] = new MongoDB\BSON\Regex($searchFrom, 'i');
    }
    
    if ($searchTo) {
        $lastElement = '$itinerary.' . (count($flightsCollection->findOne()['itinerary'] ?? []) - 1);
        // Search in any position of itinerary for destination
        $query['itinerary'] = new MongoDB\BSON\Regex($searchTo, 'i');
    }
    
    if (!$withLayovers) {
        $query['has_layovers'] = false;
    }
    
    // Get flights
    $flights = $flightsCollection->find($query)->toArray();
    
    // Filter by date if provided
    if ($searchDate) {
        $searchTimestamp = strtotime($searchDate);
        $flights = array_filter($flights, function($flight) use ($searchTimestamp) {
            $flightStartTimestamp = $flight['start_date']->toDateTime()->getTimestamp();
            $flightDate = date('Y-m-d', $flightStartTimestamp);
            $searchDateStr = date('Y-m-d', $searchTimestamp);
            return $flightDate === $searchDateStr && !isFlightCompleted($flight['end_date']);
        });
    } else {
        // Only show future flights if no date specified
        $flights = array_filter($flights, function($flight) {
            return !isFlightCompleted($flight['end_date']);
        });
    }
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
                <li><a href="search_flights.php" class="active"><i class="fas fa-search"></i> Search Flights</a></li>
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
        <div class="page-header">
            <h1 class="page-title">Search Flights</h1>
            <p class="page-subtitle">Find your perfect flight</p>
        </div>

        <!-- Search Panel -->
        <div class="search-panel">
            <form method="GET" action="search_flights.php" id="searchForm">
                <div class="search-filters">
                    <div class="form-group">
                        <label class="form-label" for="from">From</label>
                        <input type="text" id="from" name="from" class="form-control" 
                               placeholder="Departure city" value="<?= htmlspecialchars($searchFrom) ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="to">To</label>
                        <input type="text" id="to" name="to" class="form-control" 
                               placeholder="Arrival city" value="<?= htmlspecialchars($searchTo) ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="date">Date</label>
                        <input type="date" id="date" name="date" class="form-control" 
                               value="<?= htmlspecialchars($searchDate) ?>">
                    </div>
                </div>

                <div class="checkbox-wrapper">
                    <input type="checkbox" id="layovers" name="layovers" value="1" <?= $withLayovers ? 'checked' : '' ?>>
                    <label for="layovers">Include flights with layovers</label>
                </div>

                <button type="submit" class="btn btn-primary btn-lg mt-2">
                    <i class="fas fa-search"></i> Search Flights
                </button>
                <a href="search_flights.php" class="btn btn-outline btn-lg mt-2">
                    <i class="fas fa-redo"></i> Clear Filters
                </a>
            </form>
        </div>

        <!-- Results -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Available Flights (<?= count($flights) ?>)</h2>
            </div>

            <?php if (empty($flights)): ?>
                <div style="text-align: center; padding: 50px;">
                    <i class="fas fa-search" style="font-size: 64px; color: var(--text-light); margin-bottom: 20px;"></i>
                    <h3>No flights found</h3>
                    <p>Try adjusting your search criteria</p>
                </div>
            <?php else: ?>
                <div class="grid-2">
                    <?php foreach ($flights as $flight): 
                        $company = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($flight['company_id'])]);
                        $bookingsCollection = getCollection('bookings');
                        $bookedCount = $bookingsCollection->countDocuments([
                            'flight_id' => (string)$flight['_id'],
                            'status' => 'confirmed'
                        ]);
                        $freeSeats = $flight['total_passengers'] - $bookedCount;
                    ?>
                        <div class="flight-card" onclick="window.location.href='flight_info.php?id=<?= $flight['_id'] ?>'">
                            <div class="flight-header">
                                <span class="flight-id"><?= htmlspecialchars($flight['flight_id']) ?></span>
                                <?php if ($freeSeats > 0): ?>
                                    <span class="badge badge-success"><?= $freeSeats ?> seats left</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Full</span>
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
                            <?php if (count($flight['itinerary']) > 2): ?>
                                <p style="font-size: 12px; color: var(--text-light);">
                                    <i class="fas fa-route"></i> Via: <?= implode(', ', array_slice($flight['itinerary'], 1, -1)) ?>
                                </p>
                            <?php endif; ?>
                            <div class="flight-details">
                                <div class="flight-detail-item">
                                    <span class="flight-detail-label">Departure</span>
                                    <span class="flight-detail-value"><?= formatDate($flight['start_date']) ?></span>
                                </div>
                                <div class="flight-detail-item">
                                    <span class="flight-detail-label">Arrival</span>
                                    <span class="flight-detail-value"><?= formatDate($flight['end_date']) ?></span>
                                </div>
                            </div>
                            <div class="flight-footer">
                                <span class="flight-price"><?= formatCurrency($flight['price']) ?></span>
                                <?php if ($freeSeats > 0): ?>
                                    <a href="flight_info.php?id=<?= $flight['_id'] ?>" class="btn btn-sm btn-primary" onclick="event.stopPropagation()">
                                        View & Book
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-outline" disabled>Sold Out</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script>
        $(document).ready(function() {
            // Autocomplete for city names
            const cities = [
                "New York", "Los Angeles", "Chicago", "Houston", "Phoenix",
                "Philadelphia", "San Antonio", "San Diego", "Dallas", "San Jose",
                "London", "Paris", "Tokyo", "Dubai", "Singapore", "Hong Kong",
                "Sydney", "Toronto", "Mumbai", "Cairo", "Istanbul", "Rome",
                "Barcelona", "Amsterdam", "Berlin", "Madrid", "Athens", "Vienna"
            ];

            $('#from, #to').autocomplete({
                source: cities,
                minLength: 2
            });

            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            $('#date').attr('min', today);
        });
    </script>
</body>
</html>
