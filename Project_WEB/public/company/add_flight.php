<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Flight - Flight Booking System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
</head>
<body>
    <?php
    require_once '../../config/session.php';
    require_once '../../config/database.php';
    require_once '../../config/helpers.php';
    
    requireCompany();
    
    $userId = getCurrentUserId();
    $usersCollection = getCollection('users');
    $company = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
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
                <li><a href="add_flight.php" class="active"><i class="fas fa-plus-circle"></i> Add Flight</a></li>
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
            <h1 class="page-title">Add New Flight</h1>
            <p class="page-subtitle">Create a new flight listing</p>
        </div>

        <div class="card">
            <form method="POST" action="../../actions/add_flight_action.php" id="addFlightForm">
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label required" for="name">Flight Name</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="e.g., Morning Express" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="flight_id">Flight ID</label>
                        <input type="text" id="flight_id" name="flight_id" class="form-control" value="<?= generateFlightId() ?>" readonly>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label required">Itinerary (Route)</label>
                    <div id="itinerary-container">
                        <div class="itinerary-item" style="display: flex; gap: 10px; margin-bottom: 10px;">
                            <input type="text" name="itinerary[]" class="form-control" placeholder="City 1" required>
                            <button type="button" class="btn btn-sm btn-danger remove-city" style="display: none;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <button type="button" id="add-city" class="btn btn-sm btn-secondary mt-1">
                        <i class="fas fa-plus"></i> Add City
                    </button>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label required" for="total_passengers">Total Passenger Capacity</label>
                        <input type="number" id="total_passengers" name="total_passengers" class="form-control" min="1" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label required" for="price">Ticket Price ($)</label>
                        <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" required>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label required" for="start_date">Departure Date & Time</label>
                        <input type="datetime-local" id="start_date" name="start_date" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label required" for="end_date">Arrival Date & Time</label>
                        <input type="datetime-local" id="end_date" name="end_date" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Flight Description</label>
                    <textarea id="description" name="description" class="form-control" rows="4" placeholder="Additional information about the flight..."></textarea>
                </div>

                <div class="form-group">
                    <div class="checkbox-wrapper">
                        <input type="checkbox" id="has_layovers" name="has_layovers" value="1">
                        <label for="has_layovers">This flight has layovers</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus-circle"></i> Create Flight
                </button>
                <a href="dashboard.php" class="btn btn-outline btn-lg">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script>
        $(document).ready(function() {
            let cityCount = 1;

            // Add city button
            $('#add-city').on('click', function() {
                cityCount++;
                const newCity = $(`
                    <div class="itinerary-item" style="display: flex; gap: 10px; margin-bottom: 10px;">
                        <input type="text" name="itinerary[]" class="form-control" placeholder="City ${cityCount}" required>
                        <button type="button" class="btn btn-sm btn-danger remove-city">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `);
                $('#itinerary-container').append(newCity);
                
                // Show remove button on first item if more than one
                if (cityCount > 1) {
                    $('.remove-city').show();
                }
            });

            // Remove city button
            $(document).on('click', '.remove-city', function() {
                $(this).closest('.itinerary-item').remove();
                cityCount--;
                
                // Hide remove buttons if only one city left
                if (cityCount === 1) {
                    $('.remove-city').hide();
                }
            });

            // Autocomplete for city names
            $('input[name="itinerary[]"]').autocomplete({
                source: [
                    "New York", "Los Angeles", "Chicago", "Houston", "Phoenix",
                    "Philadelphia", "San Antonio", "San Diego", "Dallas", "San Jose",
                    "London", "Paris", "Tokyo", "Dubai", "Singapore", "Hong Kong",
                    "Sydney", "Toronto", "Mumbai", "Cairo", "Istanbul", "Rome"
                ],
                minLength: 2
            });

            // Set minimum end date
            $('#start_date').on('change', function() {
                const startDate = $(this).val();
                $('#end_date').attr('min', startDate);
            });

            // Form validation
            $('#addFlightForm').on('submit', function(e) {
                const startDate = new Date($('#start_date').val());
                const endDate = new Date($('#end_date').val());

                if (endDate <= startDate) {
                    e.preventDefault();
                    alert('Arrival date must be after departure date!');
                    return false;
                }

                const cities = $('input[name="itinerary[]"]').map(function() {
                    return $(this).val();
                }).get();

                if (cities.length < 2) {
                    e.preventDefault();
                    alert('Please add at least 2 cities (departure and arrival)!');
                    return false;
                }
            });
        });
    </script>
</body>
</html>
