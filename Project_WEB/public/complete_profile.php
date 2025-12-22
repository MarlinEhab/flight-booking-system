<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Profile - Flight Booking System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <?php
            require_once '../config/session.php';
            require_once '../config/helpers.php';

            if (!isset($_SESSION['temp_user_id']) || !isset($_SESSION['temp_user_type'])) {
                redirect('register.php');
            }

            $userType = $_SESSION['temp_user_type'];
            $flash = getFlashMessage();
            ?>

            <div class="auth-header">
                <div class="auth-logo">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h1>Complete Your Profile</h1>
                <p>Additional information for <?= $userType === 'company' ? 'Company' : 'Passenger' ?></p>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                    <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="../actions/complete_profile_action.php" enctype="multipart/form-data">
                <?php if ($userType === 'company'): ?>
                    <!-- Company Fields -->
                    <div class="form-group">
                        <label class="form-label required" for="bio">Company Bio</label>
                        <textarea id="bio" name="bio" class="form-control" required></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label required" for="address">Address</label>
                        <input type="text" id="address" name="address" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="location">Location (Optional)</label>
                        <input type="text" id="location" name="location" class="form-control" placeholder="e.g., New York, USA">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="logo">Company Logo</label>
                        <div class="file-input-wrapper">
                            <input type="file" id="logo" name="logo" accept="image/*">
                            <label for="logo" class="file-input-label">
                                <i class="fas fa-upload"></i> Choose Logo Image
                            </label>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- Passenger Fields -->
                    <div class="form-group">
                        <label class="form-label" for="photo">Profile Photo</label>
                        <div class="file-input-wrapper">
                            <input type="file" id="photo" name="photo" accept="image/*">
                            <label for="photo" class="file-input-label">
                                <i class="fas fa-upload"></i> Choose Profile Photo
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label required" for="passport">Passport Image</label>
                        <div class="file-input-wrapper">
                            <input type="file" id="passport" name="passport" accept="image/*" required>
                            <label for="passport" class="file-input-label">
                                <i class="fas fa-upload"></i> Upload Passport Copy
                            </label>
                        </div>
                    </div>
                <?php endif; ?>

                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    <i class="fas fa-check"></i> Complete Registration
                </button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Show selected file name
            $('input[type="file"]').on('change', function() {
                const fileName = $(this).val().split('\\').pop();
                const label = $(this).next('label');
                if (fileName) {
                    label.html('<i class="fas fa-check"></i> ' + fileName);
                }
            });
        });
    </script>
</body>
</html>
