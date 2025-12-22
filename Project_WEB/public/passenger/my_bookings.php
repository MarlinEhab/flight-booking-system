<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Flight Booking System</title>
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
    $bookings = $bookingsCollection->find(['passenger_id' => $userId], ['sort' => ['booking_date' => -1]])->toArray();
    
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
                <li><a href="my_bookings.php" class="active"><i class="fas fa-ticket-alt"></i> My Bookings</a></li>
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
            <h1 class="page-title">My Bookings</h1>
            <p class="page-subtitle">View and manage your flight bookings</p>
        </div>

        <?php if (empty($bookings)): ?>
            <div class="card">
                <div style="text-align: center; padding: 50px;">
                    <i class="fas fa-ticket-alt" style="font-size: 64px; color: var(--text-light); margin-bottom: 20px;"></i>
                    <h3>No bookings yet</h3>
                    <p>Search for flights and make your first booking!</p>
                    <a href="search_flights.php" class="btn btn-primary mt-2">
                        <i class="fas fa-search"></i> Search Flights
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Flight ID</th>
                            <th>Flight Name</th>
                            <th>Route</th>
                            <th>Company</th>
                            <th>Departure</th>
                            <th>Seats</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): 
                            $flight = $flightsCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($booking['flight_id'])]);
                            if (!$flight) continue;
                            
                            $company = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($flight['company_id'])]);
                            
                            if ($booking['status'] === 'cancelled') {
                                $statusClass = 'danger';
                                $statusText = 'Cancelled';
                            } elseif ($booking['status'] === 'confirmed') {
                                $statusClass = 'success';
                                $statusText = 'Confirmed';
                            } else {
                                $statusClass = 'warning';
                                $statusText = 'Pending';
                            }
                            
                            $canCancel = $booking['status'] === 'confirmed' && isFlightPending($flight['start_date']);
                        ?>
                            <tr>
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
                                <td>
                                    <span class="badge badge-<?= $booking['payment_method'] === 'account' ? 'success' : 'warning' ?>">
                                        <?= ucfirst($booking['payment_method']) ?>
                                    </span>
                                </td>
                                <td><span class="badge badge-<?= $statusClass ?>"><?= $statusText ?></span></td>
                                <td>
                                    <?php if ($canCancel): ?>
                                        <button onclick="confirmCancel('<?= $booking['_id'] ?>')" class="btn btn-sm btn-danger">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Cancel Modal -->
    <div id="cancelModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Cancel Booking</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <p>Are you sure you want to cancel this booking? The amount will be refunded to your account.</p>
            <form method="POST" action="../../actions/cancel_booking_action.php" id="cancelForm">
                <input type="hidden" name="booking_id" id="bookingIdInput">
                <button type="submit" class="btn btn-danger btn-block">
                    <i class="fas fa-times"></i> Yes, Cancel Booking
                </button>
                <button type="button" onclick="closeModal()" class="btn btn-outline btn-block">
                    No, Keep Booking
                </button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function confirmCancel(bookingId) {
            document.getElementById('bookingIdInput').value = bookingId;
            document.getElementById('cancelModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('cancelModal').classList.remove('active');
        }

        window.onclick = function(event) {
            const modal = document.getElementById('cancelModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>
