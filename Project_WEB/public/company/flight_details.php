<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Details - Flight Booking System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php
    require_once '../../config/session.php';
    require_once '../../config/database.php';
    require_once '../../config/helpers.php';
    
    requireCompany();
    
    if (!isset($_GET['id'])) {
        redirect('dashboard.php');
    }
    
    $userId = getCurrentUserId();
    $flightId = $_GET['id'];
    
    $usersCollection = getCollection('users');
    $flightsCollection = getCollection('flights');
    $bookingsCollection = getCollection('bookings');
    
    $company = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
    $flight = $flightsCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($flightId), 'company_id' => $userId]);
    
    if (!$flight) {
        setFlashMessage('error', 'Flight not found');
        redirect('dashboard.php');
    }
    
    // Get bookings for this flight
    $bookings = $bookingsCollection->find(['flight_id' => $flightId])->toArray();
    
    $confirmedBookings = [];
    $pendingBookings = [];
    
    foreach ($bookings as $booking) {
        $passenger = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($booking['passenger_id'])]);
        $booking['passenger'] = $passenger;
        
        if ($booking['status'] === 'confirmed') {
            $confirmedBookings[] = $booking;
        } else {
            $pendingBookings[] = $booking;
        }
    }
    
    $bookedCount = count($confirmedBookings);
    $freeSeats = $flight['total_passengers'] - $bookedCount;
    
    // Determine status
    if (isFlightCompleted($flight['end_date'])) {
        $status = 'Completed';
        $statusClass = 'success';
        $canCancel = false;
    } elseif (isFlightInProgress($flight['start_date'], $flight['end_date'])) {
        $status = 'In Progress';
        $statusClass = 'warning';
        $canCancel = false;
    } else {
        $status = 'Pending';
        $statusClass = 'primary';
        $canCancel = true;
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
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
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

        <div style="margin-bottom: 20px;">
            <a href="dashboard.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <!-- Flight Information -->
        <div class="card">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2 class="card-title"><?= htmlspecialchars($flight['name']) ?></h2>
                    <p style="color: var(--primary-color); font-size: 18px; font-weight: 600;">
                        <?= htmlspecialchars($flight['flight_id']) ?>
                    </p>
                </div>
                <span class="badge badge-<?= $statusClass ?>" style="font-size: 16px; padding: 10px 20px;">
                    <?= $status ?>
                </span>
            </div>

            <div class="grid-3">
                <div>
                    <p class="form-label">Route</p>
                    <p style="font-size: 18px; font-weight: 600;">
                        <?= implode(' → ', array_map('htmlspecialchars', $flight['itinerary'])) ?>
                    </p>
                </div>
                <div>
                    <p class="form-label">Departure</p>
                    <p style="font-size: 16px; font-weight: 600;">
                        <i class="fas fa-calendar"></i> <?= formatDate($flight['start_date']) ?>
                    </p>
                </div>
                <div>
                    <p class="form-label">Arrival</p>
                    <p style="font-size: 16px; font-weight: 600;">
                        <i class="fas fa-calendar"></i> <?= formatDate($flight['end_date']) ?>
                    </p>
                </div>
                <div>
                    <p class="form-label">Ticket Price</p>
                    <p style="font-size: 20px; font-weight: 700; color: var(--secondary-color);">
                        <?= formatCurrency($flight['price']) ?>
                    </p>
                </div>
                <div>
                    <p class="form-label">Passengers</p>
                    <p style="font-size: 18px; font-weight: 600;">
                        <?= $bookedCount ?> / <?= $flight['total_passengers'] ?>
                        <span style="color: var(--text-light); font-size: 14px;">
                            (<?= $freeSeats ?> free)
                        </span>
                    </p>
                </div>
                <div>
                    <p class="form-label">Layovers</p>
                    <p style="font-size: 16px;">
                        <?= $flight['has_layovers'] ? '✓ Yes' : '✗ No' ?>
                    </p>
                </div>
            </div>

            <?php if (!empty($flight['description'])): ?>
                <div class="mt-2">
                    <p class="form-label">Description</p>
                    <p><?= nl2br(htmlspecialchars($flight['description'])) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($canCancel): ?>
                <div class="mt-3">
                    <button onclick="confirmCancelFlight()" class="btn btn-danger">
                        <i class="fas fa-ban"></i> Cancel Flight & Refund Passengers
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <!-- Registered Passengers -->
        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">Registered Passengers (<?= count($confirmedBookings) ?>)</h3>
            </div>

            <?php if (empty($confirmedBookings)): ?>
                <p style="text-align: center; padding: 30px; color: var(--text-light);">
                    No registered passengers yet
                </p>
            <?php else: ?>
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Seats</th>
                                <th>Total Paid</th>
                                <th>Booking Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($confirmedBookings as $booking): ?>
                                <tr>
                                    <td><?= htmlspecialchars($booking['passenger']['name']) ?></td>
                                    <td><?= htmlspecialchars($booking['passenger']['email']) ?></td>
                                    <td><?= htmlspecialchars($booking['passenger']['phone']) ?></td>
                                    <td><?= $booking['seats'] ?></td>
                                    <td><strong><?= formatCurrency($booking['total_price']) ?></strong></td>
                                    <td><?= formatDate($booking['booking_date']) ?></td>
                                    <td>
                                        <a href="messages.php?passenger_id=<?= $booking['passenger_id'] ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-envelope"></i> Message
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pending/Other Passengers -->
        <?php if (!empty($pendingBookings)): ?>
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">Pending Bookings (<?= count($pendingBookings) ?>)</h3>
                </div>

                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Seats</th>
                                <th>Status</th>
                                <th>Booking Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingBookings as $booking): ?>
                                <tr>
                                    <td><?= htmlspecialchars($booking['passenger']['name']) ?></td>
                                    <td><?= htmlspecialchars($booking['passenger']['email']) ?></td>
                                    <td><?= $booking['seats'] ?></td>
                                    <td><span class="badge badge-warning"><?= ucfirst($booking['status']) ?></span></td>
                                    <td><?= formatDate($booking['booking_date']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Cancel Confirmation Modal -->
    <div id="cancelModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Cancel Flight</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <p>Are you sure you want to cancel this flight? All <?= $bookedCount ?> passengers will be refunded automatically.</p>
            <p><strong>Total refund amount: <?= formatCurrency($bookedCount * $flight['price']) ?></strong></p>
            <form method="POST" action="../../actions/cancel_flight_action.php">
                <input type="hidden" name="flight_id" value="<?= $flightId ?>">
                <button type="submit" class="btn btn-danger btn-block">
                    <i class="fas fa-ban"></i> Yes, Cancel Flight
                </button>
                <button type="button" onclick="closeModal()" class="btn btn-outline btn-block">
                    <i class="fas fa-times"></i> No, Keep Flight
                </button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function confirmCancelFlight() {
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
