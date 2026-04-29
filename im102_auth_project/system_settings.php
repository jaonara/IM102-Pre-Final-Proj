<?php
require_once 'auth_functions.php';
requireRole('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = 'Settings saved successfully.';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container narrow">
        <h1>System Settings</h1>
        <p class="muted">Admin-only settings page.</p>

        <?php if ($message): ?>
            <div class="success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="post" action="system_settings.php">
            <p>
                <label for="site_name">Site Name</label>
                <input type="text" id="site_name" name="site_name" placeholder="IM102 Portal">
            </p>
            <p>
                <label for="maintenance_mode">Maintenance Mode</label>
                <select id="maintenance_mode" name="maintenance_mode">
                    <option value="off">Off</option>
                    <option value="on">On</option>
                </select>
            </p>
            <button type="submit">Save Settings</button>
        </form>

        <div class="actions">
            <a href="admin_dashboard.php" class="btn">Back to Admin Dashboard</a>
            <a href="dashboard.php" class="btn">Go to User Dashboard</a>
        </div>
    </div>
</body>
</html>
