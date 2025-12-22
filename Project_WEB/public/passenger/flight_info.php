<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Info - Flight Booking System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php
    require_once '../../config/session.php';
    require_once '../../config/database.php';
    require_once '../../config/helpers.php';
    
    requirePassenger();
    
    if (!isset($_GET['id'])) {
        redirect('search_flights.php');
    }
    
    $userId = getCurrentUserId();
    $flightId = $_GET['id'];
    
    $usersCollection = getCollection('users');
    $flightsCollection = getCollection('flights');
    $bookingsCollection = getCollection('bookings');
    
    $passenger = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
    $flight = $flightsCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($flightId)]);
    
    if (!$flight) {
        setFlashMessage('error', 'Flight not found');
        redirect('search_flights.php');
    }
    
    $company = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($flight['company_id'])]);
    
    // Calculate available seats
    $bookedCount = $bookingsCollection->countDocuments([
        'flight_id' => $flightId,
        'status' => 'confirmed'
    ]);
    $freeSeats = $flight['total_passengers'] - $bookedCount;
    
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

        <div style="margin-bottom: 20px;">
            <a href="search_flights.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Back to Search
            </a>
        </div>

        <div class="grid-2">
            <!-- Flight Details -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><?= htmlspecialchars($flight['name']) ?></h2>
                    <p style="color: var(--primary-color); font-size: 18px; font-weight: 600;">
                        <?= htmlspecialchars($flight['flight_id']) ?>
                    </p>
                </div>

                <div class="form-group">
                    <label class="form-label">Company</label>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <?php if (!empty($company['logo'])): ?>
                            <img src="../../uploads/logos/<?= htmlspecialchars($company['logo']) ?>" 
                                 style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                        <?php endif; ?>
                        <div>
                            <p style="font-weight: 600;"><?= htmlspecialchars($company['name']) ?></p>
                            <p style="font-size: 14px; color: var(--text-light);"><?= htmlspecialchars($company['email']) ?></p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Route</label>
                    <p style="font-size: 18px; font-weight: 600;">
                        <?= implode(' → ', array_map('htmlspecialchars', $flight['itinerary'])) ?>
                    </p>
                    <?php if ($flight['has_layovers']): ?>
                        <p style="color: var(--warning-color); font-size: 14px;">
                            <i class="fas fa-info-circle"></i> This flight has layovers
                        </p>
                    <?php endif; ?>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Departure</label>
                        <p><i class="fas fa-calendar"></i> <?= formatDate($flight['start_date']) ?></p>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Arrival</label>
                        <p><i class="fas fa-calendar"></i> <?= formatDate($flight['end_date']) ?></p>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Available Seats</label>
                    <p style="font-size: 20px; font-weight: 700;">
                        <?= $freeSeats ?> / <?= $flight['total_passengers'] ?>
                        <?php if ($freeSeats > 0): ?>
                            <span class="badge badge-success">Available</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Sold Out</span>
                        <?php endif; ?>
                    </p>
                </div>

                <div class="form-group">
                    <label class="form-label">Price per Ticket</label>
                    <p style="font-size: 32px; font-weight: 700; color: var(--secondary-color);">
                        <?= formatCurrency($flight['price']) ?>
                    </p>
                </div>

                <?php if (!empty($flight['description'])): ?>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <p><?= nl2br(htmlspecialchars($flight['description'])) ?></p>
                    </div>
                <?php endif; ?>

                <button onclick="messageCompany()" class="btn btn-outline btn-block">
                    <i class="fas fa-envelope"></i> Message Company
                </button>
            </div>

            <!-- Booking Form -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Book This Flight</h3>
                </div>

                <?php if ($freeSeats > 0 && !isFlightCompleted($flight['end_date'])): ?>
                    <form method="POST" action="../../actions/book_flight_action.php" id="bookingForm">
                        <input type="hidden" name="flight_id" value="<?= $flightId ?>">

                        <div class="form-group">
                            <label class="form-label required" for="seats">Number of Seats</label>
                            <input type="number" id="seats" name="seats" class="form-control" 
                                   min="1" max="<?= $freeSeats ?>" value="1" required>
                            <p style="font-size: 14px; color: var(--text-light); margin-top: 5px;">
                                Maximum: <?= $freeSeats ?> seats
                            </p>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Total Amount</label>
                            <p id="totalAmount" style="font-size: 28px; font-weight: 700; color: var(--secondary-color);">
                                <?= formatCurrency($flight['price']) ?>
                            </p>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Your Balance</label>
                            <p style="font-size: 20px; font-weight: 600;">
                                <?= formatCurrency($passenger['account_balance']) ?>
                            </p>
                        </div>

                        <div class="form-group">
                            <label class="form-label required">Payment Method</label>
                            <select name="payment_method" class="form-control" required id="paymentMethod">
                                <option value="">Select Payment Method</option>
                                <option value="account">From Account Balance</option>
                                <option value="cash">Cash (Pay at Company)</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg">
                            <i class="fas fa-ticket-alt"></i> Book Now
                        </button>
                    </form>
                <?php else: ?>
                    <div style="text-align: center; padding: 30px;">
                        <i class="fas fa-exclamation-circle" style="font-size: 64px; color: var(--danger-color); margin-bottom: 20px;"></i>
                        <h3>Booking Not Available</h3>
                        <p><?= $freeSeats > 0 ? 'This flight has already departed or completed.' : 'No seats available for this flight.' ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Message Modal -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Message <?= htmlspecialchars($company['name']) ?></h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" action="../../actions/send_message_action.php">
                <input type="hidden" name="receiver_id" value="<?= $flight['company_id'] ?>">
                <input type="hidden" name="flight_id" value="<?= $flightId ?>">
                
                <div class="form-group">
                    <label class="form-label required" for="message">Message</label>
                    <textarea id="message" name="message" class="form-control" rows="5" required 
                              placeholder="Type your message here..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const pricePerSeat = <?= $flight['price'] ?>;
        const maxSeats = <?= $freeSeats ?>;
        const accountBalance = <?= $passenger['account_balance'] ?>;

        $('#seats').on('input', function() {
            const seats = parseInt($(this).val()) || 1;
            const total = seats * pricePerSeat;
            $('#totalAmount').text('$' + total.toFixed(2));
        });

        $('#bookingForm').on('submit', function(e) {
            const seats = parseInt($('#seats').val());
            const total = seats * pricePerSeat;
            const paymentMethod = $('#paymentMethod').val();

            if (seats > maxSeats) {
                e.preventDefault();
                alert(`Maximum ${maxSeats} seats available!`);
                return false;
            }

            if (paymentMethod === 'account' && total > accountBalance) {
                e.preventDefault();
                alert('Insufficient balance! Please add money to your account or choose Cash payment.');
                return false;
            }
        });

        function messageCompany() {
            document.getElementById('messageModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('messageModal').classList.remove('active');
        }

        window.onclick = function(event) {
            const modal = document.getElementById('messageModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>
