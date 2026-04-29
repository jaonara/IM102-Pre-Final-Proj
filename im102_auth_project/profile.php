<?php
session_start();
require_once 'db_connection.php';
require_once 'upload.php';
require_once 'validate.php';
require_once 'flash.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$message = '';
$error = '';

// Get current user data
$conn = getDbConnection();
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$hasProfilePictureColumn = hasColumn($conn, 'users', 'profile_picture');
$hasBioColumn = hasColumn($conn, 'users', 'bio');
$hasFullNameColumn = hasColumn($conn, 'users', 'full_name');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_profile'])) {
        if (!$hasFullNameColumn) {
            $error = "Database is missing full_name column. Re-import setup.sql or run: ALTER TABLE users ADD COLUMN full_name VARCHAR(50) NOT NULL;";
        } else {
            $profileErrors = validateProfile($_POST);
            if (!empty($profileErrors)) {
                $error = implode(' ', $profileErrors);
            } else {
                $fullName = trim($_POST['full_name'] ?? '');
                $stmt = $conn->prepare("UPDATE users SET full_name = ? WHERE id = ?");
                $stmt->bind_param("si", $fullName, $userId);
                $stmt->execute();
                $message = "Profile updated!";
                $user['full_name'] = $fullName;
            }
        }
    }

    if (isset($_POST['save_bio'])) {
        if (!$hasBioColumn) {
            $error = "Database is missing bio column. Run: ALTER TABLE users ADD COLUMN bio TEXT DEFAULT NULL;";
        } else {
            $bio = trim($_POST['bio'] ?? '');
            $stmt = $conn->prepare("UPDATE users SET bio = ? WHERE id = ?");
            $stmt->bind_param("si", $bio, $userId);
            $stmt->execute();
            $message = "Bio updated!";
            $user['bio'] = $bio;
        }
    }

    if (isset($_POST['upload_picture'])) {
        if (!$hasProfilePictureColumn) {
            $error = "Database is missing profile_picture column. Run: ALTER TABLE users ADD COLUMN profile_picture VARCHAR(255) DEFAULT NULL;";
        } else {
            $result = uploadProfilePicture($_FILES['profile_picture']);

            if (isset($result['error'])) {
                $error = $result['error'];
            } else {
                // Delete old picture if exists
                $currentPicture = $user['profile_picture'] ?? '';
                if ($currentPicture) {
                    $oldFile = 'uploads/profiles/' . $user['profile_picture'];
                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                }

                // Update database
                $newFilename = $result['filename'];
                $stmt = $conn->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
                $stmt->bind_param("si", $newFilename, $userId);
                $stmt->execute();

                $message = "Profile picture uploaded!";
                $user['profile_picture'] = $newFilename;
            }
        }
    }
}

$conn->close();

// Get profile picture path
$profileFilename = $user['profile_picture'] ?? '';
$profilePic = 'uploads/profiles/' . $profileFilename;
if ($profileFilename === '' || !file_exists($profilePic)) {
    $profilePic = 'https://via.placeholder.com/150?text=No+Photo';
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="posts.php">
                <span class="brand-badge">f</span>
                IM102 Social
            </a>
            <div class="topbar-actions">
                <span class="chip">
                    <?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>
                </span>
                <a href="posts.php" class="btn btn-ghost">Feed</a>
                <a href="logout.php" class="btn btn-ghost">Logout</a>
            </div>
        </div>
    </div>

    <div class="page">
        <div class="card narrow">
            <div class="card-title">My Profile</div>

            <?php if ($message): ?>
                <div class="success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <img src="<?php echo htmlspecialchars($profilePic); ?>" alt="Profile" class="profile-img">

            <div class="info">
                <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['full_name'] ?? ''); ?></p>
                <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
                <p><strong>Bio:</strong> <?php echo nl2br(htmlspecialchars($user['bio'] ?? '')); ?></p>
            </div>

            <h3>Profile</h3>
            <form method="POST" class="profile-form">
                <input type="text" name="full_name" placeholder="Full Name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required maxlength="50">
                <br><br>
                <button type="submit" name="save_profile" value="1" class="same-size-btn">Save Profile</button>
            </form>
            <br><br>

            <h3>About Me</h3>
            <form method="POST" class="profile-form">
                <textarea name="bio" rows="4" placeholder="Write something about yourself..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                <br><br>
                <button type="submit" name="save_bio" value="1" class="same-size-btn">Save Bio</button>
            </form>
            <br><br>
            <h3>Change Profile Picture</h3>
            <form method="POST" enctype="multipart/form-data" class="profile-form">
                <input type="file" name="profile_picture" accept="image/*">
                <br>
                <small class="muted">Allowed: JPG, PNG, GIF (Max: 2MB)</small>
                <br><br>
                <button type="submit" name="upload_picture" value="1" class="same-size-btn">Upload</button>
            </form>

            <div class="actions profile-actions">
                <a href="dashboard.php" class="btn same-size-btn">Back to Dashboard</a>
                <a href="posts.php" class="btn btn-ghost same-size-btn">Go to Feed</a>
            </div>
        </div>
    </div>
</body>
</html>
