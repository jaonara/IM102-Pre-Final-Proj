<?php
require_once 'auth_functions.php';
requireRole('admin');

$conn = getDbConnection();
$users = $conn->query("SELECT id, username, email, role FROM users");
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>User Management</h1>
        <?php if (isset($_GET['message']) && $_GET['message'] === 'user_deleted'): ?>
            <div class="success">User deleted successfully.</div>
        <?php endif; ?>

        <div class="actions">
            <a href="admin_dashboard.php" class="btn">Back</a>
        </div>

        <table>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
            <?php while ($user = $users->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['role']); ?></td>
                <td>
                    <?php if ($user['role'] !== 'admin'): ?>
                        <a href="change_role.php?id=<?php echo (int)$user['id']; ?>&role=admin">Make Admin</a> |
                        <a href="change_role.php?id=<?php echo (int)$user['id']; ?>&role=editor">Make Editor</a> |
                        <a href="change_role.php?id=<?php echo (int)$user['id']; ?>&role=user">Make User</a> |
                    <?php endif; ?>

                    <?php if ((int)$user['id'] !== (int)$_SESSION['user_id']): ?>
                        <a href="delete_user.php?id=<?php echo (int)$user['id']; ?>" onclick="return confirm('Delete this user?');">Delete User</a>
                    <?php else: ?>
                        Current User
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
<?php $conn->close(); ?>
