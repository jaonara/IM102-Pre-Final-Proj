<?php
require_once 'auth_functions.php';

requireRole('editor');
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editor Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Editor Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

    <h2>Your Tools</h2>
    <ul>
        <li><a href="create_post.php">Create Post</a></li>
        <li><a href="posts.php">Edit Posts</a></li>
    </ul>

    <hr>
    <a href="dashboard.php">Back to User Dashboard</a> |
    <a href="logout.php">Logout</a>
</body>
</html>
