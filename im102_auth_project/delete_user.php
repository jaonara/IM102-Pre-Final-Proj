<?php
require_once 'auth_functions.php';
requireRole('admin');

if (!isset($_GET['id'])) {
    die('Missing user ID');
}

$userId = (int)$_GET['id'];
$currentUserId = (int)$_SESSION['user_id'];

if ($userId === $currentUserId) {
    die('You cannot delete your own account.');
}

$conn = getDbConnection();

// Keep posts table consistent before deleting user.
$nullPosts = $conn->prepare("UPDATE posts SET author_id = NULL WHERE author_id = ?");
$nullPosts->bind_param("i", $userId);
$nullPosts->execute();

$deleteUser = $conn->prepare("DELETE FROM users WHERE id = ?");
$deleteUser->bind_param("i", $userId);
$deleteUser->execute();

$conn->close();

header('Location: admin_users.php?message=user_deleted');
exit();
?>
