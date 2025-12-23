<?php
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);
require_once '../../config/config.php';
require_once '../../auth/company_only.php';
require_once '../../core/helpers.php';
require_once '../../core/mongodb_helpers.php';

$userId = $_SESSION['user_id'];
$company = $usersCollection->findOne(['_id' => toObjectId($userId)]);
if (!$company) {
    redirect('/login.php');
}
$company = mongoDocToArray($company);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $tel = trim($_POST['tel'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $errors = [];

    if (empty($name)) {
        $errors[] = "Company name is required";
    }

    // Handle logo upload
    $logoPath = null;
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileType = $_FILES['logo']['type'];

        if (!in_array($fileType, $allowedTypes)) {
            $errors[] = "Only JPG, PNG, and GIF files are allowed";
        } else {
            $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $filename = 'logo_' . $userId . '_' . time() . '.' . $ext;
            $uploadPath = '../uploads/' . $filename;

            if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadPath)) {
                $logoPath = $filename;

                // Delete old logo if exists
                if (!empty($company['logo_img']) && file_exists('/../uploads/' . $company['logo_img'])) {
                    unlink('/../uploads/' . $company['logo_img']);
                }
            } else {
                $errors[] = "Failed to upload logo";
            }
        }
    }

    if (empty($errors)) {
        try {
            $updateData = [
                'name' => $name,
                'tel' => $tel,
                'address' => $address,
                'location' => $location,
                'bio' => $bio
            ];

            if ($logoPath) {
                $updateData['logo_img'] = $logoPath;
            }

            // Update password if provided
            if (!empty($password)) {
                $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
            }

            $usersCollection->updateOne(
                ['_id' => toObjectId($userId)],
                ['$set' => $updateData]
            );

            $_SESSION['success'] = "Profile updated successfully";
            redirect('/company/company_profile.php');
        } catch (Exception $e) {
            $errors[] = "Error updating profile: " . $e->getMessage();
        }
    }
}

$pageTitle = "Edit Company Profile";
ob_start();
?>
<div class="header">Edit Company Profile</div>
<div class="dashboard-container">
    <div class="main-content">
        <?php if (isset($errors) && count($errors) > 0): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <h2 class="Title" style="color: #003366; margin-bottom: 20px;">Edit Your Company Profile</h2>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name" class="required">Company Name</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($company['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="logo">Company Logo</label>

                    <div style="margin-bottom: 10px;">
                        <img
                            id="logoPreview"
                            src="<?= !empty($company['logo_img']) ? '/../uploads/' . htmlspecialchars($company['logo_img']) : '' ?>"
                            alt="Logo Preview"
                            style="max-width: 150px; border: 1px solid #ddd; padding: 5px; display: <?= !empty($company['logo_img']) ? 'block' : 'none' ?>;"
                        >
                    </div>

                    <input type="file" id="logo" name="logo" accept="image/*">
                    <small>JPG, PNG, or GIF (max 5MB)</small>
                </div>
                <div class="form-group">
                    <label for="Bio">Bio</label>
                    <textarea id="bio" name="bio" rows="4"><?= htmlspecialchars($company['bio'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label for="tel">Phone Number</label>
                    <input type="tel" id="tel" name="tel" value="<?= htmlspecialchars($company['tel'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" value="<?= htmlspecialchars($company['address'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" value="<?= htmlspecialchars($company['location'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="password">New Password (leave blank to keep current)</label>
                    <input type="password" id="password" name="password">
                </div>

                <div class="form-actions" style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="btn">Save Changes</button>
                    <a href="company_profile.php" class="btn" style="background: #6c757d; text-decoration: none;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    body{
        background: #eef3f7;
        font-family: Arial, Helvetica, sans-serif;
        margin: 0;
    }
    .header {
        background: #003366;
        color: white;
        padding: 20px;
        text-align: center;
        font-size: 1.6em;
        font-weight: bold;
    }

    .Title,
    .form-actions{
      padding-left: 1rem;
    }
    .form-group {
        margin-bottom: 15px;
        margin-left: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #333;
    }

    .form-group input[type="text"],
    .form-group input[type="tel"],
    .form-group input[type="password"],
    .form-group input[type="file"] {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-sizing: border-box;
    }
    #bio{
        width:100%;
    }

    .form-group small {
        display: inline-block;
        color: #666;
        font-size: 12px;
        margin-left: 1.2rem;
        margin-top:.2rem;
    }

    .alert {
        padding: 10px;
        border-radius: 4px;
        margin-bottom: 20px;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        background: #003366;
        color: white;
        display: inline-block;
    }

    .btn:hover {
        background: #002244;
    }
    .card {
        background: white;
        margin:30px;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
    }
    .required::after{
        content:"*";
        color:red;
        margin-left:3px;
    }

</style>
    <!-- script to show image preview-->
<script>
document.getElementById('logo').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;

    if (!file.type.startsWith('image/')) {
        alert('Please select an image file');
        e.target.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = function (event) {
        const preview = document.getElementById('logoPreview');
        preview.src = event.target.result;
        preview.style.display = 'block';
    };

    reader.readAsDataURL(file);
});
</script>

