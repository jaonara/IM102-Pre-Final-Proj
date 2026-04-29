<?php
session_start();
require_once 'db_connection.php';
require_once 'auth_functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];

// Get user data
$conn = getDbConnection();
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$conn->close();

// Get profile picture
$profileFilename = $user['profile_picture'] ?? '';
$profilePic = 'uploads/profiles/' . $profileFilename;
if ($profileFilename === '' || !file_exists($profilePic)) {
    $profilePic = 'https://via.placeholder.com/50?text=User';
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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
                    <img src="<?php echo htmlspecialchars($profilePic); ?>" alt="Avatar">
                    <?php echo htmlspecialchars($user['username']); ?>
                </span>
                <a href="posts.php" class="btn btn-ghost">Feed</a>
                <a href="logout.php" class="btn btn-ghost">Logout</a>
            </div>
        </div>
    </div>

    <div class="page">
        <div class="layout">
            <div class="sidebar">
                <div class="card sidebar-card">
                    <div class="card-title">Menu</div>
                    <div class="menu">
                        <a href="posts.php">Feed</a>
                        <a href="create_post.php">Create Post</a>
                        <a href="profile.php">My Profile</a>
                        <a href="dashboard.php">Dashboard</a>

                        <?php if (hasRole('admin')): ?>
                            <a href="admin_dashboard.php">Admin</a>
                            <a href="admin_users.php">Manage Users</a>
                            <a href="system_settings.php">System Settings</a>
                        <?php endif; ?>

                        <?php if (hasRole('editor')): ?>
                            <a href="editor_dashboard.php">Editor</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="feed">
                <div class="card">
                    <div class="header">
                        <img src="<?php echo htmlspecialchars($profilePic); ?>" alt="Profile" class="avatar">
                        <div>
                            <div class="card-title" style="margin:0;">Welcome, <?php echo htmlspecialchars($user['username']); ?>!</div>
                            <div class="muted">Role: <strong><?php echo htmlspecialchars($user['role']); ?></strong></div>
                        </div>
                    </div>

                    <div class="actions" style="margin-top:14px;">
                        <a href="create_post.php" class="btn">Create Post</a>
                        <a href="posts.php" class="btn btn-ghost">Go to Feed</a>
                        <a href="profile.php" class="btn btn-ghost">Edit Profile</a>
                    </div>

                    <div class="actions" style="margin-top:10px;">
                        <a href="logout.php" class="btn btn-danger">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
