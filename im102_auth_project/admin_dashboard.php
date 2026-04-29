<?php
require_once 'auth_functions.php';

requireAdmin();
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Admin Dashboard</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

        <div class="admin-panel">
            <h2>Admin Controls</h2>
            <div class="actions">
                <a href="admin_users.php" class="btn">Manage Users</a>
                <a href="system_settings.php" class="btn">System Settings</a>
                <a href="posts.php" class="btn">View All Posts</a>
            </div>
        </div>

        <div class="actions">
            <a href="dashboard.php" class="btn">Go to User Dashboard</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</body>
</html>
